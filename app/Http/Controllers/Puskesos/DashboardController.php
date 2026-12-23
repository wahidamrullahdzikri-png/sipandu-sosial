<?php

namespace App\Http\Controllers\Puskesos;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puskesos\Concerns\ResolvesPuskesosContext;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    use ResolvesPuskesosContext;

    /**
     * Tampilkan halaman Dashboard Admin Puskesos Desa
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $adminPuskesos = $this->resolveAdminPuskesos();

        $desaId = $adminPuskesos->desa_kelurahan_id;
        $desa = $adminPuskesos->desaKelurahan;

        // Metrik antrean desa (kecualikan draft warga)
        $baseQuery = Pengajuan::where('desa_kelurahan_id', $desaId)
            ->where('status', '!=', 'draft');

        $stats = [
            'menunggu_verifikasi' => (clone $baseQuery)->where('status', 'menunggu_verifikasi_desa')->count(),
            'urgent_count' => (clone $baseQuery)->where('is_urgent', true)->whereNotIn('status', ['selesai', 'ditolak', 'draft'])->count(),
            'proses_surat' => (clone $baseQuery)->where('status', 'proses_surat_desa')->count(),
            'perbaikan_warga' => (clone $baseQuery)->where('status', 'perbaikan_desa')->count(),
            'diteruskan' => (clone $baseQuery)->whereIn('status', ['diteruskan_ke_dinsos', 'menunggu_verifikasi_dinsos', 'disetujui', 'selesai'])->count(),
            'total_pengajuan' => (clone $baseQuery)->count(),
        ];

        // Antrean verifikasi prioritas (menunggu verifikasi desa & proses surat desa)
        $antreanTerbaru = Pengajuan::with(['dataPasien', 'dataPemohon', 'infoSosial'])
            ->where('desa_kelurahan_id', $desaId)
            ->whereIn('status', ['menunggu_verifikasi_desa', 'proses_surat_desa', 'perbaikan_desa'])
            ->orderByDesc('is_urgent')
            ->orderByDesc('created_at')
            ->take(8)
            ->get();

        // Riwayat berkas terakhir yang diteruskan / selesai
        $berkasDiteruskan = Pengajuan::with(['dataPasien', 'suratRekomendasi'])
            ->where('desa_kelurahan_id', $desaId)
            ->whereIn('status', ['diteruskan_ke_dinsos', 'disetujui', 'selesai'])
            ->orderByDesc('updated_at')
            ->take(5)
            ->get();

        return view('puskesos.dashboard', compact('user', 'adminPuskesos', 'desa', 'stats', 'antreanTerbaru', 'berkasDiteruskan'));
    }
}
