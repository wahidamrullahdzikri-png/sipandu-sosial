<?php

namespace Tests\Feature;

use App\Models\Pengajuan;
use App\Models\User;
use Tests\TestCase;

class PuskesosModuleTest extends TestCase
{
    protected User $puskesosUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->puskesosUser = User::where('role', 'puskesos')->first();
    }

    public function test_puskesos_dashboard_accessible(): void
    {
        $response = $this->actingAs($this->puskesosUser)->get('/puskesos/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Wilayah Binaan');
    }

    public function test_puskesos_pengajuan_index_accessible(): void
    {
        $response = $this->actingAs($this->puskesosUser)->get('/puskesos/pengajuan');
        $response->assertStatus(200);
        $response->assertSee('Daftar Pengajuan Wilayah');
    }

    public function test_puskesos_pengajuan_show_accessible(): void
    {
        $pengajuan = Pengajuan::where('desa_kelurahan_id', $this->puskesosUser->adminPuskesos->desa_kelurahan_id)->first();
        $this->assertNotNull($pengajuan);

        $response = $this->actingAs($this->puskesosUser)->get("/puskesos/pengajuan/{$pengajuan->id}");
        $response->assertStatus(200);
        $response->assertSee($pengajuan->nomor_pengajuan);
    }

    public function test_puskesos_surat_index_accessible(): void
    {
        $pengajuan = Pengajuan::where('desa_kelurahan_id', $this->puskesosUser->adminPuskesos->desa_kelurahan_id)->first();
        $response = $this->actingAs($this->puskesosUser)->get("/puskesos/pengajuan/{$pengajuan->id}/surat");
        $response->assertStatus(200);
        $response->assertSee('Penerbitan 3 Dokumen Surat Desa');
    }

    public function test_puskesos_bantuan_create_accessible(): void
    {
        $response = $this->actingAs($this->puskesosUser)->get('/puskesos/pendaftaran-bantuan/buat');
        $response->assertStatus(200);
        $response->assertSee('Bantuan Pendaftaran Warga');
    }

    public function test_puskesos_riwayat_accessible(): void
    {
        $response = $this->actingAs($this->puskesosUser)->get('/puskesos/riwayat');
        $response->assertStatus(200);
        $response->assertSee('Riwayat & Audit Trail Wilayah');
    }

    public function test_puskesos_profil_accessible(): void
    {
        $response = $this->actingAs($this->puskesosUser)->get('/puskesos/profil');
        $response->assertStatus(200);
        $response->assertSee('Profil Petugas & Wilayah Tugas');
    }
}
