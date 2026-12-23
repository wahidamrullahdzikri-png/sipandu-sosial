<?php

namespace Tests\Feature;

use App\Models\DataPasien;
use App\Models\DataPemohon;
use App\Models\DesaKelurahan;
use App\Models\DokumenPengajuan;
use App\Models\InfoSosial;
use App\Models\Pengajuan;
use App\Models\SuratAdministrasi;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PuskesosSecurityAndFeatureTest extends TestCase
{
    use DatabaseTransactions;

    protected User $puskesosUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);
        $this->puskesosUser = User::where('role', 'puskesos')->firstOrFail();
    }

    public function test_null_guard_returns_403_when_puskesos_has_no_desa(): void
    {
        $orphanUser = User::create([
            'username' => 'puskesos_orphan_test',
            'name' => 'Puskesos Tanpa Desa',
            'email' => 'orphan_puskesos@sipandu.test',
            'password' => Hash::make('secret123'),
            'role' => 'puskesos',
            'is_active' => true,
        ]);

        $this->actingAs($orphanUser)->get('/puskesos/dashboard')->assertStatus(403);
        $this->actingAs($orphanUser)->get('/puskesos/pengajuan')->assertStatus(403);
        $this->actingAs($orphanUser)->get('/puskesos/riwayat')->assertStatus(403);
        $this->actingAs($orphanUser)->get('/puskesos/profil')->assertStatus(403);
    }

    public function test_state_guard_blocks_putusan_and_locks_form_when_outside_desa_stage(): void
    {
        $desaId = $this->puskesosUser->adminPuskesos->desa_kelurahan_id;
        $pengajuan = Pengajuan::where('desa_kelurahan_id', $desaId)->firstOrFail();
        $pengajuan->update(['status' => 'diteruskan_ke_dinsos']);

        $this->actingAs($this->puskesosUser)
            ->get("/puskesos/pengajuan/{$pengajuan->id}")
            ->assertStatus(200)
            ->assertSee('Form Verifikasi Desa Terkunci');

        $response = $this->actingAs($this->puskesosUser)
            ->from("/puskesos/pengajuan/{$pengajuan->id}")
            ->post("/puskesos/pengajuan/{$pengajuan->id}/putusan-verifikasi", [
                'keputusan' => 'minta_perbaikan',
                'catatan_desa' => 'Mencoba menimpa status',
            ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('pengajuans', [
            'id' => $pengajuan->id,
            'status' => 'diteruskan_ke_dinsos',
        ]);
    }

    public function test_teruskan_requires_three_final_letters_with_valid_scan_files(): void
    {
        Storage::fake('local');

        $desaId = $this->puskesosUser->adminPuskesos->desa_kelurahan_id;
        $pengajuan = Pengajuan::where('desa_kelurahan_id', $desaId)->firstOrFail();
        $pengajuan->update(['status' => 'proses_surat_desa']);

        // Hapus surat lama pada transaksi test ini
        SuratAdministrasi::where('pengajuan_id', $pengajuan->id)->delete();

        // Buat 3 surat namun masih berstatus draft -> harus ditolak
        foreach (['surat_permohonan', 'sktm', 'sptjm'] as $jenis) {
            SuratAdministrasi::create([
                'pengajuan_id' => $pengajuan->id,
                'jenis_surat' => $jenis,
                'nomor_surat' => "440/001/{$jenis}/2026",
                'tanggal_surat' => now()->toDateString(),
                'status' => 'draft',
                'dibuat_oleh' => $this->puskesosUser->id,
            ]);
        }

        $this->actingAs($this->puskesosUser)
            ->from("/puskesos/pengajuan/{$pengajuan->id}/surat")
            ->post("/puskesos/pengajuan/{$pengajuan->id}/teruskan")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('pengajuans', [
            'id' => $pengajuan->id,
            'status' => 'proses_surat_desa',
        ]);

        // Upload 3 scan final -> harus berhasil diteruskan dan dapat diakses Dinsos
        foreach (['surat_permohonan', 'sktm', 'sptjm'] as $jenis) {
            $this->actingAs($this->puskesosUser)
                ->post("/puskesos/pengajuan/{$pengajuan->id}/surat/upload/{$jenis}", [
                    'file_surat' => UploadedFile::fake()->create("{$jenis}.pdf", 100, 'application/pdf'),
                ])
                ->assertSessionHas('success');
        }

        $this->actingAs($this->puskesosUser)
            ->post("/puskesos/pengajuan/{$pengajuan->id}/teruskan")
            ->assertSessionHas('success');

        $this->assertDatabaseHas('pengajuans', [
            'id' => $pengajuan->id,
            'status' => 'diteruskan_ke_dinsos',
        ]);

        $dinsosUser = User::where('role', 'dinsos')->firstOrFail();
        $this->actingAs($dinsosUser)
            ->get("/dinsos/pengajuan/{$pengajuan->id}")
            ->assertStatus(200);
    }

    public function test_simpan_nomor_does_not_downgrade_final_surat_to_draft(): void
    {
        Storage::fake('local');

        $desaId = $this->puskesosUser->adminPuskesos->desa_kelurahan_id;
        $pengajuan = Pengajuan::where('desa_kelurahan_id', $desaId)->firstOrFail();
        $pengajuan->update(['status' => 'proses_surat_desa']);

        $this->actingAs($this->puskesosUser)
            ->post("/puskesos/pengajuan/{$pengajuan->id}/surat/upload/sktm", [
                'file_surat' => UploadedFile::fake()->create('sktm.pdf', 100, 'application/pdf'),
            ]);

        $this->actingAs($this->puskesosUser)
            ->post("/puskesos/pengajuan/{$pengajuan->id}/surat/simpan-nomor", [
                'jenis_surat' => 'sktm',
                'nomor_surat' => '440/777/SKTM-TEST/2026',
                'tanggal_surat' => now()->toDateString(),
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('surat_administrasis', [
            'pengajuan_id' => $pengajuan->id,
            'jenis_surat' => 'sktm',
            'nomor_surat' => '440/777/SKTM-TEST/2026',
            'status' => 'final',
        ]);

        $this->actingAs($this->puskesosUser)
            ->get("/puskesos/pengajuan/{$pengajuan->id}/surat/scan/sktm")
            ->assertStatus(200);

        $this->actingAs($this->puskesosUser)
            ->get("/puskesos/pengajuan/{$pengajuan->id}/surat/download/sktm")
            ->assertStatus(200);
    }

    public function test_surat_whitelist_and_xss_escaping_in_preview(): void
    {
        $desaId = $this->puskesosUser->adminPuskesos->desa_kelurahan_id;
        $pengajuan = Pengajuan::where('desa_kelurahan_id', $desaId)->firstOrFail();

        $this->actingAs($this->puskesosUser)
            ->get("/puskesos/pengajuan/{$pengajuan->id}/surat/preview/invalid_type")
            ->assertStatus(404);

        $pengajuan->dataPasien->update([
            'nama_pasien' => '<script>alert("xss")</script>Budi',
        ]);

        $response = $this->actingAs($this->puskesosUser)
            ->get("/puskesos/pengajuan/{$pengajuan->id}/surat/preview/sktm");

        $response->assertStatus(200);
        $response->assertDontSee('<script>alert("xss")</script>', false);
        $response->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;Budi', false);
    }

    public function test_profil_password_update_requires_old_password(): void
    {
        $response = $this->actingAs($this->puskesosUser)
            ->from('/puskesos/profil')
            ->put('/puskesos/profil', [
                'nama_lengkap' => $this->puskesosUser->name,
                'email' => $this->puskesosUser->email,
                'nomor_hp' => '081234567890',
                'password_lama' => '',
                'password_baru' => 'newpass123',
                'password_baru_confirmation' => 'newpass123',
            ]);

        $response->assertSessionHasErrors('password_lama');
    }

    public function test_draft_excluded_from_pengajuan_index_and_riwayat_filter_works(): void
    {
        $desaId = $this->puskesosUser->adminPuskesos->desa_kelurahan_id;
        $warga = User::where('role', 'masyarakat')->firstOrFail();

        $draft = Pengajuan::create([
            'nomor_pengajuan' => 'JMK-DRAFT-TEST-9999',
            'user_id' => $warga->id,
            'desa_kelurahan_id' => $desaId,
            'status' => 'draft',
            'tanggal_pengajuan' => now(),
        ]);

        $this->actingAs($this->puskesosUser)
            ->get('/puskesos/pengajuan')
            ->assertStatus(200)
            ->assertDontSee($draft->nomor_pengajuan);

        $this->actingAs($this->puskesosUser)
            ->get('/puskesos/riwayat?status=proses_surat_desa')
            ->assertStatus(200);
    }

    public function test_on_the_spot_bantuan_requires_sptm_for_high_desil_and_uses_random_password(): void
    {
        Storage::fake('local');

        $payload = [
            'nik_pemohon' => '3209012304998888',
            'nama_pemohon' => 'Pemohon Desil 7',
            'hubungan_pasien' => 'anak',
            'nomor_telepon' => '081299998888',
            'alamat_pemohon' => 'Jl. Merdeka No. 10',
            'nik_pasien' => '3209012304998889',
            'nama_pasien' => 'Pasien Desil 7',
            'jenis_kelamin' => 'laki_laki',
            'tempat_lahir' => 'Cirebon',
            'tanggal_lahir' => '1970-01-01',
            'alamat_pasien' => 'Jl. Merdeka No. 10',
            'nama_rumah_sakit' => 'RSUD Gunung Jati Cirebon',
            'tanggal_rawat_inap' => now()->toDateString(),
            'status_dtsen' => 'desil_7',
            'dokumen' => [
                'ktp_pasien' => UploadedFile::fake()->create('ktp.pdf', 50),
                'kartu_keluarga' => UploadedFile::fake()->create('kk.pdf', 50),
                'surat_rawat_inap' => UploadedFile::fake()->create('rawat.pdf', 50),
                'foto_kondisi_pasien' => UploadedFile::fake()->create('pasien.jpg', 50),
                'foto_rumah_pasien' => UploadedFile::fake()->create('rumah.jpg', 50),
                'bukti_dtsen' => UploadedFile::fake()->create('dtsen.pdf', 50),
                'bukti_bukan_bpjs' => UploadedFile::fake()->create('bpjs.pdf', 50),
            ],
        ];

        // Tanpa sptm_pribadi & keterangan_ekonomi -> harus gagal validasi
        $this->actingAs($this->puskesosUser)
            ->post('/puskesos/pendaftaran-bantuan', $payload)
            ->assertSessionHasErrors(['keterangan_ekonomi', 'dokumen.sptm_pribadi']);

        // Lengkapi sptm_pribadi & keterangan_ekonomi -> harus berhasil dan tidak pakai password 'warga12345'
        $payload['keterangan_ekonomi'] = 'Penghasilan harian tidak menentu.';
        $payload['dokumen']['sptm_pribadi'] = UploadedFile::fake()->create('sptm.pdf', 50);

        $this->actingAs($this->puskesosUser)
            ->post('/puskesos/pendaftaran-bantuan', $payload)
            ->assertSessionHas('success');

        $createdUser = User::where('nik', '3209012304998888')->firstOrFail();
        $this->assertFalse(Hash::check('warga12345', $createdUser->password));
    }

    public function test_puskesos_cannot_access_dokumen_from_other_desa(): void
    {
        $otherDesa = DesaKelurahan::where('id', '!=', $this->puskesosUser->adminPuskesos->desa_kelurahan_id)->firstOrFail();
        $warga = User::where('role', 'masyarakat')->firstOrFail();

        $otherPengajuan = Pengajuan::create([
            'nomor_pengajuan' => 'JMK-OTHER-DESA-001',
            'user_id' => $warga->id,
            'desa_kelurahan_id' => $otherDesa->id,
            'status' => 'menunggu_verifikasi_desa',
            'tanggal_pengajuan' => now(),
        ]);

        $dokumen = DokumenPengajuan::create([
            'pengajuan_id' => $otherPengajuan->id,
            'jenis_dokumen' => 'ktp_pasien',
            'nama_file_asli' => 'ktp.pdf',
            'nama_file' => 'ktp.pdf',
            'path_file' => 'dokumen_pengajuan/999/ktp.pdf',
            'ukuran_file' => 1024,
            'mime_type' => 'application/pdf',
            'status_dokumen' => 'menunggu_pemeriksaan',
            'diunggah_oleh' => $warga->id,
            'versi' => 1,
        ]);

        $this->actingAs($this->puskesosUser)
            ->get("/masyarakat/dokumen/{$dokumen->id}/view")
            ->assertStatus(403);
    }
}
