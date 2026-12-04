@extends('layouts.masyarakat')

@section('title', 'Dashboard Pemohon')

@section('styles')
<style>
    /* ── DASHBOARD SPECIFIC STYLES ── */
    .dashboard-hero {
        background: #ffffff;
        border: 2.5px solid var(--gov-border);
        border-radius: 4px;
        padding: 20px;
        box-shadow: var(--shadow-hard);
        margin-bottom: 24px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    @media (min-width: 768px) {
        .dashboard-hero {
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            padding: 24px 28px;
        }
    }

    .hero-greeting h2 {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 1.35rem;
        font-weight: 700;
        color: var(--gov-navy);
        line-height: 1.25;
        margin-bottom: 6px;
    }

    .hero-greeting p {
        color: var(--gov-muted);
        font-size: 0.88rem;
        margin: 0;
    }

    .hero-user-meta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--gov-blue-subtle);
        border: 1.5px solid var(--gov-navy);
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--gov-navy);
        margin-top: 8px;
    }

    /* ── STATS GRID ── */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-bottom: 24px;
    }

    @media (min-width: 640px) {
        .stats-row {
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }
    }

    @media (min-width: 1024px) {
        .stats-row {
            grid-template-columns: repeat(5, 1fr);
        }
    }

    .stat-box {
        background: #ffffff;
        border: 2px solid var(--gov-border);
        border-radius: 4px;
        padding: 14px 16px;
        box-shadow: var(--shadow-hard-sm);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }

    .stat-box.highlight-warning {
        background: #fffbeb;
        border-color: var(--gov-gold-hover);
    }

    .stat-box.highlight-success {
        background: #f0fdf4;
        border-color: var(--gov-green);
    }

    .stat-box-label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: var(--gov-muted);
        margin-bottom: 8px;
    }

    .stat-box-value {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 1.85rem;
        font-weight: 800;
        line-height: 1;
        color: var(--gov-navy);
    }

    .stat-box.highlight-warning .stat-box-value {
        color: var(--gov-gold-hover);
    }

    .stat-box.highlight-success .stat-box-value {
        color: var(--gov-green);
    }

    /* ── NOTICE CARD ── */
    .info-notice {
        background: #f8fafc;
        border: 2px solid var(--gov-border);
        border-left: 6px solid var(--gov-navy);
        border-radius: 4px;
        padding: 16px;
        margin-bottom: 24px;
        box-shadow: var(--shadow-hard-sm);
    }

    .info-notice-title {
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--gov-navy);
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .info-notice-desc {
        font-size: 0.82rem;
        color: var(--gov-muted);
        line-height: 1.5;
        margin: 0;
    }

    /* ── RESPONSIVE PENGAJUAN LIST ── */
    /* Mobile Card Layout (Shown on < 768px) */
    .mobile-pengajuan-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    @media (min-width: 768px) {
        .mobile-pengajuan-list {
            display: none;
        }
    }

    .mobile-pengajuan-card {
        background: #ffffff;
        border: 2px solid var(--gov-border);
        border-radius: 4px;
        padding: 14px 16px;
        box-shadow: var(--shadow-hard-sm);
    }

    .mobile-pengajuan-card-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 8px;
        margin-bottom: 10px;
        padding-bottom: 8px;
        border-bottom: 1px solid #e2e8f0;
    }

    .mobile-reg-no {
        font-family: 'Space Grotesk', sans-serif;
        font-weight: 700;
        font-size: 0.92rem;
        color: var(--gov-navy);
        letter-spacing: -0.3px;
    }

    .mobile-patient-name {
        font-weight: 700;
        font-size: 0.95rem;
        color: var(--gov-text);
        margin-bottom: 2px;
    }

    .mobile-hospital-name {
        font-size: 0.82rem;
        color: var(--gov-muted);
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .mobile-meta-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        font-size: 0.75rem;
        background: var(--gov-bg);
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        padding: 8px 10px;
        margin-bottom: 12px;
    }

    .mobile-actions {
        display: flex;
        gap: 8px;
    }

    /* Desktop Table Layout (Shown on >= 768px) */
    .desktop-table-container {
        display: none;
        overflow-x: auto;
    }

    @media (min-width: 768px) {
        .desktop-table-container {
            display: block;
        }
    }

    .neo-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.85rem;
        text-align: left;
    }

    .neo-table th {
        background: #f1f5f9;
        color: var(--gov-navy);
        font-weight: 700;
        padding: 10px 14px;
        border-bottom: 2px solid var(--gov-border);
        border-top: 1px solid #e2e8f0;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .neo-table td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }

    .neo-table tr:hover td {
        background-color: #f8fafc;
    }

    /* Empty state */
    .empty-state-box {
        text-align: center;
        padding: 40px 20px;
        border: 2px dashed #cbd5e1;
        border-radius: 4px;
        background: #fcfcfc;
    }

    .empty-state-icon {
        width: 56px;
        height: 56px;
        margin: 0 auto 12px;
        color: var(--gov-muted);
    }
</style>
@endsection

@section('content')

    <!-- Hero / Welcome Banner -->
    <div class="dashboard-hero">
        <div class="hero-greeting">
            <h2>Selamat Datang, {{ $user->name }}</h2>
            <p>Portal Pelayanan Pengajuan Jaminan Kesehatan Daerah (JAMKESDA) Kabupaten Cirebon.</p>
            <div class="hero-user-meta">
                <span>NIK KTP: <strong>{{ $user->nik }}</strong></span>
                <span>•</span>
                <span>Role: <strong>Masyarakat Pemohon</strong></span>
            </div>
        </div>
        <div>
            <a href="{{ route('masyarakat.pengajuan.create') }}" class="btn-neo btn-neo-gold btn-neo-block" style="font-size: 0.92rem;">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Ajukan JAMKESDA Baru</span>
            </a>
        </div>
    </div>

    <!-- Official Information Callout -->
    <div class="info-notice">
        <div class="info-notice-title">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Ketentuan Pelayanan JAMKESDA Kab. Cirebon</span>
        </div>
        <p class="info-notice-desc">
            Bantuan JAMKESDA diperuntukkan bagi warga ber-KTP/KK Kabupaten Cirebon yang sedang menjalani <strong>rawat inap di rumah sakit</strong> pada ruang perawatan <strong>Kelas 3</strong>, serta memenuhi kriteria data sosial ekonomi (DTSEN Desil 1–5 atau Desil 6–10 dengan surat pernyataan tidak mampu).
        </p>
    </div>

    <!-- Status Metric Cards (Neo-Brutalism) -->
    <div class="stats-row">
        <div class="stat-box">
            <span class="stat-box-label">Total Pengajuan</span>
            <span class="stat-box-value">{{ $stats['total'] }}</span>
        </div>
        <div class="stat-box">
            <span class="stat-box-label">Sedang Diproses</span>
            <span class="stat-box-value">{{ $stats['diproses'] }}</span>
        </div>
        <div class="stat-box {{ $stats['perbaikan'] > 0 ? 'highlight-warning' : '' }}">
            <span class="stat-box-label">Perlu Perbaikan</span>
            <span class="stat-box-value">{{ $stats['perbaikan'] }}</span>
        </div>
        <div class="stat-box highlight-success">
            <span class="stat-box-label">Selesai / Terbit</span>
            <span class="stat-box-value">{{ $stats['selesai'] }}</span>
        </div>
        <div class="stat-box">
            <span class="stat-box-label">Draft Disimpan</span>
            <span class="stat-box-value">{{ $stats['draft'] }}</span>
        </div>
    </div>

    <!-- Recent Submissions Card -->
    <div class="neo-card">
        <div class="neo-card-header">
            <h3 class="neo-card-title">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <span>Pengajuan Terakhir Anda</span>
            </h3>
            @if ($stats['total'] > 0)
                <a href="{{ route('masyarakat.pengajuan.index') }}" class="btn-neo btn-neo-white btn-neo-sm">
                    <span>Lihat Semua ({{ $stats['total'] }})</span>
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            @endif
        </div>

        @if ($recentPengajuans->isEmpty())
            <div class="empty-state-box">
                <svg class="empty-state-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--gov-navy); margin-bottom: 4px;">Belum Ada Pengajuan</h4>
                <p style="font-size: 0.85rem; color: var(--gov-muted); max-width: 420px; margin: 0 auto 18px;">
                    Anda belum pernah membuat permohonan JAMKESDA. Klik tombol di bawah ini untuk memulai pengajuan pasien rawat inap.
                </p>
                <a href="{{ route('masyarakat.pengajuan.create') }}" class="btn-neo btn-neo-gold">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Mulai Pengajuan Baru</span>
                </a>
            </div>
        @else

            <!-- 1. MOBILE CARDS (< 768px) -->
            <div class="mobile-pengajuan-list">
                @foreach ($recentPengajuans as $item)
                    <div class="mobile-pengajuan-card">
                        <div class="mobile-pengajuan-card-top">
                            <div>
                                <span class="mobile-reg-no">{{ $item->nomor_pengajuan }}</span>
                                <div style="font-size: 0.72rem; color: var(--gov-muted); margin-top: 1px;">
                                    {{ $item->created_at->translatedFormat('d M Y, H:i') }}
                                </div>
                            </div>
                            <div>
                                <span class="status-badge {{ $item->status_badge_class }}">
                                    {{ $item->status_label }}
                                </span>
                            </div>
                        </div>

                        <div class="mobile-patient-name">
                            {{ $item->dataPasien->nama_pasien ?? 'Pasien Tidak Diketahui' }}
                        </div>
                        <div class="mobile-hospital-name">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            <span>{{ $item->dataPasien->nama_rumah_sakit ?? '-' }}</span>
                        </div>

                        <div class="mobile-meta-grid">
                            <div>
                                <span style="color: var(--gov-muted); display: block;">Wilayah Desa:</span>
                                <strong>Desa {{ $item->desaKelurahan->nama_desa ?? '-' }}</strong>
                            </div>
                            <div>
                                <span style="color: var(--gov-muted); display: block;">Kecamatan:</span>
                                <strong>Kec. {{ $item->desaKelurahan->kecamatan ?? '-' }}</strong>
                            </div>
                        </div>

                        <div class="mobile-actions">
                            <a href="{{ route('masyarakat.pengajuan.show', $item->id) }}" class="btn-neo btn-neo-primary btn-neo-sm btn-neo-block">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <span>Detail & Lacak</span>
                            </a>
                            @if ($item->canBeEditedByMasyarakat())
                                <a href="{{ route('masyarakat.pengajuan.edit', $item->id) }}" class="btn-neo btn-neo-gold btn-neo-sm btn-neo-block">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    <span>Perbaiki</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- 2. DESKTOP TABLE (>= 768px) -->
            <div class="desktop-table-container">
                <table class="neo-table">
                    <thead>
                        <tr>
                            <th>Nomor Registrasi</th>
                            <th>Nama Pasien</th>
                            <th>Rumah Sakit</th>
                            <th>Desa Tujuan</th>
                            <th>Status Permohonan</th>
                            <th>Tanggal Buat</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentPengajuans as $item)
                            <tr>
                                <td>
                                    <strong style="color: var(--gov-navy); font-family: 'Space Grotesk', sans-serif;">{{ $item->nomor_pengajuan }}</strong>
                                </td>
                                <td>
                                    <strong style="color: var(--gov-text);">{{ $item->dataPasien->nama_pasien ?? '-' }}</strong>
                                </td>
                                <td>
                                    <span style="color: var(--gov-muted);">{{ $item->dataPasien->nama_rumah_sakit ?? '-' }}</span>
                                </td>
                                <td>
                                    <div>Desa {{ $item->desaKelurahan->nama_desa ?? '-' }}</div>
                                    <small style="color: var(--gov-muted);">Kec. {{ $item->desaKelurahan->kecamatan ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="status-badge {{ $item->status_badge_class }}">
                                        {{ $item->status_label }}
                                    </span>
                                </td>
                                <td style="color: var(--gov-muted); font-size: 0.8rem; white-space: nowrap;">
                                    {{ $item->created_at->translatedFormat('d/m/Y H:i') }}
                                </td>
                                <td>
                                    <div style="display: flex; justify-content: center; gap: 6px;">
                                        <a href="{{ route('masyarakat.pengajuan.show', $item->id) }}" class="btn-neo btn-neo-primary btn-neo-sm">
                                            <span>Detail & Lacak</span>
                                        </a>
                                        @if ($item->canBeEditedByMasyarakat())
                                            <a href="{{ route('masyarakat.pengajuan.edit', $item->id) }}" class="btn-neo btn-neo-gold btn-neo-sm">
                                                <span>Perbaiki</span>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @endif
    </div>

@endsection