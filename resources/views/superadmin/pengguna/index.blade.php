@extends('layouts.superadmin')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna Sistem')

@section('content')

    <!-- Header & Action Bar -->
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; margin-bottom: 20px;">
        <div>
            <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.35rem; font-weight: 700; color: var(--text-pure); margin-bottom: 4px;">
                Kelola Seluruh Akun Pengguna
            </h2>
            <p style="color: var(--text-subtle); font-size: 0.85rem; margin: 0;">
                Kelola hak akses Admin Puskesos Desa, Admin Dinas Sosial, Super Admin, dan Masyarakat.
            </p>
        </div>
        <a href="{{ route('superadmin.pengguna.create') }}" class="glass-btn glass-btn-primary">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            <span>Tambah Pengguna Baru</span>
        </a>
    </div>

    <!-- Liquid Glass Role Tabs -->
    <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 18px;">
        <a href="{{ route('superadmin.pengguna.index') }}" 
           class="glass-badge {{ !request('role') ? 'glass-badge-cyan' : 'glass-badge-subtle' }}" 
           style="padding: 8px 16px; font-size: 0.8rem; text-decoration: none;">
            Semua Role ({{ $roleCounts['total'] }})
        </a>
        <a href="{{ route('superadmin.pengguna.index', ['role' => 'puskesos']) }}" 
           class="glass-badge {{ request('role') === 'puskesos' ? 'glass-badge-emerald' : 'glass-badge-subtle' }}" 
           style="padding: 8px 16px; font-size: 0.8rem; text-decoration: none;">
            🏢 Admin Puskesos ({{ $roleCounts['puskesos'] }})
        </a>
        <a href="{{ route('superadmin.pengguna.index', ['role' => 'dinsos']) }}" 
           class="glass-badge {{ request('role') === 'dinsos' ? 'glass-badge-purple' : 'glass-badge-subtle' }}" 
           style="padding: 8px 16px; font-size: 0.8rem; text-decoration: none;">
            🏛️ Admin Dinsos ({{ $roleCounts['dinsos'] }})
        </a>
        <a href="{{ route('superadmin.pengguna.index', ['role' => 'superadmin']) }}" 
           class="glass-badge {{ request('role') === 'superadmin' ? 'glass-badge-cyan' : 'glass-badge-subtle' }}" 
           style="padding: 8px 16px; font-size: 0.8rem; text-decoration: none;">
            ⚡ Super Admin ({{ $roleCounts['superadmin'] }})
        </a>
        <a href="{{ route('superadmin.pengguna.index', ['role' => 'masyarakat']) }}" 
           class="glass-badge {{ request('role') === 'masyarakat' ? 'glass-badge-amber' : 'glass-badge-subtle' }}" 
           style="padding: 8px 16px; font-size: 0.8rem; text-decoration: none;">
            👤 Masyarakat ({{ $roleCounts['masyarakat'] }})
        </a>
    </div>

    <!-- Search & Filter Card (Liquid Glass Search Bar) -->
    <div class="glass-panel glass-panel-sm" style="padding: 16px 20px; margin-bottom: 22px;">
        <form method="GET" action="{{ route('superadmin.pengguna.index') }}" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
            @if(request('role'))
                <input type="hidden" name="role" value="{{ request('role') }}">
            @endif
            <div style="flex: 2; min-width: 240px;" class="glass-search-bar">
                <svg class="glass-search-icon" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Cari nama lengkap, username, NIK KTP, atau email..." 
                       class="glass-search-input">
            </div>

            <div style="flex: 1; min-width: 140px;">
                <select name="status" class="glass-select" style="border-radius: var(--radius-sharp); padding: 9px 14px;">
                    <option value="">-- Semua Status --</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Non-Aktif</option>
                </select>
            </div>

            <div style="display: flex; gap: 8px;">
                <button type="submit" class="glass-btn glass-btn-primary glass-btn-sm" style="padding: 9px 18px;">
                    <span>Terapkan Filter</span>
                </button>
                @if(request()->hasAny(['search', 'status', 'role']))
                    <a href="{{ route('superadmin.pengguna.index') }}" class="glass-btn glass-btn-sm" style="padding: 9px 14px;">
                        <span>Reset</span>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Main Data Table Panel -->
    <div class="glass-panel" style="padding: 20px;">
        @if ($penggunas->isEmpty())
            <div style="text-align: center; padding: 48px 16px; color: var(--text-muted);">
                <svg width="48" height="48" style="margin: 0 auto 12px; opacity: 0.6;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--text-pure); margin-bottom: 4px;">Data Pengguna Tidak Ditemukan</h4>
                <p style="font-size: 0.85rem; color: var(--text-dim); margin-bottom: 16px;">Tidak ada akun yang sesuai dengan filter pencarian Anda.</p>
                @if(request()->hasAny(['search', 'status', 'role']))
                    <a href="{{ route('superadmin.pengguna.index') }}" class="glass-btn glass-btn-sm">Reset Pencarian</a>
                @endif
            </div>
        @else
            <div class="glass-table-wrapper">
                <table class="glass-table">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Username / Email</th>
                            <th>Role Akses</th>
                            <th>Wilayah / Jabatan</th>
                            <th>Status</th>
                            <th>Tgl Terdaftar</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($penggunas as $user)
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="width: 32px; height: 32px; border-radius: var(--radius-micro); background: var(--swiss-surface-subtle); border: 1.5px solid var(--swiss-border); display: flex; align-items: center; justify-content: center; font-family: 'Space Grotesk', sans-serif; font-weight: 800; color: var(--bauhaus-blue); box-shadow: 1px 1px 0px var(--swiss-border);">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <strong style="color: var(--text-pure); font-size: 0.88rem;">{{ $user->name }}</strong>
                                            @if ($user->nik)
                                                <div style="font-family: 'Space Mono', monospace; font-size: 0.7rem; color: var(--text-dim);">NIK: {{ $user->nik }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <code style="font-family: 'Space Mono', monospace; color: var(--bauhaus-blue); font-size: 0.8rem; background: var(--bauhaus-blue-light); border: 1px solid var(--bauhaus-blue); padding: 1px 6px; border-radius: 2px;">{{ $user->username }}</code>
                                    <div style="font-size: 0.72rem; color: var(--text-dim); margin-top: 3px;">{{ $user->email ?: '-' }}</div>
                                </td>
                                <td>
                                    @php
                                        $badgeClass = match($user->role) {
                                            'puskesos' => 'glass-badge-emerald',
                                            'dinsos' => 'glass-badge-purple',
                                            'superadmin' => 'glass-badge-cyan',
                                            default => 'glass-badge-amber'
                                        };
                                    @endphp
                                    <span class="glass-badge {{ $badgeClass }}">
                                        {{ $user->getRoleLabel() }}
                                    </span>
                                </td>
                                <td style="font-size: 0.82rem;">
                                    @if ($user->role === 'puskesos' && $user->adminPuskesos)
                                        <div style="color: var(--text-pure); font-weight: 600;">Desa {{ $user->adminPuskesos->desaKelurahan->nama_desa ?? '-' }}</div>
                                        <small style="color: var(--text-dim);">Kec. {{ $user->adminPuskesos->desaKelurahan->kecamatan ?? '-' }}</small>
                                    @elseif ($user->role === 'dinsos' && $user->adminDinsos)
                                        <div style="color: var(--text-pure);">{{ $user->adminDinsos->jabatan ?: 'Staf Dinas Sosial' }}</div>
                                        <small style="color: var(--text-dim);">NIP: {{ $user->adminDinsos->nip ?: '-' }}</small>
                                    @else
                                        <span style="color: var(--text-dim);">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($user->is_active)
                                        <span class="glass-badge glass-badge-emerald">Aktif</span>
                                    @else
                                        <span class="glass-badge glass-badge-rose">Non-Aktif</span>
                                    @endif
                                </td>
                                <td style="font-size: 0.78rem; color: var(--text-dim); white-space: nowrap;">
                                    {{ $user->created_at->format('d/m/Y') }}
                                </td>
                                <td>
                                    <div style="display: flex; justify-content: center; gap: 6px;">
                                        <a href="{{ route('superadmin.pengguna.edit', $user->id) }}" class="glass-btn glass-btn-sm" title="Edit Pengguna">
                                            <span>Edit</span>
                                        </a>

                                        @if ($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('superadmin.pengguna.toggle', $user->id) }}" style="display:inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="glass-btn glass-btn-sm" style="color: {{ $user->is_active ? 'var(--glass-amber)' : 'var(--glass-emerald)' }};" title="{{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                                    <span>{{ $user->is_active ? 'Matikan' : 'Aktifkan' }}</span>
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('superadmin.pengguna.destroy', $user->id) }}" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ $user->name }}? Tindakan ini tidak dapat dibatalkan.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="glass-btn glass-btn-danger glass-btn-sm" title="Hapus Pengguna">
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div style="margin-top: 20px;">
                {{ $penggunas->links() }}
            </div>
        @endif
    </div>

@endsection