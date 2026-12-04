@extends('layouts.superadmin')

@section('title', 'Monitoring Seluruh Pengajuan')
@section('page-title', 'Seluruh Pengajuan JAMKESDA')

@section('content')

    <!-- Header Action Bar -->
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; margin-bottom: 20px;">
        <div>
            <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.35rem; font-weight: 700; color: var(--text-pure); margin-bottom: 4px;">
                Monitoring Seluruh Pengajuan Kabupaten Cirebon
            </h2>
            <p style="color: var(--text-subtle); font-size: 0.85rem; margin: 0;">
                Pantau pergerakan berkas dari seluruh desa/kelurahan hingga proses di Dinas Sosial.
            </p>
        </div>
    </div>

    <!-- Stats Bar (Liquid Glass) -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 14px; margin-bottom: 22px;">
        <div class="glass-panel glass-panel-sm" style="padding: 16px;">
            <div style="font-size: 0.7rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Total Permohonan</div>
            <div style="font-family: 'Space Grotesk', sans-serif; font-size: 1.8rem; font-weight: 800; color: var(--text-pure); margin-top: 4px;">{{ $stats['total'] }}</div>
        </div>
        <div class="glass-panel glass-panel-sm" style="padding: 16px;">
            <div style="font-size: 0.7rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Di Tingkat Desa</div>
            <div style="font-family: 'Space Grotesk', sans-serif; font-size: 1.8rem; font-weight: 800; color: var(--glass-cyan); margin-top: 4px;">{{ $stats['desa'] }}</div>
        </div>
        <div class="glass-panel glass-panel-sm" style="padding: 16px;">
            <div style="font-size: 0.7rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Di Dinas Sosial</div>
            <div style="font-family: 'Space Grotesk', sans-serif; font-size: 1.8rem; font-weight: 800; color: var(--glass-purple); margin-top: 4px;">{{ $stats['dinsos'] }}</div>
        </div>
        <div class="glass-panel glass-panel-sm" style="padding: 16px;">
            <div style="font-size: 0.7rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Perlu Perbaikan</div>
            <div style="font-family: 'Space Grotesk', sans-serif; font-size: 1.8rem; font-weight: 800; color: var(--glass-rose); margin-top: 4px;">{{ $stats['perbaikan'] }}</div>
        </div>
        <div class="glass-panel glass-panel-sm" style="padding: 16px;">
            <div style="font-size: 0.7rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Selesai / Terbit</div>
            <div style="font-family: 'Space Grotesk', sans-serif; font-size: 1.8rem; font-weight: 800; color: var(--glass-emerald); margin-top: 4px;">{{ $stats['selesai'] }}</div>
        </div>
    </div>

    <!-- Filter Komprehensif (Liquid Glass) -->
    <div class="glass-panel glass-panel-sm" style="padding: 20px; margin-bottom: 22px;">
        <form method="GET" action="{{ route('superadmin.pengajuan.index') }}" style="display: flex; flex-direction: column; gap: 14px;">
            <div style="display: flex; gap: 14px; flex-wrap: wrap;">
                <div style="flex: 2; min-width: 240px;" class="glass-search-bar">
                    <svg class="glass-search-icon" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari no. pengajuan, nama pasien, NIK, rumah sakit..." 
                           class="glass-search-input">
                </div>
                <div style="flex: 1; min-width: 170px;">
                    <select name="status" class="glass-select" style="border-radius: var(--radius-sharp); padding: 9px 14px;">
                        <option value="">-- Semua Status --</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="menunggu_verifikasi_desa" {{ request('status') === 'menunggu_verifikasi_desa' ? 'selected' : '' }}>Verifikasi Desa</option>
                        <option value="perbaikan_desa" {{ request('status') === 'perbaikan_desa' ? 'selected' : '' }}>Perbaikan Desa</option>
                        <option value="proses_surat_desa" {{ request('status') === 'proses_surat_desa' ? 'selected' : '' }}>Proses Surat Desa</option>
                        <option value="diteruskan_ke_dinsos" {{ request('status') === 'diteruskan_ke_dinsos' ? 'selected' : '' }}>Diteruskan Dinsos</option>
                        <option value="menunggu_verifikasi_dinsos" {{ request('status') === 'menunggu_verifikasi_dinsos' ? 'selected' : '' }}>Verifikasi Dinsos</option>
                        <option value="perbaikan_dinsos" {{ request('status') === 'perbaikan_dinsos' ? 'selected' : '' }}>Perbaikan Dinsos</option>
                        <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai (Rekomendasi Terbit)</option>
                        <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
            </div>

            <div style="display: flex; gap: 14px; flex-wrap: wrap; align-items: center;">
                <div style="flex: 1; min-width: 160px;">
                    <select name="kecamatan" class="glass-select" style="border-radius: var(--radius-sharp); padding: 9px 14px;">
                        <option value="">-- Semua Kecamatan --</option>
                        @foreach ($kecamatans as $kec)
                            <option value="{{ $kec }}" {{ request('kecamatan') === $kec ? 'selected' : '' }}>Kecamatan {{ $kec }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="flex: 1; min-width: 160px;">
                    <select name="desa_id" class="glass-select" style="border-radius: var(--radius-sharp); padding: 9px 14px;">
                        <option value="">-- Semua Desa --</option>
                        @if(isset($desas))
                            @foreach ($desas as $d)
                                <option value="{{ $d->id }}" {{ request('desa_id') == $d->id ? 'selected' : '' }}>Desa {{ $d->nama_desa }} ({{ $d->kecamatan }})</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div style="display: flex; align-items: center; gap: 10px; margin-left: auto;">
                    <label style="display: flex; align-items: center; gap: 6px; font-size: 0.82rem; cursor: pointer; color: var(--glass-rose); font-weight: 700;">
                        <input type="checkbox" name="urgent" value="1" {{ request('urgent') ? 'checked' : '' }} style="accent-color: var(--glass-rose);">
                        <span>Khusus Kasus Urgent</span>
                    </label>
                    <button type="submit" class="glass-btn glass-btn-primary glass-btn-sm" style="padding: 8px 18px;">
                        <span>Terapkan</span>
                    </button>
                    @if (request()->hasAny(['search', 'status', 'kecamatan', 'desa_id', 'urgent']))
                        <a href="{{ route('superadmin.pengajuan.index') }}" class="glass-btn glass-btn-sm" style="padding: 8px 12px;">Reset</a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Main Table Panel -->
    <div class="glass-panel" style="padding: 20px;">
        @if ($pengajuans->isEmpty())
            <div style="text-align: center; padding: 48px 16px; color: var(--text-muted);">
                <svg width="48" height="48" style="margin: 0 auto 12px; opacity: 0.6;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--text-pure); margin-bottom: 4px;">Tidak Ada Data Pengajuan</h4>
                <p style="font-size: 0.85rem; color: var(--text-dim); margin-bottom: 16px;">Belum ada permohonan yang sesuai dengan filter.</p>
                @if (request()->hasAny(['search', 'status', 'kecamatan', 'desa_id', 'urgent']))
                    <a href="{{ route('superadmin.pengajuan.index') }}" class="glass-btn glass-btn-sm">Reset Filter</a>
                @endif
            </div>
        @else
            <div class="glass-table-wrapper">
                <table class="glass-table">
                    <thead>
                        <tr>
                            <th>No. Registrasi</th>
                            <th>Pasien & RS</th>
                            <th>Pemohon & Kontak</th>
                            <th>Desa / Kecamatan</th>
                            <th>Status Proses</th>
                            <th>Tanggal Buat</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pengajuans as $item)
                            <tr>
                                <td>
                                    <strong style="color: var(--glass-cyan); font-family: 'Space Grotesk', sans-serif;">{{ $item->nomor_pengajuan }}</strong>
                                    @if ($item->is_urgent)
                                        <span class="glass-badge glass-badge-rose" style="font-size: 0.6rem; margin-top: 3px; display: block; width: fit-content;">URGENT</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="font-weight: 700; color: var(--text-pure);">{{ $item->dataPasien->nama_pasien ?? '-' }}</div>
                                    <div style="font-size: 0.72rem; color: var(--text-dim);">🏥 {{ $item->dataPasien->nama_rumah_sakit ?? '-' }}</div>
                                </td>
                                <td>
                                    <div style="color: var(--text-pure); font-weight: 600;">{{ $item->dataPemohon->nama_pemohon ?? $item->user->name }}</div>
                                    <small style="color: var(--text-dim);">{{ $item->dataPemohon->nomor_telepon ?? '-' }}</small>
                                </td>
                                <td>
                                    <div>Desa {{ $item->desaKelurahan->nama_desa ?? '-' }}</div>
                                    <small style="color: var(--text-dim);">Kec. {{ $item->desaKelurahan->kecamatan ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="glass-badge {{ $item->status_badge_class }}">
                                        {{ $item->status_label }}
                                    </span>
                                </td>
                                <td style="font-size: 0.78rem; color: var(--text-dim); white-space: nowrap;">
                                    {{ $item->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td>
                                    <div style="display: flex; justify-content: center;">
                                        <a href="{{ route('superadmin.pengajuan.show', $item->id) }}" class="glass-btn glass-btn-sm" style="color: var(--glass-cyan);">
                                            <span>Detail & Audit</span>
                                        </a>
                                    </div>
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