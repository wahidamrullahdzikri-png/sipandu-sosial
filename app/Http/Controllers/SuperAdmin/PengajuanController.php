<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\DesaKelurahan;
use App\Models\DokumenPengajuan;
use App\Models\Pengajuan;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    /**
     * Monitoring seluruh permohonan JAMKESDA di Kabupaten Cirebon.
     */
    public function index(Request $request)
    {
        $query = Pengajuan::with(['dataPasien', 'dataPemohon', 'desaKelurahan', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('desa_id')) {
            $query->where('desa_kelurahan_id', $request->desa_id);
        }

        if ($request->filled('kecamatan')) {
            $query->whereHas('desaKelurahan', function ($q) use ($request) {
                $q->where('kecamatan', $request->kecamatan);
            });
        }

        if ($request->filled('urgent')) {
            $query->where('is_urgent', true);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_pengajuan', 'like', "%{$search}%")
                    ->orWhereHas('dataPasien', function ($qp) use ($search) {
                        $qp->where('nama_pasien', 'like', "%{$search}%")
                            ->orWhere('nik_pasien', 'like', "%{$search}%")
                            ->orWhere('nama_rumah_sakit', 'like', "%{$search}%");
                    });
            });
        }

        $pengajuans = $query->latest()->paginate(15)->withQueryString();

        $desas = DesaKelurahan::where('is_active', true)->orderBy('nama_desa')->get();
        $kecamatans = DesaKelurahan::distinct()->orderBy('kecamatan')->pluck('kecamatan');

        $stats = [
            'total' => Pengajuan::count(),
            'desa' => Pengajuan::whereIn('status', ['menunggu_verifikasi_desa', 'proses_surat_desa'])->count(),
            'dinsos' => Pengajuan::whereIn('status', ['diteruskan_ke_dinsos', 'menunggu_verifikasi_dinsos'])->count(),
            'selesai' => Pengajuan::where('status', 'selesai')->count(),
            'perbaikan' => Pengajuan::whereIn('status', ['perbaikan_desa', 'perbaikan_dinsos'])->count(),
        ];

        return view('superadmin.pengajuan.index', compact('pengajuans', 'desas', 'kecamatans', 'stats'));
    }

    /**
     * Tampilkan detail permohonan lengkap dari kacamata Super Admin.
     */
    public function show(int $id)
    {
        $pengajuan = Pengajuan::with([
            'desaKelurahan',
            'dataPemohon',
            'dataPasien',
            'infoSosial',
            'dokumenPengajuans.pemeriksaans.pemeriksa',
            'statusHistories.user',
            'suratAdministrasis',
            'suratRekomendasi',
        ])->findOrFail($id);

        $jenisDokumen = DokumenPengajuan::getJenisDokumenMasyarakat();

        return view('superadmin.pengajuan.show', compact('pengajuan', 'jenisDokumen'));
    }
}
