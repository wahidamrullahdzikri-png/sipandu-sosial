<?php

namespace App\Http\Controllers\Dinsos;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\SuratRekomendasi;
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
            'rekomendasi_bulan' => SuratRekomendasi::where('status', 'terbit')
                ->whereDate('tanggal_surat', '>=', $thisMonth->toDateString())
                ->distinct('pengajuan_id')
                ->count('pengajuan_id'),
            'perbaikan_dinsos' => Pengajuan::where('status', 'perbaikan_dinsos')->count(),
            'total_ditolak' => Pengajuan::where('status', 'ditolak')->count(),
            'total_masuk_kab' => Pengajuan::whereNotIn('status', ['draft', 'menunggu_verifikasi_desa'])->count(),
        ];

        // Front-Page Inflow Grid: Permohonan Prioritas Masuk (Urgent dan Menunggu Verifikasi Dinsos)
        $berkasPrioritas = Pengajuan::with(['dataPasien', 'dataPemohon', 'desaKelurahan', 'infoSosial'])
            ->whereIn('status', ['diteruskan_ke_dinsos', 'menunggu_verifikasi_dinsos'])
            ->orderByDesc('is_urgent')
            ->orderBy('created_at', 'asc') // FIFO agar yang lama menunggu cepat tertangani
            ->take(10)
            ->get();

        // Rangkuman Distribusi Pasien per Rumah Sakit Rujukan
        $distribusiRs = Pengajuan::select('data_pasiens.nama_rumah_sakit', DB::raw('count(*) as total'))
            ->join('data_pasiens', 'pengajuans.id', '=', 'data_pasiens.pengajuan_id')
            ->whereNotIn('pengajuans.status', ['draft', 'menunggu_verifikasi_desa'])
            ->groupBy('data_pasiens.nama_rumah_sakit')
            ->orderByDesc('total')
            ->take(6)
            ->get();

        // 5 Keputusan Sidang Terakhir
        $putusanTerakhir = Pengajuan::with(['dataPasien', 'desaKelurahan', 'suratRekomendasi'])
            ->whereIn('status', ['disetujui', 'selesai', 'ditolak', 'perbaikan_dinsos'])
            ->orderByDesc('updated_at')
            ->take(6)
            ->get();

        return view('dinsos.dashboard', compact('user', 'adminDinsos', 'stats', 'berkasPrioritas', 'distribusiRs', 'putusanTerakhir'));
    }
}
