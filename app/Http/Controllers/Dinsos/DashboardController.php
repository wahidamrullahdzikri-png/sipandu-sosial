<?php

namespace App\Http\Controllers\Dinsos;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Tampilkan Meja Redaksi & Dashboard Linjamsos Dinas Sosial
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $adminDinsos = $user->adminDinsos;

        // Warta Angka (Lead Statistics)
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        $stats = [
            'menunggu_verifikasi' => Pengajuan::whereIn('status', ['diteruskan_ke_dinsos', 'menunggu_verifikasi_dinsos'])->count(),
            'urgent_hari_ini' => Pengajuan::where('is_urgent', true)->whereIn('status', ['diteruskan_ke_dinsos', 'menunggu_verifikasi_dinsos'])->count(),
            'rekomendasi_bulan' => Pengajuan::whereIn('status', ['disetujui', 'selesai'])->where('updated_at', '>=', $thisMonth)->count(),
            'perbaikan_dinsos' => Pengajuan::where('status', 'perbaikan_dinsos')->count(),
            'total_ditolak' => Pengajuan::where('status', 'ditolak')->count(),
            'total_masuk_kab' => Pengajuan::whereNotIn('status', ['draft', 'menunggu_verifikasi_desa'])->count(),
        ];

        // Front-Page Inflow Grid: Permohonan Masuk dari Desa (Prioritaskan yang menunggu telaah Dinsos & Kasus Mendesak)
        $berkasPrioritas = Pengajuan::with(['dataPasien', 'dataPemohon', 'desaKelurahan', 'infoSosial'])
            ->whereNotIn('status', ['draft', 'selesai', 'ditolak'])
            ->orderByRaw("
                CASE 
                    WHEN status IN ('diteruskan_ke_dinsos', 'menunggu_verifikasi_dinsos') THEN 1
                    WHEN is_urgent = 1 THEN 2
                    WHEN status = 'perbaikan_dinsos' THEN 3
                    WHEN status = 'proses_surat_desa' THEN 4
                    ELSE 5
                END
            ")
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        // Jika tidak ada berkas dalam antrean aktif, tampilkan berkas-berkas terkini agar meja kerja verifikator tetap terisi
        if ($berkasPrioritas->isEmpty()) {
            $berkasPrioritas = Pengajuan::with(['dataPasien', 'dataPemohon', 'desaKelurahan', 'infoSosial'])
                ->whereNotIn('status', ['draft'])
                ->latest()
                ->take(8)
                ->get();
        }

        // Keputusan Sidang & Rekomendasi Terakhir
        $putusanTerakhir = Pengajuan::with(['dataPasien', 'desaKelurahan', 'suratRekomendasi'])
            ->whereIn('status', ['disetujui', 'selesai', 'ditolak', 'perbaikan_dinsos'])
            ->orderByDesc('updated_at')
            ->take(6)
            ->get();

        return view('dinsos.dashboard', compact('user', 'adminDinsos', 'stats', 'berkasPrioritas', 'putusanTerakhir'));
    }
}
