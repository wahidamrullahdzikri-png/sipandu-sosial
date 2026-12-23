<?php

namespace App\Http\Controllers\Puskesos;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puskesos\Concerns\ResolvesPuskesosContext;
use App\Models\AktivitasLog;
use App\Models\Pengajuan;
use App\Models\StatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PenerusanController extends Controller
{
    use ResolvesPuskesosContext;

    /**
     * Teruskan berkas pengajuan lengkap dengan 3 surat desa ke Dinas Sosial
     */
    public function teruskan(Request $request, $id)
    {
        $user = Auth::user();
        $adminPuskesos = $this->resolveAdminPuskesos();
        $desaId = $adminPuskesos->desa_kelurahan_id;

        $pengajuan = Pengajuan::with('suratAdministrasis')
            ->where('desa_kelurahan_id', $desaId)
            ->findOrFail($id);

        if ($pengajuan->status !== 'proses_surat_desa') {
            return back()->with('error', 'Berkas hanya dapat diteruskan ke Dinas Sosial apabila berstatus Pembuatan Surat Desa.');
        }

        // Periksa kelengkapan 3 surat desa yang wajib berstatus final dan memiliki file scan valid
        $requiredJenis = [
            'surat_permohonan' => 'Surat Permohonan Rekomendasi',
            'sktm' => 'SKTM Desa',
            'sptjm' => 'SPTJM Kuwu/Lurah',
        ];
        $suratByJenis = $pengajuan->suratAdministrasis->keyBy('jenis_surat');
        $belumLengkap = [];

        foreach ($requiredJenis as $jenisKey => $label) {
            $surat = $suratByJenis->get($jenisKey);
            $hasValidFile = $surat
                && $surat->status === 'final'
                && ! empty($surat->path_final)
                && Storage::disk('local')->exists($surat->path_final);

            if (! $hasValidFile) {
                $belumLengkap[] = $label;
            }
        }

        if ($belumLengkap !== []) {
            return back()->with(
                'error',
                'Berkas belum dapat diteruskan ke Dinas Sosial. Dokumen berikut wajib berstatus final dan memiliki file scan bertanda tangan yang valid: '.implode(', ', $belumLengkap).'.'
            );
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
