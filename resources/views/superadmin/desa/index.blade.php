@extends('layouts.superadmin')

@section('title', 'Data Desa & Kuwu')
@section('page-title', 'Data Desa & Kuwu / Lurah')

@section('content')

    <!-- Header Action Bar -->
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; margin-bottom: 20px;">
        <div>
            <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.35rem; font-weight: 700; color: var(--text-pure); margin-bottom: 4px;">
                Data Wilayah Desa & Pejabat Kuwu
            </h2>
            <p style="color: var(--text-subtle); font-size: 0.85rem; margin: 0;">
                Kelola master data wilayah desa/kelurahan, nama Kuwu/Lurah penandatangan, dan petugas Puskesos.
            </p>
        </div>
        <a href="{{ route('superadmin.desa.create') }}" class="glass-btn glass-btn-primary">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Desa Baru</span>
        </a>
    </div>

    <!-- Filter & Search Bar -->
    <div class="glass-panel glass-panel-sm" style="padding: 16px 20px; margin-bottom: 22px;">
        <form method="GET" action="{{ route('superadmin.desa.index') }}" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
            <div style="flex: 2; min-width: 240px;" class="glass-search-bar">
                <svg class="glass-search-icon" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Cari nama desa, kode desa, nama kuwu/lurah, kecamatan..." 
                       class="glass-search-input">
            </div>

            <div style="flex: 1; min-width: 180px;">
                <select name="kecamatan" class="glass-select" style="border-radius: var(--radius-sharp); padding: 9px 14px;">
                    <option value="">-- Semua Kecamatan --</option>
                    @foreach ($kecamatanList as $kec)
                        <option value="{{ $kec }}" {{ request('kecamatan') === $kec ? 'selected' : '' }}>Kecamatan {{ $kec }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display: flex; gap: 8px;">
                <button type="submit" class="glass-btn glass-btn-primary glass-btn-sm" style="padding: 9px 18px;">
                    <span>Filter</span>
                </button>
                @if(request()->hasAny(['search', 'kecamatan']))
                    <a href="{{ route('superadmin.desa.index') }}" class="glass-btn glass-btn-sm" style="padding: 9px 14px;">
                        <span>Reset</span>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Main Table Panel -->
    <div class="glass-panel" style="padding: 20px;">
        @if ($desas->isEmpty())
            <div style="text-align: center; padding: 48px 16px; color: var(--text-muted);">
                <svg width="48" height="48" style="margin: 0 auto 12px; opacity: 0.6;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--text-pure); margin-bottom: 4px;">Desa Tidak Ditemukan</h4>
                <p style="font-size: 0.85rem; color: var(--text-dim); margin-bottom: 16px;">Belum ada data desa yang cocok dengan pencarian.</p>
                @if(request()->hasAny(['search', 'kecamatan']))
                    <a href="{{ route('superadmin.desa.index') }}" class="glass-btn glass-btn-sm">Reset Pencarian</a>
                @endif
            </div>
        @else
            <div class="glass-table-wrapper">
                <table class="glass-table">
                    <thead>
                        <tr>
                            <th>Kode & Nama Desa</th>
                            <th>Kecamatan</th>
                            <th>Kuwu / Lurah Pejabat</th>
                            <th>Petugas Puskesos</th>
                            <th>Status</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($desas as $desa)
                            <tr>
                                <td>
                                    <strong style="color: var(--glass-cyan); font-size: 0.9rem;">Desa {{ $desa->nama_desa }}</strong>
                                    <div style="font-size: 0.72rem; color: var(--text-dim); margin-top: 2px;">Kode: {{ $desa->kode_desa }}</div>
                                </td>
                                <td>
                                    <strong style="color: var(--text-pure);">{{ $desa->kecamatan }}</strong>
                                    <div style="font-size: 0.72rem; color: var(--text-dim);">Kab. {{ $desa->kabupaten }}</div>
                                </td>
                                <td>
                                    <div style="font-weight: 600; color: var(--text-pure);">{{ $desa->nama_kuwu_lurah }}</div>
                                    <small style="color: var(--text-dim);">{{ $desa->jabatan_pejabat }} @if($desa->nip_pejabat) &bull; NIP: {{ $desa->nip_pejabat }} @endif</small>
                                </td>
                                <td>
                                    @if ($desa->adminPuskesos->isNotEmpty())
                                        @foreach ($desa->adminPuskesos as $ap)
                                            <div style="font-size: 0.8rem; color: var(--glass-emerald); display: flex; align-items: center; gap: 4px;">
                                                <span>👤</span> {{ $ap->user->name ?? $ap->nama_lengkap }}
                                            </div>
                                        @endforeach
                                    @else
                                        <span class="glass-badge glass-badge-rose" style="font-size: 0.65rem;">Belum ada akun</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($desa->is_active)
                                        <span class="glass-badge glass-badge-emerald">Aktif</span>
                                    @else
                                        <span class="glass-badge glass-badge-rose">Non-Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; justify-content: center; gap: 6px;">
                                        <a href="{{ route('superadmin.desa.edit', $desa->id) }}" class="glass-btn glass-btn-sm" title="Edit Desa">
                                            <span>Edit</span>
                                        </a>

                                        <form action="{{ route('superadmin.desa.toggle', $desa->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="glass-btn glass-btn-sm" style="color: {{ $desa->is_active ? 'var(--glass-amber)' : 'var(--glass-emerald)' }};">
                                                <span>{{ $desa->is_active ? 'Matikan' : 'Aktifkan' }}</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div style="margin-top: 20px;">
                {{ $desas->links() }}
            </div>
        @endif
    </div>

@endsection