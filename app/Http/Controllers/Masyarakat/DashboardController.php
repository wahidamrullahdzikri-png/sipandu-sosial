<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'total' => Pengajuan::where('user_id', $user->id)->count(),
            'diproses' => Pengajuan::where('user_id', $user->id)
                ->whereIn('status', [
                    'menunggu_verifikasi_desa',
                    'proses_surat_desa',
                    'diteruskan_ke_dinsos',
                    'menunggu_verifikasi_dinsos',
                    'disetujui',
                ])->count(),
            'perbaikan' => Pengajuan::where('user_id', $user->id)
                ->whereIn('status', ['perbaikan_desa', 'perbaikan_dinsos'])
                ->count(),
            'selesai' => Pengajuan::where('user_id', $user->id)
                ->where('status', 'selesai')
                ->count(),
            'draft' => Pengajuan::where('user_id', $user->id)
                ->where('status', 'draft')
                ->count(),
        ];

        $recentPengajuans = Pengajuan::with(['dataPasien', 'desaKelurahan'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('masyarakat.dashboard', compact('user', 'stats', 'recentPengajuans'));
    }
}
