<?php

namespace App\Http\Controllers\Dinsos;

use App\Http\Controllers\Controller;
use App\Models\DesaKelurahan;
use App\Models\Pengajuan;
use App\Models\TemplateSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class PengajuanController extends Controller
{
    /**
     * Tampilkan Meja Pemeriksaan Berkas Masuk Seluruh Kabupaten
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Pengajuan::with(['dataPasien', 'dataPemohon', 'desaKelurahan', 'infoSosial', 'suratAdministrasis'])
            ->whereNotIn('status', ['draft']) // Hanya berkas yang sudah diajukan
            ->filterDinsos($request);

        // Opsi Dropdown Filter
        $daftarKecamatan = DesaKelurahan::where('is_active', true)
            ->distinct()
            ->orderBy('kecamatan')
            ->pluck('kecamatan');

        $daftarDesa = $request->filled('kecamatan')
            ? DesaKelurahan::where('kecamatan', $request->kecamatan)->orderBy('nama_desa')->get()
            : collect();

        $pengajuans = $query->orderByDesc('is_urgent')
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('dinsos.pengajuan.index', compact('pengajuans', 'daftarKecamatan', 'daftarDesa'));
    }

    /**
     * Tampilkan Lembar Telaah Yuridis & Dokumen Pengajuan
     */
    public function show($id)
    {
        $pengajuan = Pengajuan::with([
            'dataPasien',
            'dataPemohon',
            'infoSosial',
            'desaKelurahan',
            'dokumenPengajuans.pemeriksaans',
            'suratAdministrasis',
            'suratRekomendasi',
            'statusHistories.user',
        ])->findOrFail($id);

        $suratDesa = $pengajuan->suratAdministrasis->keyBy('jenis_surat');

        return view('dinsos.pengajuan.show', compact('pengajuan', 'suratDesa'));
    }

    /**
     * Tampilkan pratinjau lembaran 3 surat legalitas desa khusus untuk verifikator Dinsos.
     */
    public function previewSuratDesa(int $id, string $jenis): View
    {
        $allowedJenis = ['surat_permohonan', 'sktm', 'sptjm'];

        if (! in_array($jenis, $allowedJenis, true)) {
            abort(Response::HTTP_NOT_FOUND, 'Jenis surat desa tidak valid.');
        }

        $pengajuan = Pengajuan::with([
            'dataPasien',
            'dataPemohon',
            'infoSosial',
            'desaKelurahan',
            'suratAdministrasis',
        ])->findOrFail($id);

        if ($pengajuan->status === 'draft') {
            abort(Response::HTTP_FORBIDDEN, 'Dinas Sosial tidak memiliki kewenangan mengakses surat dari pengajuan berstatus draft.');
        }

        $desa = $pengajuan->desaKelurahan;
        $surat = $pengajuan->suratAdministrasis->where('jenis_surat', $jenis)->first();

        if (! $desa || ! $surat) {
            abort(Response::HTTP_NOT_FOUND, 'Surat legalitas desa belum terdaftar untuk pengajuan ini.');
        }

        $template = TemplateSurat::where('jenis_surat', $jenis)
            ->where(function ($q) use ($desa) {
                $q->where('desa_kelurahan_id', $desa->id)->orWhereNull('desa_kelurahan_id');
            })
            ->orderByRaw('desa_kelurahan_id IS NULL ASC')
            ->first();

        $nomorSurat = (string) ($surat->nomor_surat ?? '-');
        $tanggalSurat = $surat->tanggal_surat ? $surat->tanggal_surat->translatedFormat('d F Y') : '-';

        $replacements = [
            '{{nomor_surat}}' => e($nomorSurat),
            '{{tanggal_surat}}' => e($tanggalSurat),
            '{{desa}}' => e($desa->nama_desa),
            '{{kecamatan}}' => e($desa->kecamatan),
            '{{alamat_kantor}}' => e($desa->alamat_kantor ?? "Jl. Raya {$desa->nama_desa} No. 1"),
            '{{telepon_kantor}}' => e($desa->telepon_kantor ?? '(0231) 123456'),
            '{{nama_kuwu}}' => e($desa->nama_kuwu_lurah ?? 'Kuwu / Kepala Desa'),
            '{{jabatan_pejabat}}' => e($desa->jabatan_pejabat ?? 'Kuwu'),
            '{{nip_pejabat}}' => e($desa->nip_pejabat ? 'NIP. '.$desa->nip_pejabat : ''),
            '{{nama_pasien}}' => e($pengajuan->dataPasien?->nama_pasien ?? '-'),
            '{{nik_pasien}}' => e($pengajuan->dataPasien?->nik_pasien ?? '-'),
            '{{tempat_lahir}}' => e($pengajuan->dataPasien?->tempat_lahir ?? '-'),
            '{{tanggal_lahir}}' => e($pengajuan->dataPasien?->tanggal_lahir?->translatedFormat('d F Y') ?? '-'),
            '{{jenis_kelamin}}' => e($pengajuan->dataPasien?->jenis_kelamin_label ?? '-'),
            '{{alamat_pasien}}' => e($pengajuan->dataPasien?->alamat_pasien ?? '-'),
            '{{rt_pasien}}' => e($pengajuan->dataPasien?->rt ?? '-'),
            '{{rw_pasien}}' => e($pengajuan->dataPasien?->rw ?? '-'),
            '{{nama_rumah_sakit}}' => e($pengajuan->dataPasien?->nama_rumah_sakit ?? '-'),
            '{{tanggal_rawat_inap}}' => e($pengajuan->dataPasien?->tanggal_rawat_inap?->translatedFormat('d/m/Y') ?? '-'),
            '{{status_dtsen}}' => e($pengajuan->infoSosial?->desil_label ?? 'Desil Terdaftar'),
        ];

        $kontenTemplate = $template?->konten_template ?? '<p>Template belum dikonfigurasi.</p>';
        $renderedHtml = str_replace(array_keys($replacements), array_values($replacements), $kontenTemplate);

        return view('puskesos.surat.preview', compact('pengajuan', 'desa', 'surat', 'jenis', 'renderedHtml', 'nomorSurat', 'tanggalSurat'));
    }
}
