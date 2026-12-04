<?php

namespace App\Http\Controllers\Puskesos;

use App\Http\Controllers\Controller;
use App\Models\AktivitasLog;
use App\Models\DesaKelurahan;
use App\Models\Pengajuan;
use App\Models\SuratAdministrasi;
use App\Models\TemplateSurat;
use App\Services\QrCodeService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SuratController extends Controller
{
    /**
     * Tampilkan antarmuka manajemen 3 surat administrasi desa.
     * Otomatis menerbitkan draft lengkap dengan TTD digital Kuwu (QR Code) jika belum ada.
     */
    public function index($id)
    {
        $user = Auth::user();
        $adminPuskesos = $user->adminPuskesos;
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

        // Definisi 3 jenis surat wajib desa
        $jenisSurats = [
            'surat_permohonan' => [
                'nama' => 'Surat Permohonan Rekomendasi JAMKESDA',
                'deskripsi' => 'Surat resmi permohonan dari Pemerintah Desa ke Kepala Dinas Sosial Kab. Cirebon.',
                'nomor_def' => $this->generateNomorDraft($desa, 'PERMOHONAN'),
            ],
            'sktm' => [
                'nama' => 'Surat Keterangan Tidak Mampu (SKTM)',
                'deskripsi' => 'Surat keterangan kondisi ekonomi dan desil sosial masyarakat tidak mampu dari desa.',
                'nomor_def' => $this->generateNomorDraft($desa, 'SKTM'),
            ],
            'sptjm' => [
                'nama' => 'Surat Pernyataan Tanggung Jawab Mutlak (SPTJM)',
                'deskripsi' => 'Surat integritas dan jaminan kebenaran data warga disahkan Kuwu/Lurah.',
                'nomor_def' => $this->generateNomorDraft($desa, 'SPTJM'),
            ],
        ];

        // Ambil daftar surat yang sudah ada di database
        $suratList = $pengajuan->suratAdministrasis->keyBy('jenis_surat');

        // Otomatis terbitkan surat dengan TTD digital Kuwu jika belum ada
        foreach ($jenisSurats as $jenisKey => $info) {
            $surat = $suratList->get($jenisKey);

            if (! $surat) {
                $nomorDraft = $info['nomor_def'];
                $qrToken = 'DS-' . strtoupper(Str::random(6)) . '-' . date('ymd') . '-' . rand(1000, 9999);
                $renderedHtml = $this->renderSuratHtml($pengajuan, $desa, $jenisKey, $nomorDraft, now(), $qrToken);

                $surat = SuratAdministrasi::create([
                    'pengajuan_id' => $pengajuan->id,
                    'jenis_surat' => $jenisKey,
                    'nomor_surat' => $nomorDraft,
                    'tanggal_surat' => now(),
                    'konten_surat' => $renderedHtml,
                    'status' => 'final',
                    'qr_token' => $qrToken,
                    'ditandatangani_pada' => now(),
                    'penandatangan_nama' => $desa->nama_kuwu_lurah ?? 'Kuwu / Kepala Desa',
                    'penandatangan_jabatan' => $desa->jabatan_pejabat ?? 'Kuwu',
                    'dibuat_oleh' => $user->id,
                ]);

                $suratList->put($jenisKey, $surat);
            } elseif (! $surat->qr_token || empty($surat->konten_surat)) {
                $surat->qr_token = $surat->qr_token ?: ('DS-' . strtoupper(Str::random(6)) . '-' . date('ymd') . '-' . rand(1000, 9999));
                $surat->ditandatangani_pada = $surat->ditandatangani_pada ?: now();
                $surat->penandatangan_nama = $surat->penandatangan_nama ?: ($desa->nama_kuwu_lurah ?? 'Kuwu / Kepala Desa');
                $surat->penandatangan_jabatan = $surat->penandatangan_jabatan ?: ($desa->jabatan_pejabat ?? 'Kuwu');
                $surat->status = 'final';

                if (empty($surat->konten_surat)) {
                    $surat->konten_surat = $this->renderSuratHtml(
                        $pengajuan,
                        $desa,
                        $jenisKey,
                        $surat->nomor_surat ?: $info['nomor_def'],
                        $surat->tanggal_surat ?: now(),
                        $surat->qr_token
                    );
                }
                $surat->save();
            }
        }

        $semuaSuratLengkap = count($suratList) >= 3;

        return view('puskesos.surat.index', compact('pengajuan', 'desa', 'suratList', 'jenisSurats', 'semuaSuratLengkap'));
    }

    /**
     * Simpan perubahan nomor surat atau tanggal agenda desa
     */
    public function simpanNomor(Request $request, $id)
    {
        $user = Auth::user();
        $adminPuskesos = $user->adminPuskesos;
        $desaId = $adminPuskesos->desa_kelurahan_id;

        $pengajuan = Pengajuan::where('desa_kelurahan_id', $desaId)->findOrFail($id);
        $desa = $adminPuskesos->desaKelurahan;

        $request->validate([
            'jenis_surat' => ['required', 'in:surat_permohonan,sktm,sptjm'],
            'nomor_surat' => ['required', 'string', 'max:100'],
            'tanggal_surat' => ['required', 'date'],
        ]);

        $surat = SuratAdministrasi::where('pengajuan_id', $pengajuan->id)
            ->where('jenis_surat', $request->jenis_surat)
            ->first();

        $qrToken = $surat?->qr_token ?: ('DS-' . strtoupper(Str::random(6)) . '-' . date('ymd') . '-' . rand(1000, 9999));

        // Re-render isi surat dengan nomor & tanggal baru jika belum dimodifikasi secara manual
        $renderedHtml = $this->renderSuratHtml(
            $pengajuan,
            $desa,
            $request->jenis_surat,
            $request->nomor_surat,
            $request->tanggal_surat,
            $qrToken
        );

        $surat = SuratAdministrasi::updateOrCreate(
            [
                'pengajuan_id' => $pengajuan->id,
                'jenis_surat' => $request->jenis_surat,
            ],
            [
                'nomor_surat' => $request->nomor_surat,
                'tanggal_surat' => $request->tanggal_surat,
                'konten_surat' => $renderedHtml,
                'status' => 'final',
                'qr_token' => $qrToken,
                'ditandatangani_pada' => $surat?->ditandatangani_pada ?: now(),
                'penandatangan_nama' => $desa->nama_kuwu_lurah ?? 'Kuwu / Kepala Desa',
                'penandatangan_jabatan' => $desa->jabatan_pejabat ?? 'Kuwu',
                'dibuat_oleh' => $user->id,
            ]
        );

        AktivitasLog::catat(
            aksi: 'simpan_nomor_surat_desa',
            keterangan: "Puskesos memperbarui register {$surat->nomor_surat} untuk surat {$surat->jenis_surat} (Berkas: {$pengajuan->nomor_pengajuan}).",
            model: $surat
        );

        return back()->with('success', "Nomor dan tanggal {$surat->jenis_surat} berhasil diperbarui.");
    }

    /**
     * Preview / cetak surat desa menggunakan TTD digital Kuwu (QR Code) & mendukung live-editing
     */
    public function preview(Request $request, $id, $jenis)
    {
        $user = Auth::user();

        // Cari pengajuan
        if ($user->role === 'puskesos') {
            $desaId = $user->adminPuskesos?->desa_kelurahan_id;
            $pengajuan = Pengajuan::with(['dataPasien', 'dataPemohon', 'infoSosial', 'suratAdministrasis', 'desaKelurahan'])
                ->where('desa_kelurahan_id', $desaId)
                ->findOrFail($id);
            $desa = $pengajuan->desaKelurahan;
        } else {
            // Dinsos & SuperAdmin
            $pengajuan = Pengajuan::with(['dataPasien', 'dataPemohon', 'infoSosial', 'suratAdministrasis', 'desaKelurahan'])
                ->findOrFail($id);
            $desa = $pengajuan->desaKelurahan;
        }

        $surat = $pengajuan->suratAdministrasis->where('jenis_surat', $jenis)->first();

        // Pastikan token QR & konten surat tersedia
        $qrToken = $surat?->qr_token ?: ('DS-' . strtoupper(Str::random(6)) . '-' . date('ymd') . '-' . rand(1000, 9999));
        $nomorSurat = $surat?->nomor_surat ?? $this->generateNomorDraft($desa, strtoupper($jenis));
        $tanggalSurat = $surat?->tanggal_surat ? $surat->tanggal_surat->translatedFormat('d F Y') : date('d F Y');

        if ($surat && ! empty($surat->konten_surat)) {
            $renderedHtml = $surat->konten_surat;
        } else {
            $renderedHtml = $this->renderSuratHtml($pengajuan, $desa, $jenis, $nomorSurat, $tanggalSurat, $qrToken);
        }

        $canEdit = ($user->role === 'puskesos');
        $isEditMode = $request->query('edit') === '1' && $canEdit;

        return view('puskesos.surat.preview', compact(
            'pengajuan',
            'desa',
            'surat',
            'jenis',
            'renderedHtml',
            'nomorSurat',
            'tanggalSurat',
            'canEdit',
            'isEditMode',
            'qrToken'
        ));
    }

    /**
     * Simpan editan redaksi surat yang dilakukan oleh Puskesos
     */
    public function simpanKonten(Request $request, $id, $jenis)
    {
        $user = Auth::user();
        $adminPuskesos = $user->adminPuskesos;
        $desaId = $adminPuskesos->desa_kelurahan_id;

        $pengajuan = Pengajuan::where('desa_kelurahan_id', $desaId)->findOrFail($id);

        $request->validate([
            'konten_html' => ['required', 'string'],
        ]);

        $surat = SuratAdministrasi::where('pengajuan_id', $pengajuan->id)
            ->where('jenis_surat', $jenis)
            ->firstOrFail();

        $surat->update([
            'konten_surat' => $request->konten_html,
        ]);

        AktivitasLog::catat(
            aksi: 'edit_redaksi_surat_desa',
            keterangan: "Puskesos menyesuaikan redaksi surat {$jenis} (Berkas: {$pengajuan->nomor_pengajuan}).",
            model: $surat
        );

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Perubahan redaksi surat berhasil disimpan.',
            ]);
        }

        return back()->with('success', 'Perubahan redaksi surat berhasil disimpan.');
    }

    /**
     * Reset redaksi surat kembali ke format default sistem
     */
    public function resetKonten($id, $jenis)
    {
        $user = Auth::user();
        $adminPuskesos = $user->adminPuskesos;
        $desaId = $adminPuskesos->desa_kelurahan_id;

        $pengajuan = Pengajuan::with(['dataPasien', 'dataPemohon', 'infoSosial'])
            ->where('desa_kelurahan_id', $desaId)
            ->findOrFail($id);

        $desa = $adminPuskesos->desaKelurahan;

        $surat = SuratAdministrasi::where('pengajuan_id', $pengajuan->id)
            ->where('jenis_surat', $jenis)
            ->firstOrFail();

        $qrToken = $surat->qr_token ?: ('DS-' . strtoupper(Str::random(6)) . '-' . date('ymd') . '-' . rand(1000, 9999));
        $nomorSurat = $surat->nomor_surat ?: $this->generateNomorDraft($desa, strtoupper($jenis));
        $tanggalSurat = $surat->tanggal_surat ? $surat->tanggal_surat->translatedFormat('d F Y') : date('d F Y');

        $freshHtml = $this->renderSuratHtml($pengajuan, $desa, $jenis, $nomorSurat, $tanggalSurat, $qrToken);

        $surat->update([
            'konten_surat' => $freshHtml,
        ]);

        AktivitasLog::catat(
            aksi: 'reset_redaksi_surat_desa',
            keterangan: "Puskesos mengembalikan template redaksi {$jenis} ke format baku default.",
            model: $surat
        );

        return back()->with('success', 'Redaksi surat berhasil dikembalikan ke format awal.');
    }

    /**
     * Upload berkas fisik scan surat (opsional, jika desa memiliki berkas basah tambahan)
     */
    public function upload(Request $request, $id, $jenis)
    {
        $user = Auth::user();
        $adminPuskesos = $user->adminPuskesos;
        $desaId = $adminPuskesos->desa_kelurahan_id;

        $pengajuan = Pengajuan::where('desa_kelurahan_id', $desaId)->findOrFail($id);

        $request->validate([
            'file_surat' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $file = $request->file('file_surat');
        $extension = $file->getClientOriginalExtension();
        $savedName = "surat_{$jenis}_{$pengajuan->id}_".time().'.'.$extension;
        $path = $file->storeAs("surat_desa/{$pengajuan->id}", $savedName, 'local');

        $surat = SuratAdministrasi::where('pengajuan_id', $pengajuan->id)
            ->where('jenis_surat', $jenis)
            ->first();

        if ($surat) {
            $surat->update([
                'path_final' => $path,
            ]);
        }

        AktivitasLog::catat(
            aksi: 'upload_surat_desa',
            keterangan: "Puskesos mengunggah berkas scan fisik tambahan untuk {$jenis} (Berkas: {$pengajuan->nomor_pengajuan}).",
            model: $surat
        );

        return back()->with('success', "Berkas fisik {$jenis} berhasil diunggah sebagai lampiran pendukung.");
    }

    /**
     * Helper merender HTML surat dari template dengan placeholder dan TTD digital
     */
    private function renderSuratHtml(
        Pengajuan $pengajuan,
        DesaKelurahan $desa,
        string $jenis,
        string $nomorSurat,
        $tanggalSurat,
        string $qrToken
    ): string {
        $desaId = $desa->id;

        // Format tanggal
        $tanggalSuratFormatted = $tanggalSurat instanceof Carbon
            ? $tanggalSurat->translatedFormat('d F Y')
            : (is_string($tanggalSurat) ? $tanggalSurat : date('d F Y'));

        // Ambil template desa spesifik jika ada, atau template global
        $template = TemplateSurat::where('jenis_surat', $jenis)
            ->where(function ($q) use ($desaId) {
                $q->where('desa_kelurahan_id', $desaId)->orWhereNull('desa_kelurahan_id');
            })
            ->orderByRaw('desa_kelurahan_id IS NULL ASC')
            ->first();

        $kontenTemplate = $template?->konten_template ?? '<p>Template belum dikonfigurasi.</p>';

        // Susun alamat lengkap bersih tanpa dobel
        $alamatLengkapPasien = $this->buildAlamatLengkapPasien($pengajuan, $desa);

        // Hasilkan blok TTD digital Kuwu dengan QR Code
        $ttdDigitalHtml = $this->generateTtdDigitalHtml($desa, $tanggalSuratFormatted, $qrToken);

        $pasien = $pengajuan->dataPasien;

        $replacements = [
            '{{nomor_surat}}' => $nomorSurat,
            '{{tanggal_surat}}' => $tanggalSuratFormatted,
            '{{desa}}' => $desa->nama_desa,
            '{{kecamatan}}' => $desa->kecamatan,
            '{{alamat_kantor}}' => $desa->alamat_kantor ?? "Jl. Raya {$desa->nama_desa} No. 1",
            '{{telepon_kantor}}' => $desa->telepon_kantor ?? '(0231) 123456',
            '{{nama_kuwu}}' => $desa->nama_kuwu_lurah ?? 'Kuwu / Kepala Desa',
            '{{jabatan_pejabat}}' => $desa->jabatan_pejabat ?? 'Kuwu',
            '{{nip_pejabat}}' => $desa->nip_pejabat ? 'NIP. '.$desa->nip_pejabat : '',
            '{{nama_pasien}}' => $pasien->nama_pasien ?? '-',
            '{{nik_pasien}}' => $pasien->nik_pasien ?? '-',
            '{{tempat_lahir}}' => $pasien->tempat_lahir ?? '-',
            '{{tanggal_lahir}}' => $pasien->tanggal_lahir?->translatedFormat('d F Y') ?? '-',
            '{{jenis_kelamin}}' => $pasien->jenis_kelamin_label ?? '-',
            '{{alamat_pasien}}' => $alamatLengkapPasien,
            '{{alamat_lengkap_pasien}}' => $alamatLengkapPasien,
            '{{rt_pasien}}' => $pasien->rt ?? '-',
            '{{rw_pasien}}' => $pasien->rw ?? '-',
            '{{nama_rumah_sakit}}' => $pasien->nama_rumah_sakit ?? 'Rumah Sakit',
            '{{tanggal_rawat_inap}}' => $pasien->tanggal_rawat_inap?->translatedFormat('d/m/Y') ?? '-',
            '{{status_dtsen}}' => $pengajuan->infoSosial?->desil_label ?? 'Desil Terdaftar',
            '{{ttd_digital_kuwu}}' => $ttdDigitalHtml,
            '{{qr_token}}' => $qrToken,
        ];

        // Jika template lama masih memiliki blok manual tanda tangan, ganti dengan TTD digital
        if (! str_contains($kontenTemplate, '{{ttd_digital_kuwu}}')) {
            $kontenTemplate = preg_replace(
                '/<div style="margin-top: 30px; float: right;.*?<\/div>\s*<div style="clear: both;"><\/div>/is',
                '{{ttd_digital_kuwu}}',
                $kontenTemplate
            );
        }

        // Jika template lama masih menggunakan pola alamat bertumpuk
        $kontenTemplate = preg_replace(
            '/<tr><td>Alamat<\/td><td>: \{\{alamat_pasien\}\}.*?<\/td><\/tr>/i',
            '<tr><td>Alamat</td><td>: {{alamat_lengkap_pasien}}</td></tr>',
            $kontenTemplate
        );

        return str_replace(array_keys($replacements), array_values($replacements), $kontenTemplate);
    }

    /**
     * Membangun alamat pasien yang rapi dan membersihkan potensi dobel RT/RW/Desa
     */
    private function buildAlamatLengkapPasien(Pengajuan $pengajuan, DesaKelurahan $desa): string
    {
        $pasien = $pengajuan->dataPasien;
        $rawAlamat = trim($pasien?->alamat_pasien ?? '');
        $rt = trim($pasien?->rt ?? '');
        $rw = trim($pasien?->rw ?? '');
        $namaDesa = trim($desa->nama_desa ?? '');
        $kecamatan = trim($desa->kecamatan ?? '');

        if (empty($rawAlamat)) {
            return "Desa {$namaDesa}, Kec. {$kecamatan}, Kab. Cirebon";
        }

        $normRaw = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($rawAlamat));
        $normDesa = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($namaDesa));
        $normKec = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($kecamatan));

        // Periksa apakah rawAlamat sudah memuat RT/RW
        $hasRt = (bool) preg_match('/\brt\s*\.?\s*\d+/i', $rawAlamat);
        $hasRw = (bool) preg_match('/\brw\s*\.?\s*\d+/i', $rawAlamat);

        // Periksa apakah nama desa / kecamatan sudah tercantum (dengan atau tanpa spasi)
        $hasDesa = ! empty($normDesa) && str_contains($normRaw, $normDesa);
        $hasKec = ! empty($normKec) && str_contains($normRaw, $normKec);

        // Jika alamat yang diinput pemohon sudah panjang dan mengandung kata Desa / Kecamatan / Kabupaten
        $isFullText = (bool) preg_match('/\b(desa|kelurahan|kecamatan|kabupaten)\b/i', $rawAlamat);

        // Jika sudah lengkap, gunakan langsung tanpa menduplikasi
        if ($isFullText || ($hasDesa && ($hasRt || $hasKec))) {
            return $rawAlamat;
        }

        $parts = [$rawAlamat];
        if (! $hasRt && $rt) {
            $parts[] = 'RT '.str_pad($rt, 3, '0', STR_PAD_LEFT);
        }
        if (! $hasRw && $rw) {
            $parts[] = 'RW '.str_pad($rw, 3, '0', STR_PAD_LEFT);
        }
        if (! $hasDesa && $namaDesa) {
            $parts[] = 'Desa '.$namaDesa;
        }
        if (! $hasKec && $kecamatan) {
            $parts[] = 'Kec. '.$kecamatan;
        }
        if (stripos($rawAlamat, 'Cirebon') === false) {
            $parts[] = 'Kab. Cirebon';
        }

        return implode(', ', array_filter($parts));
    }

    /**
     * Menghasilkan komponen HTML TTD Digital Kuwu berstandar e-Government lengkap dengan QR Code
     */
    private function generateTtdDigitalHtml(DesaKelurahan $desa, string $tanggalSurat, string $qrToken): string
    {
        $verificationUrl = route('surat.verifikasi', $qrToken);
        $qrCodeSvg = QrCodeService::svg($verificationUrl, 82, '#000000');

        $namaDesa = e($desa->nama_desa);
        $kecamatan = e($desa->kecamatan);
        $jabatan = e($desa->jabatan_pejabat ?? 'KUWU');
        $namaKuwu = e($desa->nama_kuwu_lurah ?? 'Kuwu / Kepala Desa');
        $nip = $desa->nip_pejabat ? 'NIP. '.e($desa->nip_pejabat) : '';

        return '
        <div style="margin-top: 24px; margin-left: 55%; width: 45%; text-align: center; font-family: \'Times New Roman\', serif; font-size: 11pt; color: #000;">
            <div style="font-weight: bold; text-transform: uppercase; line-height: 1.25;">
                ' . $jabatan . ' ' . $namaDesa . '
            </div>
            <div style="font-weight: bold; text-transform: uppercase; line-height: 1.25; margin-bottom: 8px;">
                KABUPATEN CIREBON
            </div>
            
            <div style="margin: 8px auto; width: 85px; height: 85px; display: flex; align-items: center; justify-content: center;">
                ' . $qrCodeSvg . '
            </div>

            <div style="font-weight: bold; text-decoration: underline; line-height: 1.25; margin-top: 8px; text-transform: uppercase;">
                ' . $namaKuwu . '
            </div>
            ' . ($nip ? '<div style="font-size: 10.5pt; line-height: 1.25; margin-top: 2px;">' . $nip . '</div>' : '') . '
        </div>
        <div style="clear: both;"></div>

        <div style="margin-top: 45px; font-size: 9pt; text-align: left; color: #334155; font-style: italic; border-top: 1px solid #cbd5e1; padding-top: 6px; font-family: \'Times New Roman\', serif;">
            Dokumen ini telah ditandatangani secara elektronik melalui Sistem Informasi Terpadu Kesejahteraan Sosial (SIPANDU SOSIAL) Pemerintah Kabupaten Cirebon.
        </div>';
    }

    /**
     * Helper membuat format nomor surat draft desa
     */
    private function generateNomorDraft(DesaKelurahan $desa, string $tipe): string
    {
        $bulanRomawi = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'][date('n')];
        $tahun = date('Y');
        $kodeDesa = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $desa->nama_desa), 0, 3));

        return '440/'.rand(10, 99)."/{$tipe}-{$kodeDesa}/{$bulanRomawi}/{$tahun}";
    }
}
