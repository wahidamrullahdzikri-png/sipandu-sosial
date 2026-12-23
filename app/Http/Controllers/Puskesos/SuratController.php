<?php

namespace App\Http\Controllers\Puskesos;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puskesos\Concerns\ResolvesPuskesosContext;
use App\Models\AktivitasLog;
use App\Models\DesaKelurahan;
use App\Models\Pengajuan;
use App\Models\SuratAdministrasi;
use App\Models\TemplateSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SuratController extends Controller
{
    use ResolvesPuskesosContext;

    /**
     * Daftar jenis surat administrasi desa yang valid.
     *
     * @var array<int, string>
     */
    private const VALID_JENIS_SURAT = [
        'surat_permohonan',
        'sktm',
        'sptjm',
    ];

    /**
     * Tampilkan antarmuka manajemen 3 surat administrasi desa
     */
    public function index(int $id)
    {
        $adminPuskesos = $this->resolveAdminPuskesos();
        $desaId = $adminPuskesos->desa_kelurahan_id;

        $pengajuan = Pengajuan::with([
            'dataPasien',
            'dataPemohon',
            'infoSosial',
            'suratAdministrasis',
        ])
            ->where('desa_kelurahan_id', $desaId)
            ->findOrFail($id);

        $desa = $adminPuskesos->desaKelurahan;

        // Ambil daftar surat administrasi yang sudah tersimpan
        $suratList = $pengajuan->suratAdministrasis->keyBy('jenis_surat');

        // Definisi 3 jenis surat wajib
        $jenisSurats = [
            'surat_permohonan' => [
                'nama' => 'Surat Permohonan Rekomendasi JAMKESDA',
                'deskripsi' => 'Surat resmi permohonan dari Pemerintah Desa ke Kepala Dinas Sosial Kab. Cirebon.',
                'nomor_def' => $this->generateNomorDraft($desa, 'surat_permohonan'),
            ],
            'sktm' => [
                'nama' => 'Surat Keterangan Tidak Mampu (SKTM)',
                'deskripsi' => 'Surat keterangan kondisi ekonomi dan desil sosial masyarakat tidak mampu dari desa.',
                'nomor_def' => $this->generateNomorDraft($desa, 'sktm'),
            ],
            'sptjm' => [
                'nama' => 'Surat Pernyataan Tanggung Jawab Mutlak (SPTJM)',
                'deskripsi' => 'Surat integritas dan jaminan kebenaran data warga bermaterai Rp 10.000 disahkan Kuwu/Lurah.',
                'nomor_def' => $this->generateNomorDraft($desa, 'sptjm'),
            ],
        ];

        $semuaSuratLengkap = collect(self::VALID_JENIS_SURAT)->every(function (string $jenis) use ($suratList): bool {
            $surat = $suratList->get($jenis);

            return $surat !== null
                && $surat->status === 'final'
                && ! empty($surat->path_final)
                && Storage::disk('local')->exists($surat->path_final);
        });

        $isTahapSurat = $pengajuan->status === 'proses_surat_desa';

        return view('puskesos.surat.index', compact('pengajuan', 'desa', 'suratList', 'jenisSurats', 'semuaSuratLengkap', 'isTahapSurat'));
    }

    /**
     * Simpan nomor surat dan tanggal untuk draf surat administrasi desa
     */
    public function simpanNomor(Request $request, int $id)
    {
        $user = Auth::user();
        $adminPuskesos = $this->resolveAdminPuskesos();
        $desaId = $adminPuskesos->desa_kelurahan_id;

        $pengajuan = Pengajuan::where('desa_kelurahan_id', $desaId)->findOrFail($id);

        if (! in_array($pengajuan->status, ['menunggu_verifikasi_desa', 'perbaikan_desa', 'proses_surat_desa'], true)) {
            return back()->with('error', 'Nomor surat tidak dapat diubah karena berkas sudah diteruskan ke Dinas Sosial.');
        }

        $request->validate([
            'jenis_surat' => ['required', 'in:surat_permohonan,sktm,sptjm'],
            'nomor_surat' => ['required', 'string', 'max:100'],
            'tanggal_surat' => ['required', 'date'],
        ]);

        $existingSurat = SuratAdministrasi::where('pengajuan_id', $pengajuan->id)
            ->where('jenis_surat', $request->jenis_surat)
            ->first();

        $nextStatus = ($existingSurat && $existingSurat->status === 'final' && ! empty($existingSurat->path_final))
            ? 'final'
            : 'draft';

        $surat = SuratAdministrasi::updateOrCreate(
            [
                'pengajuan_id' => $pengajuan->id,
                'jenis_surat' => $request->jenis_surat,
            ],
            [
                'nomor_surat' => $request->nomor_surat,
                'tanggal_surat' => $request->tanggal_surat,
                'status' => $nextStatus,
                'dibuat_oleh' => $user->id,
            ]
        );

        AktivitasLog::catat(
            aksi: 'simpan_nomor_surat_desa',
            keterangan: "Puskesos menetapkan nomor register {$surat->nomor_surat} untuk surat {$surat->jenis_surat} (Berkas: {$pengajuan->nomor_pengajuan}).",
            model: $surat
        );

        return back()->with('success', "Nomor dan tanggal {$surat->jenis_surat} berhasil disimpan.");
    }

    /**
     * Preview / cetak surat desa menggunakan template dinamis dengan escaping HTML
     */
    public function preview(int $id, string $jenis)
    {
        $this->validateJenisSurat($jenis);

        $adminPuskesos = $this->resolveAdminPuskesos();
        $desaId = $adminPuskesos->desa_kelurahan_id;

        $pengajuan = Pengajuan::with(['dataPasien', 'dataPemohon', 'infoSosial', 'suratAdministrasis'])
            ->where('desa_kelurahan_id', $desaId)
            ->findOrFail($id);

        $desa = $adminPuskesos->desaKelurahan;
        $surat = $pengajuan->suratAdministrasis->where('jenis_surat', $jenis)->first();

        // Ambil template desa spesifik jika ada, atau template default
        $template = TemplateSurat::where('jenis_surat', $jenis)
            ->where(function ($q) use ($desaId) {
                $q->where('desa_kelurahan_id', $desaId)->orWhereNull('desa_kelurahan_id');
            })
            ->orderByRaw('desa_kelurahan_id IS NULL ASC')
            ->first();

        $nomorSurat = $surat?->nomor_surat ?? $this->generateNomorDraft($desa, $jenis);
        $tanggalSurat = $surat?->tanggal_surat ? $surat->tanggal_surat->translatedFormat('d F Y') : now()->translatedFormat('d F Y');

        $replacements = [
            '{{nomor_surat}}' => e((string) $nomorSurat),
            '{{tanggal_surat}}' => e((string) $tanggalSurat),
            '{{desa}}' => e((string) ($desa->nama_desa ?? '-')),
            '{{kecamatan}}' => e((string) ($desa->kecamatan ?? '-')),
            '{{alamat_kantor}}' => e((string) ($desa->alamat_kantor ?? "Jl. Raya {$desa->nama_desa} No. 1")),
            '{{telepon_kantor}}' => e((string) ($desa->telepon_kantor ?? '(0231) 123456')),
            '{{nama_kuwu}}' => e((string) ($desa->nama_kuwu_lurah ?? 'Kuwu / Kepala Desa')),
            '{{jabatan_pejabat}}' => e((string) ($desa->jabatan_pejabat ?? 'Kuwu')),
            '{{nip_pejabat}}' => $desa->nip_pejabat ? e('NIP. '.$desa->nip_pejabat) : '',
            '{{nama_pasien}}' => e((string) ($pengajuan->dataPasien->nama_pasien ?? '-')),
            '{{nik_pasien}}' => e((string) ($pengajuan->dataPasien->nik_pasien ?? '-')),
            '{{tempat_lahir}}' => e((string) ($pengajuan->dataPasien->tempat_lahir ?? '-')),
            '{{tanggal_lahir}}' => e((string) ($pengajuan->dataPasien->tanggal_lahir?->translatedFormat('d F Y') ?? '-')),
            '{{jenis_kelamin}}' => e((string) ($pengajuan->dataPasien->jenis_kelamin_label ?? '-')),
            '{{alamat_pasien}}' => e((string) ($pengajuan->dataPasien->alamat_pasien ?? '-')),
            '{{rt_pasien}}' => e((string) ($pengajuan->dataPasien->rt ?? '-')),
            '{{rw_pasien}}' => e((string) ($pengajuan->dataPasien->rw ?? '-')),
            '{{nama_rumah_sakit}}' => e((string) ($pengajuan->dataPasien->nama_rumah_sakit ?? '-')),
            '{{tanggal_rawat_inap}}' => e((string) ($pengajuan->dataPasien->tanggal_rawat_inap?->translatedFormat('d/m/Y') ?? '-')),
            '{{status_dtsen}}' => e((string) ($pengajuan->infoSosial?->desil_label ?? 'Desil Terdaftar')),
        ];

        $kontenTemplate = $template?->konten_template ?? '<p>Template belum dikonfigurasi.</p>';
        $renderedHtml = str_replace(array_keys($replacements), array_values($replacements), $kontenTemplate);

        return view('puskesos.surat.preview', compact('pengajuan', 'desa', 'surat', 'jenis', 'renderedHtml', 'nomorSurat', 'tanggalSurat'));
    }

    /**
     * Upload berkas scan surat yang telah ditandatangani dan dicap basah Kuwu/Lurah
     */
    public function upload(Request $request, int $id, string $jenis)
    {
        $this->validateJenisSurat($jenis);

        $user = Auth::user();
        $adminPuskesos = $this->resolveAdminPuskesos();
        $desaId = $adminPuskesos->desa_kelurahan_id;
        $desa = $adminPuskesos->desaKelurahan;

        $pengajuan = Pengajuan::where('desa_kelurahan_id', $desaId)->findOrFail($id);

        if (! in_array($pengajuan->status, ['menunggu_verifikasi_desa', 'perbaikan_desa', 'proses_surat_desa'], true)) {
            return back()->with('error', 'Unggah scan surat tidak dapat dilakukan karena berkas sudah diteruskan ke Dinas Sosial.');
        }

        $request->validate([
            'file_surat' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'nomor_surat' => ['nullable', 'string', 'max:100'],
            'tanggal_surat' => ['nullable', 'date'],
        ]);

        $existingSurat = SuratAdministrasi::where('pengajuan_id', $pengajuan->id)
            ->where('jenis_surat', $jenis)
            ->first();

        $file = $request->file('file_surat');
        $extension = $file->getClientOriginalExtension();
        $savedName = "surat_{$jenis}_{$pengajuan->id}_".time().'.'.$extension;
        $path = $file->storeAs("surat_desa/{$pengajuan->id}", $savedName, 'local');

        $nomorSurat = $request->nomor_surat
            ?: ($existingSurat?->nomor_surat ?? $this->generateNomorDraft($desa, $jenis));

        $tanggalSurat = $request->tanggal_surat
            ?: ($existingSurat?->tanggal_surat ?? now());

        $surat = SuratAdministrasi::updateOrCreate(
            [
                'pengajuan_id' => $pengajuan->id,
                'jenis_surat' => $jenis,
            ],
            [
                'nomor_surat' => $nomorSurat,
                'tanggal_surat' => $tanggalSurat,
                'path_final' => $path,
                'status' => 'final',
                'dibuat_oleh' => $user->id,
            ]
        );

        AktivitasLog::catat(
            aksi: 'upload_surat_desa',
            keterangan: "Puskesos mengunggah scan dokumen final {$jenis} (Berkas: {$pengajuan->nomor_pengajuan}).",
            model: $surat
        );

        return back()->with('success', "Dokumen {$jenis} berhasil diunggah dan disimpan sebagai arsip resmi desa.");
    }

    /**
     * Tampilkan scan surat final secara aman (inline) untuk desa tugas.
     */
    public function viewScan(int $id, string $jenis): StreamedResponse
    {
        [$surat, $safeFileName] = $this->resolveAuthorizedFinalScan($id, $jenis);

        return Storage::disk('local')->response(
            $surat->path_final,
            $safeFileName,
            [
                'Content-Disposition' => 'inline; filename="'.$safeFileName.'"',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    /**
     * Unduh scan surat final secara aman untuk desa tugas.
     */
    public function downloadScan(int $id, string $jenis): StreamedResponse
    {
        [$surat, $safeFileName] = $this->resolveAuthorizedFinalScan($id, $jenis);

        return Storage::disk('local')->download(
            $surat->path_final,
            $safeFileName,
            [
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    /**
     * Validasi parameter jenis surat terhadap whitelist.
     */
    private function validateJenisSurat(string $jenis): void
    {
        if (! in_array($jenis, self::VALID_JENIS_SURAT, true)) {
            abort(Response::HTTP_NOT_FOUND, 'Jenis surat administrasi tidak valid.');
        }
    }

    /**
     * Otorisasi wilayah desa dan validasi containment file scan surat final.
     *
     * @return array{0: SuratAdministrasi, 1: string}
     */
    private function resolveAuthorizedFinalScan(int $id, string $jenis): array
    {
        $this->validateJenisSurat($jenis);

        $adminPuskesos = $this->resolveAdminPuskesos();
        $pengajuan = Pengajuan::where('desa_kelurahan_id', $adminPuskesos->desa_kelurahan_id)
            ->findOrFail($id);

        $surat = SuratAdministrasi::where('pengajuan_id', $pengajuan->id)
            ->where('jenis_surat', $jenis)
            ->firstOrFail();

        $relativePath = (string) $surat->path_final;

        if (
            $relativePath === ''
            || str_contains($relativePath, "\0")
            || str_starts_with($relativePath, '/')
            || str_starts_with($relativePath, '\\')
            || preg_match('/^[A-Za-z]:/', $relativePath) === 1
            || str_contains($relativePath, '..')
        ) {
            abort(Response::HTTP_NOT_FOUND, 'File scan surat final tidak ditemukan.');
        }

        $disk = Storage::disk('local');

        if (! $disk->exists($relativePath)) {
            abort(Response::HTTP_NOT_FOUND, 'File scan surat final tidak ditemukan di server.');
        }

        $rootRealPath = realpath($disk->path(''));
        $fileRealPath = realpath($disk->path($relativePath));

        if (
            $rootRealPath === false
            || $fileRealPath === false
            || ! str_starts_with($fileRealPath, $rootRealPath.DIRECTORY_SEPARATOR)
            || ! is_file($fileRealPath)
        ) {
            abort(Response::HTTP_NOT_FOUND, 'File scan surat final tidak ditemukan.');
        }

        $safeFileName = basename(str_replace('\\', '/', $relativePath));

        return [$surat, $safeFileName];
    }

    /**
     * Helper membuat format nomor surat draft yang konsisten dan deterministik
     */
    private function generateNomorDraft(DesaKelurahan $desa, string $jenis): string
    {
        $bulanRomawi = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ][(int) date('n')];
        $tahun = date('Y');
        $kodeDesa = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $desa->nama_desa) ?? 'DSA', 0, 3));

        $tipeMap = [
            'surat_permohonan' => ['label' => 'PERMOHONAN', 'offset' => 1],
            'sktm' => ['label' => 'SKTM', 'offset' => 2],
            'sptjm' => ['label' => 'SPTJM', 'offset' => 3],
        ];
        $meta = $tipeMap[$jenis] ?? ['label' => strtoupper($jenis), 'offset' => 1];
        $urutan = str_pad((string) (($desa->nomor_surat_terakhir ?? 0) + $meta['offset']), 3, '0', STR_PAD_LEFT);

        return "440/{$urutan}/{$meta['label']}-{$kodeDesa}/{$bulanRomawi}/{$tahun}";
    }
}
