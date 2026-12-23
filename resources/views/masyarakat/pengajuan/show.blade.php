@extends('layouts.masyarakat')

@section('title', 'Detail Permohonan ' . $pengajuan->nomor_pengajuan)

@section('styles')
<style>
    /* ── TRACKER STEPPER (NEO-BRUTALISM) ── */
    .tracking-card {
        background: #ffffff;
        border: 2px solid var(--gov-border);
        border-radius: 4px;
        padding: 20px;
        box-shadow: var(--shadow-hard-sm);
        margin-bottom: 24px;
    }

    /* Desktop Stepper */
    .desktop-tracker {
        display: none;
        position: relative;
        margin: 20px 0 10px;
    }

    @media (min-width: 768px) {
        .desktop-tracker {
            display: flex;
            justify-content: space-between;
        }
    }

    .desktop-tracker::before {
        content: '';
        position: absolute;
        top: 18px;
        left: 30px;
        right: 30px;
        height: 3px;
        background: #e2e8f0;
        border: 1px solid var(--gov-border);
        z-index: 1;
    }

    .track-node {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        flex: 1;
    }

    .track-circle {
        width: 38px;
        height: 38px;
        border-radius: 4px;
        background: #ffffff;
        border: 2px solid var(--gov-border);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        margin-bottom: 8px;
        box-shadow: var(--shadow-hard-sm);
        transition: all 0.2s;
    }

    .track-node.done .track-circle {
        background: var(--gov-green);
        color: #ffffff;
    }

    .track-node.current .track-circle {
        background: var(--gov-gold);
        color: var(--gov-navy-dark);
        transform: scale(1.1);
    }

    .track-node.rejected .track-circle {
        background: var(--gov-red);
        color: #ffffff;
    }

    .track-node-label {
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--gov-muted);
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .track-node.done .track-node-label { color: var(--gov-green-dark); }
    .track-node.current .track-node-label { color: var(--gov-navy); font-weight: 800; }
    .track-node.rejected .track-node-label { color: var(--gov-red); }

    /* Mobile Vertical Stepper (< 768px) */
    .mobile-tracker {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    @media (min-width: 768px) {
        .mobile-tracker {
            display: none;
        }
    }

    .mobile-track-step {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        background: #f8fafc;
        border: 1.5px solid var(--gov-border);
        border-radius: 4px;
    }

    .mobile-track-step.done {
        background: var(--gov-green-light);
        border-color: var(--gov-green);
    }

    .mobile-track-step.current {
        background: var(--gov-gold-light);
        border-color: var(--gov-gold-hover);
        box-shadow: var(--shadow-hard-sm);
    }

    .mobile-track-step.rejected {
        background: var(--gov-red-light);
        border-color: var(--gov-red);
    }

    /* Detail Grid */
    .details-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }

    @media (min-width: 768px) {
        .details-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    .info-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.85rem;
    }

    .info-table tr td {
        padding: 8px 6px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: top;
    }

    .info-table td.label-col {
        width: 40%;
        color: var(--gov-muted);
        font-weight: 600;
    }

    .info-table td.value-col {
        font-weight: 700;
        color: var(--gov-navy);
    }

    /* Documents List */
    .doc-mobile-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    @media (min-width: 768px) {
        .doc-mobile-list {
            display: none;
        }
    }

    .doc-mobile-card {
        background: #f8fafc;
        border: 1.5px solid var(--gov-border);
        border-radius: 4px;
        padding: 12px;
    }

    .doc-desktop-table {
        display: none;
        width: 100%;
        border-collapse: collapse;
        font-size: 0.85rem;
    }

    @media (min-width: 768px) {
        .doc-desktop-table {
            display: table;
        }
    }

    .doc-desktop-table th {
        background: #f1f5f9;
        color: var(--gov-navy);
        font-weight: 700;
        padding: 10px 12px;
        border-bottom: 2px solid var(--gov-border);
        font-size: 0.78rem;
        text-transform: uppercase;
        text-align: left;
    }

    .doc-desktop-table td {
        padding: 12px;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }
