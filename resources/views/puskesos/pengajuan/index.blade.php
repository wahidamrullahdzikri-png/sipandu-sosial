@extends('layouts.puskesos')

@section('title', 'Daftar Pengajuan Wilayah')
@section('page-title', 'Daftar Pengajuan Wilayah')
@section('page-subtitle', 'Seluruh Berkas Permohonan JAMKESDA Warga Desa ' . ($desa->nama_desa ?? ''))

@push('styles')
<style>
    /* ── Tab Filter Pills ── */
    .filter-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
    }

    .tab-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.7);
        border: 1.5px solid var(--glass-border-subtle);
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--slate-charcoal);
        transition: all 0.2s ease;
        text-decoration: none;
    }

    .tab-item:hover {
        background: #ffffff;
        border-color: var(--accent-cyan);
        color: var(--navy-deep);
    }

    .tab-item.active {
        background: var(--navy-deep);
        color: #ffffff;
        border-color: var(--navy-deep);
        box-shadow: 0 4px 12px rgba(15, 38, 71, 0.2);
    }

    .tab-item.active .tab-counter {
        background: var(--accent-cyan);
        color: #ffffff;
    }

    .tab-counter {
        display: inline-block;
        padding: 2px 7px;
        border-radius: 10px;
        background: rgba(15, 38, 71, 0.08);
        font-size: 0.7rem;
        font-weight: 700;
    }

    /* ── Search & Filter Bar ── */
    .filter-bar {
        padding: 16px 20px;
        margin-bottom: 22px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }

    .search-group {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
        min-width: 280px;
    }

    .urgent-toggle-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--accent-rose);
        cursor: pointer;
        padding: 8px 14px;
        background: var(--accent-rose-light);
        border: 1px solid var(--accent-rose-border);
        border-radius: 8px;
    }
</style>
@endpush

