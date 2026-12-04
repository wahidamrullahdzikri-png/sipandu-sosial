@extends('layouts.puskesos')

@section('title', 'Dashboard Puskesos Desa')
@section('page-title', 'Dashboard Puskesos Desa')
@section('page-subtitle', 'Pusat Kendali Verifikasi Berkas Wilayah ' . ($desa->nama_desa ?? 'Desa'))

@push('styles')
<style>
    /* ── Header Banner Identitas Wilayah (Neo-Glass) ── */
    .desa-banner-card {
        padding: 26px 32px;
        margin-bottom: 28px;
        background: var(--glass-surface);
        backdrop-filter: var(--glass-blur);
        -webkit-backdrop-filter: var(--glass-blur);
        border: 2px solid var(--neo-border);
        border-radius: var(--radius-card);
        box-shadow: var(--neo-shadow);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .desa-banner-left {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .desa-icon-badge {
        width: 58px;
        height: 58px;
        background: var(--accent-cyan);
        border: 2px solid var(--neo-border);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        box-shadow: var(--neo-shadow-sm);
        flex-shrink: 0;
    }

    .desa-title {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 1.45rem;
        font-weight: 800;
        color: var(--ink-navy);
        line-height: 1.2;
        letter-spacing: -0.4px;
    }

    .desa-meta-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 8px;
    }

    .pill-info {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 4px 12px;
        background: #ffffff;
        border: 1.5px solid var(--neo-border);
        border-radius: var(--radius-pill);
        box-shadow: var(--neo-shadow-sm);
        color: var(--ink-charcoal);
    }

    /* ── Metric Grid (Neo-Glass Cards) ── */
    .metric-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        padding: 22px 24px;
        border-radius: var(--radius-card);
        background: var(--glass-surface);
        backdrop-filter: var(--glass-blur);
        -webkit-backdrop-filter: var(--glass-blur);
        border: 2px solid var(--neo-border);
        box-shadow: var(--neo-shadow);
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
    }

    .stat-card:hover {
        transform: translate(-2px, -2px);
        box-shadow: var(--neo-shadow-lg);
    }

    .stat-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
    }

    .stat-card-label {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--ink-muted);
    }

    .stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        border: 2px solid var(--neo-border);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: var(--neo-shadow-sm);
    }

    .stat-card-value {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 2.3rem;
        font-weight: 800;
        color: var(--ink-navy);
        line-height: 1;
        letter-spacing: -0.5px;
    }

    .stat-card-footer {
        margin-top: 10px;
        font-size: 0.76rem;
        font-weight: 600;
        color: var(--ink-muted);
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* ── Split Layout ── */
    .dashboard-split {
        display: grid;
        grid-template-columns: 2.2fr 1fr;
        gap: 26px;
    }

    @media (max-width: 1080px) {
        .dashboard-split {
            grid-template-columns: 1fr;
        }
    }

    /* ── Neo-Glass Table ── */
    .table-responsive {
        overflow-x: auto;
    }

    .glass-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 0.86rem;
    }

    .glass-table th {
        background: #f1f5f9;
        padding: 14px 18px;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--ink-navy);
        text-align: left;
        border-bottom: 2px solid var(--neo-border);
    }

    .glass-table th:first-child {
        border-top-left-radius: 10px;
    }
    .glass-table th:last-child {
        border-top-right-radius: 10px;
    }

    .glass-table td {
        padding: 16px 18px;
        border-bottom: 1.5px solid rgba(15, 23, 42, 0.15);
        vertical-align: middle;
        background: rgba(255, 255, 255, 0.55);
        transition: background 0.15s ease;
    }

    .glass-table tr:hover td {
        background: rgba(255, 255, 255, 0.95);
    }

    .table-patient-name {
        font-weight: 800;
        color: var(--ink-navy);
        font-size: 0.94rem;
        display: block;
    }

    .table-patient-sub {
        font-size: 0.76rem;
        font-weight: 600;
        color: var(--ink-muted);
        margin-top: 2px;
    }

    .badge-urgent-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: var(--accent-rose);
        color: #ffffff;
        border: 1.5px solid var(--neo-border);
        box-shadow: var(--neo-shadow-sm);
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.68rem;
        font-weight: 800;
        padding: 2px 7px;
        border-radius: 4px;
        margin-left: 8px;
    }
</style>
@endpush

