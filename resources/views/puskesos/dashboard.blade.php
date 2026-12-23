@extends('layouts.puskesos')

@section('title', 'Dashboard Puskesos Desa')
@section('page-title', 'Dashboard Puskesos Desa')
@section('page-subtitle', 'Pusat Kendali Verifikasi Berkas Wilayah ' . ($desa->nama_desa ?? 'Desa'))

@push('styles')
<style>
    /* ── Header Banner Identitas Desa ── */
    .desa-banner-card {
        padding: 24px 28px;
        margin-bottom: 24px;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.92) 0%, rgba(240, 248, 255, 0.88) 100%);
        border: 1.5px solid var(--glass-border);
        border-radius: var(--radius-main);
        box-shadow: var(--glass-shadow);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .desa-banner-left {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .desa-icon-badge {
        width: 54px;
        height: 54px;
        background: linear-gradient(135deg, #0284c7, #0369a1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        box-shadow: 0 6px 16px rgba(2, 132, 199, 0.25);
        flex-shrink: 0;
    }

    .desa-title {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 1.45rem;
        font-weight: 700;
        color: var(--navy-deep);
        line-height: 1.2;
    }

    .desa-meta-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 6px;
    }

    .pill-info {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.76rem;
        font-weight: 600;
        padding: 3px 10px;
        background: #ffffff;
        border: 1px solid var(--glass-border-subtle);
        border-radius: 20px;
        color: var(--slate-charcoal);
    }

    /* ── Metric Grid ── */
    .metric-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 18px;
        margin-bottom: 26px;
    }

    .stat-card {
        padding: 20px;
        transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--glass-shadow-lg);
    }

    .stat-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
    }

    .stat-card-label {
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--slate-muted);
    }

    .stat-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .stat-card-value {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 2.1rem;
        font-weight: 700;
        color: var(--navy-deep);
        line-height: 1;
    }

    .stat-card-footer {
        margin-top: 8px;
        font-size: 0.74rem;
        color: var(--slate-light);
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* ── Content Split Section ── */
    .dashboard-split {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 22px;
    }

    @media (max-width: 1024px) {
        .dashboard-split {
            grid-template-columns: 1fr;
        }
    }

    /* ── Table Styling ── */
    .table-responsive {
        overflow-x: auto;
    }

    .glass-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 0.85rem;
    }

    .glass-table th {
        background: rgba(241, 245, 249, 0.7);
        padding: 12px 16px;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--navy-deep);
        text-align: left;
        border-bottom: 1.5px solid var(--glass-border-subtle);
    }

    .glass-table td {
        padding: 14px 16px;
        border-bottom: 1px solid var(--glass-border-subtle);
        vertical-align: middle;
        background: rgba(255, 255, 255, 0.4);
    }

    .glass-table tr:hover td {
        background: rgba(255, 255, 255, 0.85);
    }

    .table-patient-name {
        font-weight: 700;
        color: var(--navy-deep);
        font-size: 0.9rem;
        display: block;
    }

    .table-patient-sub {
        font-size: 0.75rem;
        color: var(--slate-muted);
    }

    .badge-urgent-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: var(--accent-rose-light);
        color: var(--accent-rose);
        border: 1px solid var(--accent-rose-border);
        font-size: 0.68rem;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 4px;
        margin-left: 6px;
    }
</style>
@endpush

