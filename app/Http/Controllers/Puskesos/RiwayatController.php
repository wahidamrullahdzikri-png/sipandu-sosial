<?php

namespace App\Http\Controllers\Puskesos;

use App\Http\Controllers\Controller;
use App\Models\StatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    /**
     * Tampilkan riwayat audit trail aktivitas dan perubahan status di wilayah desa tugas
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $adminPuskesos = $user->adminPuskesos;
        $desaId = $adminPuskesos->desa_kelurahan_id;
        $desa = $adminPuskesos->desaKelurahan;

        // Ambil riwayat status berkas pengajuan di desa ini
        $histories = StatusHistory::with(['pengajuan.dataPasien', 'user'])
            ->whereHas('pengajuan', function ($q) use ($desaId) {
                $q->where('desa_kelurahan_id', $desaId);
            })
            ->latest('created_at')
            ->paginate(15);

        return view('puskesos.riwayat.index', compact('histories', 'desa'));
    }
}
