<?php

namespace App\Http\Controllers\Dinsos;

use App\Http\Controllers\Controller;
use App\Models\AktivitasLog;
use App\Models\Pengajuan;
use App\Models\StatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VerifikasiController extends Controller
{
    /**
     * Tetapkan keputusan sidang verifikasi yuridis berkas JAMKESDA
     */
    public function putusan(Request $request, $id)
    {
        $user = Auth::user();
        $pengajuan = Pengajuan::findOrFail($id);

        if ($pengajuan->status === 'selesai') {
            return redirect()->route('dinsos.pengajuan.show', $pengajuan->id)
                ->with('error', 'Pengajuan ini sudah berstatus selesai dan keputusan tidak dapat diubah kembali.');
        }

        $request->validate([
            'putusan' => ['required', 'in:setuju,perbaikan,tolak'],
            'catatan_dinsos' => ['nullable', 'string'],
            'alasan_penolakan' => ['required_if:putusan,tolak', 'nullable', 'string', 'max:500'],
        ], [
            'putusan.required' => 'Pilihan putusan sidang wajib dipilih.',
            'putusan.in' => 'Pilihan putusan sidang tidak valid.',
            'catatan_dinsos.string' => 'Catatan telaah verifikator harus berupa teks.',
            'alasan_penolakan.required_if' => 'Dasar hukum dan alasan penolakan wajib diisi apabila permohonan ditolak.',
            'alasan_penolakan.max' => 'Alasan penolakan maksimal 500 karakter.',
        ]);

        DB::beginTransaction();

        try {
            $statusLama = $pengajuan->status;
            $putusan = $request->putusan;

            if ($putusan === 'setuju') {
                $statusBaru = 'disetujui';
                $keterangan = 'Berkas disetujui kelaikan jaminannya oleh Dinas Sosial. Lanjut ke proses penomoran Surat Rekomendasi.';
                $pesanRedirect = 'Permohonan berhasil disetujui. Silakan lengkapi nomor surat rekomendasi resmi.';
            } elseif ($putusan === 'perbaikan') {
                $statusBaru = 'perbaikan_dinsos';
                $keterangan = $request->catatan_dinsos ?: 'Berkas dikembalikan ke Puskesos Desa karena terdapat ketidaksesuaian data/dokumen.';
                $pesanRedirect = 'Berkas berhasil dikembalikan ke pihak Desa untuk klarifikasi perbaikan data.';
            } else {
                $statusBaru = 'ditolak';
                $keterangan = 'Permohonan ditolak oleh Dinas Sosial dengan dasar pertimbangan: '.$request->alasan_penolakan;
                $pesanRedirect = 'Permohonan resmi ditolak dan berita acara penolakan telah tercatat.';
            }

            $pengajuan->update([
                'status' => $statusBaru,
                'catatan_dinsos' => $request->catatan_dinsos,
                'alasan_penolakan' => $putusan === 'tolak' ? $request->alasan_penolakan : null,
            ]);

            StatusHistory::create([
                'pengajuan_id' => $pengajuan->id,
                'status_lama' => $statusLama,
                'status_baru' => $statusBaru,
                'catatan' => $keterangan,
                'changed_by' => $user->id,
                'created_at' => now(),
            ]);

            AktivitasLog::catat(
                aksi: 'putusan_sidang_dinsos',
                keterangan: "Dinas Sosial menetapkan putusan berkas {$pengajuan->nomor_pengajuan} menjadi {$statusBaru}.",
                model: $pengajuan
            );

            DB::commit();

            if ($statusBaru === 'disetujui') {
                return redirect()->route('dinsos.rekomendasi.create', $pengajuan->id)->with('success', $pesanRedirect);
            }

            return redirect()->route('dinsos.pengajuan.show', $pengajuan->id)->with('warning', $pesanRedirect);

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal memproses putusan sidang: '.$e->getMessage());
        }
    }
}
