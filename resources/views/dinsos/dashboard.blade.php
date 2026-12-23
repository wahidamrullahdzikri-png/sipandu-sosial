@extends('layouts.dinsos')

@section('title', 'Meja Redaksi & Dashboard Linjamsos')
@section('page-title', 'Meja Redaksi & Verifikasi Linjamsos')
@section('page-subtitle', 'Warta Kendali Rekomendasi Jaminan Kesehatan Daerah (JAMKESDA) — Dinas Sosial Kab. Cirebon')

@push('styles')
<style>
    /* ── Warta Angka (Lead Statistics Headline) ── */
    .lead-stats-headline {
        border-top: 3px double var(--paper-border);
        border-bottom: 2px solid var(--paper-border);
        background: var(--paper-surface);
        padding: 16px 20px;
        margin-bottom: 26px;
        box-shadow: 2px 2px 0 var(--paper-border);
    }

    .stats-editorial-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 0;
    }

    .stat-editorial-col {
        padding: 10px 18px;
        border-right: 1px solid var(--paper-rule);
        position: relative;
    }

    .stat-editorial-col:last-child {
        border-right: none;
    }

    .stat-editorial-label {
        font-family: var(--font-mono);
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--ink-muted);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .stat-editorial-num {
        font-family: var(--font-serif);
        font-size: 2.3rem;
        font-weight: 700;
        color: var(--ink-black);
        line-height: 1.1;
        margin: 4px 0 2px;
    }

    .stat-editorial-sub {
        font-size: 0.72rem;
        color: var(--ink-light);
    }

    /* ── Editorial Two-Column Broadsheet ── */
    .broadsheet-layout {
        display: grid;
        grid-template-columns: 2.2fr 1fr;
        gap: 26px;
    }

    .broadsheet-layout > div {
        min-width: 0;
    }

    @media (max-width: 1024px) {
        .broadsheet-layout {
            grid-template-columns: 1fr;
        }
        .stat-editorial-col {
            border-right: none;
            border-bottom: 1px solid var(--paper-rule);
        }
    }

    /* Callout Box Editorial */
    .editorial-callout {
        border: 1.5px solid var(--paper-border);
        background: var(--paper-subtle);
        padding: 18px;
        box-shadow: 2px 2px 0 var(--paper-border);
        margin-bottom: 22px;
    }

    .editorial-callout-title {
        font-family: var(--font-serif);
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--ink-black);
        border-bottom: 1px solid var(--paper-rule);
        padding-bottom: 6px;
        margin-bottom: 10px;
    }

</style>
@endpush

