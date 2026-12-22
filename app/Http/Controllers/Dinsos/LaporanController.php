<?php

namespace App\Http\Controllers\Dinsos;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    /**
     * Tampilkan Halaman Rekapitulasi & Laporan Linjamsos
     */
    public function index(Request $request)
    {
        $periode = $request->query('periode', 'bulan_ini');
        $dateRange = $this->resolveDateRange($periode, $request);

        // Agregat Statistik Utama
        $baseQuery = Pengajuan::whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
            ->whereNotIn('status', ['draft']);

        $summary = [
            'total_permohonan' => (clone $baseQuery)->count(),
            'total_rekomendasi' => (clone $baseQuery)->whereHas('suratRekomendasi', function ($q) {
                $q->where('status', 'terbit');
            })->count(),
            'total_urgent' => (clone $baseQuery)->where('is_urgent', true)->count(),
            'total_ditolak' => (clone $baseQuery)->where('status', 'ditolak')->count(),
            'total_perbaikan' => (clone $baseQuery)->where('status', 'perbaikan_dinsos')->count(),
            'total_proses' => (clone $baseQuery)->whereIn('status', ['diteruskan_ke_dinsos', 'menunggu_verifikasi_dinsos'])->count(),
        ];

        // Rekapitulasi per Kecamatan
        $rekapKecamatan = Pengajuan::select(
            'desa_kelurahans.kecamatan',
            DB::raw('count(distinct pengajuans.id) as total'),
            DB::raw('count(distinct case when surat_rekomendasis.id is not null then pengajuans.id end) as terbit')
        )
            ->join('desa_kelurahans', 'pengajuans.desa_kelurahan_id', '=', 'desa_kelurahans.id')
            ->leftJoin('surat_rekomendasis', function ($join) {
                $join->on('pengajuans.id', '=', 'surat_rekomendasis.pengajuan_id')
                    ->where('surat_rekomendasis.status', '=', 'terbit');
            })
            ->whereBetween('pengajuans.created_at', [$dateRange['start'], $dateRange['end']])
            ->whereNotIn('pengajuans.status', ['draft'])
            ->groupBy('desa_kelurahans.kecamatan')
            ->orderByDesc('total')
            ->get();

        // Rekapitulasi per Rumah Sakit
        $rekapRs = Pengajuan::select(
            'data_pasiens.nama_rumah_sakit',
            DB::raw('count(distinct pengajuans.id) as total'),
            DB::raw('count(distinct case when surat_rekomendasis.id is not null then pengajuans.id end) as terbit')
        )
            ->join('data_pasiens', 'pengajuans.id', '=', 'data_pasiens.pengajuan_id')
            ->leftJoin('surat_rekomendasis', function ($join) {
                $join->on('pengajuans.id', '=', 'surat_rekomendasis.pengajuan_id')
                    ->where('surat_rekomendasis.status', '=', 'terbit');
            })
            ->whereBetween('pengajuans.created_at', [$dateRange['start'], $dateRange['end']])
            ->whereNotIn('pengajuans.status', ['draft'])
            ->groupBy('data_pasiens.nama_rumah_sakit')
            ->orderByDesc('total')
            ->get();

        return view('dinsos.laporan.index', compact('summary', 'rekapKecamatan', 'rekapRs', 'periode', 'dateRange'));
    }

    /**
     * Ekspor Laporan Rekapitulasi ke file CSV
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $hasPengajuanFilters = $request->hasAny([
            'q', 'kecamatan', 'desa_id', 'rumah_sakit', 'desil',
            'status', 'urgent_only', 'tanggal_mulai', 'tanggal_akhir',
        ]);

        $query = Pengajuan::with(['dataPasien', 'dataPemohon', 'desaKelurahan', 'infoSosial', 'suratRekomendasi'])
            ->whereNotIn('status', ['draft'])
            ->filterDinsos($request);

        if ($request->filled('periode') || ! $hasPengajuanFilters) {
            $periode = $request->query('periode', 'bulan_ini');
            $dateRange = $this->resolveDateRange($periode, $request);
            $query->whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);
        }

        $pengajuans = $query->orderBy('created_at', 'asc')->get();

        $fileName = 'Laporan_Rekapitulasi_JAMKESDA_'.date('Ymd_His').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($pengajuans) {
            $handle = fopen('php://output', 'w');
            // Menulis UTF-8 BOM agar Excel menampilkan huruf/karakter dengan benar
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header kolom
            fputcsv($handle, [
                'No.',
                'No. Registrasi',
                'Tanggal Masuk',
                'Nama Pasien',
                'NIK Pasien',
                'Desa / Kelurahan',
                'Kecamatan',
                'Rumah Sakit Rujukan',
                'Tgl Mulai Rawat',
                'Status DTSEN',
                'Status Berkas',
                'No. Rekomendasi Dinsos',
                'Kedaruratan',
            ]);

            foreach ($pengajuans as $idx => $p) {
                fputcsv($handle, [
                    $idx + 1,
                    $p->nomor_pengajuan,
                    $p->created_at->format('Y-m-d H:i'),
                    $p->dataPasien->nama_pasien ?? '-',
                    "'".($p->dataPasien->nik_pasien ?? '-'),
                    $p->desaKelurahan->nama_desa ?? '-',
                    $p->desaKelurahan->kecamatan ?? '-',
                    $p->dataPasien->nama_rumah_sakit ?? '-',
                    $p->dataPasien->tanggal_rawat_inap?->format('Y-m-d') ?? '-',
                    $p->infoSosial?->desil_label ?? '-',
                    $p->status_label,
                    $p->suratRekomendasi?->nomor_surat ?? '-',
                    $p->is_urgent ? 'YA (URGENT)' : 'TIDAK',
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Cetak Lembaran Broadsheet Berita Rekapitulasi Resmi
     */
    public function cetakLaporan(Request $request)
    {
        $periode = $request->query('periode', 'bulan_ini');
        $dateRange = $this->resolveDateRange($periode, $request);

        $pengajuans = Pengajuan::with(['dataPasien', 'dataPemohon', 'desaKelurahan', 'suratRekomendasi'])
            ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
            ->whereNotIn('status', ['draft'])
            ->orderBy('created_at', 'asc')
            ->get();

        return view('dinsos.laporan.cetak', compact('pengajuans', 'periode', 'dateRange'));
    }

    /**
     * Helper menentukan tanggal mulai & akhir berdasarkan filter periode
     */
    private function resolveDateRange(string $periode, Request $request): array
    {
        $now = Carbon::now();

        return match ($periode) {
            'hari_ini' => ['start' => $now->copy()->startOfDay(), 'end' => $now->copy()->endOfDay()],
            'minggu_ini' => ['start' => $now->copy()->startOfWeek(), 'end' => $now->copy()->endOfWeek()],
            'bulan_ini' => ['start' => $now->copy()->startOfMonth(), 'end' => $now->copy()->endOfMonth()],
            'tahun_ini' => ['start' => $now->copy()->startOfYear(), 'end' => $now->copy()->endOfYear()],
            'kustom' => [
                'start' => $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : $now->copy()->startOfMonth(),
                'end' => $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : $now->copy()->endOfDay(),
            ],
            default => ['start' => $now->copy()->startOfMonth(), 'end' => $now->copy()->endOfMonth()],
        };
    }
}
