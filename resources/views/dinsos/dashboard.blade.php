@extends('layouts.dinsos')

@section('title', 'Meja Redaksi & Dashboard Linjamsos')
@section('page-title', 'Meja Redaksi & Verifikasi Linjamsos')
@section('page-subtitle', 'Warta Kendali Rekomendasi Jaminan Kesehatan Daerah (JAMKESDA) — Dinas Sosial Kab. Cirebon')

@push('styles')
<style>
    /* ── Warta Angka (Lead Statistics Headline) ── */
    .lead-stats-headline {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 2.5px solid var(--border-neo);
        border-radius: 16px;
        box-shadow: var(--shadow-neo);
        margin-bottom: 28px;
        overflow: hidden;
    }

    .stats-editorial-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 0;
    }

    .stat-editorial-col {
        padding: 20px 24px;
        border-right: 2px solid var(--border-neo);
        border-top: 5px solid #cbd5e1;
        position: relative;
        background: rgba(255, 255, 255, 0.65);
        transition: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .stat-editorial-col:last-child {
        border-right: none;
    }

    .stat-editorial-col:hover {
        background: #ffffff;
        transform: translateY(-2px);
    }

    .stat-editorial-col.col-cobalt {
        border-top-color: var(--dinsos-blue);
    }
    .stat-editorial-col.col-crimson {
        border-top-color: var(--dinsos-rose);
        background: rgba(254, 226, 226, 0.3);
    }
    .stat-editorial-col.col-green {
        border-top-color: var(--dinsos-emerald);
        background: rgba(209, 250, 229, 0.25);
    }
    .stat-editorial-col.col-amber {
        border-top-color: var(--dinsos-amber);
        background: rgba(254, 243, 199, 0.25);
    }
    .stat-editorial-col.col-slate {
        border-top-color: #64748b;
    }

    .stat-editorial-label {
        font-family: var(--font-mono);
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--ink-muted);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .stat-editorial-num {
        font-family: var(--font-display);
        font-size: 2.6rem;
        font-weight: 800;
        line-height: 1.1;
        margin: 8px 0 4px;
        letter-spacing: -0.03em;
    }

    .stat-editorial-sub {
        font-size: 0.76rem;
        color: var(--ink-light);
        font-weight: 600;
    }

    /* ── Editorial Two-Column Broadsheet ── */
    .broadsheet-layout {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 26px;
    }

    @media (max-width: 1080px) {
        .broadsheet-layout {
            grid-template-columns: 1fr;
        }
        .stat-editorial-col {
            border-right: none;
            border-bottom: 2px solid var(--border-neo);
        }
    }

    /* ── Table Styling ── */
    .table-editorial {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 0.86rem;
    }

    .table-editorial th {
        border-bottom: 2.5px solid var(--border-neo);
        background: rgba(241, 245, 249, 0.9);
        padding: 13px 18px;
        font-family: var(--font-mono);
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--ink-black);
        text-align: left;
    }

    .table-editorial td {
        padding: 15px 18px;
        border-bottom: 1.5px solid rgba(15, 23, 42, 0.12);
        vertical-align: middle;
        background: rgba(255, 255, 255, 0.5);
        transition: background 0.15s ease;
    }

    .table-editorial tr:hover td {
        background: rgba(255, 255, 255, 0.95);
    }

    .table-editorial tr:last-child td {
        border-bottom: none;
    }

    .reg-stamp {
        font-family: var(--font-mono);
        font-size: 0.84rem;
        font-weight: 800;
        color: var(--dinsos-blue);
        text-decoration: underline;
    }

    /* Callout Box Editorial */
    .editorial-callout {
        border: 2.5px solid var(--border-neo);
        border-radius: 16px;
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        padding: 22px;
        box-shadow: var(--shadow-neo);
        margin-bottom: 24px;
        border-top: 5px solid var(--dinsos-amber);
    }

    .editorial-callout-title {
        font-family: var(--font-display);
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--ink-black);
        border-bottom: 2px dashed rgba(15, 23, 42, 0.15);
        padding-bottom: 10px;
        margin-bottom: 14px;
        letter-spacing: -0.2px;
    }

    .urgent-flag-stamp {
        display: inline-block;
        font-family: var(--font-mono);
        font-size: 0.68rem;
        font-weight: 800;
        color: #ffffff;
        background: var(--dinsos-rose);
        border: 1.5px solid var(--border-neo);
        box-shadow: 1.5px 1.5px 0 var(--border-neo);
        padding: 2px 7px;
        border-radius: 6px;
        margin-left: 6px;
        letter-spacing: 0.05em;
    }
</style>
@endpush

