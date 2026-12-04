@extends('layouts.masyarakat')

@section('title', 'Daftar Pengajuan Saya')

@section('styles')
<style>
    /* ── FILTER & TOOLBAR ── */
    .filter-card {
        background: #ffffff;
        border: 2px solid var(--gov-border);
        border-radius: 4px;
        padding: 16px;
        box-shadow: var(--shadow-hard-sm);
        margin-bottom: 20px;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
    }

    @media (min-width: 640px) {
        .filter-grid {
            grid-template-columns: 2fr 1.5fr auto;
            align-items: center;
        }
    }

    .quick-filter-bar {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        padding-bottom: 6px;
        margin-bottom: 16px;
        -webkit-overflow-scrolling: touch;
    }

    .quick-filter-pill {
        padding: 6px 12px;
        font-size: 0.78rem;
        font-weight: 700;
        background: #ffffff;
        border: 1.5px solid var(--gov-border);
        border-radius: 4px;
        white-space: nowrap;
        color: var(--gov-navy);
        box-shadow: 1px 1px 0px var(--gov-border);
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .quick-filter-pill:hover {
        background: var(--gov-blue-subtle);
    }

    .quick-filter-pill.active {
        background: var(--gov-navy);
        color: #ffffff;
        border-color: var(--gov-border);
    }

    /* ── MOBILE CARD LIST ── */
    .mobile-pengajuan-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    @media (min-width: 840px) {
        .mobile-pengajuan-list {
            display: none;
        }
    }

    .mobile-pengajuan-card {
        background: #ffffff;
        border: 2px solid var(--gov-border);
        border-radius: 4px;
        padding: 16px;
        box-shadow: var(--shadow-hard-sm);
    }

    .mobile-pengajuan-card.is-urgent {
        border-left: 6px solid var(--gov-red);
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
        font-size: 0.95rem;
        color: var(--gov-navy);
    }

    .mobile-patient-name {
        font-weight: 700;
        font-size: 1rem;
        color: var(--gov-text);
        margin-bottom: 2px;
    }

    .mobile-hospital-name {
        font-size: 0.82rem;
        color: var(--gov-muted);
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 5px;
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

    /* ── DESKTOP TABLE ── */
    .desktop-table-container {
        display: none;
        overflow-x: auto;
    }

    @media (min-width: 840px) {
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
        padding: 12px 14px;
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

    /* Pagination */
    .pagination-wrapper {
        margin-top: 20px;
        display: flex;
        justify-content: center;
    }
</style>
@endsection

@section('content')

    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; margin-bottom: 20px;">
        <div>
            <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.35rem; font-weight: 700; color: var(--gov-navy); margin-bottom: 4px;">
                Daftar Pengajuan JAMKESDA
            </h2>
            <p style="color: var(--gov-muted); font-size: 0.85rem; margin: 0;">
                Pantau status verifikasi dan perkembangan surat rekomendasi permohonan Anda.
            </p>
        </div>
        <div>
            <a href="{{ route('masyarakat.pengajuan.create') }}" class="btn-neo btn-neo-gold">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Buat Pengajuan Baru</span>
            </a>
        </div>
    </div>

    <!-- Quick Status Filter Pills -->
    <div class="quick-filter-bar">
        <a href="{{ route('masyarakat.pengajuan.index') }}" class="quick-filter-pill {{ !request('status') ? 'active' : '' }}">
            Semua Pengajuan
        </a>
        <a href="{{ route('masyarakat.pengajuan.index', ['status' => 'menunggu_verifikasi_desa']) }}" class="quick-filter-pill {{ request('status') === 'menunggu_verifikasi_desa' ? 'active' : '' }}">
            Verifikasi Desa
        </a>
        <a href="{{ route('masyarakat.pengajuan.index', ['status' => 'menunggu_verifikasi_dinsos']) }}" class="quick-filter-pill {{ request('status') === 'menunggu_verifikasi_dinsos' ? 'active' : '' }}">
            Verifikasi Dinsos
        </a>
        <a href="{{ route('masyarakat.pengajuan.index', ['status' => 'perbaikan_desa']) }}" class="quick-filter-pill {{ in_array(request('status'), ['perbaikan_desa', 'perbaikan_dinsos']) ? 'active' : '' }}">
            Perlu Perbaikan
        </a>
        <a href="{{ route('masyarakat.pengajuan.index', ['status' => 'selesai']) }}" class="quick-filter-pill {{ request('status') === 'selesai' ? 'active' : '' }}">
            Selesai / Terbit
        </a>
    </div>

    <!-- Search & Filter Bar -->
    <div class="filter-card">
        <form method="GET" action="{{ route('masyarakat.pengajuan.index') }}" class="filter-grid">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Cari nomor registrasi, nama pasien, RS..." 
                       class="neo-input" style="padding: 9px 12px; font-size: 0.85rem;">
            </div>
            <div>
                <select name="status" class="neo-select" style="padding: 9px 12px; font-size: 0.85rem;">
                    <option value="">-- Semua Status --</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft (Belum Kirim)</option>
                    <option value="menunggu_verifikasi_desa" {{ request('status') === 'menunggu_verifikasi_desa' ? 'selected' : '' }}>Menunggu Verifikasi Desa</option>
                    <option value="perbaikan_desa" {{ request('status') === 'perbaikan_desa' ? 'selected' : '' }}>Perbaikan Desa</option>
                    <option value="proses_surat_desa" {{ request('status') === 'proses_surat_desa' ? 'selected' : '' }}>Proses Surat Desa / Kuwu</option>
                    <option value="diteruskan_ke_dinsos" {{ request('status') === 'diteruskan_ke_dinsos' ? 'selected' : '' }}>Diteruskan ke Dinsos</option>
                    <option value="menunggu_verifikasi_dinsos" {{ request('status') === 'menunggu_verifikasi_dinsos' ? 'selected' : '' }}>Menunggu Verifikasi Dinsos</option>
                    <option value="perbaikan_dinsos" {{ request('status') === 'perbaikan_dinsos' ? 'selected' : '' }}>Perbaikan Dinsos</option>
                    <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui Dinsos</option>
                    <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai / Rekomendasi Terbit</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div style="display: flex; gap: 6px;">
                <button type="submit" class="btn-neo btn-neo-primary btn-neo-sm" style="flex: 1;">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>Cari</span>
                </button>
                @if (request()->hasAny(['search', 'status']))
                    <a href="{{ route('masyarakat.pengajuan.index') }}" class="btn-neo btn-neo-white btn-neo-sm" title="Reset Filter">
                        <span>Reset</span>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Content Card -->
    <div class="neo-card" style="padding: 16px;">

        @if ($pengajuans->isEmpty())
            <div style="text-align: center; padding: 48px 16px;">
                <svg width="56" height="56" style="margin: 0 auto 12px; color: var(--gov-muted);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--gov-navy); margin-bottom: 6px;">Data Tidak Ditemukan</h4>
                <p style="color: var(--gov-muted); font-size: 0.85rem; max-width: 420px; margin: 0 auto 18px;">
                    @if (request()->hasAny(['search', 'status']))
                        Tidak ada pengajuan yang sesuai dengan kriteria filter pencarian Anda.
                    @else
                        Anda belum memiliki pengajuan JAMKESDA. Silakan buat permohonan baru.
                    @endif
                </p>
                @if (request()->hasAny(['search', 'status']))
                    <a href="{{ route('masyarakat.pengajuan.index') }}" class="btn-neo btn-neo-white btn-neo-sm">Reset Pencarian</a>
                @else
                    <a href="{{ route('masyarakat.pengajuan.create') }}" class="btn-neo btn-neo-gold">➕ Buat Pengajuan Baru</a>
                @endif
            </div>
        @else

            <!-- 1. MOBILE CARDS VIEW (< 840px) -->
            <div class="mobile-pengajuan-list">
                @foreach ($pengajuans as $item)
                    <div class="mobile-pengajuan-card {{ $item->is_urgent ? 'is-urgent' : '' }}">
                        <div class="mobile-pengajuan-card-top">
                            <div>
                                <span class="mobile-reg-no">{{ $item->nomor_pengajuan }}</span>
                                @if ($item->is_urgent)
                                    <span class="status-badge status-danger" style="margin-left: 4px; font-size: 0.65rem; padding: 2px 6px;">URGENT</span>
                                @endif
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
                                <span style="color: var(--gov-muted); display: block;">Tujuan Verifikasi:</span>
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
                                <span>Lacak & Detail</span>
                            </a>
                            @if ($item->status === 'selesai' && $item->suratRekomendasi)
                                <a href="{{ route('dinsos.rekomendasi.preview', $item->suratRekomendasi->id) }}" target="_blank" class="btn-neo btn-neo-white btn-neo-sm btn-neo-block">
                                    <span>📄 Rekomendasi</span>
                                </a>
                            @endif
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

            <!-- 2. DESKTOP TABLE VIEW (>= 840px) -->
            <div class="desktop-table-container">
                <table class="neo-table">
                    <thead>
                        <tr>
                            <th>No. Registrasi</th>
                            <th>Pasien & RS</th>
                            <th>Desa Tujuan</th>
                            <th>Status Terkini</th>
                            <th>Tanggal Buat</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pengajuans as $item)
                            <tr>
                                <td>
                                    <strong style="color: var(--gov-navy); font-family: 'Space Grotesk', sans-serif;">{{ $item->nomor_pengajuan }}</strong>
                                    @if ($item->is_urgent)
                                        <span class="status-badge status-danger" style="font-size: 0.65rem; margin-left: 4px; padding: 2px 6px;">URGENT</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="font-weight: 700; color: var(--gov-text);">{{ $item->dataPasien->nama_pasien ?? '-' }}</div>
                                    <div style="font-size: 0.78rem; color: var(--gov-muted);">
                                        🏥 {{ $item->dataPasien->nama_rumah_sakit ?? '-' }}
                                    </div>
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
                                <td style="font-size: 0.8rem; color: var(--gov-muted); white-space: nowrap;">
                                    {{ $item->created_at->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td>
                                    <div style="display: flex; justify-content: center; gap: 6px;">
                                        <a href="{{ route('masyarakat.pengajuan.show', $item->id) }}" class="btn-neo btn-neo-primary btn-neo-sm">
                                            <span>Detail</span>
                                        </a>
                                        @if ($item->status === 'selesai' && $item->suratRekomendasi)
                                            <a href="{{ route('dinsos.rekomendasi.preview', $item->suratRekomendasi->id) }}" target="_blank" class="btn-neo btn-neo-white btn-neo-sm" title="Lihat Rekomendasi Terbit">
                                                <span>📄 Surat</span>
                                            </a>
                                        @endif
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

            <!-- Pagination -->
            @if ($pengajuans->hasPages())
                <div class="pagination-wrapper">
                    {{ $pengajuans->links() }}
                </div>
            @endif

        @endif
    </div>

@endsection