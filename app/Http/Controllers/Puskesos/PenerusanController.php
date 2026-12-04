<?php

namespace App\Http\Controllers\Puskesos;

use App\Http\Controllers\Controller;
use App\Models\AktivitasLog;
use App\Models\Pengajuan;
use App\Models\StatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenerusanController extends Controller
{
    /**
     * Teruskan berkas pengajuan lengkap dengan 3 surat desa ke Dinas Sosial
     */
    public function teruskan(Request $request, $id)
    {
        $user = Auth::user();
        $adminPuskesos = $user->adminPuskesos;
        $desaId = $adminPuskesos->desa_kelurahan_id;

        $pengajuan = Pengajuan::with('suratAdministrasis')
            ->where('desa_kelurahan_id', $desaId)
            ->findOrFail($id);

        // Periksa kelengkapan 3 surat desa
        $suratCount = $pengajuan->suratAdministrasis()->count();
        if ($suratCount < 3) {
            return back()->with('error', 'Berkas belum dapat diteruskan ke Dinas Sosial. Seluruh 3 Dokumen Administrasi Desa (Surat Permohonan Kuwu, SKTM, dan SPTJM) wajib dilengkapi terlebih dahulu.');
        }

        DB::beginTransaction();

        try {
            $statusLama = $pengajuan->status;
            $statusBaru = 'diteruskan_ke_dinsos';

            $pengajuan->update([
                'status' => $statusBaru,
            ]);

            StatusHistory::create([
                'pengajuan_id' => $pengajuan->id,
                'status_lama' => $statusLama,
                'status_baru' => $statusBaru,
                'catatan' => 'Berkas lengkap dan 3 dokumen administrasi desa resmi diserahkan ke Dinas Sosial Kabupaten Cirebon.',
                'changed_by' => $user->id,
                'created_at' => now(),
            ]);

            AktivitasLog::catat(
                aksi: 'teruskan_ke_dinsos',
                keterangan: "Puskesos menyerahkan berkas {$pengajuan->nomor_pengajuan} ke Dinas Sosial Kab. Cirebon.",
                model: $pengajuan
            );

            DB::commit();

            return redirect()->route('puskesos.pengajuan.show', $pengajuan->id)
                ->with('success', 'Berkas permohonan berhasil diteruskan ke Dinas Sosial Kabupaten Cirebon untuk audit yuridis final.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal meneruskan berkas: '.$e->getMessage());
        }
    }
}
