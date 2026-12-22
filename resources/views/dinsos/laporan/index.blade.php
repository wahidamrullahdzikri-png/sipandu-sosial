@extends('layouts.dinsos')

@section('title', 'Rekapitulasi & Lembaran Laporan Linjamsos')
@section('page-title', 'Rekapitulasi & Laporan Eksekutif')
@section('page-subtitle', 'Warta Data dan Distribusi Penyerapan Rekomendasi JAMKESDA Se-Kabupaten Cirebon')

@section('header-actions')
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('dinsos.laporan.export-csv', ['periode' => $periode]) }}" class="btn-editorial btn-editorial-default">
            <span>Ekspor File CSV Data</span>
        </a>
        <a href="{{ route('dinsos.laporan.cetak', ['periode' => $periode]) }}" target="_blank" class="btn-editorial btn-editorial-primary">
            <span>Cetak Lembaran Broadsheet (A4)</span>
        </a>
    </div>
@endsection

@push('styles')
<style>
    .periode-tabs {
        display: flex;
        gap: 6px;
        margin-bottom: 22px;
        border-bottom: 2px solid var(--paper-border);
        padding-bottom: 8px;
    }

    .periode-pill {
        padding: 6px 14px;
        font-family: var(--font-mono);
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--paper-border);
        background: #ffffff;
        color: var(--ink-muted);
        text-decoration: none;
        box-shadow: 1.5px 1.5px 0 var(--paper-border);
    }

    .periode-pill.active {
        background: var(--ink-black);
        color: #ffffff;
        border-color: var(--ink-black);
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 26px;
    }

    .summary-card {
        border: 1.5px solid var(--paper-border);
        background: #ffffff;
        padding: 16px;
        box-shadow: 2px 2px 0 var(--paper-border);
    }

    .summary-label {
        font-family: var(--font-mono);
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--ink-muted);
    }

    .summary-val {
        font-family: var(--font-serif);
        font-size: 2.2rem;
        font-weight: 700;
        color: var(--ink-black);
        margin: 4px 0 2px;
    }

    .tables-split {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }

    @media (max-width: 900px) {
        .tables-split {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
    <!-- ── Filter Periode Broadsheet ── -->
    <div class="periode-tabs">
        <span style="font-family: var(--font-mono); font-size: 0.74rem; font-weight: 700; padding: 6px 10px; color: var(--ink-black); align-self: center;">
            PERIODE LAPORAN:
        </span>
        <a href="{{ route('dinsos.laporan.index', ['periode' => 'hari_ini']) }}" class="periode-pill {{ $periode === 'hari_ini' ? 'active' : '' }}">Hari Ini</a>
        <a href="{{ route('dinsos.laporan.index', ['periode' => 'minggu_ini']) }}" class="periode-pill {{ $periode === 'minggu_ini' ? 'active' : '' }}">Minggu Ini</a>
        <a href="{{ route('dinsos.laporan.index', ['periode' => 'bulan_ini']) }}" class="periode-pill {{ $periode === 'bulan_ini' ? 'active' : '' }}">Bulan Ini</a>
        <a href="{{ route('dinsos.laporan.index', ['periode' => 'tahun_ini']) }}" class="periode-pill {{ $periode === 'tahun_ini' ? 'active' : '' }}">Tahun Berjalan</a>
    </div>

    <!-- ── Kartu Ringkasan Statistik ── -->
    <div class="summary-grid">
        <div class="summary-card" style="border-top: 4px solid var(--editorial-navy);">
            <div class="summary-label">Total Permohonan Masuk</div>
            <div class="summary-val">{{ $summary['total_permohonan'] }}</div>
            <div style="font-size: 0.72rem; color: var(--ink-muted);">Seluruh berkas periode</div>
        </div>

        <div class="summary-card" style="border-top: 4px solid var(--stamp-green);">
            <div class="summary-label">Rekomendasi Terbit</div>
            <div class="summary-val" style="color: var(--stamp-green);">{{ $summary['total_rekomendasi'] }}</div>
            <div style="font-size: 0.72rem; color: var(--ink-muted);">Jaminan disetujui sah</div>
        </div>

        <div class="summary-card" style="border-top: 4px solid var(--masthead-red);">
            <div class="summary-label">Kasus Kedaruratan (Urgent)</div>
            <div class="summary-val" style="color: var(--masthead-red);">{{ $summary['total_urgent'] }}</div>
            <div style="font-size: 0.72rem; color: var(--ink-muted);">Pasien kritis / rawat darurat</div>
        </div>

        <div class="summary-card" style="border-top: 4px solid var(--stamp-amber);">
            <div class="summary-label">Dalam Perbaikan Desa</div>
            <div class="summary-val" style="color: var(--stamp-amber);">{{ $summary['total_perbaikan'] }}</div>
            <div style="font-size: 0.72rem; color: var(--ink-muted);">Dikembalikan ke desa</div>
        </div>

        <div class="summary-card" style="border-top: 4px solid #64748b;">
            <div class="summary-label">Permohonan Ditolak</div>
            <div class="summary-val">{{ $summary['total_ditolak'] }}</div>
            <div style="font-size: 0.72rem; color: var(--ink-muted);">Tidak memenuhi syarat</div>
        </div>
    </div>

    <!-- ── Split Dua Tabel: Persebaran Kecamatan & Rumah Sakit ── -->
    <div class="tables-split">
        <!-- Rekapitulasi Berdasarkan Kecamatan -->
        <div class="editorial-box">
            <div class="editorial-box-header">
                <div class="editorial-box-title">
                    <span>§ REKAPITULASI 40 KECAMATAN</span>
                </div>
            </div>

            <div class="editorial-box-body" style="padding: 0;">
                @if ($rekapKecamatan->isEmpty())
                    <div style="padding: 30px; text-align: center; color: var(--ink-muted); font-size: 0.85rem;">
                        Belum ada permohonan pada periode ini.
                    </div>
                @else
                    <table class="table-editorial">
                        <thead>
                            <tr>
                                <th>Kecamatan</th>
                                <th style="text-align: center;">Total Berkas</th>
                                <th style="text-align: right;">Rekomendasi Terbit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rekapKecamatan as $rk)
                                <tr>
                                    <td>
                                        <strong style="color: var(--ink-black); font-size: 0.88rem;">{{ $rk->kecamatan }}</strong>
                                    </td>
                                    <td style="text-align: center; font-family: var(--font-mono); font-weight: 700;">
                                        {{ $rk->total }}
                                    </td>
                                    <td style="text-align: right;">
                                        <span class="stamp-badge stamp-badge-green">
                                            {{ $rk->terbit }} Rekom
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        <!-- Rekapitulasi Berdasarkan Rumah Sakit -->
        <div class="editorial-box">
            <div class="editorial-box-header">
                <div class="editorial-box-title">
                    <span>§ REKAPITULASI RUMAH SAKIT RUJUKAN</span>
                </div>
            </div>

            <div class="editorial-box-body" style="padding: 0;">
                @if ($rekapRs->isEmpty())
                    <div style="padding: 30px; text-align: center; color: var(--ink-muted); font-size: 0.85rem;">
                        Belum ada data rumah sakit pada periode ini.
                    </div>
                @else
                    <table class="table-editorial">
                        <thead>
                            <tr>
                                <th>Rumah Sakit</th>
                                <th style="text-align: center;">Total Pasien</th>
                                <th style="text-align: right;">Rekomendasi Terbit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rekapRs as $rs)
                                <tr>
                                    <td>
                                        <strong style="color: var(--ink-black); font-size: 0.88rem;">{{ $rs->nama_rumah_sakit }}</strong>
                                    </td>
                                    <td style="text-align: center; font-family: var(--font-mono); font-weight: 700;">
                                        {{ $rs->total }} Pasien
                                    </td>
                                    <td style="text-align: right;">
                                        <span class="stamp-badge stamp-badge-green">
                                            {{ $rs->terbit }} Terbit
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
@endsection

