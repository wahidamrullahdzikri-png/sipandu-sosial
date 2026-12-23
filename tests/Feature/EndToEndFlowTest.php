<?php

namespace Tests\Feature;

use App\Models\DesaKelurahan;
use App\Models\Pengajuan;
use App\Models\SuratRekomendasi;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EndToEndFlowTest extends TestCase
{
    use DatabaseTransactions;

    protected User $wargaUser;

    protected User $puskesosUser;

    protected User $dinsosUser;

    protected DesaKelurahan $desa;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);

        $this->wargaUser = User::where('role', 'masyarakat')->first();
        $this->puskesosUser = User::where('role', 'puskesos')->first();
        $this->dinsosUser = User::where('role', 'dinsos')->first();
        $this->desa = $this->puskesosUser->adminPuskesos->desaKelurahan;
    }

    public function test_complete_jamkesda_lifecycle_end_to_end(): void
    {
        Storage::fake('local');

        // ─────────────────────────────────────────────────────────────
        // 1. WARGA MENGAJUKAN PERMOHONAN JAMKESDA LENGKAP
        // ─────────────────────────────────────────────────────────────
        $nikPasien = '3209141502159999';
        $namaPasien = 'Ananda Bintang Ramadhan';

        $submitResponse = $this->actingAs($this->wargaUser)->post('/masyarakat/pengajuan', [
            'action' => 'submit',
            'desa_kelurahan_id' => $this->desa->id,
            'nik_pemohon' => '3209141205800099',
            'nama_pemohon' => 'Keluarga Bintang',
            'hubungan_pasien' => 'orang_tua',
            'nomor_telepon' => '081299998888',
            'alamat_pemohon' => 'Blok Manis RT 003 RW 002',
            'rt_pemohon' => '003',
            'rw_pemohon' => '002',
            'nik_pasien' => $nikPasien,
            'nama_pasien' => $namaPasien,
            'jenis_kelamin' => 'laki_laki',
            'tempat_lahir' => 'Cirebon',
            'tanggal_lahir' => '2016-08-17',
            'alamat_pasien' => 'Blok Manis RT 003 RW 002',
            'rt_pasien' => '003',
            'rw_pasien' => '002',
            'nama_rumah_sakit' => 'RSUD Gunung Jati Cirebon',
            'tanggal_rawat_inap' => date('Y-m-d'),
            'status_dtsen' => 'desil_1',
            'is_urgent' => 1,
            'dokumen' => [
                'ktp_pasien' => UploadedFile::fake()->create('ktp_pasien.pdf', 100),
                'kartu_keluarga' => UploadedFile::fake()->create('kk.pdf', 100),
                'surat_rawat_inap' => UploadedFile::fake()->create('rawat_inap.pdf', 100),
                'foto_kondisi_pasien' => UploadedFile::fake()->image('pasien.jpg'),
                'foto_rumah_pasien' => UploadedFile::fake()->image('rumah.jpg'),
                'bukti_dtsen' => UploadedFile::fake()->create('dtsen.pdf', 100),
                'bukti_bukan_bpjs' => UploadedFile::fake()->create('bukan_bpjs.pdf', 100),
            ],
        ]);

        $submitResponse->assertRedirect();

        $pengajuan = Pengajuan::where('user_id', $this->wargaUser->id)
            ->whereHas('dataPasien', fn ($q) => $q->where('nik_pasien', $nikPasien))
            ->latest()
            ->first();

        $this->assertNotNull($pengajuan);
        $this->assertEquals('menunggu_verifikasi_desa', $pengajuan->status);

        // ─────────────────────────────────────────────────────────────
        // 2. ADMIN PUSKESOS DESA MEMERIKSA & MENYETUJUI VERIFIKASI DESA
        // ─────────────────────────────────────────────────────────────
        $verifDesaResponse = $this->actingAs($this->puskesosUser)
            ->post("/puskesos/pengajuan/{$pengajuan->id}/putusan-verifikasi", [
                'keputusan' => 'setujui',
                'catatan_desa' => 'Data kependudukan valid dan warga benar kurang mampu.',
            ]);

        $verifDesaResponse->assertRedirect(route('puskesos.surat.index', $pengajuan->id));

        $pengajuan->refresh();
        $this->assertEquals('proses_surat_desa', $pengajuan->status);

        // ─────────────────────────────────────────────────────────────
        // 3. ADMIN PUSKESOS MENERBITKAN 3 SURAT RESMI DESA (Permohonan, SKTM, SPTJM)
        // ─────────────────────────────────────────────────────────────
        $suratsToCreate = [
            'surat_permohonan' => '440/123/DS-E2E/XI/2026',
            'sktm' => '441/123/DS-E2E/XI/2026',
            'sptjm' => '442/123/DS-E2E/XI/2026',
        ];

        foreach ($suratsToCreate as $jenis => $nomor) {
            $simpanSuratResponse = $this->actingAs($this->puskesosUser)
                ->from("/puskesos/pengajuan/{$pengajuan->id}/surat")
                ->post("/puskesos/pengajuan/{$pengajuan->id}/surat/simpan-nomor", [
                    'jenis_surat' => $jenis,
                    'nomor_surat' => $nomor,
                    'tanggal_surat' => date('Y-m-d'),
                ]);

            $simpanSuratResponse->assertSessionHas('success');
            $this->assertDatabaseHas('surat_administrasis', [
                'pengajuan_id' => $pengajuan->id,
                'jenis_surat' => $jenis,
                'nomor_surat' => $nomor,
            ]);

            $uploadSuratResponse = $this->actingAs($this->puskesosUser)
                ->from("/puskesos/pengajuan/{$pengajuan->id}/surat")
                ->post("/puskesos/pengajuan/{$pengajuan->id}/surat/upload/{$jenis}", [
                    'file_surat' => UploadedFile::fake()->create("{$jenis}.pdf", 100, 'application/pdf'),
                ]);

            $uploadSuratResponse->assertSessionHas('success');
            $this->assertDatabaseHas('surat_administrasis', [
                'pengajuan_id' => $pengajuan->id,
                'jenis_surat' => $jenis,
                'status' => 'final',
            ]);
        }

        // ─────────────────────────────────────────────────────────────
        // 4. ADMIN PUSKESOS MENERUSKAN BERKAS KE DINAS SOSIAL (LINJAMSOS)
        // ─────────────────────────────────────────────────────────────
        $teruskanResponse = $this->actingAs($this->puskesosUser)
            ->post("/puskesos/pengajuan/{$pengajuan->id}/teruskan");

        $teruskanResponse->assertRedirect(route('puskesos.pengajuan.show', $pengajuan->id));

        $pengajuan->refresh();
        $this->assertEquals('diteruskan_ke_dinsos', $pengajuan->status);

        // ─────────────────────────────────────────────────────────────
        // 5. DINAS SOSIAL (LINJAMSOS) SIDANG & MENYETUJUI PENGAJUAN
        // ─────────────────────────────────────────────────────────────
        $putusanDinsosResponse = $this->actingAs($this->dinsosUser)
            ->post("/dinsos/pengajuan/{$pengajuan->id}/putusan", [
                'putusan' => 'setuju',
                'catatan_dinsos' => 'Kriteria desil 1 terpenuhi dan rekomendasi disetujui.',
            ]);

        $putusanDinsosResponse->assertRedirect(route('dinsos.rekomendasi.create', $pengajuan->id));

        $pengajuan->refresh();
        $this->assertEquals('disetujui', $pengajuan->status);

        // ─────────────────────────────────────────────────────────────
        // 6. DINAS SOSIAL MENERBITKAN SURAT REKOMENDASI RESMI LINJAMSOS
        // ─────────────────────────────────────────────────────────────
        $nomorRekomendasi = '460 / 777 / LINJAMSOS / XI / 2026';
        $terbitResponse = $this->actingAs($this->dinsosUser)
            ->post("/dinsos/pengajuan/{$pengajuan->id}/rekomendasi", [
                'nomor_surat' => $nomorRekomendasi,
                'tanggal_surat' => date('Y-m-d'),
                'pejabat_nama' => 'Drs. HAFIDZ ISWAHYUDI, M.Si.',
                'pejabat_nip' => '19711017 199101 1 003',
                'pejabat_pangkat' => 'Pembina Utama Muda',
                'catatan' => 'Selesai diterbitkan sesuai format resmi Jamkesda.',
            ]);

        $suratRekomendasi = SuratRekomendasi::where('pengajuan_id', $pengajuan->id)->first();
        $this->assertNotNull($suratRekomendasi);

        $terbitResponse->assertRedirect(route('dinsos.rekomendasi.preview', $suratRekomendasi->id));

        $pengajuan->refresh();
        $this->assertEquals('selesai', $pengajuan->status);
        $this->assertNotNull($pengajuan->tanggal_selesai);

        // ─────────────────────────────────────────────────────────────
        // 7. PREVIEW SURAT REKOMENDASI (PERSIS FORMAT JAMKESDA.DOCX)
        // ─────────────────────────────────────────────────────────────
        $previewResponse = $this->actingAs($this->dinsosUser)
            ->get("/dinsos/rekomendasi/{$suratRekomendasi->id}/preview");

        $previewResponse->assertStatus(200);
        $previewResponse->assertSee('PEMERINTAH KABUPATEN CIREBON');
        $previewResponse->assertSee('D I N A S &nbsp; S O S I A L', false);
        $previewResponse->assertSee($nomorRekomendasi);
        $previewResponse->assertSee($namaPasien);
        $previewResponse->assertSee($nikPasien);
        $previewResponse->assertSee('Drs. HAFIDZ ISWAHYUDI, M.Si.');
        $previewResponse->assertSee('19711017 199101 1 003');
        $previewResponse->assertSee('Balai Sertifikasi Elektronik (BSrE)');

        // ─────────────────────────────────────────────────────────────
        // 8. UNDUH WORD (.DOCX) TERISI LENGKAP
        // ─────────────────────────────────────────────────────────────
        $downloadDocxResponse = $this->actingAs($this->dinsosUser)
            ->get("/dinsos/rekomendasi/{$suratRekomendasi->id}/unduh-docx");

        $downloadDocxResponse->assertStatus(200);
        $downloadDocxResponse->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        // ─────────────────────────────────────────────────────────────
        // 9. VERIFIKASI PUBLIK VIA QR CODE / NOMOR SURAT
        // ─────────────────────────────────────────────────────────────
        $urlEncodedNomor = urlencode($nomorRekomendasi);
        $publicVerifyResponse = $this->get("/verifikasi-rekomendasi/{$urlEncodedNomor}");

        $publicVerifyResponse->assertStatus(200);
        $publicVerifyResponse->assertSee('DOKUMEN RESMI TERDAFTAR & SAH', false);
        $publicVerifyResponse->assertSee($nomorRekomendasi);
        $publicVerifyResponse->assertSee($namaPasien);
        $maskedNik = substr($nikPasien, 0, 4).str_repeat('*', strlen($nikPasien) - 8).substr($nikPasien, -4);
        $publicVerifyResponse->assertSee($maskedNik);
        $publicVerifyResponse->assertDontSee($nikPasien);
    }
}