@section('content')
    <!-- ── 1. Header Banner Identitas Wilayah ── -->
    <div class="desa-banner-card">
        <div class="desa-banner-left">
            <div class="desa-icon-badge">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
            </div>
            <div>
                <div class="desa-title">Wilayah Binaan: Desa {{ $desa->nama_desa ?? '-' }}</div>
                <div class="desa-meta-pills">
                    <span class="pill-info">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 14 14"></polyline></svg>
                        Kecamatan {{ $desa->kecamatan ?? '-' }}
                    </span>
                    <span class="pill-info">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        {{ $desa->jabatan_pejabat ?? 'Kuwu' }}: <strong>{{ $desa->nama_kuwu_lurah ?? '-' }}</strong>
                    </span>
                    <span class="pill-info" style="background: #d1fae5; color: #065f46;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        Akun Petugas Terverifikasi
                    </span>
                </div>
            </div>
        </div>

        <div>
            <a href="{{ route('puskesos.bantuan.create') }}" class="btn-glass btn-glass-primary">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="8.5" cy="7" r="4"></circle>
                    <line x1="20" y1="8" x2="20" y2="14"></line>
                    <line x1="23" y1="11" x2="17" y2="11"></line>
                </svg>
                <span>Daftarkan Warga (Bantuan Langsung)</span>
            </a>
        </div>
    </div>

    <!-- ── 2. Metrik Antrean Wilayah (Neo-Glass Stats) ── -->
    <div class="metric-grid">
        <!-- Antrean Baru Masuk -->
        <div class="stat-card" style="border-top: 5px solid var(--accent-cyan);">
            <div class="stat-card-header">
                <div class="stat-card-label">Menunggu Verifikasi</div>
                <div class="stat-icon" style="background: var(--accent-cyan-light); color: var(--accent-cyan);">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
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
        <div class="stat-card" style="border-top: 5px solid var(--accent-rose); background: rgba(254, 226, 226, 0.4);">
            <div class="stat-card-header">
                <div class="stat-card-label" style="color: var(--accent-rose-dark);">KASUS DARURAT (URGENT)</div>
                <div class="stat-icon" style="background: var(--accent-rose); color: #ffffff;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                    </svg>
                </div>
            </div>
            <div class="stat-card-value" style="color: var(--accent-rose-dark);">{{ $stats['urgent_count'] }}</div>
            <div class="stat-card-footer">
                <span>Pasien ICU / Rawat Kritis</span>
            </div>
        </div>

        <!-- Dalam Proses Surat Desa -->
        <div class="stat-card" style="border-top: 5px solid var(--accent-amber);">
            <div class="stat-card-header">
                <div class="stat-card-label">Proses Surat Desa</div>
                <div class="stat-icon" style="background: var(--accent-amber-light); color: var(--accent-amber-dark);">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                    </svg>
                </div>
            </div>
            <div class="stat-card-value">{{ $stats['proses_surat'] }}</div>
            <div class="stat-card-footer">
                <span>Dokumen sah, cetak 3 surat</span>
            </div>
        </div>

        <!-- Menunggu Revisi Warga -->
        <div class="stat-card" style="border-top: 5px solid #64748b;">
            <div class="stat-card-header">
                <div class="stat-card-label">Revisi Warga</div>
                <div class="stat-icon" style="background: #f1f5f9; color: var(--ink-charcoal);">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                </div>
            </div>
            <div class="stat-card-value">{{ $stats['perbaikan_warga'] }}</div>
            <div class="stat-card-footer">
                <span>Dokumen dikembalikan</span>
            </div>
        </div>

        <!-- Total Berkas Diteruskan / Selesai -->
        <div class="stat-card" style="border-top: 5px solid var(--accent-green); background: rgba(209, 250, 229, 0.4);">
            <div class="stat-card-header">
                <div class="stat-card-label" style="color: var(--accent-green-dark);">Di Dinsos / Selesai</div>
                <div class="stat-icon" style="background: var(--accent-green); color: #ffffff;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </div>
            </div>
            <div class="stat-card-value" style="color: var(--accent-green-dark);">{{ $stats['diteruskan'] }}</div>
            <div class="stat-card-footer">
                <span>Dari total {{ $stats['total_pengajuan'] }} berkas</span>
            </div>
        </div>
    </div>

    <!-- ── 3. Split Area: Antrean & Status Operasional ── -->
    <div class="dashboard-split">
        <!-- Kolom Kiri: Antrean Verifikasi -->
        <div class="glass-card" style="padding: 28px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px;">
                <div>
                    <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.25rem; font-weight: 800; color: var(--ink-navy); letter-spacing: -0.3px;">
                        Antrean Verifikasi Berkas Warga
                    </h3>
                    <p style="font-size: 0.82rem; color: var(--ink-muted); font-weight: 600; margin-top: 3px;">
                        Permohonan warga Desa {{ $desa->nama_desa ?? '' }} yang memerlukan pemeriksaan dokumen
                    </p>
                </div>
                <a href="{{ route('puskesos.pengajuan.index') }}" class="btn-glass btn-glass-secondary btn-glass-sm">
                    <span>Lihat Seluruh Berkas</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </a>
            </div>

            @if ($antreanTerbaru->isEmpty())
                <div style="text-align: center; padding: 56px 24px; background: rgba(255, 255, 255, 0.6); border-radius: 12px; border: 2px dashed var(--neo-border);">
                    <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--accent-cyan); margin-bottom: 12px;">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                    <div style="font-family: 'Space Grotesk', sans-serif; font-weight: 800; color: var(--ink-navy); font-size: 1.05rem;">Tidak Ada Antrean Tertunda</div>
                    <p style="font-size: 0.84rem; color: var(--ink-muted); font-weight: 600; max-width: 420px; margin: 6px auto 0; line-height: 1.5;">
                        Seluruh permohonan warga saat ini sudah diperiksa dan diserahkan ke Dinas Sosial Kabupaten Cirebon.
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
                                        <strong style="color: var(--ink-navy); font-size: 0.86rem; font-family: 'JetBrains Mono', monospace; font-weight: 700;">
                                            {{ $p->nomor_pengajuan }}
                                        </strong>
                                        <div style="font-size: 0.74rem; color: var(--ink-muted); font-weight: 600; margin-top: 2px;">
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
                                        <span style="font-size: 0.78rem; font-weight: 700; color: var(--ink-charcoal);">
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
                                            <a href="{{ route('puskesos.surat.index', $p->id) }}" class="btn-glass btn-glass-warning btn-glass-sm">
                                                <span>Buat Surat</span>
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                            </a>
                                        @else
                                            <a href="{{ route('puskesos.pengajuan.show', $p->id) }}" class="btn-glass btn-glass-primary btn-glass-sm">
                                                <span>Periksa</span>
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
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

        <!-- Kolom Kanan: Alur & Berkas Terkirim -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
            <!-- Panduan Alur -->
            <div class="glass-card" style="padding: 26px;">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 14px;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: var(--accent-cyan-light); border: 1.5px solid var(--neo-border); color: #0284c7; display: flex; align-items: center; justify-content: center; box-shadow: var(--neo-shadow-sm);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="16" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                        </svg>
                    </div>
                    <h4 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.05rem; font-weight: 800; color: var(--ink-navy);">
                        Alur Verifikasi Desa
                    </h4>
                </div>

                <div style="font-size: 0.84rem; color: var(--ink-charcoal); line-height: 1.65;">
                    <div style="margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1.5px dashed rgba(15, 23, 42, 0.2);">
                        <strong style="color: var(--ink-navy); display: block;">1. Periksa Dokumen Warga</strong>
                        Validasi KTP, KK, Surat Rawat Inap RS, Foto Pasien & Rumah, serta status DTSEN.
                    </div>
                    <div style="margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1.5px dashed rgba(15, 23, 42, 0.2);">
                        <strong style="color: var(--ink-navy); display: block;">2. Terbitkan 3 Surat Desa</strong>
                        Cetak Surat Permohonan Kuwu/Lurah, SKTM Desa, dan SPTJM Kuwu/Lurah.
                    </div>
                    <div>
                        <strong style="color: var(--ink-navy); display: block;">3. Teruskan ke Dinsos</strong>
                        Serahkan berkas lengkap ke Dinas Sosial Kab. Cirebon untuk penerbitan rekomendasi.
                    </div>
                </div>
            </div>

            <!-- Berkas Terakhir Diserahkan -->
            <div class="glass-card" style="padding: 26px;">
                <h4 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.05rem; font-weight: 800; color: var(--ink-navy); margin-bottom: 16px;">
                    Berkas Terakhir Diserahkan
                </h4>

                @if ($berkasDiteruskan->isEmpty())
                    <p style="font-size: 0.82rem; color: var(--ink-muted); font-weight: 600;">Belum ada berkas yang diserahkan ke Dinsos.</p>
                @else
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        @foreach ($berkasDiteruskan as $bd)
                            <div style="padding: 12px 14px; background: rgba(255, 255, 255, 0.8); border: 1.5px solid var(--neo-border); border-radius: 10px; box-shadow: var(--neo-shadow-sm); display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <strong style="font-size: 0.86rem; color: var(--ink-navy); display: block;">
                                        {{ $bd->dataPasien->nama_pasien ?? 'Pasien' }}
                                    </strong>
                                    <span style="font-size: 0.74rem; color: var(--ink-muted); font-family: 'JetBrains Mono', monospace; font-weight: 700;">
                                        {{ $bd->nomor_pengajuan }}
                                    </span>
                                </div>
                                <span class="badge-glass {{ $bd->status === 'selesai' ? 'badge-green' : 'badge-cyan' }}">
                                    {{ $bd->status === 'selesai' ? 'Rekom Terbit' : 'Di Dinsos' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