@section('content')
    <!-- ── 1. Warta Angka (Lead Statistics Headline with Color) ── -->
    <div class="lead-stats-headline">
        <div class="stats-editorial-grid">
            <!-- Menunggu Verifikasi Dinsos -->
            <div class="stat-editorial-col col-cobalt">
                <div class="stat-editorial-label" style="color: var(--dinsos-blue);">
                    <span>BERKAS MASUK KABUPATEN</span>
                </div>
                <div class="stat-editorial-num" style="color: var(--dinsos-blue);">
                    {{ $stats['menunggu_verifikasi'] }}
                </div>
                <div class="stat-editorial-sub">Menunggu telaah verifikator</div>
            </div>

            <!-- Kasus Gawat Darurat Hari Ini -->
            <div class="stat-editorial-col col-crimson">
                <div class="stat-editorial-label" style="color: var(--dinsos-rose);">
                    <span>● KEDARURATAN (URGENT)</span>
                </div>
                <div class="stat-editorial-num" style="color: var(--dinsos-rose);">
                    {{ $stats['urgent_hari_ini'] }}
                </div>
                <div class="stat-editorial-sub">Pasien kritis / ICU prioritas</div>
            </div>

            <!-- Rekomendasi Terbit Bulan Berjalan -->
            <div class="stat-editorial-col col-green">
                <div class="stat-editorial-label" style="color: var(--dinsos-emerald);">
                    <span>✓ REKOMENDASI TERBIT</span>
                </div>
                <div class="stat-editorial-num" style="color: var(--dinsos-emerald);">
                    {{ $stats['rekomendasi_bulan'] }}
                </div>
                <div class="stat-editorial-sub">Bulan berjalan ({{ date('F Y') }})</div>
            </div>

            <!-- Berkas Klarifikasi / Perbaikan -->
            <div class="stat-editorial-col col-amber">
                <div class="stat-editorial-label" style="color: var(--dinsos-amber);">
                    <span>PERBAIKAN DESA</span>
                </div>
                <div class="stat-editorial-num" style="color: var(--dinsos-amber);">
                    {{ $stats['perbaikan_dinsos'] }}
                </div>
                <div class="stat-editorial-sub">Dikembalikan ke desa</div>
            </div>

            <!-- Pemohon Ditolak -->
            <div class="stat-editorial-col col-slate">
                <div class="stat-editorial-label">
                    <span>✕ TIDAK MEMENUHI SYARAT</span>
                </div>
                <div class="stat-editorial-num" style="color: var(--ink-light);">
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
                <div class="editorial-box-header" style="border-top-color: var(--dinsos-blue);">
                    <div class="editorial-box-title">
                        <span>DAFTAR BERKAS PRIORITAS MASUK DARI DESA</span>
                    </div>
                    <div>
                        <a href="{{ route('dinsos.pengajuan.index') }}" class="btn-editorial btn-editorial-default btn-editorial-sm">
                            <span>Buka Seluruh Berkas &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="editorial-box-body" style="padding: 0;">
                    @if ($berkasPrioritas->isEmpty())
                        <div style="text-align: center; padding: 56px 20px;">
                            <div style="width: 56px; height: 56px; margin: 0 auto 14px; background: rgba(37, 99, 235, 0.1); border: 2px solid var(--border-neo); border-radius: 14px; box-shadow: 2.5px 2.5px 0 var(--border-neo); display: flex; align-items: center; justify-content: center;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0f172a" stroke-width="2">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            <div style="font-size: 1.05rem; font-weight: 800; color: var(--ink-black);">Meja Verifikasi Bersih</div>
                            <p style="font-size: 0.84rem; color: var(--ink-muted); margin-top: 4px;">Saat ini tidak ada antrean berkas prioritas yang tertunda.</p>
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
                                                <div style="margin-top: 5px; display: flex; gap: 4px; align-items: center; flex-wrap: wrap;">
                                                    <span class="stamp-badge {{ in_array($bp->status, ['selesai', 'disetujui']) ? 'stamp-badge-green' : ($bp->status === 'ditolak' ? 'stamp-badge-red' : ($bp->status === 'perbaikan_dinsos' ? 'stamp-badge-amber' : 'stamp-badge-navy')) }}" style="font-size: 0.68rem; padding: 2px 7px;">
                                                        {{ $bp->status_label }}
                                                    </span>
                                                    @if ($bp->is_urgent)
                                                        <span class="urgent-flag-stamp" style="font-size: 0.65rem; padding: 2px 6px;">URGENT</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <strong style="color: var(--ink-black); font-size: 0.94rem; display: block; font-weight: 800;">
                                                    {{ $bp->dataPasien->nama_pasien ?? 'Pasien' }}
                                                </strong>
                                                <span style="font-size: 0.78rem; color: var(--ink-muted); font-weight: 600; margin-top: 2px; display: block;">
                                                    Desa {{ $bp->desaKelurahan->nama_desa ?? '-' }}, Kec. {{ $bp->desaKelurahan->kecamatan ?? '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span style="font-weight: 800; color: var(--ink-black); font-size: 0.86rem;">
                                                    {{ $bp->dataPasien->nama_rumah_sakit ?? '-' }}
                                                </span>
                                                <div style="font-size: 0.74rem; color: var(--ink-muted); font-weight: 600; margin-top: 2px;">
                                                    Rawat: {{ $bp->dataPasien->tanggal_rawat_inap?->format('d/m/Y') ?? '-' }}
                                                </div>
                                            </td>
                                            <td>
                                                <span class="stamp-badge stamp-badge-mono" style="font-size: 0.72rem;">
                                                    {{ $bp->infoSosial?->desil_label ?? '-' }}
                                                </span>
                                            </td>
                                            <td style="font-family: var(--font-mono); font-size: 0.74rem; color: var(--ink-muted); font-weight: 600;">
                                                {{ $bp->created_at->diffForHumans() }}
                                            </td>
                                            <td style="text-align: right;">
                                                <a href="{{ route('dinsos.pengajuan.show', $bp->id) }}" class="btn-editorial btn-editorial-primary btn-editorial-sm">
                                                    <span>Telaah Berkas</span>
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

        <!-- Kolom Kanan: Rekomendasi & Putusan Sidang Terbaru -->
        <div>
            <div class="editorial-box">
                <div class="editorial-box-header" style="border-top-color: var(--dinsos-emerald); padding: 18px 22px;">
                    <div>
                        <div class="editorial-box-title" style="font-size: 1.05rem;">
                            <span>PUTUSAN SIDANG & REKOMENDASI TERBARU</span>
                        </div>
                        <div style="font-size: 0.76rem; color: var(--ink-muted); margin-top: 3px; font-weight: 600;">
                            Arsip berkas yang telah diputuskan verifikator Linjamsos
                        </div>
                    </div>
                </div>

                <div class="editorial-box-body" style="padding: 20px;">
                    @if ($putusanTerakhir->isEmpty())
                        <div style="text-align: center; padding: 40px 16px; color: var(--ink-muted);">
                            <p style="font-size: 0.85rem; margin: 0;">Belum ada putusan sidang atau rekomendasi terbit.</p>
                        </div>
                    @else
                        <div style="display: flex; flex-direction: column; gap: 16px;">
                            @foreach ($putusanTerakhir as $pt)
                                <div style="padding: 16px 18px; background: rgba(255, 255, 255, 0.95); border: 2px solid var(--border-neo); border-radius: 12px; box-shadow: 2.5px 2.5px 0 var(--border-neo);">
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; margin-bottom: 8px;">
                                        <div>
                                            <a href="{{ route('dinsos.pengajuan.show', $pt->id) }}" style="text-decoration: none; color: inherit;">
                                                <strong style="font-size: 1rem; color: var(--ink-black); font-weight: 800; display: block; line-height: 1.3;">
                                                    {{ $pt->dataPasien->nama_pasien ?? 'Pasien' }}
                                                </strong>
                                            </a>
                                            <div style="font-family: var(--font-mono); font-size: 0.78rem; color: var(--ink-muted); margin-top: 4px; font-weight: 600;">
                                                {{ $pt->nomor_pengajuan }} &bull; Desa {{ $pt->desaKelurahan->nama_desa ?? '-' }}
                                            </div>
                                        </div>
                                        <span class="stamp-badge {{ $pt->status === 'selesai' || $pt->status === 'disetujui' ? 'stamp-badge-green' : ($pt->status === 'ditolak' ? 'stamp-badge-red' : 'stamp-badge-amber') }}" style="font-size: 0.72rem; padding: 4px 8px; flex-shrink: 0;">
                                            {{ $pt->status_label }}
                                        </span>
                                    </div>

                                    @if ($pt->suratRekomendasi)
                                        <div style="background: rgba(37, 99, 235, 0.05); border: 1.5px solid rgba(37, 99, 235, 0.25); border-radius: 8px; padding: 10px 14px; margin-top: 12px; display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;">
                                            <div>
                                                <span style="font-size: 0.68rem; font-family: var(--font-mono); font-weight: 800; color: var(--dinsos-blue); text-transform: uppercase; display: block; letter-spacing: 0.3px;">NO. REKOMENDASI RESMI:</span>
                                                <span style="font-family: var(--font-mono); font-size: 0.82rem; font-weight: 800; color: #0f172a;">{{ $pt->suratRekomendasi->nomor_surat }}</span>
                                            </div>
                                            <a href="{{ route('dinsos.rekomendasi.preview', $pt->suratRekomendasi->id) }}" target="_blank" class="btn-editorial btn-editorial-sm" style="background: #ffffff; padding: 5px 12px; font-size: 0.76rem; border: 1.5px solid var(--border-neo); box-shadow: 1.5px 1.5px 0 var(--border-neo);">
                                                <span>Lihat Lembaran &rarr;</span>
                                            </a>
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
