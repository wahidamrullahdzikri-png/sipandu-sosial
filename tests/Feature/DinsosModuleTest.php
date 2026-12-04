<?php

namespace Tests\Feature;

use App\Models\Pengajuan;
use App\Models\SuratRekomendasi;
use App\Models\User;
use Tests\TestCase;

class DinsosModuleTest extends TestCase
{
    protected User $dinsosUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->dinsosUser = User::where('role', 'dinsos')->first();
    }

    public function test_dinsos_dashboard_accessible(): void
    {
        $response = $this->actingAs($this->dinsosUser)->get('/dinsos/dashboard');
        $response->assertStatus(200);
        $response->assertSee('LEMBARAN KENDALI');
    }

    public function test_dinsos_pengajuan_index_accessible(): void
    {
        $response = $this->actingAs($this->dinsosUser)->get('/dinsos/pengajuan');
        $response->assertStatus(200);
        $response->assertSee('Meja Pemeriksaan Berkas Masuk');
    }

    public function test_dinsos_pengajuan_show_accessible(): void
    {
        $pengajuan = Pengajuan::first();
        $this->assertNotNull($pengajuan);

        $response = $this->actingAs($this->dinsosUser)->get("/dinsos/pengajuan/{$pengajuan->id}");
        $response->assertStatus(200);
        $response->assertSee($pengajuan->nomor_pengajuan);
    }

    public function test_dinsos_laporan_index_accessible(): void
    {
        $response = $this->actingAs($this->dinsosUser)->get('/dinsos/laporan');
        $response->assertStatus(200);
        $response->assertSee('Rekapitulasi & Laporan Eksekutif');
    }

    public function test_dinsos_riwayat_accessible(): void
    {
        $response = $this->actingAs($this->dinsosUser)->get('/dinsos/riwayat');
        $response->assertStatus(200);
        $response->assertSee('Risalah Sidang & Audit Trail');
    }

    public function test_dinsos_rekomendasi_preview_accessible(): void
    {
        $rekomendasi = SuratRekomendasi::first();
        if ($rekomendasi) {
            $response = $this->actingAs($this->dinsosUser)->get("/dinsos/rekomendasi/{$rekomendasi->id}/preview");
            $response->assertStatus(200);
            $response->assertSee('PEMERINTAH KABUPATEN CIREBON');
            $response->assertSee('JAMKESDA');
        }
    }

    public function test_dinsos_rekomendasi_download_docx(): void
    {
        $rekomendasi = SuratRekomendasi::first();
        if ($rekomendasi) {
            $response = $this->actingAs($this->dinsosUser)->get("/dinsos/rekomendasi/{$rekomendasi->id}/unduh-docx");
            $response->assertStatus(200);
            $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        }
    }

    public function test_public_rekomendasi_verification_accessible(): void
    {
        $rekomendasi = SuratRekomendasi::first();
        if ($rekomendasi) {
            $urlEncoded = urlencode($rekomendasi->nomor_surat);
            $response = $this->get("/verifikasi-rekomendasi/{$urlEncoded}");
            $response->assertStatus(200);
            $response->assertSee('VALIDASI KEASLIAN REKOMENDASI JAMKESDA');
        }
    }
}