@section('content')
    <!-- ── 1. Header Banner Identitas Desa ── -->
    <div class="desa-banner-card">
        <div class="desa-banner-left">
            <div class="desa-icon-badge">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
            </div>
            <div>
                <div class="desa-title">Wilayah Binaan: Desa {{ $desa->nama_desa ?? '-' }}</div>
                <div class="desa-meta-pills">
                    <span class="pill-info">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 14 14"></polyline></svg>
                        Kecamatan {{ $desa->kecamatan ?? '-' }}
                    </span>
                    <span class="pill-info">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        {{ $desa->jabatan_pejabat ?? 'Kuwu' }}: <strong>{{ $desa->nama_kuwu_lurah ?? '-' }}</strong>
                    </span>
                    <span class="pill-info" style="color: var(--accent-green); border-color: var(--accent-green-border); background: var(--accent-green-light);">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        Akun Petugas Terverifikasi
                    </span>
                </div>
            </div>
        </div>

        <div>
            <a href="{{ route('puskesos.bantuan.create') }}" class="btn-glass btn-glass-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="8.5" cy="7" r="4"></circle>
                    <line x1="20" y1="8" x2="20" y2="14"></line>
                    <line x1="23" y1="11" x2="17" y2="11"></line>
                </svg>
                <span>Daftarkan Warga (Bantuan Langsung)</span>
            </a>
        </div>
    </div>

    <!-- ── 2. Metrik Antrean Desa ── -->
    <div class="metric-grid">
        <!-- Antrean Baru Masuk -->
        <div class="glass-card stat-card" style="border-top: 4px solid var(--accent-cyan);">
            <div class="stat-card-header">
                <div class="stat-card-label">Menunggu Verifikasi</div>
                <div class="stat-icon" style="background: var(--accent-cyan-light); color: var(--accent-cyan);">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                </div>
            </div>
            <div class="stat-card-value">{{ $stats['menunggu_verifikasi'] }}</div>
            <div class="stat-card-footer">
                <span>Target SLA desa: &le; 24 jam</span>
            </div>
        </div>

        <!-- Kasus Gawat Darurat -->
        <div class="glass-card stat-card" style="border-top: 4px solid var(--accent-rose);">
            <div class="stat-card-header">
                <div class="stat-card-label">Kasus Mendesak / Darurat</div>
                <div class="stat-icon" style="background: var(--accent-rose-light); color: var(--accent-rose);">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                    </svg>
                </div>
            </div>
            <div class="stat-card-value" style="color: var(--accent-rose);">{{ $stats['urgent_count'] }}</div>
            <div class="stat-card-footer">
                <span>Perlu tindakan prioritas utama</span>
            </div>
        </div>

        <!-- Dalam Proses Surat Desa -->
        <div class="glass-card stat-card" style="border-top: 4px solid var(--accent-amber);">
            <div class="stat-card-header">
                <div class="stat-card-label">Proses Surat Desa</div>
                <div class="stat-icon" style="background: var(--accent-amber-light); color: var(--accent-amber);">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                    </svg>
                </div>
            </div>
            <div class="stat-card-value">{{ $stats['proses_surat'] }}</div>
            <div class="stat-card-footer">
                <span>Dokumen valid, cetak 3 surat</span>
            </div>
        </div>

        <!-- Menunggu Revisi Warga -->
        <div class="glass-card stat-card" style="border-top: 4px solid #64748b;">
            <div class="stat-card-header">
                <div class="stat-card-label">Menunggu Revisi Warga</div>
                <div class="stat-icon" style="background: #f1f5f9; color: var(--slate-charcoal);">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                </div>
            </div>
            <div class="stat-card-value">{{ $stats['perbaikan_warga'] }}</div>
            <div class="stat-card-footer">
                <span>Dokumen dikembalikan ke warga</span>
            </div>
        </div>

        <!-- Total Berkas Diteruskan / Selesai -->
        <div class="glass-card stat-card" style="border-top: 4px solid var(--accent-green);">
            <div class="stat-card-header">
                <div class="stat-card-label">Diteruskan ke Dinsos</div>
                <div class="stat-icon" style="background: var(--accent-green-light); color: var(--accent-green);">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </div>
            </div>
            <div class="stat-card-value">{{ $stats['diteruskan'] }}</div>
            <div class="stat-card-footer">
                <span>Dari total {{ $stats['total_pengajuan'] }} berkas masuk</span>
            </div>
        </div>
    </div>

    <!-- ── 3. Split Area: Antrean Cepat & Status Operasional ── -->
    <div class="dashboard-split">
        <!-- Kolom Kiri: Antrean Verifikasi Cepat -->
        <div class="glass-card" style="padding: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
                <div>
                    <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.15rem; font-weight: 700; color: var(--navy-deep);">
                        Antrean Verifikasi Berkas Warga
                    </h3>
                    <p style="font-size: 0.78rem; color: var(--slate-muted); margin-top: 2px;">
                        Berkas warga Desa {{ $desa->nama_desa ?? '' }} yang memerlukan tindakan pemeriksaan
                    </p>
                </div>
                <a href="{{ route('puskesos.pengajuan.index') }}" class="btn-glass btn-glass-secondary btn-glass-sm">
                    <span>Lihat Seluruh Berkas</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </a>
            </div>

            @if ($antreanTerbaru->isEmpty())
                <div style="text-align: center; padding: 48px 20px; background: rgba(255, 255, 255, 0.5); border-radius: 10px; border: 1px dashed var(--glass-border-subtle);">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--slate-light); margin-bottom: 10px;">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                    <div style="font-weight: 700; color: var(--navy-deep); font-size: 0.95rem;">Tidak Ada Antrean Tertunda</div>
                    <p style="font-size: 0.8rem; color: var(--slate-muted); max-width: 400px; margin: 4px auto 0;">
                        Seluruh permohonan warga saat ini sudah diproses dan diteruskan ke Dinas Sosial.
                    </p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="glass-table">
                        <thead>
                            <tr>
                                <th>No. Registrasi & Tanggal</th>
                                <th>Pasien & RS Rujukan</th>
                                <th>Status DTSEN</th>
                                <th>Status Berkas</th>
                                <th style="text-align: right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($antreanTerbaru as $p)
                                <tr>
                                    <td>
                                        <strong style="color: var(--navy-deep); font-family: 'Space Mono', monospace; font-size: 0.82rem;">
                                            {{ $p->nomor_pengajuan }}
                                        </strong>
                                        <div style="font-size: 0.72rem; color: var(--slate-muted); margin-top: 2px;">
                                            {{ $p->created_at->translatedFormat('d M Y, H:i') }}
                                        </div>
                                    </td>
                                    <td>
                                        <div style="display: flex; align-items: center;">
                                            <span class="table-patient-name">{{ $p->dataPasien->nama_pasien ?? 'Nama Pasien' }}</span>
                                            @if ($p->is_urgent)
                                                <span class="badge-urgent-tag">URGENT</span>
                                            @endif
                                        </div>
                                        <span class="table-patient-sub">
                                            {{ $p->dataPasien->nama_rumah_sakit ?? 'RS Rujukan' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span style="font-size: 0.76rem; font-weight: 600; color: var(--slate-charcoal);">
                                            {{ $p->infoSosial?->desil_label ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($p->status === 'menunggu_verifikasi_desa')
                                            <span class="badge-glass badge-cyan">Menunggu Verifikasi</span>
                                        @elseif ($p->status === 'proses_surat_desa')
                                            <span class="badge-glass badge-amber">Proses Surat Desa</span>
                                        @elseif ($p->status === 'perbaikan_desa')
                                            <span class="badge-glass badge-rose">Revisi Warga</span>
                                        @else
                                            <span class="badge-glass badge-slate">{{ $p->status_label }}</span>
                                        @endif
                                    </td>
                                    <td style="text-align: right;">
                                        @if ($p->status === 'proses_surat_desa')
                                            <a href="{{ route('puskesos.surat.index', $p->id) }}" class="btn-glass btn-glass-warning btn-glass-sm" style="background: var(--accent-amber); color: #fff; border-color: var(--accent-amber);">
                                                <span>Buat Surat</span>
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                            </a>
                                        @else
                                            <a href="{{ route('puskesos.pengajuan.show', $p->id) }}" class="btn-glass btn-glass-primary btn-glass-sm">
                                                <span>Periksa</span>
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Kolom Kanan: Panduan Operasional & Berkas Terkirim -->
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <!-- Panduan SLA Verifikasi -->
            <div class="glass-card" style="padding: 22px;">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                    <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(2, 132, 199, 0.1); color: var(--accent-cyan); display: flex; align-items: center; justify-content: center;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="16" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                        </svg>
                    </div>
                    <h4 style="font-family: 'Space Grotesk', sans-serif; font-size: 0.95rem; font-weight: 700; color: var(--navy-deep);">
                        Alur Verifikasi Desa
                    </h4>
                </div>

                <div style="font-size: 0.8rem; color: var(--slate-charcoal); line-height: 1.6;">
                    <p style="margin-bottom: 8px;">
                        1. <strong>Periksa Dokumen Warga:</strong> Validasi KTP, KK, Surat Rawat Inap RS, Foto Pasien & Rumah, serta DTSEN.
                    </p>
                    <p style="margin-bottom: 8px;">
                        2. <strong>Terbitkan 3 Surat Desa:</strong> Buat Surat Permohonan Kuwu/Lurah, SKTM Desa, dan SPTJM Kuwu/Lurah.
                    </p>
                    <p>
                        3. <strong>Teruskan ke Dinsos:</strong> Serahkan berkas lengkap ke Dinas Sosial Kab. Cirebon untuk penerbitan rekomendasi.
                    </p>
                </div>
            </div>

            <!-- Berkas Terakhir Diteruskan -->
            <div class="glass-card" style="padding: 22px;">
                <h4 style="font-family: 'Space Grotesk', sans-serif; font-size: 0.95rem; font-weight: 700; color: var(--navy-deep); margin-bottom: 14px;">
                    Berkas Terakhir Diserahkan
                </h4>

                @if ($berkasDiteruskan->isEmpty())
                    <p style="font-size: 0.78rem; color: var(--slate-muted);">Belum ada berkas yang diserahkan ke Dinsos.</p>
                @else
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        @foreach ($berkasDiteruskan as $bd)
                            <div style="padding: 10px 12px; background: rgba(255, 255, 255, 0.6); border: 1px solid var(--glass-border-subtle); border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <strong style="font-size: 0.82rem; color: var(--navy-deep); display: block;">
                                        {{ $bd->dataPasien->nama_pasien ?? 'Pasien' }}
                                    </strong>
                                    <span style="font-size: 0.72rem; color: var(--slate-muted); font-family: 'Space Mono', monospace;">
                                        {{ $bd->nomor_pengajuan }}
                                    </span>
                                </div>
                                @php
                                    $bdBadge = match ($bd->status) {
                                        'selesai' => ['class' => 'badge-green', 'label' => 'Rekomendasi Terbit'],
                                        'disetujui' => ['class' => 'badge-green', 'label' => 'Disetujui Dinsos'],
                                        default => ['class' => 'badge-purple', 'label' => 'Di Dinsos'],
                                    };
                                @endphp
                                <span class="badge-glass {{ $bdBadge['class'] }}">
                                    {{ $bdBadge['label'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