@section('content')
    <!-- ── 1. Status Filter Tabs ── -->
    <div class="filter-tabs">
        <a href="{{ route('puskesos.pengajuan.index', array_merge(request()->except('status', 'page'), ['status' => 'semua'])) }}" 
           class="tab-item {{ $activeTab === 'semua' ? 'active' : '' }}">
            <span>Semua Berkas</span>
            <span class="tab-counter">{{ $counts['semua'] }}</span>
        </a>

        <a href="{{ route('puskesos.pengajuan.index', array_merge(request()->except('status', 'page'), ['status' => 'menunggu_verifikasi_desa'])) }}" 
           class="tab-item {{ $activeTab === 'menunggu_verifikasi_desa' ? 'active' : '' }}">
            <span>Perlu Diperiksa</span>
            <span class="tab-counter">{{ $counts['menunggu_verifikasi_desa'] }}</span>
        </a>

        <a href="{{ route('puskesos.pengajuan.index', array_merge(request()->except('status', 'page'), ['status' => 'proses_surat_desa'])) }}" 
           class="tab-item {{ $activeTab === 'proses_surat_desa' ? 'active' : '' }}">
            <span>Proses Surat Desa</span>
            <span class="tab-counter">{{ $counts['proses_surat_desa'] }}</span>
        </a>

        <a href="{{ route('puskesos.pengajuan.index', array_merge(request()->except('status', 'page'), ['status' => 'perbaikan_desa'])) }}" 
           class="tab-item {{ $activeTab === 'perbaikan_desa' ? 'active' : '' }}">
            <span>Menunggu Revisi Warga</span>
            <span class="tab-counter">{{ $counts['perbaikan_desa'] }}</span>
        </a>

        <a href="{{ route('puskesos.pengajuan.index', array_merge(request()->except('status', 'page'), ['status' => 'diteruskan'])) }}" 
           class="tab-item {{ $activeTab === 'diteruskan' ? 'active' : '' }}">
            <span>Sudah di Dinsos</span>
            <span class="tab-counter">{{ $counts['diteruskan'] }}</span>
        </a>

        <a href="{{ route('puskesos.pengajuan.index', array_merge(request()->except('status', 'page'), ['status' => 'selesai'])) }}" 
           class="tab-item {{ $activeTab === 'selesai' ? 'active' : '' }}">
            <span>Rekomendasi Terbit</span>
            <span class="tab-counter">{{ $counts['selesai'] }}</span>
        </a>
    </div>

    <!-- ── 2. Search & Urgent Filter Bar ── -->
    <div class="glass-card filter-bar">
        <form method="GET" action="{{ route('puskesos.pengajuan.index') }}" style="display: flex; flex-wrap: wrap; gap: 12px; width: 100%; align-items: center;">
            <input type="hidden" name="status" value="{{ $activeTab }}">

            <div class="search-group">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nomor registrasi, NIK, nama pasien, atau rumah sakit..." class="glass-input">
                <button type="submit" class="btn-glass btn-glass-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <span>Cari</span>
                </button>
            </div>

            <div>
                <label class="urgent-toggle-label">
                    <input type="checkbox" name="urgent_only" value="1" {{ request('urgent_only') ? 'checked' : '' }} onchange="this.form.submit()">
                    <span>Khusus Kasus Mendesak (Urgent Only)</span>
                </label>
            </div>

            @if (request()->hasAny(['q', 'urgent_only']) || $activeTab !== 'semua')
                <div>
                    <a href="{{ route('puskesos.pengajuan.index') }}" class="btn-glass btn-glass-secondary btn-glass-sm">
                        <span>Reset Filter</span>
                    </a>
                </div>
            @endif
        </form>
    </div>

    <!-- ── 3. Tabel Data Pengajuan Wilayah ── -->
    <div class="glass-card" style="padding: 24px;">
        @if ($pengajuans->isEmpty())
            <div style="text-align: center; padding: 48px 20px;">
                <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--slate-light); margin-bottom: 12px;">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <div style="font-size: 1rem; font-weight: 700; color: var(--navy-deep);">Tidak Ada Data Pengajuan</div>
                <p style="font-size: 0.82rem; color: var(--slate-muted); max-width: 440px; margin: 4px auto 0;">
                    Tidak ditemukan berkas permohonan yang sesuai dengan filter atau kata kunci pencarian.
                </p>
            </div>
        @else
            <div style="overflow-x: auto;">
                <table class="glass-table" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>No. Registrasi & Tanggal</th>
                            <th>Identitas Pasien & Pemohon</th>
                            <th>Fasilitas Kesehatan</th>
                            <th>Status DTSEN</th>
                            <th>Status Berkas</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pengajuans as $item)
                            <tr>
                                <td>
                                    <strong style="color: var(--navy-deep); font-family: 'Space Mono', monospace; font-size: 0.85rem;">
                                        {{ $item->nomor_pengajuan }}
                                    </strong>
                                    <div style="font-size: 0.72rem; color: var(--slate-muted); margin-top: 2px;">
                                        {{ $item->created_at->translatedFormat('d F Y, H:i') }}
                                    </div>
                                </td>

                                <td>
                                    <div style="display: flex; align-items: center;">
                                        <strong style="font-size: 0.9rem; color: var(--navy-deep);">
                                            {{ $item->dataPasien->nama_pasien ?? 'Nama Pasien' }}
                                        </strong>
                                        @if ($item->is_urgent)
                                            <span class="badge-urgent-tag">URGENT</span>
                                        @endif
                                    </div>
                                    <div style="font-size: 0.75rem; color: var(--slate-muted);">
                                        NIK: {{ $item->dataPasien->nik_pasien ?? '-' }}
                                    </div>
                                    <div style="font-size: 0.72rem; color: var(--slate-light); margin-top: 2px;">
                                        Pemohon: {{ $item->dataPemohon->nama_pemohon ?? '-' }} ({{ $item->dataPemohon->hubungan_label ?? '-' }})
                                    </div>
                                </td>

                                <td>
                                    <div style="font-weight: 600; color: var(--slate-charcoal); font-size: 0.85rem;">
                                        {{ $item->dataPasien->nama_rumah_sakit ?? '-' }}
                                    </div>
                                    <div style="font-size: 0.75rem; color: var(--slate-muted);">
                                        Rawat Inap: {{ $item->dataPasien->tanggal_rawat_inap?->translatedFormat('d M Y') ?? '-' }}
                                    </div>
                                    <div style="font-size: 0.72rem; color: var(--slate-light);">
                                        Kelas: {{ $item->dataPasien->ruang_kelas ?? 'Kelas III' }}
                                    </div>
                                </td>

                                <td>
                                    <div style="font-size: 0.78rem; font-weight: 700; color: var(--navy-deep);">
                                        {{ $item->infoSosial?->desil_label ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    @if ($item->status === 'menunggu_verifikasi_desa')
                                        <span class="badge-glass badge-cyan">Menunggu Verifikasi</span>
                                    @elseif ($item->status === 'proses_surat_desa')
                                        <span class="badge-glass badge-amber">Proses Surat Desa</span>
                                    @elseif ($item->status === 'perbaikan_desa')
                                        <span class="badge-glass badge-rose">Perlu Perbaikan</span>
                                    @elseif ($item->status === 'diteruskan_ke_dinsos' || $item->status === 'menunggu_verifikasi_dinsos')
                                        <span class="badge-glass badge-purple">Di Dinsos</span>
                                    @elseif ($item->status === 'perbaikan_dinsos')
                                        <span class="badge-glass badge-rose">Perbaikan Dinsos</span>
                                    @elseif ($item->status === 'disetujui')
                                        <span class="badge-glass badge-green">Disetujui Dinsos</span>
                                    @elseif ($item->status === 'ditolak')
                                        <span class="badge-glass badge-rose">Ditolak</span>
                                    @elseif ($item->status === 'selesai')
                                        <span class="badge-glass badge-green">Rekomendasi Terbit</span>
                                    @else
                                        <span class="badge-glass badge-slate">{{ $item->status_label }}</span>
                                    @endif
                                </td>

                                <td style="text-align: right;">
                                    @if ($item->status === 'proses_surat_desa')
                                        <a href="{{ route('puskesos.surat.index', $item->id) }}" class="btn-glass btn-glass-warning btn-glass-sm" style="background: var(--accent-amber); color: #fff; border-color: var(--accent-amber);">
                                            <span>3 Surat Desa</span>
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                        </a>
                                    @else
                                        <a href="{{ route('puskesos.pengajuan.show', $item->id) }}" class="btn-glass btn-glass-primary btn-glass-sm">
                                            <span>Buka Berkas</span>
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 20px;">
                {{ $pengajuans->links() }}
            </div>
        @endif
    </div>
@endsection

