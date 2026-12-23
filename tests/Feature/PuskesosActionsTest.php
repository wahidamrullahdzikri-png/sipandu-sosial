<?php

namespace Tests\Feature;

use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PuskesosActionsTest extends TestCase
{
    use DatabaseTransactions;

    protected User $puskesosUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);
        $this->puskesosUser = User::where('role', 'puskesos')->firstOrFail();
    }

    public function test_puskesos_can_approve_verification(): void
    {
        $desaId = $this->puskesosUser->adminPuskesos->desa_kelurahan_id;
        $pengajuan = Pengajuan::where('desa_kelurahan_id', $desaId)->firstOrFail();
        $pengajuan->update(['status' => 'menunggu_verifikasi_desa']);

        $response = $this->actingAs($this->puskesosUser)->post("/puskesos/pengajuan/{$pengajuan->id}/putusan-verifikasi", [
            'keputusan' => 'setujui',
            'catatan_desa' => 'Dokumen lengkap dan terverifikasi.',
        ]);

        $response->assertRedirect(route('puskesos.surat.index', $pengajuan->id));
        $this->assertDatabaseHas('pengajuans', [
            'id' => $pengajuan->id,
            'status' => 'proses_surat_desa',
        ]);
    }

    public function test_puskesos_can_request_revision(): void
    {
        $desaId = $this->puskesosUser->adminPuskesos->desa_kelurahan_id;
        $pengajuan = Pengajuan::where('desa_kelurahan_id', $desaId)->firstOrFail();
        $pengajuan->update(['status' => 'menunggu_verifikasi_desa']);

        $response = $this->actingAs($this->puskesosUser)->post("/puskesos/pengajuan/{$pengajuan->id}/putusan-verifikasi", [
            'keputusan' => 'minta_perbaikan',
            'catatan_desa' => 'KTP buram mohon upload ulang.',
        ]);

        $response->assertRedirect(route('puskesos.pengajuan.show', $pengajuan->id));
        $this->assertDatabaseHas('pengajuans', [
            'id' => $pengajuan->id,
            'status' => 'perbaikan_desa',
        ]);
    }

    public function test_puskesos_can_save_surat_nomor(): void
    {
        $desaId = $this->puskesosUser->adminPuskesos->desa_kelurahan_id;
        $pengajuan = Pengajuan::where('desa_kelurahan_id', $desaId)->firstOrFail();
        $pengajuan->update(['status' => 'proses_surat_desa']);

        $response = $this->actingAs($this->puskesosUser)
            ->from("/puskesos/pengajuan/{$pengajuan->id}/surat")
            ->post("/puskesos/pengajuan/{$pengajuan->id}/surat/simpan-nomor", [
                'jenis_surat' => 'surat_permohonan',
                'nomor_surat' => '440/999/PERMOHONAN/TEST/2026',
                'tanggal_surat' => date('Y-m-d'),
            ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('surat_administrasis', [
            'pengajuan_id' => $pengajuan->id,
            'jenis_surat' => 'surat_permohonan',
            'nomor_surat' => '440/999/PERMOHONAN/TEST/2026',
        ]);
    }

    public function test_puskesos_can_register_on_the_spot_bantuan(): void
    {
        Storage::fake('local');

        $response = $this->actingAs($this->puskesosUser)->post('/puskesos/pendaftaran-bantuan', [
            'nik_pemohon' => '3209012304990001',
            'nama_pemohon' => 'Warga Bantuan Langsung',
            'hubungan_pasien' => 'anak',
            'nomor_telepon' => '081234567899',
            'alamat_pemohon' => 'Blok Kidul RT 001 RW 002',
            'rt_pemohon' => '001',
            'rw_pemohon' => '002',
            'nik_pasien' => '3209012304990002',
            'nama_pasien' => 'Pasien Bantuan Lansia',
            'jenis_kelamin' => 'perempuan',
            'tempat_lahir' => 'Cirebon',
            'tanggal_lahir' => '1955-04-23',
            'alamat_pasien' => 'Blok Kidul RT 001 RW 002',
            'nama_rumah_sakit' => 'RSUD Gunung Jati Cirebon',
            'tanggal_rawat_inap' => date('Y-m-d'),
            'status_dtsen' => 'desil_1',
            'dokumen' => [
                'ktp_pasien' => UploadedFile::fake()->create('ktp.pdf', 100),
                'kartu_keluarga' => UploadedFile::fake()->create('kk.pdf', 100),
                'surat_rawat_inap' => UploadedFile::fake()->create('rawat.pdf', 100),
                'foto_kondisi_pasien' => UploadedFile::fake()->create('foto_pasien.jpg', 100),
                'foto_rumah_pasien' => UploadedFile::fake()->create('foto_rumah.jpg', 100),
                'bukti_dtsen' => UploadedFile::fake()->create('dtsen.pdf', 100),
                'bukti_bukan_bpjs' => UploadedFile::fake()->create('bpjs.pdf', 100),
            ],
        ]);

        $this->assertDatabaseHas('data_pasiens', [
            'nama_pasien' => 'Pasien Bantuan Lansia',
        ]);
    }
}
