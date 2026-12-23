<?php

namespace App\Http\Controllers\Dinsos;

use App\Http\Controllers\Controller;
use App\Models\AktivitasLog;
use App\Models\Pengajuan;
use App\Models\StatusHistory;
use App\Models\SuratRekomendasi;
use App\Models\TemplateSurat;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SuratRekomendasiController extends Controller
{
    /**
     * Tampilkan formulir penetapan nomor Surat Rekomendasi Resmi JAMKESDA
     */
    public function create($id)
    {
        $pengajuan = Pengajuan::with([
            'dataPasien',
            'dataPemohon',
            'desaKelurahan',
            'infoSosial',
            'suratAdministrasis',
            'suratRekomendasi',
        ])->findOrFail($id);

        if ($pengajuan->status === 'selesai') {
            return redirect()->route('dinsos.pengajuan.show', $pengajuan->id)
                ->with('error', 'Pengajuan ini sudah berstatus selesai dan surat rekomendasi tidak dapat diterbitkan ulang.');
        }

        $nomorOtomatis = $this->generateNomorRekomendasi();
        $suratDesa = $pengajuan->suratAdministrasis->where('jenis_surat', 'surat_permohonan')->first();

        return view('dinsos.surat.buat-rekomendasi', compact('pengajuan', 'nomorOtomatis', 'suratDesa'));
    }

    /**
     * Terbitkan dan simpan Surat Rekomendasi JAMKESDA
     */
    public function store(Request $request, $id)
    {
        $user = Auth::user();
        $pengajuan = Pengajuan::with('suratAdministrasis')->findOrFail($id);

        if ($pengajuan->status === 'selesai') {
            return redirect()->route('dinsos.pengajuan.show', $pengajuan->id)
                ->with('error', 'Pengajuan ini sudah berstatus selesai dan surat rekomendasi tidak dapat diterbitkan ulang.');
        }

        $request->validate([
            'nomor_surat' => ['required', 'string', 'max:100'],
            'tanggal_surat' => ['required', 'date'],
            'pejabat_nama' => ['required', 'string', 'max:150'],
            'pejabat_nip' => ['nullable', 'string', 'max:50'],
            'pejabat_pangkat' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string'],
        ]);

        DB::beginTransaction();

        try {
            $surat = SuratRekomendasi::updateOrCreate(
                ['pengajuan_id' => $pengajuan->id],
                [
                    'nomor_surat' => $request->nomor_surat,
                    'tanggal_surat' => $request->tanggal_surat,
                    'status' => 'terbit',
                    'dibuat_oleh' => $user->id,
                    'catatan' => $request->catatan,
                ]
            );

            // Update status pengajuan menjadi selesai (Rekomendasi Terbit)
            $statusLama = $pengajuan->status;
            $pengajuan->update([
                'status' => 'selesai',
                'tanggal_selesai' => now(),
            ]);

            StatusHistory::create([
                'pengajuan_id' => $pengajuan->id,
                'status_lama' => $statusLama,
                'status_baru' => 'selesai',
                'catatan' => "Surat Rekomendasi Resmi JAMKESDA diterbitkan dengan Nomor: {$surat->nomor_surat}.",
                'changed_by' => $user->id,
                'created_at' => now(),
            ]);

            AktivitasLog::catat(
                aksi: 'terbitkan_rekomendasi_dinsos',
                keterangan: "Dinas Sosial menerbitkan Surat Rekomendasi JAMKESDA {$surat->nomor_surat} untuk pasien {$pengajuan->dataPasien->nama_pasien}.",
                model: $surat
            );

            DB::commit();

            return redirect()->route('dinsos.rekomendasi.preview', $surat->id)
                ->with('success', "Surat Rekomendasi Nomor {$surat->nomor_surat} berhasil diterbitkan dan siap dicetak/diunduh.");

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal menerbitkan surat rekomendasi: '.$e->getMessage());
        }
    }

    /**
     * Preview Surat Rekomendasi Berformat Lembaran Resmi Linjamsos Dinsos A4
     */
    public function preview($id)
    {
        $surat = SuratRekomendasi::with([
            'pengajuan.dataPasien',
            'pengajuan.dataPemohon',
            'pengajuan.desaKelurahan',
            'pengajuan.suratAdministrasis',
            'pengajuan.infoSosial',
        ])->findOrFail($id);

        $pengajuan = $surat->pengajuan;
        $template = TemplateSurat::where('jenis_surat', 'surat_rekomendasi')->first();

        $replacements = $this->getTemplateReplacements($surat, 'html');

        $kontenTemplate = $template?->konten_template ?? '<p>Format rekomendasi belum disiapkan.</p>';
        $renderedHtml = str_replace(array_keys($replacements), array_values($replacements), $kontenTemplate);

        $tujuanLokasi = e($this->resolveTujuanLokasi($pengajuan->dataPasien?->nama_rumah_sakit));
        $renderedHtml = str_replace('<strong>S U M B E R</strong>', "<strong>{$tujuanLokasi}</strong>", $renderedHtml);

        $qrCodeUrl = route('rekomendasi.verifikasi-publik', $surat->nomor_surat);

        return view('dinsos.surat.preview', compact('surat', 'pengajuan', 'renderedHtml', 'qrCodeUrl', 'replacements'));
    }

    /**
     * Unduh Surat Rekomendasi dalam bentuk file Microsoft Word (.docx)
     * Langsung mengisi placeholder {{...}} pada templates/jamkesda.docx
     */
    public function downloadDocx($id): BinaryFileResponse|RedirectResponse
    {
        $surat = SuratRekomendasi::with([
            'pengajuan.dataPasien',
            'pengajuan.dataPemohon',
            'pengajuan.desaKelurahan',
            'pengajuan.suratAdministrasis',
            'pengajuan.infoSosial',
        ])->findOrFail($id);

        $templatePath = base_path('templates/jamkesda.docx');
        if (! file_exists($templatePath)) {
            return back()->with('error', 'File template templates/jamkesda.docx tidak ditemukan di server.');
        }

        $replacements = $this->getTemplateReplacements($surat, 'xml');

        $tempFile = tempnam(sys_get_temp_dir(), 'jamkesda_').'.docx';
        copy($templatePath, $tempFile);

        $zip = new \ZipArchive;
        if ($zip->open($tempFile) === true) {
            $content = $zip->getFromName('word/document.xml');
            $content = str_replace(array_keys($replacements), array_values($replacements), $content);
            $zip->addFromString('word/document.xml', $content);
            $zip->close();

            $safeNumber = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $surat->nomor_surat);
            $filename = "Surat_Rekomendasi_JAMKESDA_{$safeNumber}.docx";

            return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
        }

        return back()->with('error', 'Gagal memproses file template .docx.');
    }

    /**
     * Verifikasi Publik Surat Rekomendasi (Untuk Rumah Sakit / Publik Scan QR Code)
     */
    public function verifikasiPublik($nomor)
    {
        $nomorDecoded = urldecode($nomor);
        $surat = SuratRekomendasi::with([
            'pengajuan.dataPasien',
            'pengajuan.desaKelurahan',
        ])
            ->where('nomor_surat', $nomorDecoded)
            ->where('status', 'terbit')
            ->first();

        $nikTersamarkan = $this->maskNik($surat?->pengajuan?->dataPasien?->nik_pasien);

        return view('dinsos.surat.verifikasi-publik', compact('surat', 'nomorDecoded', 'nikTersamarkan'));
    }

    /**
     * Samarkan NIK untuk tampilan publik agar tidak mengekspos 16 digit utuh.
     */
    private function maskNik(?string $nik): string
    {
        $cleaned = trim((string) $nik);

        if ($cleaned === '') {
            return '-';
        }

        $length = strlen($cleaned);

        if ($length <= 4) {
            return str_repeat('*', $length);
        }

        if ($length < 8) {
            return substr($cleaned, 0, 2).str_repeat('*', $length - 4).substr($cleaned, -2);
        }

        return substr($cleaned, 0, 4).str_repeat('*', $length - 8).substr($cleaned, -4);
    }

    /**
     * Format otomatis standar dinas: 460 / [No.Urut] / LINJAMSOS / [Bulan-Romawi] / [Tahun]
     */
    private function generateNomorRekomendasi(): string
    {
        $bulanRomawi = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'][date('n')];
        $tahun = date('Y');
        $countThisYear = SuratRekomendasi::whereYear('created_at', date('Y'))->count() + 1;
        $noUrut = str_pad((string) $countThisYear, 3, '0', STR_PAD_LEFT);

        return "460 / {$noUrut} / LINJAMSOS / {$bulanRomawi} / {$tahun}";
    }

    /**
     * Tentukan kota/lokasi tujuan surat berdasarkan nama rumah sakit rujukan.
     */
    private function resolveTujuanLokasi(?string $namaRumahSakit): string
    {
        $rs = strtolower((string) $namaRumahSakit);

        if (str_contains($rs, 'waled')) {
            return 'W A L E D';
        }
        if (str_contains($rs, 'arjawinangun')) {
            return 'A R J A W I N A N G U N';
        }
        if (str_contains($rs, 'plumbon')) {
            return 'P L U M B O N';
        }
        if (str_contains($rs, 'gunung jati') || str_contains($rs, 'ciremai') || str_contains($rs, 'kota cirebon')) {
            return 'C I R E B O N';
        }

        return 'S U M B E R';
    }

    /**
     * Escape nilai placeholder sesuai konteks output (HTML preview atau XML Word).
     */
    private function escapeReplacement(string $value, string $mode): string
    {
        return match ($mode) {
            'html' => e($value),
            'xml' => htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8'),
            default => $value,
        };
    }

    /**
     * Pemetaan placeholder dokumen resmi LINJAMSOS templates/jamkesda.docx
     */
    private function getTemplateReplacements(SuratRekomendasi $surat, string $escapeMode = 'none'): array
    {
        $pengajuan = $surat->pengajuan;
        $desa = $pengajuan->desaKelurahan;
        $pasien = $pengajuan->dataPasien;
        $pemohon = $pengajuan->dataPemohon;
        $infoSosial = $pengajuan->infoSosial;
        $suratDesa = $pengajuan->suratAdministrasis->where('jenis_surat', 'surat_permohonan')->first();

        // Desil parsing
        $desil = '1';
        if ($infoSosial && $infoSosial->status_dtsen) {
            $cleaned = str_replace('desil_', '', $infoSosial->status_dtsen);
            if (is_numeric($cleaned)) {
                $desil = $cleaned;
            }
        }

        $tanggalSuratFormatted = $surat->tanggal_surat
            ? Carbon::parse($surat->tanggal_surat)->translatedFormat('d F Y')
            : Carbon::now()->translatedFormat('d F Y');

        $namaRs = $pasien?->nama_rumah_sakit ?? 'RSUD Gunung Jati Cirebon';
        $tujuan = str_starts_with(strtolower($namaRs), 'direktur')
            ? $namaRs
            : 'Direktur '.$namaRs;

        $asalJenis = 'Pemerintah Desa';
        $asalNama = $desa?->nama_desa ?? ($pasien?->kelurahan_pasien ?? 'Suranenggala Kidul');
        $asalKecamatan = $desa?->kecamatan ?? ($pasien?->kecamatan_pasien ?? 'Suranenggala');
        $asalKabupaten = $desa?->kabupaten ?? 'Cirebon';

        $bulanRomawi = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'][date('n')];
        $slugDesa = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $asalNama), 0, 3) ?: 'DS');

        $asalNomor = $suratDesa?->nomor_surat
            ?? $pengajuan->nomor_surat_desa
            ?? ('440/'.str_pad((string) $pengajuan->id, 3, '0', STR_PAD_LEFT).'/DS-'.$slugDesa.'/'.$bulanRomawi.'/'.date('Y'));

        $asalTanggal = $suratDesa?->tanggal_surat
            ? $suratDesa->tanggal_surat->translatedFormat('d F Y')
            : ($pengajuan->tanggal_pengajuan ? $pengajuan->tanggal_pengajuan->translatedFormat('d F Y') : Carbon::now()->translatedFormat('d F Y'));

        $pasienNama = $pasien?->nama_pasien ?? $pemohon?->nama_pemohon ?? '-';
        $pasienNik = $pasien?->nik_pasien ?? $pemohon?->nik_pemohon ?? '-';
        $pasienTtl = ($pasien?->tempat_lahir ?? 'Cirebon').', '.($pasien?->tanggal_lahir ? $pasien->tanggal_lahir->translatedFormat('d F Y') : '15 Februari 1990');
        $pasienJk = $pasien?->jenis_kelamin_label ?? ($pasien?->jenis_kelamin === 'L' || $pasien?->jenis_kelamin === 'laki_laki' ? 'Laki-laki' : 'Perempuan');
        $pasienPekerjaan = $pasien?->pekerjaan ?? 'Belum/Tidak Bekerja';

        $rtRw = 'RT '.str_pad((string) ($pasien?->rt ?? '001'), 3, '0', STR_PAD_LEFT).' / RW '.str_pad((string) ($pasien?->rw ?? '001'), 3, '0', STR_PAD_LEFT);
        $alamatJalan = trim((string) ($pasien?->alamat_pasien ?? 'Blok Pon'));
        $hasRtRw = preg_match('/\bRT\s*\d+/i', $alamatJalan) === 1;
        $hasDesa = str_contains(strtolower($alamatJalan), 'desa ');
        $alamatParts = [$alamatJalan];
        if (! $hasRtRw) {
            $alamatParts[] = $rtRw;
        }
        if (! $hasDesa) {
            $alamatParts[] = "Desa {$asalNama} Kec. {$asalKecamatan}";
        }
        $pasienAlamat = trim(implode(' ', $alamatParts));

        $kkNama = $pemohon?->nama_pemohon ?? $pasienNama;
        $kkNik = $pemohon?->nik_pemohon ?? $pasienNik;
        $kkPekerjaan = $pemohon?->pekerjaan ?? 'Buruh Harian Lepas';

        $pejabatJabatan = 'KEPALA DINAS SOSIAL';
        $pejabatNama = 'Drs. HAFIDZ ISWAHYUDI, M.Si.';
        $pejabatNip = '19711017 199101 1 003';

        $rawMap = [
            // Exact placeholders dari templates/jamkesda.docx
            '{{TANGGAL_SURAT}}' => $tanggalSuratFormatted,
            '{{NOMOR}}' => $surat->nomor_surat,
            '{{LAMPIRAN}}' => '-',
            '{{TUJUAN}}' => $tujuan,
            '{{HAL}}' => 'Permohonan Bantuan Keringanan Biaya Pelayanan Kesehatan (JAMKESDA)',
            '{{ASAL_JENIS}}' => $asalJenis,
            '{{ASAL_NAMA}}' => $asalNama,
            '{{ASAL_KECAMATAN}}' => $asalKecamatan,
            '{{ASAL_KABUPATEN}}' => $asalKabupaten,
            '{{ASAL_NOMOR}}' => $asalNomor,
            '{{ASAL_TANGGAL}}' => $asalTanggal,
            '{{PASIEN_NAMA}}' => $pasienNama,
            '{{PASIEN_NIK}}' => $pasienNik,
            '{{PASIEN_TTL}}' => $pasienTtl,
            '{{PASIEN_JK}}' => $pasienJk,
            '{{PASIEN_PEKERJAAN}}' => $pasienPekerjaan,
            '{{PASIEN_ALAMAT}}' => $pasienAlamat,
            '{{KK_NAMA}}' => $kkNama,
            '{{KK_NIK}}' => $kkNik,
            '{{KK_PEKERJAAN}}' => $kkPekerjaan,
            '{{RUMAH_SAKIT}}' => $namaRs,
            '{{DESIL}}' => $desil,
            '{{PEJABAT_JABATAN}}' => $pejabatJabatan,
            '{{PEJABAT_NAMA}}' => $pejabatNama,
            '{{PEJABAT_NIP}}' => $pejabatNip,

            // Support tag legacy bila ada
            '{{nomor_surat}}' => $surat->nomor_surat,
            '{{tanggal_surat}}' => $tanggalSuratFormatted,
            '{{nama_rumah_sakit}}' => $namaRs,
            '{{desa}}' => $asalNama,
            '{{kecamatan}}' => $asalKecamatan,
            '{{nomor_surat_desa}}' => $asalNomor,
            '{{tanggal_surat_desa}}' => $asalTanggal,
            '{{nama_pasien}}' => $pasienNama,
            '{{nik_pasien}}' => $pasienNik,
            '{{tempat_lahir}}' => $pasien?->tempat_lahir ?? 'Cirebon',
            '{{tanggal_lahir}}' => $pasien?->tanggal_lahir?->translatedFormat('d F Y') ?? '-',
            '{{jenis_kelamin}}' => $pasienJk,
            '{{alamat_pasien}}' => $pasienAlamat,
            '{{rt_pasien}}' => $pasien?->rt ?? '001',
            '{{rw_pasien}}' => $pasien?->rw ?? '001',
        ];

        return array_map(fn (string $value): string => $this->escapeReplacement((string) $value, $escapeMode), $rawMap);
    }
}
