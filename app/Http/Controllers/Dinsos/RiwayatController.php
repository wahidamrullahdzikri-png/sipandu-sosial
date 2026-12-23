<?php

namespace App\Http\Controllers\Dinsos;

use App\Http\Controllers\Controller;
use App\Models\StatusHistory;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    /**
     * Tampilkan Risalah Sidang & Jejak Audit Trail Tingkat Kabupaten
     */
    public function index(Request $request)
    {
        $query = StatusHistory::with(['pengajuan.dataPasien', 'pengajuan.desaKelurahan', 'user'])
            ->where('status_baru', '!=', 'draft')
            ->whereHas('pengajuan', function ($qp) {
                $qp->where('status', '!=', 'draft');
            });

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->whereHas('pengajuan', function ($qp) use ($search) {
                    $qp->where('nomor_pengajuan', 'like', "%{$search}%")
                        ->orWhereHas('dataPasien', function ($qdp) use ($search) {
                            $qdp->where('nama_pasien', 'like', "%{$search}%")
                                ->orWhere('nik_pasien', 'like', "%{$search}%");
                        });
                })->orWhere('catatan', 'like', "%{$search}%");
            });
        }

        $histories = $query->latest('created_at')->paginate(20)->withQueryString();

        return view('dinsos.riwayat.index', compact('histories'));
    }
}
