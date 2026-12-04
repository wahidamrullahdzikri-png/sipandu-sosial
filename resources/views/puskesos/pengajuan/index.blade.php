@extends('layouts.puskesos')

@section('title', 'Daftar Pengajuan Wilayah')
@section('page-title', 'Daftar Pengajuan Wilayah')
@section('page-subtitle', 'Seluruh Berkas Permohonan JAMKESDA Warga Desa ' . ($desa->nama_desa ?? ''))

@push('styles')
<style>
    /* ── Filter Tabs ── */
    .filter-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
    }

    .tab-item {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 18px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 2px solid #0f172a;
        box-shadow: 3px 3px 0px #0f172a;
        font-size: 0.82rem;
        font-weight: 800;
        color: #0f172a;
        transition: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
    }

    .tab-item:hover {
        background: #ffffff;
        transform: translate(-1.5px, -1.5px);
        box-shadow: 4.5px 4.5px 0px #0f172a;
        color: #0284c7;
    }

    .tab-item.active {
        background: #0284c7;
        color: #ffffff;
        border-color: #0f172a;
        box-shadow: 3px 3px 0px #0f172a;
        transform: translate(0, 0);
    }

    .tab-item.active .tab-counter {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }

    .tab-counter {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 8px;
        background: rgba(15, 23, 42, 0.08);
        border: 1.5px solid rgba(15, 23, 42, 0.2);
        font-size: 0.72rem;
        font-family: 'JetBrains Mono', monospace;
        font-weight: 800;
    }

    /* ── Search & Filter Bar ── */
    .filter-bar {
        padding: 18px 24px;
        margin-bottom: 26px;
    }

    .search-group {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
        min-width: 300px;
    }

    .urgent-toggle-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.82rem;
        font-weight: 800;
        color: #991b1b;
        cursor: pointer;
        padding: 9px 16px;
        background: rgba(254, 226, 226, 0.8);
        border: 2px solid #0f172a;
        border-radius: 10px;
        box-shadow: 2.5px 2.5px 0px #0f172a;
        transition: all 0.15s ease;
    }

    .urgent-toggle-label:hover {
        background: #fee2e2;
        transform: translate(-1px, -1px);
        box-shadow: 3.5px 3.5px 0px #0f172a;
    }

    .urgent-toggle-label input[type="checkbox"] {
        accent-color: #e11d48;
        width: 16px;
        height: 16px;
        cursor: pointer;
    }

    /* ── Neo-Glass Table ── */
    .glass-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 0.86rem;
    }

    .glass-table th {
        background: rgba(241, 245, 249, 0.9);
        padding: 14px 18px;
        font-size: 0.74rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #334155;
        text-align: left;
        border-bottom: 2.5px solid #0f172a;
    }

    .glass-table th:first-child {
        border-top-left-radius: 12px;
    }
    .glass-table th:last-child {
        border-top-right-radius: 12px;
    }

    .glass-table td {
        padding: 16px 18px;
        border-bottom: 1.5px solid rgba(15, 23, 42, 0.12);
        vertical-align: middle;
        background: rgba(255, 255, 255, 0.5);
        transition: background 0.15s ease;
    }

    .glass-table tr:hover td {
        background: rgba(255, 255, 255, 0.95);
    }

    .glass-table tr:last-child td {
        border-bottom: none;
    }

    .badge-urgent-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #fee2e2;
        color: #991b1b;
        border: 1.5px solid #0f172a;
        box-shadow: 1.5px 1.5px 0px #0f172a;
        font-size: 0.68rem;
        font-family: 'JetBrains Mono', monospace;
        font-weight: 800;
        padding: 2px 7px;
        border-radius: 6px;
        margin-left: 6px;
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
        <form method="GET" action="{{ route('puskesos.pengajuan.index') }}" style="display: flex; flex-wrap: wrap; gap: 14px; width: 100%; align-items: center;">
            <input type="hidden" name="status" value="{{ $activeTab }}">

            <div class="search-group">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nomor registrasi, NIK, nama pasien, atau RS..." class="glass-input">
                <button type="submit" class="btn-glass btn-glass-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <span>Cari Berkas</span>
                </button>
            </div>

            <div>
                <label class="urgent-toggle-label">
                    <input type="checkbox" name="urgent_only" value="1" {{ request('urgent_only') ? 'checked' : '' }} onchange="this.form.submit()">
                    <span>Kasus Mendesak Saja (Urgent)</span>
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
            <div style="text-align: center; padding: 56px 20px;">
                <div style="width: 60px; height: 60px; margin: 0 auto 16px; background: rgba(2, 132, 199, 0.1); border: 2px solid #0f172a; border-radius: 16px; box-shadow: 3px 3px 0 #0f172a; display: flex; align-items: center; justify-content: center;">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#0f172a" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
                <div style="font-size: 1.1rem; font-weight: 800; color: #0f172a;">Tidak Ada Data Pengajuan</div>
                <p style="font-size: 0.84rem; color: #64748b; max-width: 440px; margin: 6px auto 0;">
                    Tidak ditemukan berkas permohonan yang sesuai dengan filter atau kata kunci pencarian saat ini.
                </p>
            </div>
        @else
            <div style="overflow-x: auto;">
                <table class="glass-table">
                    <thead>
                        <tr>
                            <th>No. Registrasi & Waktu</th>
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
                                    <div style="color: #0f172a; font-size: 0.86rem; font-family: 'JetBrains Mono', monospace; font-weight: 800;">
                                        {{ $item->nomor_pengajuan }}
                                    </div>
                                    <div style="font-size: 0.74rem; color: #64748b; margin-top: 3px; font-weight: 600;">
                                        {{ $item->created_at->translatedFormat('d F Y, H:i') }}
                                    </div>
                                </td>

                                <td>
                                    <div style="display: flex; align-items: center;">
                                        <span style="font-size: 0.92rem; font-weight: 800; color: #0f172a;">
                                            {{ $item->dataPasien->nama_pasien ?? 'Nama Pasien' }}
                                        </span>
                                        @if ($item->is_urgent)
                                            <span class="badge-urgent-tag">URGENT</span>
                                        @endif
                                    </div>
                                    <div style="font-size: 0.76rem; color: #475569; margin-top: 2px; font-family: 'JetBrains Mono', monospace; font-weight: 600;">
                                        NIK: {{ $item->dataPasien->nik_pasien ?? '-' }}
                                    </div>
                                    <div style="font-size: 0.74rem; color: #64748b; margin-top: 2px;">
                                        Pemohon: <span style="font-weight: 700;">{{ $item->dataPemohon->nama_pemohon ?? '-' }}</span> ({{ $item->dataPemohon->hubungan_label ?? '-' }})
                                    </div>
                                </td>

                                <td>
                                    <div style="font-weight: 800; color: #0f172a; font-size: 0.86rem;">
                                        {{ $item->dataPasien->nama_rumah_sakit ?? '-' }}
                                    </div>
                                    <div style="font-size: 0.76rem; color: #475569; margin-top: 2px;">
                                        Rawat: <span style="font-weight: 600;">{{ $item->dataPasien->tanggal_rawat_inap?->translatedFormat('d M Y') ?? '-' }}</span>
                                    </div>
                                    <div style="font-size: 0.72rem; color: #64748b; margin-top: 1px;">
                                        Ruang: {{ $item->dataPasien->ruang_kelas ?? 'Kelas III' }}
                                    </div>
                                </td>

                                <td>
                                    <div style="font-size: 0.8rem; font-weight: 800; color: #0f172a;">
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
                                    @elseif ($item->status === 'selesai')
                                        <span class="badge-glass badge-green">Rekomendasi Terbit</span>
                                    @elseif ($item->status === 'ditolak')
                                        <span class="badge-glass badge-rose">Ditolak</span>
                                    @else
                                        <span class="badge-glass badge-slate">{{ $item->status_label }}</span>
                                    @endif
                                </td>

                                <td style="text-align: right;">
                                    @if ($item->status === 'proses_surat_desa')
                                        <a href="{{ route('puskesos.surat.index', $item->id) }}" class="btn-glass btn-glass-warning btn-glass-sm">
                                            <span>3 Surat Desa</span>
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                        </a>
                                    @elseif ($item->status === 'selesai' && $item->suratRekomendasi)
                                        <div style="display: flex; gap: 6px; justify-content: flex-end;">
                                            <a href="{{ route('puskesos.pengajuan.show', $item->id) }}" class="btn-glass btn-glass-secondary btn-glass-sm" title="Lihat Berkas">
                                                <span>Detail</span>
                                            </a>
                                            <a href="{{ route('dinsos.rekomendasi.preview', $item->suratRekomendasi->id) }}" target="_blank" class="btn-glass btn-glass-primary btn-glass-sm" title="Cetak Surat Rekomendasi Dinsos">
                                                <span>Surat Rekomendasi</span>
                                            </a>
                                        </div>
                                    @else
                                        <a href="{{ route('puskesos.pengajuan.show', $item->id) }}" class="btn-glass btn-glass-primary btn-glass-sm">
                                            <span>Buka Berkas</span>
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 24px;">
                {{ $pengajuans->links() }}
            </div>
        @endif
    </div>
@endsection