@section('content')
    <!-- ── 1. Warta Angka (Lead Statistics Headline) ── -->
    <div class="lead-stats-headline">
        <div class="stats-editorial-grid">
            <!-- Menunggu Verifikasi Dinsos -->
            <div class="stat-editorial-col">
                <div class="stat-editorial-label">
                    <span>§ BERKAS MASUK KABUPATEN</span>
                </div>
                <div class="stat-editorial-num" style="color: var(--editorial-navy);">
                    {{ $stats['menunggu_verifikasi'] }}
                </div>
                <div class="stat-editorial-sub">Menunggu telaah verifikator</div>
            </div>

            <!-- Kasus Gawat Darurat Hari Ini -->
            <div class="stat-editorial-col">
                <div class="stat-editorial-label" style="color: var(--masthead-red);">
                    <span>● KEDARURATAN (URGENT)</span>
                </div>
                <div class="stat-editorial-num" style="color: var(--masthead-red);">
                    {{ $stats['urgent_hari_ini'] }}
                </div>
                <div class="stat-editorial-sub">Pasien kritis / ICU prioritas</div>
            </div>

            <!-- Rekomendasi Terbit Bulan Berjalan -->
            <div class="stat-editorial-col">
                <div class="stat-editorial-label" style="color: var(--stamp-green);">
                    <span>✓ REKOMENDASI TERBIT</span>
                </div>
                <div class="stat-editorial-num" style="color: var(--stamp-green);">
                    {{ $stats['rekomendasi_bulan'] }}
                </div>
                <div class="stat-editorial-sub">Bulan berjalan ({{ date('F Y') }})</div>
            </div>

            <!-- Berkas Klarifikasi / Perbaikan -->
            <div class="stat-editorial-col">
                <div class="stat-editorial-label">
                    <span>¶ PERBAIKAN DESA</span>
                </div>
                <div class="stat-editorial-num" style="color: var(--stamp-amber);">
                    {{ $stats['perbaikan_dinsos'] }}
                </div>
                <div class="stat-editorial-sub">Dikembalikan ke desa</div>
            </div>

            <!-- Pemohon Ditolak -->
            <div class="stat-editorial-col">
                <div class="stat-editorial-label">
                    <span>✕ TIDAK MEMENUHI SYARAT</span>
                </div>
                <div class="stat-editorial-num" style="color: var(--ink-muted);">
                    {{ $stats['total_ditolak'] }}
                </div>
                <div class="stat-editorial-sub">Ditolak secara yuridis</div>
            </div>
        </div>
    </div>

    <!-- ── 2. Broadsheet Two-Column Layout ── -->
    <div class="broadsheet-layout">
        <!-- Kolom Kiri: Front-Page Inflow Grid (Permohonan Masuk Prioritas) -->
        <div>
            <div class="editorial-box">
                <div class="editorial-box-header">
                    <div class="editorial-box-title">
                        <span>§ ARTIKEL KENDALI: DAFTAR BERKAS PRIORITAS MASUK</span>
                    </div>
                    <div>
                        <a href="{{ route('dinsos.pengajuan.index') }}" class="btn-editorial btn-editorial-default btn-editorial-sm">
                            <span>Buka Seluruh Berkas Masuk &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="editorial-box-body" style="padding: 0;">
                    @if ($berkasPrioritas->isEmpty())
                        <div style="text-align: center; padding: 48px 20px; font-family: var(--font-serif); font-size: 1.1rem; color: var(--ink-muted);">
                            — Meja verifikasi kabupaten saat ini tidak memiliki antrean berkas tertunda —
                        </div>
                    @else
                        <div style="overflow-x: auto;">
                            <table class="table-editorial">
                                <thead>
                                    <tr>
                                        <th>№ Registrasi</th>
                                        <th>Identitas Pasien & Asal Desa</th>
                                        <th>Rumah Sakit & Tgl Rawat</th>
                                        <th>DTSEN</th>
                                        <th>Waktu Masuk</th>
                                        <th style="text-align: right;">Keputusan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($berkasPrioritas as $bp)
                                        <tr>
                                            <td>
                                                <a href="{{ route('dinsos.pengajuan.show', $bp->id) }}" class="reg-stamp">
                                                    {{ $bp->nomor_pengajuan }}
                                                </a>
                                                @if ($bp->is_urgent)
                                                    <span class="urgent-flag-stamp">URGENT</span>
                                                @endif
                                            </td>
                                            <td>
                                                <strong style="color: var(--ink-black); font-size: 0.9rem; display: block;">
                                                    {{ $bp->dataPasien->nama_pasien ?? 'Pasien' }}
                                                </strong>
                                                <span style="font-size: 0.74rem; color: var(--ink-muted);">
                                                    Desa {{ $bp->desaKelurahan->nama_desa ?? '-' }}, Kec. {{ $bp->desaKelurahan->kecamatan ?? '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span style="font-weight: 600; color: var(--ink-charcoal);">
                                                    {{ $bp->dataPasien->nama_rumah_sakit ?? '-' }}
                                                </span>
                                                <div style="font-size: 0.72rem; color: var(--ink-light);">
                                                    Rawat: {{ $bp->dataPasien->tanggal_rawat_inap?->format('d/m/Y') ?? '-' }}
                                                </div>
                                            </td>
                                            <td>
                                                <span class="stamp-badge stamp-badge-mono" style="font-size: 0.68rem;">
                                                    {{ $bp->infoSosial?->desil_label ?? '-' }}
                                                </span>
                                            </td>
                                            <td style="font-family: var(--font-mono); font-size: 0.74rem; color: var(--ink-muted);">
                                                {{ $bp->created_at->diffForHumans() }}
                                            </td>
                                            <td style="text-align: right;">
                                                <a href="{{ route('dinsos.pengajuan.show', $bp->id) }}" class="btn-editorial btn-editorial-primary btn-editorial-sm">
                                                    <span>Telaah Yuridis</span>
                                                </a>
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

        <!-- Kolom Kanan: Rangkuman Distribusi Rumah Sakit & Sidang Terakhir -->
        <div>
            <!-- Rangkuman Distribusi Rumah Sakit -->
            <div class="editorial-callout">
                <div class="editorial-callout-title">
                    <span>§ DISTRIBUSI PASIEN RUMAH SAKIT</span>
                </div>
                <div style="font-size: 0.75rem; color: var(--ink-muted); margin-bottom: 12px;">
                    Penyerapan rekomendasi jaminan berdasarkan fasilitas kesehatan rujukan:
                </div>

                @if ($distribusiRs->isEmpty())
                    <p style="font-size: 0.8rem; color: var(--ink-muted);">Belum ada data distribusi tercatat.</p>
                @else
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        @foreach ($distribusiRs as $rs)
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; border-bottom: 1px dashed var(--paper-rule);">
                                <span style="font-size: 0.82rem; font-weight: 600; color: var(--ink-black);">
                                    {{ $rs->nama_rumah_sakit }}
                                </span>
                                <span style="font-family: var(--font-mono); font-size: 0.8rem; font-weight: 700; background: var(--paper-surface); padding: 1px 8px; border: 1px solid var(--paper-border);">
                                    {{ $rs->total }} Pasien
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Keputusan Sidang Terakhir -->
            <div class="editorial-box">
                <div class="editorial-box-header">
                    <div class="editorial-box-title" style="font-size: 0.95rem;">
                        <span>¶ PUTUSAN SIDANG TERAKHIR</span>
                    </div>
                </div>
                <div class="editorial-box-body" style="padding: 12px 16px;">
                    @if ($putusanTerakhir->isEmpty())
                        <p style="font-size: 0.8rem; color: var(--ink-muted);">Belum ada putusan sidang terakhir.</p>
                    @else
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            @foreach ($putusanTerakhir as $pt)
                                <div style="padding-bottom: 8px; border-bottom: 1px solid var(--paper-rule);">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <strong style="font-size: 0.82rem; color: var(--ink-black);">
                                            {{ $pt->dataPasien->nama_pasien ?? 'Pasien' }}
                                        </strong>
                                        <span class="stamp-badge {{ $pt->status === 'selesai' || $pt->status === 'disetujui' ? 'stamp-badge-green' : ($pt->status === 'ditolak' ? 'stamp-badge-red' : 'stamp-badge-amber') }}">
                                            {{ $pt->status_label }}
                                        </span>
                                    </div>
                                    <div style="font-family: var(--font-mono); font-size: 0.7rem; color: var(--ink-muted); margin-top: 2px;">
                                        {{ $pt->nomor_pengajuan }} &bull; Desa {{ $pt->desaKelurahan->nama_desa ?? '-' }}
                                    </div>
                                    @if ($pt->suratRekomendasi)
                                        <div style="font-size: 0.72rem; color: var(--editorial-navy); font-weight: 600; margin-top: 2px;">
                                            No. Rekom: {{ $pt->suratRekomendasi->nomor_surat }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
