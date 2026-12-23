<?php

namespace App\Http\Controllers\Puskesos;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puskesos\Concerns\ResolvesPuskesosContext;
use App\Models\StatusHistory;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    use ResolvesPuskesosContext;

    /**
     * Tampilkan riwayat audit trail aktivitas dan perubahan status di wilayah desa tugas
     */
    public function index(Request $request)
    {
        $adminPuskesos = $this->resolveAdminPuskesos();
        $desaId = $adminPuskesos->desa_kelurahan_id;
        $desa = $adminPuskesos->desaKelurahan;

        $query = StatusHistory::with(['pengajuan.dataPasien', 'user'])
            ->whereHas('pengajuan', function ($q) use ($desaId) {
                $q->where('desa_kelurahan_id', $desaId);
            });

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('catatan', 'like', "%{$search}%")
                    ->orWhereHas('pengajuan', function ($qp) use ($search) {
                        $qp->where('nomor_pengajuan', 'like', "%{$search}%")
                            ->orWhereHas('dataPasien', function ($qpas) use ($search) {
                                $qpas->where('nama_pasien', 'like', "%{$search}%")
                                    ->orWhere('nik_pasien', 'like', "%{$search}%");
                            });
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status_baru', $request->status);
        }

        if ($request->filled('dari_tanggal')) {
            $query->whereDate('created_at', '>=', $request->dari_tanggal);
        }

        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('created_at', '<=', $request->sampai_tanggal);
        }

        $histories = $query->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('puskesos.riwayat.index', compact('histories', 'desa'));
    }
}
