@extends('layouts.superadmin')

@section('title', 'Log Aktivitas Sistem')
@section('page-title', 'Audit Trail Aktivitas Sistem')

@section('content')

    <!-- Header Action Bar -->
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; margin-bottom: 20px;">
        <div>
            <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.35rem; font-weight: 700; color: var(--text-pure); margin-bottom: 4px;">
                Audit Trail & Log Aktivitas Sistem
            </h2>
            <p style="color: var(--text-subtle); font-size: 0.85rem; margin: 0;">
                Rekam jejak seluruh aksi login, pembuatan akun, verifikasi berkas, dan perubahan data di SIPANDU SOSIAL.
            </p>
        </div>
    </div>

    <!-- Filter Log Panel (Liquid Glass) -->
    <div class="glass-panel glass-panel-sm" style="padding: 16px 20px; margin-bottom: 22px;">
        <form method="GET" action="{{ route('superadmin.aktivitas.index') }}" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
            <div style="flex: 2; min-width: 240px;" class="glass-search-bar">
                <svg class="glass-search-icon" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Cari keterangan aksi, IP address, nama pengguna..." 
                       class="glass-search-input">
            </div>

            <div style="flex: 1; min-width: 160px;">
                <select name="role" class="glass-select" style="border-radius: var(--radius-pill); padding: 9px 16px;">
                    <option value="">-- Semua Role --</option>
                    <option value="superadmin" {{ request('role') === 'superadmin' ? 'selected' : '' }}>Super Admin</option>
                    <option value="dinsos" {{ request('role') === 'dinsos' ? 'selected' : '' }}>Admin Dinsos</option>
                    <option value="puskesos" {{ request('role') === 'puskesos' ? 'selected' : '' }}>Admin Puskesos</option>
                    <option value="masyarakat" {{ request('role') === 'masyarakat' ? 'selected' : '' }}>Masyarakat</option>
                </select>
            </div>

            <div style="display: flex; gap: 8px;">
                <button type="submit" class="glass-btn glass-btn-primary glass-btn-sm" style="padding: 9px 18px;">
                    <span>Filter</span>
                </button>
                @if(request()->hasAny(['search', 'role']))
                    <a href="{{ route('superadmin.aktivitas.index') }}" class="glass-btn glass-btn-sm" style="padding: 9px 14px;">
                        <span>Reset</span>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Main Table Panel -->
    <div class="glass-panel" style="padding: 20px;">
        @if ($logs->isEmpty())
            <div style="text-align: center; padding: 48px 16px; color: var(--text-muted);">
                <svg width="48" height="48" style="margin: 0 auto 12px; opacity: 0.6;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--text-pure); margin-bottom: 4px;">Belum Ada Catatan Log</h4>
                <p style="font-size: 0.85rem; color: var(--text-dim); margin-bottom: 16px;">Seluruh aktivitas sistem dicatat otomatis secara real-time.</p>
                @if(request()->hasAny(['search', 'role']))
                    <a href="{{ route('superadmin.aktivitas.index') }}" class="glass-btn glass-btn-sm">Reset Pencarian</a>
                @endif
            </div>
        @else
            <div class="glass-table-wrapper">
                <table class="glass-table">
                    <thead>
                        <tr>
                            <th>Waktu & Tanggal</th>
                            <th>Pengguna & Role</th>
                            <th>Jenis Aksi</th>
                            <th>Keterangan Aktivitas</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($logs as $log)
                            <tr>
                                <td style="font-size: 0.78rem; color: var(--text-dim); white-space: nowrap;">
                                    {{ $log->created_at->format('d/m/Y H:i:s') }}
                                </td>
                                <td>
                                    <strong style="color: var(--text-pure); font-size: 0.85rem;">{{ $log->user->name ?? 'Sistem Otomatis' }}</strong>
                                    <div style="font-size: 0.72rem; color: var(--text-dim); margin-top: 2px;">
                                        Role: <code style="color: var(--glass-cyan);">{{ $log->role ?: ($log->user->role ?? 'system') }}</code>
                                    </div>
                                </td>
                                <td>
                                    <span class="glass-badge glass-badge-cyan" style="font-size: 0.68rem;">
                                        {{ $log->aksi }}
                                    </span>
                                </td>
                                <td style="font-size: 0.83rem; color: var(--text-subtle); line-height: 1.4;">
                                    {{ $log->keterangan }}
                                </td>
                                <td style="font-size: 0.75rem; color: var(--text-dim); font-family: monospace;">
                                    {{ $log->ip_address ?: '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 20px;">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

@endsection