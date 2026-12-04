@extends('layouts.dinsos')

@section('title', 'Rekapitulasi & Lembaran Laporan Linjamsos')
@section('page-title', 'Rekapitulasi & Laporan Eksekutif')
@section('page-subtitle', 'Warta Data dan Distribusi Penyerapan Rekomendasi JAMKESDA Se-Kabupaten Cirebon')

@section('header-actions')
    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="{{ route('dinsos.laporan.export-csv', ['periode' => $periode]) }}" class="btn-editorial btn-editorial-default btn-editorial-sm">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
            <span>Ekspor CSV</span>
        </a>
        <a href="{{ route('dinsos.laporan.cetak', ['periode' => $periode]) }}" target="_blank" class="btn-editorial btn-editorial-primary btn-editorial-sm">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
            <span>Cetak Lembaran (A4)</span>
        </a>
    </div>
@endsection

@push('styles')
<style>
    .periode-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 26px;
        align-items: center;
    }

    .periode-pill {
        padding: 8px 18px;
        font-family: var(--font-mono);
        font-size: 0.76rem;
        font-weight: 800;
        text-transform: uppercase;
        border: 2px solid var(--border-neo);
        background: rgba(255, 255, 255, 0.85);
        color: var(--ink-charcoal);
        text-decoration: none;
        border-radius: 10px;
        box-shadow: 2.5px 2.5px 0 var(--border-neo);
        transition: all 0.15s ease;
    }

    .periode-pill:hover {
        background: #ffffff;
        transform: translate(-1.5px, -1.5px);
        box-shadow: 4px 4px 0 var(--border-neo);
        color: var(--dinsos-blue);
    }

    .periode-pill.active {
        background: var(--dinsos-blue);
        color: #ffffff;
        border-color: var(--border-neo);
        box-shadow: 2.5px 2.5px 0 var(--border-neo);
        transform: translate(0, 0);
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 18px;
        margin-bottom: 28px;
    }

    .summary-card {
        border: 2.5px solid var(--border-neo);
        border-radius: 14px;
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        padding: 20px 22px;
        box-shadow: var(--shadow-neo);
        position: relative;
        transition: all 0.15s ease;
    }

    .summary-card:hover {
        transform: translate(-1.5px, -1.5px);
        box-shadow: var(--shadow-neo-lg);
    }

    .summary-label {
        font-family: var(--font-mono);
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        color: var(--ink-muted);
        letter-spacing: 0.05em;
    }

    .summary-val {
        font-family: var(--font-display);
        font-size: 2.5rem;
        font-weight: 800;
        margin: 6px 0 2px;
        line-height: 1.1;
        letter-spacing: -0.02em;
    }

    .tables-split {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 26px;
    }

    @media (max-width: 960px) {
        .tables-split {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
    <!-- ── Filter Periode Broadsheet ── -->
    <div class="periode-tabs">
        <span style="font-family: var(--font-mono); font-size: 0.76rem; font-weight: 800; color: var(--ink-black); margin-right: 6px;">
            PERIODE LAPORAN:
        </span>
        <a href="{{ route('dinsos.laporan.index', ['periode' => 'hari_ini']) }}" class="periode-pill {{ $periode === 'hari_ini' ? 'active' : '' }}">Hari Ini</a>
        <a href="{{ route('dinsos.laporan.index', ['periode' => 'minggu_ini']) }}" class="periode-pill {{ $periode === 'minggu_ini' ? 'active' : '' }}">Minggu Ini</a>
        <a href="{{ route('dinsos.laporan.index', ['periode' => 'bulan_ini']) }}" class="periode-pill {{ $periode === 'bulan_ini' ? 'active' : '' }}">Bulan Ini</a>
        <a href="{{ route('dinsos.laporan.index', ['periode' => 'tahun_ini']) }}" class="periode-pill {{ $periode === 'tahun_ini' ? 'active' : '' }}">Tahun Berjalan</a>
    </div>

    <!-- ── Kartu Ringkasan Statistik Berwarna ── -->
    <div class="summary-grid">
        <div class="summary-card" style="border-top: 5px solid var(--dinsos-blue);">
            <div class="summary-label" style="color: var(--dinsos-blue);">Total Permohonan Masuk</div>
            <div class="summary-val" style="color: var(--dinsos-blue);">{{ $summary['total_permohonan'] }}</div>
            <div style="font-size: 0.74rem; color: var(--ink-muted); font-weight: 600;">Seluruh berkas periode</div>
        </div>

        <div class="summary-card" style="border-top: 5px solid var(--dinsos-emerald); background: rgba(209, 250, 229, 0.4);">
            <div class="summary-label" style="color: #065f46;">Rekomendasi Terbit</div>
            <div class="summary-val" style="color: #065f46;">{{ $summary['total_rekomendasi'] }}</div>
            <div style="font-size: 0.74rem; color: var(--ink-muted); font-weight: 600;">Jaminan disetujui sah</div>
        </div>

        <div class="summary-card" style="border-top: 5px solid var(--dinsos-rose); background: rgba(254, 226, 226, 0.4);">
            <div class="summary-label" style="color: #991b1b;">Kasus Kedaruratan (Urgent)</div>
            <div class="summary-val" style="color: #991b1b;">{{ $summary['total_urgent'] }}</div>
            <div style="font-size: 0.74rem; color: var(--ink-muted); font-weight: 600;">Pasien kritis / ICU</div>
        </div>

        <div class="summary-card" style="border-top: 5px solid var(--dinsos-amber); background: rgba(254, 243, 199, 0.4);">
            <div class="summary-label" style="color: #92400e;">Dalam Perbaikan Desa</div>
            <div class="summary-val" style="color: #92400e;">{{ $summary['total_perbaikan'] }}</div>
            <div style="font-size: 0.74rem; color: var(--ink-muted); font-weight: 600;">Dikembalikan ke desa</div>
        </div>
    </div>

    <!-- ── Tabel Dual Sebaran: Kecamatan & Faskes ── -->
    <div class="tables-split">
        <!-- Tabel Sebaran Kecamatan -->
        <div class="editorial-box">
            <div class="editorial-box-header" style="border-top-color: var(--dinsos-blue);">
                <div class="editorial-box-title" style="font-size: 1rem;">
                    <span>SEBARAN PER KECAMATAN</span>
                </div>
            </div>

            <div class="editorial-box-body" style="padding: 0;">
                @if ($sebaranKecamatan->isEmpty())
                    <div style="padding: 36px; text-align: center; color: var(--ink-muted); font-size: 0.88rem;">
                        Belum ada data distribusi kecamatan pada periode ini.
                    </div>
                @else
                    <div style="overflow-x: auto;">
                        <table class="table-editorial">
                            <thead>
                                <tr>
                                    <th>Nama Kecamatan</th>
                                    <th>Total Berkas</th>
                                    <th>Disetujui</th>
                                    <th style="text-align: right;">Rasio</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sebaranKecamatan as $sk)
                                    @php
                                        $persen = $sk->total > 0 ? round(($sk->disetujui / $sk->total) * 100) : 0;
                                    @endphp
                                    <tr>
                                        <td>
                                            <strong style="color: var(--ink-black); font-size: 0.88rem;">
                                                Kecamatan {{ $sk->kecamatan }}
                                            </strong>
                                        </td>
                                        <td style="font-family: var(--font-mono); font-weight: 800;">
                                            {{ $sk->total }}
                                        </td>
                                        <td style="font-family: var(--font-mono); color: var(--dinsos-emerald); font-weight: 800;">
                                            {{ $sk->disetujui }}
                                        </td>
                                        <td style="text-align: right;">
                                            <span class="stamp-badge {{ $persen >= 75 ? 'stamp-badge-green' : 'stamp-badge-mono' }}">
                                                {{ $persen }}%
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- Tabel Sebaran Fasilitas Kesehatan (RS) -->
        <div class="editorial-box">
            <div class="editorial-box-header" style="border-top-color: var(--dinsos-emerald);">
                <div class="editorial-box-title" style="font-size: 1rem;">
                    <span>SEBARAN RUMAH SAKIT RUJUKAN</span>
                </div>
            </div>

            <div class="editorial-box-body" style="padding: 0;">
                @if ($sebaranRs->isEmpty())
                    <div style="padding: 36px; text-align: center; color: var(--ink-muted); font-size: 0.88rem;">
                        Belum ada data penyerapan rumah sakit pada periode ini.
                    </div>
                @else
                    <div style="overflow-x: auto;">
                        <table class="table-editorial">
                            <thead>
                                <tr>
                                    <th>Fasilitas Kesehatan</th>
                                    <th>Total Pasien</th>
                                    <th>Urgent / ICU</th>
                                    <th style="text-align: right;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sebaranRs as $sr)
                                    <tr>
                                        <td>
                                            <strong style="color: var(--ink-black); font-size: 0.88rem;">
                                                {{ $sr->nama_rumah_sakit }}
                                            </strong>
                                        </td>
                                        <td style="font-family: var(--font-mono); font-weight: 800; color: var(--dinsos-blue);">
                                            {{ $sr->total }} Pasien
                                        </td>
                                        <td>
                                            @if ($sr->urgent > 0)
                                                <span class="stamp-badge stamp-badge-red" style="font-size: 0.68rem;">
                                                    {{ $sr->urgent }} Kritis
                                                </span>
                                            @else
                                                <span style="font-size: 0.74rem; color: var(--ink-muted); font-weight: 600;">-</span>
                                            @endif
                                        </td>
                                        <td style="text-align: right;">
                                            <span class="stamp-badge stamp-badge-green" style="font-size: 0.68rem;">Rujukan Aktif</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
