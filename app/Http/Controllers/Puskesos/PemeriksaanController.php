<?php

namespace App\Http\Controllers\Puskesos;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puskesos\Concerns\ResolvesPuskesosContext;
use App\Models\AktivitasLog;
use App\Models\DokumenPengajuan;
use App\Models\PemeriksaanDokumen;
use App\Models\Pengajuan;
use App\Models\StatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PemeriksaanController extends Controller
{
    use ResolvesPuskesosContext;

    /**
     * Simpan hasil telaah & verifikasi dokumen berkas pengajuan
     */
    public function putusan(Request $request, $id)
    {
        $user = Auth::user();
        $adminPuskesos = $this->resolveAdminPuskesos();
        $desaId = $adminPuskesos->desa_kelurahan_id;

        $pengajuan = Pengajuan::where('desa_kelurahan_id', $desaId)->findOrFail($id);

        if (! in_array($pengajuan->status, ['menunggu_verifikasi_desa', 'perbaikan_desa', 'proses_surat_desa'], true)) {
            return back()->with('error', 'Berkas ini sudah berada di luar tahap verifikasi desa sehingga keputusan tidak dapat diubah.');
        }

        $request->validate([
            'keputusan' => ['required', 'in:setujui,minta_perbaikan'],
            'catatan_desa' => ['nullable', 'string'],
            'pemeriksaan' => ['nullable', 'array'],
            'pemeriksaan.*.status' => ['nullable', 'in:sesuai,perlu_diperbaiki,tidak_sesuai,tidak_terbaca'],
            'pemeriksaan.*.catatan' => ['nullable', 'string', 'max:500'],
        ]);

        DB::beginTransaction();

        try {
            $adaDokumenDitolak = false;

            // 1. Simpan pemeriksaan per dokumen
            if ($request->has('pemeriksaan')) {
                foreach ($request->pemeriksaan as $dokumenId => $dataPemeriksaan) {
                    $dokumen = DokumenPengajuan::where('pengajuan_id', $pengajuan->id)->find($dokumenId);
                    if ($dokumen) {
                        $hasil = $dataPemeriksaan['status'] ?? 'sesuai';
                        $catatan = $dataPemeriksaan['catatan'] ?? null;

                        if (in_array($hasil, ['perlu_diperbaiki', 'tidak_sesuai', 'tidak_terbaca'])) {
                            $adaDokumenDitolak = true;
                        }

                        // Update status dokumen pengajuan
                        $dokumen->update([
                            'status_dokumen' => $hasil,
                            'catatan_dokumen' => $catatan,
                        ]);

                        // Catat ke tabel pemeriksaan_dokumens
                        PemeriksaanDokumen::create([
                            'pengajuan_id' => $pengajuan->id,
                            'dokumen_id' => $dokumen->id,
                            'pemeriksa_id' => $user->id,
                            'role_pemeriksa' => 'puskesos',
                            'hasil' => $hasil,
                            'catatan' => $catatan,
                        ]);
                    }
                }
            }

            // 2. Tentukan status baru pengajuan
            $statusLama = $pengajuan->status;
            $keputusan = $request->keputusan;

            if ($keputusan === 'minta_perbaikan' || $adaDokumenDitolak) {
                $statusBaru = 'perbaikan_desa';
                $pesanSukses = 'Berkas dikembalikan ke pemohon untuk perbaikan dokumen.';
            } else {
                $statusBaru = 'proses_surat_desa';
                $pesanSukses = 'Semua dokumen telah diverifikasi dan disetujui. Silakan lanjutkan pembuatan 3 Surat Administrasi Desa.';
            }

            // 3. Update master pengajuan
            $pengajuan->update([
                'status' => $statusBaru,
                'catatan_desa' => $request->catatan_desa,
            ]);

            // 4. Catat histori status
            StatusHistory::create([
                'pengajuan_id' => $pengajuan->id,
                'status_lama' => $statusLama,
                'status_baru' => $statusBaru,
                'catatan' => $request->catatan_desa ?: ($statusBaru === 'proses_surat_desa' ? 'Dokumen persyaratan dinyatakan valid oleh Admin Puskesos.' : 'Terdapat dokumen yang perlu diperbaiki warga.'),
                'changed_by' => $user->id,
                'created_at' => now(),
            ]);

            // 5. Catat aktivitas log
            AktivitasLog::catat(
                aksi: 'verifikasi_puskesos',
                keterangan: "Puskesos menetapkan putusan verifikasi berkas {$pengajuan->nomor_pengajuan} ke status {$statusBaru}.",
                model: $pengajuan
            );

            DB::commit();

            if ($statusBaru === 'proses_surat_desa') {
                return redirect()->route('puskesos.surat.index', $pengajuan->id)->with('success', $pesanSukses);
            }

            return redirect()->route('puskesos.pengajuan.show', $pengajuan->id)->with('warning', $pesanSukses);

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Terjadi kesalahan saat memproses keputusan verifikasi: '.$e->getMessage());
        }
    }
}
