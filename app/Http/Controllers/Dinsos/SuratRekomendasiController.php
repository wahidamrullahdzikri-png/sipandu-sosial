<?php

namespace App\Http\Controllers\Dinsos;

use App\Http\Controllers\Controller;
use App\Models\AktivitasLog;
use App\Models\Pengajuan;
use App\Models\StatusHistory;
use App\Models\SuratRekomendasi;
use App\Models\TemplateSurat;
use App\Services\QrCodeService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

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

        $request->validate([
            'nomor_surat' => ['required', 'string', 'max:100'],
            'tanggal_surat' => ['required', 'date'],
            'pejabat_nama' => ['required', 'string', 'max:150'],
            'pejabat_nip' => ['nullable', 'string', 'max:50'],
            'pejabat_pangkat' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string'],
            'dokumen_final' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        DB::beginTransaction();

        try {
            $dataSurat = [
                'nomor_surat' => $request->nomor_surat,
                'tanggal_surat' => $request->tanggal_surat,
                'status' => 'terbit',
                'dibuat_oleh' => $user->id,
                'catatan' => $request->catatan,
            ];

            if ($request->hasFile('dokumen_final')) {
                $dataSurat['path_dokumen'] = $request->file('dokumen_final')->store('surat_rekomendasi', 'local');
            }

            $surat = SuratRekomendasi::updateOrCreate(
                ['pengajuan_id' => $pengajuan->id],
                $dataSurat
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
     * Otorisasi Hak Akses Sah ke Surat Rekomendasi (Keamanan Pemilik & Kewilayahan)
     */
    protected function authorizeSuratAccess(SuratRekomendasi $surat): void
    {
        $user = Auth::user();
        if (! $user) {
            abort(403, 'Silakan login terlebih dahulu.');
        }

        // Dinsos dan Superadmin memiliki akses administratif menyeluruh
        if (in_array($user->role, ['dinsos', 'superadmin'])) {
            return;
        }

        $pengajuan = $surat->pengajuan;

        // Pemohon (Masyarakat) hanya berhak mengakses permohonan miliknya sendiri
        if ($user->role === 'masyarakat') {
            if ($pengajuan->user_id !== $user->id) {
                abort(403, 'Anda tidak memiliki hak akses untuk melihat surat rekomendasi permohonan ini.');
            }
            return;
        }

        // Puskesos hanya berhak mengakses permohonan di wilayah desanya
        if ($user->role === 'puskesos') {
            $desaId = $user->adminPuskesos?->desa_kelurahan_id;
            if (! $desaId || $pengajuan->desa_kelurahan_id !== $desaId) {
                abort(403, 'Surat rekomendasi ini di luar wilayah kewenangan desa Anda.');
            }
            return;
        }

        abort(403, 'Anda tidak memiliki otorisasi untuk melihat surat rekomendasi ini.');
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

        $this->authorizeSuratAccess($surat);

        $pengajuan = $surat->pengajuan;
        $template = TemplateSurat::where('jenis_surat', 'surat_rekomendasi')->first();

        $qrCodeUrl = route('rekomendasi.verifikasi-publik', urlencode($surat->nomor_surat));
        $qrCodeSvg = QrCodeService::svg($qrCodeUrl, 82, '#000000');

        $replacements = $this->getTemplateReplacements($surat, $qrCodeSvg);

        $kontenTemplate = $template?->konten_template ?? '<p>Format rekomendasi belum disiapkan.</p>';
        $renderedHtml = str_replace(array_keys($replacements), array_values($replacements), $kontenTemplate);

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

        $this->authorizeSuratAccess($surat);

        $templatePath = base_path('templates/jamkesda.docx');
        if (! file_exists($templatePath)) {
            return back()->with('error', 'File template templates/jamkesda.docx tidak ditemukan di server.');
        }

        $replacements = $this->getTemplateReplacements($surat);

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
     * Unduh file scan / berkas fisik final Surat Rekomendasi jika diunggah
     */
    public function downloadBerkasFinal($id)
    {
        $surat = SuratRekomendasi::with('pengajuan')->findOrFail($id);
        $this->authorizeSuratAccess($surat);

        if (! $surat->path_dokumen || ! Storage::disk('local')->exists($surat->path_dokumen)) {
            return back()->with('error', 'Dokumen scan fisik final belum diunggah atau tidak ditemukan.');
        }

        $ext = pathinfo($surat->path_dokumen, PATHINFO_EXTENSION) ?: 'pdf';
        $safeNumber = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $surat->nomor_surat);
        $filename = "Surat_Rekomendasi_JAMKESDA_Final_{$safeNumber}.{$ext}";

        return Storage::disk('local')->download($surat->path_dokumen, $filename);
    }

    /**
     * Tampilkan file scan / berkas fisik final secara inline di browser
     */
    public function viewBerkasFinal($id)
    {
        $surat = SuratRekomendasi::with('pengajuan')->findOrFail($id);
        $this->authorizeSuratAccess($surat);

        if (! $surat->path_dokumen || ! Storage::disk('local')->exists($surat->path_dokumen)) {
            abort(404, 'Dokumen scan fisik final belum diunggah.');
        }

        $mime = Storage::disk('local')->mimeType($surat->path_dokumen) ?? 'application/pdf';

        return response(Storage::disk('local')->get($surat->path_dokumen), 200, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="Surat_Rekomendasi_Final.pdf"',
        ]);
    }

    /**
     * Verifikasi Publik Surat Rekomendasi (Untuk Rumah Sakit / Publik Scan QR Code)
     */
    public function verifikasiPublik($nomor)
    {
        $nomorDecoded = urldecode($nomor);
        $surat = SuratRekomendasi::with([
            'pengajuan.dataPasien',
            'pengajuan.dataPemohon',
            'pengajuan.desaKelurahan',
            'pengajuan.infoSosial',
        ])
            ->where('nomor_surat', $nomorDecoded)
            ->first();

        return view('dinsos.surat.verifikasi-publik', compact('surat', 'nomorDecoded'));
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
     * Pemetaan placeholder dokumen resmi LINJAMSOS templates/jamkesda.docx & template web
     */
    private function getTemplateReplacements(SuratRekomendasi $surat, ?string $qrCodeSvg = null): array
    {
        $pengajuan = $surat->pengajuan;
        $desa = $pengajuan->desaKelurahan;
        $pasien = $pengajuan->dataPasien;
        $pemohon = $pengajuan->dataPemohon;
        $infoSosial = $pengajuan->infoSosial;
        $suratDesa = $pengajuan->suratAdministrasis->where('jenis_surat', 'surat_permohonan')->first();

        // Desil parsing
        $desil = '6-10';
        $statusDesilText = 'DTSEN Desil 6-10';
        if ($infoSosial && $infoSosial->status_dtsen) {
            $cleaned = str_replace('desil_', '', $infoSosial->status_dtsen);
            if (is_numeric($cleaned)) {
                $num = (int) $cleaned;
                if ($num >= 6) {
                    $desil = '6-10';
                    $statusDesilText = 'DTSEN Desil 6-10';
                } elseif ($num >= 1) {
                    $desil = (string) $num;
                    $statusDesilText = "DTSEN Desil {$num}";
                }
            } elseif ($infoSosial->status_dtsen === 'belum_tahu') {
                $statusDesilText = 'DTSEN Desil 6-10';
            }
        }

        $tanggalSuratFormatted = $surat->tanggal_surat
            ? Carbon::parse($surat->tanggal_surat)->translatedFormat('d F Y')
            : Carbon::now()->translatedFormat('d F Y');

        $namaRs = $pasien?->nama_rumah_sakit ?? 'RSUD Arjawinangun Kabupaten Cirebon';
        $tujuan = 'Kepala Dinas Kesehatan';

        $asalJenis = 'Desa';
        $asalNama = $desa?->nama_desa ?? ($pasien?->kelurahan_pasien ?? 'Guwa Kidul');
        $asalKecamatan = $desa?->kecamatan ?? ($pasien?->kecamatan_pasien ?? 'Kaliwedi');
        $asalKabupaten = $desa?->kabupaten ?? 'Cirebon';

        $bulanRomawi = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'][date('n')];
        $slugDesa = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $asalNama), 0, 3) ?: 'DS');

        $asalNomor = $suratDesa?->nomor_surat
            ?? $pengajuan->nomor_surat_desa
            ?? ('005/'.str_pad((string) $pengajuan->id, 3, '0', STR_PAD_LEFT).'-Desa/'.$bulanRomawi.'/'.date('Y'));

        $asalTanggal = $suratDesa?->tanggal_surat
            ? $suratDesa->tanggal_surat->translatedFormat('d F Y')
            : ($pengajuan->tanggal_pengajuan ? $pengajuan->tanggal_pengajuan->translatedFormat('d F Y') : Carbon::now()->translatedFormat('d F Y'));

        $pasienNama = strtoupper($pasien?->nama_pasien ?? $pemohon?->nama_pemohon ?? '-');
        $pasienNik = $pasien?->nik_pasien ?? $pemohon?->nik_pemohon ?? '-';

        $tglLahir = $pasien?->tanggal_lahir ? $pasien->tanggal_lahir->format('d-m-Y') : '22-01-1980';
        $tempatLahir = $pasien?->tempat_lahir ?? 'Cirebon';
        $pasienTtl = "{$tempatLahir}, {$tglLahir}";

        $jkRaw = strtolower($pasien?->jenis_kelamin ?? '');
        $pasienJk = ($jkRaw === 'l' || str_contains($jkRaw, 'laki') || str_contains($jkRaw, 'lelaki')) ? 'Lelaki' : 'Perempuan';

        $pasienPekerjaan = $pasien?->pekerjaan ?? 'Wiraswasta';

        // Format alamat rapih tanpa dobel
        $alamatFormatted = $this->formatAlamatDinsos(
            $pasien?->alamat_pasien,
            $pasien?->rt,
            $pasien?->rw,
            $asalNama,
            $asalKecamatan
        );
        $pasienAlamat = $alamatFormatted['html'];
        $pasienAlamatPlain = $alamatFormatted['plain'];

        $kkNama = strtoupper($pemohon?->nama_pemohon ?? $pasienNama);
        $kkNik = $pemohon?->nik_pemohon ?? $pasienNik;
        $kkPekerjaan = $pemohon?->pekerjaan ?? $pasienPekerjaan;

        $pejabatJabatan = 'KEPALA DINAS SOSIAL';
        $pejabatNama = 'Drs. HAFIDZ ISWAHYUDI, M.Si.';
        $pejabatPangkat = 'Pembina Utama Muda';
        $pejabatNip = '19711017 199101 1 003';

        if (! $qrCodeSvg) {
            $qrUrl = route('rekomendasi.verifikasi-publik', urlencode($surat->nomor_surat));
            $qrCodeSvg = QrCodeService::svg($qrUrl, 82, '#000000');
        }

        return [
            // Exact placeholders dari template surat rekomendasi LINJAMSOS
            '{{TANGGAL_SURAT}}' => $tanggalSuratFormatted,
            '{{NOMOR}}' => $surat->nomor_surat,
            '{{LAMPIRAN}}' => '1 (satu) berkas',
            '{{TUJUAN}}' => $tujuan,
            '{{HAL}}' => 'Permohonan Pembiayaan Rumah Sakit',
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
            '{{PASIEN_ALAMAT_PLAIN}}' => $pasienAlamatPlain,
            '{{KK_NAMA}}' => $kkNama,
            '{{KK_NIK}}' => $kkNik,
            '{{KK_PEKERJAAN}}' => $kkPekerjaan,
            '{{RUMAH_SAKIT}}' => $namaRs,
            '{{STATUS_DESIL}}' => $statusDesilText,
            '{{DESIL}}' => $desil,
            '{{PEJABAT_JABATAN}}' => $pejabatJabatan,
            '{{PEJABAT_NAMA}}' => $pejabatNama,
            '{{PEJABAT_PANGKAT}}' => $pejabatPangkat,
            '{{PEJABAT_NIP}}' => $pejabatNip,
            '{{QR_CODE_SVG}}' => $qrCodeSvg,

            // Support tag lowercase legacy
            '{{nomor_surat}}' => $surat->nomor_surat,
            '{{tanggal_surat}}' => $tanggalSuratFormatted,
            '{{nama_rumah_sakit}}' => $namaRs,
            '{{desa}}' => $asalNama,
            '{{kecamatan}}' => $asalKecamatan,
            '{{nomor_surat_desa}}' => $asalNomor,
            '{{tanggal_surat_desa}}' => $asalTanggal,
            '{{nama_pasien}}' => $pasienNama,
            '{{nik_pasien}}' => $pasienNik,
            '{{tempat_lahir}}' => $tempatLahir,
            '{{tanggal_lahir}}' => $tglLahir,
            '{{jenis_kelamin}}' => $pasienJk,
            '{{alamat_pasien}}' => $pasienAlamat,
            '{{rt_pasien}}' => $pasien?->rt ?? '001',
            '{{rw_pasien}}' => $pasien?->rw ?? '001',
        ];
    }

    /**
     * Membangun alamat yang rapi tanpa duplikasi RT/RW/Desa/Kecamatan/Kabupaten
     */
    private function formatAlamatDinsos(?string $rawAlamat, ?string $rt, ?string $rw, ?string $namaDesa, ?string $kecamatan): array
    {
        $raw = trim($rawAlamat ?? '');
        $rtFormatted = str_pad(trim($rt ?? '1'), 3, '0', STR_PAD_LEFT);
        $rwFormatted = str_pad(trim($rw ?? '1'), 3, '0', STR_PAD_LEFT);
        $desa = trim($namaDesa ?? 'Guwa Kidul');
        $kec = trim($kecamatan ?? 'Kaliwedi');

        // Jika alamat yang diinput sudah lengkap memuat kata 'Kecamatan'
        if (preg_match('/\bkecamatan\b/i', $raw)) {
            $parts = preg_split('/\s*,?\s*\bkecamatan\b\s*:?\s*/i', $raw);
            $line1 = rtrim(trim($parts[0]), ',');
            $line2 = "Kecamatan {$kec} Kabupaten Cirebon.";

            return [
                'html' => "{$line1}<br>{$line2}",
                'plain' => "{$line1} {$line2}",
            ];
        }

        // Bersihkan penyebutan RT/RW/Desa dari raw alamat agar tidak ganda
        $cleanJalan = preg_replace('/\b(rt|rw)\s*[\/:\.]?\s*\d+\b/i', '', $raw);
        $cleanJalan = preg_replace('/\b(desa|kelurahan)\s+[a-z0-9\s]+/i', '', $cleanJalan);
        $cleanJalan = preg_replace('/[\/,\.\s]+$/', '', trim($cleanJalan));

        if (empty($cleanJalan)) {
            $cleanJalan = 'Dusun / Blok Desa';
        }

        $line1 = "{$cleanJalan} RT {$rtFormatted} RW {$rwFormatted} Desa {$desa}";
        $line2 = "Kecamatan {$kec} Kabupaten Cirebon.";

        return [
            'html' => "{$line1}<br>{$line2}",
            'plain' => "{$line1} {$line2}",
        ];
    }
}