</style>
@endsection

@section('content')
<div style="max-width: 1000px; margin: 0 auto;">

    <!-- Top Action Bar -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 14px; margin-bottom: 20px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <a href="{{ route('masyarakat.pengajuan.index') }}" class="btn-neo btn-neo-white btn-neo-sm">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                <span>Kembali</span>
            </a>
            <div>
                <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.35rem; font-weight: 700; color: var(--gov-navy); margin: 0;">
                    {{ $pengajuan->nomor_pengajuan }}
                </h2>
                <div style="font-size: 0.78rem; color: var(--gov-muted); margin-top: 2px;">
                    Diajukan pada {{ $pengajuan->created_at->translatedFormat('d F Y, H:i') }} WIB
                </div>
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 8px;">
            <span class="status-badge {{ $pengajuan->status_badge_class }}" style="font-size: 0.85rem; padding: 6px 14px;">
                {{ $pengajuan->status_label }}
            </span>
            @if ($pengajuan->canBeEditedByMasyarakat())
                <a href="{{ route('masyarakat.pengajuan.edit', $pengajuan->id) }}" class="btn-neo btn-neo-gold btn-neo-sm">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span>Perbaiki Berkas</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Alert Box jika Status Perlu Perbaikan -->
    @if (in_array($pengajuan->status, ['perbaikan_desa', 'perbaikan_dinsos']))
        <div class="alert-box error" style="margin-bottom: 24px;">
            <div class="alert-icon">⚠</div>
            <div class="alert-content">
                <strong>Permohonan Memerlukan Perbaikan Dokumen / Data</strong>
                <p style="margin: 4px 0 8px; font-size: 0.85rem;">
                    Petugas <strong>{{ $pengajuan->status === 'perbaikan_desa' ? 'Puskesos Desa' : 'Dinas Sosial' }}</strong> meminta Anda untuk memperbaiki berkas dengan catatan:
                </p>
                <div style="background: rgba(0,0,0,0.06); padding: 8px 12px; border-radius: 4px; font-weight: 700; color: var(--gov-red-dark); margin-bottom: 12px;">
                    "{{ $pengajuan->status === 'perbaikan_desa' ? $pengajuan->catatan_desa : $pengajuan->catatan_dinsos }}"
                </div>
                <a href="{{ route('masyarakat.pengajuan.edit', $pengajuan->id) }}" class="btn-neo btn-neo-danger btn-neo-sm">
                    <span>Unggah Perbaikan Sekarang &rarr;</span>
                </a>
            </div>
        </div>
    @endif

    <!-- Alert Box jika Selesai / Terbit Rekomendasi -->
    @if ($pengajuan->status === 'selesai' && $pengajuan->suratRekomendasi)
        <div class="alert-box success" style="margin-bottom: 24px; display: block; border-left: 6px solid var(--gov-green); background: #f0fdf4; border: 2px solid var(--gov-green); box-shadow: var(--shadow-hard-sm); padding: 22px;">
            <div style="display: flex; align-items: flex-start; gap: 16px; flex-wrap: wrap;">
                <div style="width: 44px; height: 44px; border-radius: 8px; background: var(--gov-green); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; font-weight: 900; border: 2px solid #0f172a; box-shadow: 2px 2px 0 #0f172a; flex-shrink: 0;">
                    ✓
                </div>
                <div style="flex: 1; min-width: 260px;">
                    <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.15rem; font-weight: 800; color: #166534; margin: 0 0 6px;">
                        Surat Rekomendasi JAMKESDA Resmi Telah Diterbitkan!
                    </h3>
                    <p style="font-size: 0.86rem; color: #374151; margin: 0 0 8px; line-height: 1.5;">
                        Permohonan Anda telah disetujui resmi oleh Dinas Sosial Kabupaten Cirebon. Dokumen rekomendasi ini sah untuk diserahkan ke pihak Rumah Sakit guna jaminan pembiayaan rawat inap.
                    </p>
                    <div style="font-size: 0.82rem; color: #1f2937; margin-bottom: 16px;">
                        Nomor Surat: <strong style="font-family: 'JetBrains Mono', monospace; background: rgba(0,0,0,0.06); padding: 2px 8px; border-radius: 4px; border: 1px solid rgba(0,0,0,0.1);">{{ $pengajuan->suratRekomendasi->nomor_surat }}</strong>
                        <span style="margin: 0 8px; color: #9ca3af;">&bull;</span>
                        Tanggal Terbit: <strong>{{ $pengajuan->suratRekomendasi->tanggal_surat?->translatedFormat('d F Y') ?? '-' }}</strong>
                    </div>

                    <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                        <a href="{{ route('dinsos.rekomendasi.preview', $pengajuan->suratRekomendasi->id) }}" target="_blank" class="btn-neo btn-neo-primary">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <span>Lihat & Cetak Surat Rekomendasi</span>
                        </a>

                        <a href="{{ route('dinsos.rekomendasi.download-docx', $pengajuan->suratRekomendasi->id) }}" class="btn-neo btn-neo-white">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Unduh File Word (.DOCX)</span>
                        </a>

                        @if ($pengajuan->suratRekomendasi->path_dokumen)
                            <a href="{{ route('dinsos.rekomendasi.download-berkas', $pengajuan->suratRekomendasi->id) }}" class="btn-neo btn-neo-gold">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>Unduh Berkas Scan Fisik</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- ── PROGRESS TRACKER STEPPER ── -->
    <div class="tracking-card">
        <h3 class="neo-card-title" style="font-size: 1rem; margin-bottom: 14px;">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            <span>Alur Proses Verifikasi JAMKESDA</span>
        </h3>

        @php
            $status = $pengajuan->status;
            $level = match ($status) {
                'draft' => 0,
                'menunggu_verifikasi_desa' => 1,
                'perbaikan_desa' => 1,
                'proses_surat_desa' => 2,
                'diteruskan_ke_dinsos' => 3,
                'menunggu_verifikasi_dinsos' => 4,
                'perbaikan_dinsos' => 4,
                'disetujui' => 5,
                'selesai' => 6,
                'ditolak' => -1,
                default => 1,
            };
        @endphp

        <!-- Desktop Stepper (>= 768px) -->
        <div class="desktop-tracker">
            <div class="track-node {{ $level >= 1 ? 'done' : ($level == 0 ? 'current' : '') }}">
                <div class="track-circle" aria-hidden="true">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </div>
                <div class="track-node-label">1. Diajukan</div>
            </div>
            <div class="track-node {{ $level > 1 ? 'done' : ($level == 1 ? 'current' : '') }}">
                <div class="track-circle" aria-hidden="true">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <div class="track-node-label">2. Verif. Desa</div>
            </div>
            <div class="track-node {{ $level > 2 ? 'done' : ($level == 2 ? 'current' : '') }}">
                <div class="track-circle" aria-hidden="true">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div class="track-node-label">3. Surat Kuwu</div>
            </div>
            <div class="track-node {{ $level > 3 ? 'done' : ($level == 3 ? 'current' : '') }}">
                <div class="track-circle" aria-hidden="true">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                </div>
                <div class="track-node-label">4. Ke Dinsos</div>
            </div>
            <div class="track-node {{ $level > 4 ? 'done' : ($level == 4 ? 'current' : '') }}">
                <div class="track-circle" aria-hidden="true">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div class="track-node-label">5. Verif. Dinsos</div>
            </div>
            <div class="track-node {{ $level == 6 ? 'done' : ($status == 'ditolak' ? 'rejected' : ($level == 5 ? 'current' : '')) }}">
                <div class="track-circle" aria-hidden="true">
                    @if ($status == 'ditolak')
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    @else
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    @endif
                </div>
                <div class="track-node-label">{{ $status == 'ditolak' ? 'Ditolak' : '6. Terbit' }}</div>
            </div>
        </div>

        <!-- Mobile Stepper (< 768px) -->
        <div class="mobile-tracker">
            <div class="mobile-track-step {{ $level >= 1 ? 'done' : ($level == 0 ? 'current' : '') }}">
                <span style="display: inline-flex; color: var(--gov-navy); flex-shrink: 0;" aria-hidden="true">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </span>
                <span style="font-weight: 700; font-size: 0.85rem;">1. Permohonan Dikirim ke Desa</span>
            </div>
            <div class="mobile-track-step {{ $level > 1 ? 'done' : ($level == 1 ? 'current' : '') }}">
                <span style="display: inline-flex; color: var(--gov-navy); flex-shrink: 0;" aria-hidden="true">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <span style="font-weight: 700; font-size: 0.85rem;">2. Pemeriksaan Berkas Puskesos Desa</span>
            </div>
            <div class="mobile-track-step {{ $level > 2 ? 'done' : ($level == 2 ? 'current' : '') }}">
                <span style="display: inline-flex; color: var(--gov-navy); flex-shrink: 0;" aria-hidden="true">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </span>
                <span style="font-weight: 700; font-size: 0.85rem;">3. Penerbitan Surat Permohonan & SPTJM Kuwu</span>
            </div>
            <div class="mobile-track-step {{ $level > 3 ? 'done' : ($level == 3 ? 'current' : '') }}">
                <span style="display: inline-flex; color: var(--gov-navy); flex-shrink: 0;" aria-hidden="true">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                </span>
                <span style="font-weight: 700; font-size: 0.85rem;">4. Berkas Diteruskan ke Dinas Sosial</span>
            </div>
            <div class="mobile-track-step {{ $level > 4 ? 'done' : ($level == 4 ? 'current' : '') }}">
                <span style="display: inline-flex; color: var(--gov-navy); flex-shrink: 0;" aria-hidden="true">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </span>
                <span style="font-weight: 700; font-size: 0.85rem;">5. Verifikasi DTSEN oleh Dinas Sosial</span>
            </div>
            <div class="mobile-track-step {{ $level == 6 ? 'done' : ($status == 'ditolak' ? 'rejected' : ($level == 5 ? 'current' : '')) }}">
                <span style="display: inline-flex; color: {{ $status == 'ditolak' ? 'var(--gov-red)' : 'var(--gov-navy)' }}; flex-shrink: 0;" aria-hidden="true">
                    @if ($status == 'ditolak')
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    @else
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    @endif
                </span>
                <span style="font-weight: 700; font-size: 0.85rem;">
                    {{ $status == 'ditolak' ? 'Permohonan Ditolak' : '6. Rekomendasi JAMKESDA Terbit' }}
                </span>
            </div>
        </div>
    </div>

    <!-- ── DATA PASIEN & PEMOHON GRID ── -->
    <div class="details-grid">
        <!-- Card Pasien -->
        <div class="neo-card" style="margin-bottom: 0;">
            <div class="neo-card-header">
                <h3 class="neo-card-title" style="font-size: 0.95rem;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span>Data Pasien & Perawatan</span>
                </h3>
            </div>
            <table class="info-table">
                <tr>
                    <td class="label-col">Nama Pasien</td>
                    <td class="value-col">{{ $pengajuan->dataPasien->nama_pasien ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label-col">NIK Pasien</td>
                    <td class="value-col">{{ $pengajuan->dataPasien->nik_pasien ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label-col">Jenis Kelamin</td>
                    <td class="value-col">{{ $pengajuan->dataPasien->jenis_kelamin_label ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label-col">TTL</td>
                    <td class="value-col">
                        {{ $pengajuan->dataPasien->tempat_lahir ?? '-' }}, 
                        {{ $pengajuan->dataPasien->tanggal_lahir ? $pengajuan->dataPasien->tanggal_lahir->format('d/m/Y') : '-' }}
                    </td>
                </tr>
                <tr>
                    <td class="label-col">Rumah Sakit</td>
                    <td class="value-col" style="color: var(--gov-blue);">{{ $pengajuan->dataPasien->nama_rumah_sakit ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label-col">Tgl Rawat Inap</td>
                    <td class="value-col">{{ $pengajuan->dataPasien->tanggal_rawat_inap ? $pengajuan->dataPasien->tanggal_rawat_inap->format('d/m/Y') : '-' }}</td>
                </tr>
                <tr>
                    <td class="label-col">Ruang / Kelas</td>
                    <td class="value-col">{{ $pengajuan->dataPasien->ruang_kelas ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <!-- Card Pemohon -->
        <div class="neo-card" style="margin-bottom: 0;">
            <div class="neo-card-header">
                <h3 class="neo-card-title" style="font-size: 0.95rem;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>Data Pemohon & Wilayah</span>
                </h3>
            </div>
            <table class="info-table">
                <tr>
                    <td class="label-col">Nama Pemohon</td>
                    <td class="value-col">{{ $pengajuan->dataPemohon->nama_pemohon ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label-col">NIK Pemohon</td>
                    <td class="value-col">{{ $pengajuan->dataPemohon->nik_pemohon ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label-col">Hubungan</td>
                    <td class="value-col">{{ $pengajuan->dataPemohon->hubungan_label ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label-col">No. Telepon / WA</td>
                    <td class="value-col">{{ $pengajuan->dataPemohon->nomor_telepon ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label-col">Desa Tujuan</td>
                    <td class="value-col">
                        <strong>Desa {{ $pengajuan->desaKelurahan->nama_desa ?? '-' }}</strong>
                        <div style="font-size: 0.72rem; color: var(--gov-muted);">Kec. {{ $pengajuan->desaKelurahan->kecamatan ?? '-' }}</div>
                    </td>
                </tr>
                <tr>
                    <td class="label-col">Status DTSEN</td>
                    <td class="value-col">
                        <span class="status-badge status-info">{{ $pengajuan->infoSosial->desil_label ?? '-' }}</span>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <!-- ── DOKUMEN PERSYARATAN ── -->
    <div class="neo-card" style="margin-top: 24px;">
        <div class="neo-card-header">
            <h3 class="neo-card-title" style="font-size: 1rem;">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                <span>Dokumen Persyaratan yang Diunggah</span>
            </h3>
        </div>

        @if ($pengajuan->dokumenPengajuans->isEmpty())
            <div style="text-align: center; padding: 24px; color: var(--gov-muted); font-size: 0.85rem;">
                Belum ada berkas dokumen yang terunggah.
            </div>
        @else

            <!-- Mobile Doc List (< 768px) -->
            <div class="doc-mobile-list">
                @foreach ($pengajuan->dokumenPengajuans as $dok)
                    <div class="doc-mobile-card">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 6px;">
                            <div>
                                <strong style="font-size: 0.88rem; color: var(--gov-navy);">{{ $dok->nama_jenis }}</strong>
                                @if ($dok->versi > 1)
                                    <span class="status-badge status-warning" style="font-size: 0.65rem;">v{{ $dok->versi }} Revisi</span>
                                @endif
                            </div>
                            <div>
                                {!! $dok->status_badge !!}
                            </div>
                        </div>

                        <div style="font-size: 0.78rem; color: var(--gov-muted); margin-bottom: 8px;">
                            {{ $dok->nama_file_asli }} ({{ round($dok->ukuran_file / 1024) }} KB)
                        </div>

                        @if ($dok->catatan_dokumen)
                            <div style="font-size: 0.75rem; color: var(--gov-red-dark); background: var(--gov-red-light); padding: 4px 8px; border-radius: 3px; margin-bottom: 8px;">
                                Catatan: {{ $dok->catatan_dokumen }}
                            </div>
                        @endif

                        <div style="display: flex; gap: 6px;">
                            <a href="{{ route('masyarakat.dokumen.show', $dok->id) }}" target="_blank" class="btn-neo btn-neo-white btn-neo-sm btn-neo-block">
                                <span>Lihat</span>
                            </a>
                            <a href="{{ route('masyarakat.dokumen.download', $dok->id) }}" class="btn-neo btn-neo-primary btn-neo-sm btn-neo-block">
                                <span>Unduh</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Desktop Doc Table (>= 768px) -->
            <table class="doc-desktop-table">
                <thead>
                    <tr>
                        <th>Jenis Dokumen</th>
                        <th>Nama File</th>
                        <th>Status Pemeriksaan</th>
                        <th>Catatan Petugas</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengajuan->dokumenPengajuans as $dok)
                        <tr>
                            <td>
                                <strong>{{ $dok->nama_jenis }}</strong>
                                @if ($dok->versi > 1)
                                    <span class="status-badge status-warning" style="font-size: 0.65rem; margin-left: 4px;">v{{ $dok->versi }}</span>
                                @endif
                            </td>
                            <td style="font-size: 0.8rem; color: var(--gov-muted);">
                                {{ Str::limit($dok->nama_file_asli, 24) }}
                                <div style="font-size: 0.7rem;">({{ round($dok->ukuran_file / 1024) }} KB)</div>
                            </td>
                            <td>
                                {!! $dok->status_badge !!}
                            </td>
                            <td style="font-size: 0.8rem; color: var(--gov-red);">
                                {{ $dok->catatan_dokumen ?: '-' }}
                            </td>
                            <td>
                                <div style="display: flex; justify-content: center; gap: 6px;">
                                    <a href="{{ route('masyarakat.dokumen.show', $dok->id) }}" target="_blank" class="btn-neo btn-neo-white btn-neo-sm">
                                        <span>Lihat</span>
                                    </a>
                                    <a href="{{ route('masyarakat.dokumen.download', $dok->id) }}" class="btn-neo btn-neo-primary btn-neo-sm">
                                        <span>Unduh</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @endif
    </div>

    <!-- ── RIWAYAT CATATAN & PERJALANAN STATUS ── -->
    <div class="neo-card" style="margin-top: 24px;">
        <div class="neo-card-header">
            <h3 class="neo-card-title" style="font-size: 1rem;">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Riwayat Aktivitas & Perjalanan Status</span>
            </h3>
        </div>

        @if ($pengajuan->statusHistories->isEmpty())
            <div style="text-align: center; padding: 20px; color: var(--gov-muted); font-size: 0.85rem;">
                Belum ada catatan riwayat.
            </div>
        @else
            <div style="display: flex; flex-direction: column; gap: 12px;">
                @foreach ($pengajuan->statusHistories as $history)
                    <div style="display: flex; gap: 12px; padding-bottom: 12px; border-bottom: 1px solid #e2e8f0;">
                        <div style="display: inline-flex; color: var(--gov-navy); padding-top: 2px;" aria-hidden="true">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div style="flex: 1;">
                            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                                <strong style="font-size: 0.85rem; color: var(--gov-navy);">
                                    {{ $history->getStatusLabel($history->status_baru) }}
                                </strong>
                                <span style="font-size: 0.72rem; color: var(--gov-muted);">
                                    {{ $history->created_at->translatedFormat('d M Y, H:i') }}
                                </span>
                            </div>
                            <p style="font-size: 0.82rem; color: var(--gov-muted); margin: 3px 0 0;">
                                {{ $history->catatan ?: 'Status diperbarui oleh petugas sistem.' }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection