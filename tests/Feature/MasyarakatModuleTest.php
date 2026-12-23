<?php

namespace Tests\Feature;

use App\Models\DesaKelurahan;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MasyarakatModuleTest extends TestCase
{
    use DatabaseTransactions;

    protected User $wargaUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);
        $this->wargaUser = User::where('role', 'masyarakat')->first();
    }

    public function test_masyarakat_dashboard_accessible(): void
    {
        $response = $this->actingAs($this->wargaUser)->get('/masyarakat/dashboard');
        $response->assertStatus(200);
    }

    public function test_masyarakat_pengajuan_index_accessible(): void
    {
        $response = $this->actingAs($this->wargaUser)->get('/masyarakat/pengajuan');
        $response->assertStatus(200);
    }

    public function test_masyarakat_pengajuan_create_page_accessible(): void
    {
        $response = $this->actingAs($this->wargaUser)->get('/masyarakat/pengajuan/buat');
        $response->assertStatus(200);
    }

    public function test_masyarakat_can_save_draft_pengajuan(): void
    {
        $desa = DesaKelurahan::first();

        $response = $this->actingAs($this->wargaUser)->post('/masyarakat/pengajuan', [
            'action' => 'draft',
            'desa_kelurahan_id' => $desa->id,
            'nik_pemohon' => '3209141205800002',
            'nama_pemohon' => 'Bapak Udin',
            'hubungan_pasien' => 'orang_tua',
            'nomor_telepon' => '081234567890',
            'alamat_pemohon' => 'Blok Tengah RT 001 RW 002',
            'rt_pemohon' => '001',
            'rw_pemohon' => '002',
            'nik_pasien' => '3209141502150001',
            'nama_pasien' => 'Ananda Rizky',
            'jenis_kelamin' => 'laki_laki',
            'tempat_lahir' => 'Cirebon',
            'tanggal_lahir' => '2015-02-15',
            'alamat_pasien' => 'Blok Tengah RT 001 RW 002',
            'rt_pasien' => '001',
            'rw_pasien' => '002',
            'nama_rumah_sakit' => 'RSUD Gunung Jati Cirebon',
            'tanggal_rawat_inap' => date('Y-m-d'),
            'status_dtsen' => 'desil_1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('pengajuans', [
            'user_id' => $this->wargaUser->id,
            'status' => 'draft',
        ]);
    }

    public function test_masyarakat_can_submit_complete_pengajuan(): void
    {
        Storage::fake('local');
        $desa = DesaKelurahan::first();

        $response = $this->actingAs($this->wargaUser)->post('/masyarakat/pengajuan', [
            'action' => 'submit',
            'desa_kelurahan_id' => $desa->id,
            'nik_pemohon' => '3209141205800002',
            'nama_pemohon' => 'Ibu Halimah',
            'hubungan_pasien' => 'orang_tua',
            'nomor_telepon' => '081234567891',
            'alamat_pemohon' => 'Blok Pon RT 002 RW 003',
            'rt_pemohon' => '002',
            'rw_pemohon' => '003',
            'nik_pasien' => '3209141502150009',
            'nama_pasien' => 'Adinda Zahra',
            'jenis_kelamin' => 'perempuan',
            'tempat_lahir' => 'Cirebon',
            'tanggal_lahir' => '2018-05-10',
            'alamat_pasien' => 'Blok Pon RT 002 RW 003',
            'rt_pasien' => '002',
            'rw_pasien' => '003',
            'nama_rumah_sakit' => 'RSUD Arjawinangun',
            'tanggal_rawat_inap' => date('Y-m-d'),
            'status_dtsen' => 'desil_2',
            'dokumen' => [
                'ktp_pasien' => UploadedFile::fake()->create('ktp_pasien.pdf', 150),
                'kartu_keluarga' => UploadedFile::fake()->create('kk.pdf', 150),
                'surat_rawat_inap' => UploadedFile::fake()->create('rawat_inap.pdf', 150),
                'foto_kondisi_pasien' => UploadedFile::fake()->image('pasien.jpg'),
                'foto_rumah_pasien' => UploadedFile::fake()->image('rumah.jpg'),
                'bukti_dtsen' => UploadedFile::fake()->create('dtsen.pdf', 150),
                'bukti_bukan_bpjs' => UploadedFile::fake()->create('bukan_bpjs.pdf', 150),
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('pengajuans', [
            'user_id' => $this->wargaUser->id,
            'status' => 'menunggu_verifikasi_desa',
        ]);
    }
}
