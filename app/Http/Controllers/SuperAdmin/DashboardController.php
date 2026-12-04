<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasLog;
use App\Models\DesaKelurahan;
use App\Models\Pengajuan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total_pengguna' => User::count(),
            'total_masyarakat' => User::where('role', 'masyarakat')->count(),
            'total_puskesos' => User::where('role', 'puskesos')->count(),
            'total_dinsos' => User::where('role', 'dinsos')->count(),
            'total_superadmin' => User::where('role', 'superadmin')->count(),
            'total_desa' => DesaKelurahan::where('is_active', true)->count(),
            'total_pengajuan' => Pengajuan::count(),
            'pengajuan_proses' => Pengajuan::whereIn('status', [
                'menunggu_verifikasi_desa', 'proses_surat_desa', 'diteruskan_ke_dinsos', 'menunggu_verifikasi_dinsos',
            ])->count(),
            'pengajuan_perbaikan' => Pengajuan::whereIn('status', ['perbaikan_desa', 'perbaikan_dinsos'])->count(),
            'pengajuan_selesai' => Pengajuan::where('status', 'selesai')->count(),
            'pengajuan_ditolak' => Pengajuan::where('status', 'ditolak')->count(),
        ];

        $recentPengajuans = Pengajuan::with(['dataPasien', 'desaKelurahan', 'user'])
            ->latest()
            ->take(6)
            ->get();

        $recentLogs = AktivitasLog::with('user')
            ->latest('created_at')
            ->take(8)
            ->get();

        return view('superadmin.dashboard', compact('user', 'stats', 'recentPengajuans', 'recentLogs'));
    }
}
