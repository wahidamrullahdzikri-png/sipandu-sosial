<?php

namespace App\Http\Controllers\Dinsos;

use App\Http\Controllers\Controller;
use App\Models\DesaKelurahan;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanController extends Controller
{
    /**
     * Tampilkan Meja Pemeriksaan Berkas Masuk Seluruh Kabupaten
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Pengajuan::with(['dataPasien', 'dataPemohon', 'desaKelurahan', 'infoSosial', 'suratAdministrasis'])
            ->whereNotIn('status', ['draft']); // Hanya berkas yang sudah diajukan

        // Filter Wilayah: Kecamatan
        if ($request->filled('kecamatan')) {
            $kecamatan = $request->kecamatan;
            $query->whereHas('desaKelurahan', function ($q) use ($kecamatan) {
                $q->where('kecamatan', $kecamatan);
            });
        }

        // Filter Wilayah: Desa
        if ($request->filled('desa_id')) {
            $query->where('desa_kelurahan_id', $request->desa_id);
        }

        // Filter Fasilitas Kesehatan / RS
        if ($request->filled('rumah_sakit')) {
            $rs = $request->rumah_sakit;
            $query->whereHas('dataPasien', function ($qp) use ($rs) {
                $qp->where('nama_rumah_sakit', 'like', "%{$rs}%");
            });
        }

        // Filter Desil DTSEN
        if ($request->filled('desil')) {
            $desil = $request->desil;
            if ($desil === 'prioritas_1_5') {
                $query->whereHas('infoSosial', function ($qi) {
                    $qi->whereIn('status_dtsen', ['desil_1', 'desil_2', 'desil_3', 'desil_4', 'desil_5']);
                });
            } elseif ($desil === 'desil_6_10') {
                $query->whereHas('infoSosial', function ($qi) {
                    $qi->whereIn('status_dtsen', ['desil_6', 'desil_7', 'desil_8', 'desil_9', 'desil_10']);
                });
            } else {
                $query->whereHas('infoSosial', function ($qi) use ($desil) {
                    $qi->where('status_dtsen', $desil);
                });
            }
        }

        // Filter Status Berkas
        if ($request->filled('status') && $request->status !== 'semua') {
            $status = $request->status;
            if ($status === 'menunggu_verifikasi') {
                $query->whereIn('status', ['diteruskan_ke_dinsos', 'menunggu_verifikasi_dinsos']);
            } elseif ($status === 'rekomendasi_terbit') {
                $query->whereIn('status', ['disetujui', 'selesai']);
            } else {
                $query->where('status', $status);
            }
        }

        // Filter Kasus Kedaruratan (Urgent Only)
        if ($request->boolean('urgent_only')) {
            $query->where('is_urgent', true);
        }

        // Filter Rentang Tanggal
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        // Pencarian Kata Kunci
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_pengajuan', 'like', "%{$search}%")
                    ->orWhereHas('dataPasien', function ($qp) use ($search) {
                        $qp->where('nama_pasien', 'like', "%{$search}%")
                            ->orWhere('nik_pasien', 'like', "%{$search}%")
                            ->orWhere('nama_rumah_sakit', 'like', "%{$search}%");
                    })
                    ->orWhereHas('desaKelurahan', function ($qd) use ($search) {
                        $qd->where('nama_desa', 'like', "%{$search}%")
                            ->orWhere('kecamatan', 'like', "%{$search}%");
                    });
            });
        }

        // Opsi Dropdown Filter
        $daftarKecamatan = DesaKelurahan::where('is_active', true)
            ->distinct()
            ->orderBy('kecamatan')
            ->pluck('kecamatan');

        $daftarDesa = $request->filled('kecamatan')
            ? DesaKelurahan::where('kecamatan', $request->kecamatan)->orderBy('nama_desa')->get()
            : collect();

        $pengajuans = $query->orderByDesc('is_urgent')
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('dinsos.pengajuan.index', compact('pengajuans', 'daftarKecamatan', 'daftarDesa'));
    }

    /**
     * Tampilkan Lembar Telaah Yuridis & Dokumen Pengajuan
     */
    public function show($id)
    {
        $pengajuan = Pengajuan::with([
            'dataPasien',
            'dataPemohon',
            'infoSosial',
            'desaKelurahan',
            'dokumenPengajuans.pemeriksaans',
            'suratAdministrasis',
            'suratRekomendasi',
            'statusHistories.user',
        ])->findOrFail($id);

        $suratDesa = $pengajuan->suratAdministrasis->keyBy('jenis_surat');

        return view('dinsos.pengajuan.show', compact('pengajuan', 'suratDesa'));
    }
}
