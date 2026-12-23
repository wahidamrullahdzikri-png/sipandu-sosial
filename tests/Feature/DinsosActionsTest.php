<?php

namespace Tests\Feature;

use App\Models\Pengajuan;
use App\Models\SuratRekomendasi;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DinsosActionsTest extends TestCase
{
    use DatabaseTransactions;

    protected User $dinsosUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);
        $this->dinsosUser = User::where('role', 'dinsos')->first();
    }

    public function test_dinsos_can_approve_putusan(): void
    {
        $pengajuan = Pengajuan::whereIn('status', ['diteruskan_ke_dinsos', 'menunggu_verifikasi_dinsos'])->first();
        if (! $pengajuan) {
            $pengajuan = Pengajuan::first();
        }

        $response = $this->actingAs($this->dinsosUser)->post("/dinsos/pengajuan/{$pengajuan->id}/putusan", [
            'putusan' => 'setuju',
            'catatan_dinsos' => 'Berkas valid dan kelaikan jaminan disetujui.',
        ]);

        $response->assertRedirect(route('dinsos.rekomendasi.create', $pengajuan->id));
        $this->assertDatabaseHas('pengajuans', [
            'id' => $pengajuan->id,
            'status' => 'disetujui',
        ]);
    }

    public function test_dinsos_can_reject_putusan(): void
    {
        $pengajuan = Pengajuan::whereIn('status', ['diteruskan_ke_dinsos', 'menunggu_verifikasi_dinsos'])
            ->latest('id')
            ->firstOrFail();

        $response = $this->actingAs($this->dinsosUser)->post("/dinsos/pengajuan/{$pengajuan->id}/putusan", [
            'putusan' => 'tolak',
            'alasan_penolakan' => 'Peserta terbukti memiliki jaminan BPJS Mandiri aktif.',
            'catatan_dinsos' => 'Ditolak sesuai Perbup Cirebon.',
        ]);

        $response->assertRedirect(route('dinsos.pengajuan.show', $pengajuan->id));
        $this->assertDatabaseHas('pengajuans', [
            'id' => $pengajuan->id,
            'status' => 'ditolak',
            'alasan_penolakan' => 'Peserta terbukti memiliki jaminan BPJS Mandiri aktif.',
        ]);
    }

    public function test_dinsos_can_issue_rekomendasi(): void
    {
        $pengajuan = Pengajuan::first();

        $nomorSurat = '460 / 999 / LINJAMSOS / XI / 2026';

        $response = $this->actingAs($this->dinsosUser)->post("/dinsos/pengajuan/{$pengajuan->id}/rekomendasi", [
            'nomor_surat' => $nomorSurat,
            'tanggal_surat' => date('Y-m-d'),
            'pejabat_nama' => 'Drs. HAFIDZ ISWAHYUDI, M.Si.',
            'pejabat_nip' => '19711017 199101 1 003',
            'pejabat_pangkat' => 'Pembina Utama Muda',
            'catatan' => 'Rekomendasi diuji coba.',
        ]);

        $surat = SuratRekomendasi::where('nomor_surat', $nomorSurat)->first();
        $this->assertNotNull($surat);

        $response->assertRedirect(route('dinsos.rekomendasi.preview', $surat->id));
        $this->assertDatabaseHas('pengajuans', [
            'id' => $pengajuan->id,
            'status' => 'selesai',
        ]);
    }

    public function test_dinsos_export_csv(): void
    {
        $response = $this->actingAs($this->dinsosUser)->get('/dinsos/laporan/export-csv');
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}
