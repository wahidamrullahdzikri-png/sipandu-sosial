@extends('layouts.superadmin')

@section('title', 'Dashboard Super Admin')
@section('page-title', 'Pusat Kontrol Super Admin')

@section('content')

    <!-- Hero / Welcome Banner (Retro Bauhaus / Swiss International Style) -->
    <div class="glass-panel" style="padding: 24px 28px; margin-bottom: 24px; border-left: 6px solid var(--bauhaus-blue);">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 18px;">
            <div>
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                    <span class="glass-badge glass-badge-cyan">SYS.ADMIN // CONSOLE-01</span>
                    <span style="font-family: 'Space Mono', monospace; font-size: 0.7rem; color: var(--swiss-ink-light); font-weight: 700;">CIREBON.GO.ID</span>
                </div>
                <h1 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.55rem; font-weight: 800; color: var(--swiss-ink); margin-bottom: 6px; letter-spacing: -0.5px;">
                    Monitoring & Pusat Kontrol SIPANDU SOSIAL
                </h1>
                <p style="color: var(--swiss-ink-muted); font-size: 0.88rem; margin: 0; max-width: 680px; line-height: 1.5;">
                    Pemantauan terpadu pelayanan JAMKESDA, manajemen hak akses seluruh pengguna, validasi desa, dan audit trail Kabupaten Cirebon.
                </p>
            </div>

            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="{{ route('superadmin.pengguna.create') }}" class="glass-btn glass-btn-primary">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    <span>Tambah Akun Petugas</span>
                </a>
                <a href="{{ route('superadmin.desa.create') }}" class="glass-btn">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Desa</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Section 1: Metrik Ekosistem & Pengguna -->
    <div style="margin-bottom: 26px;">
        <div style="font-family: 'Space Mono', monospace; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: var(--swiss-ink); margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
            <span style="display: inline-block; width: 10px; height: 10px; background: var(--bauhaus-blue); border: 1.5px solid var(--swiss-border);"></span>
            <span>SEC.01 // EKOSISTEM AKUN & WILAYAH BINAAN</span>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px;">
            <div class="glass-panel glass-panel-sm" style="padding: 16px 18px; border-top: 4px solid var(--swiss-ink);">
                <div style="font-family: 'Space Mono', monospace; font-size: 0.7rem; font-weight: 700; color: var(--swiss-ink-light); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Total Pengguna</div>
                <div style="font-family: 'Space Grotesk', sans-serif; font-size: 2.1rem; font-weight: 800; color: var(--swiss-ink); line-height: 1.1;">{{ $stats['total_pengguna'] }}</div>
                <div style="font-size: 0.72rem; color: var(--bauhaus-blue); font-weight: 700; margin-top: 4px;">Seluruh role terdaftar</div>
            </div>

            <div class="glass-panel glass-panel-sm" style="padding: 16px 18px; border-top: 4px solid var(--bauhaus-blue);">
                <div style="font-family: 'Space Mono', monospace; font-size: 0.7rem; font-weight: 700; color: var(--swiss-ink-light); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Akun Masyarakat</div>
                <div style="font-family: 'Space Grotesk', sans-serif; font-size: 2.1rem; font-weight: 800; color: var(--bauhaus-blue); line-height: 1.1;">{{ $stats['total_masyarakat'] }}</div>
                <div style="font-size: 0.72rem; color: var(--swiss-ink-muted); font-weight: 600; margin-top: 4px;">Pemohon jaminan</div>
            </div>

            <div class="glass-panel glass-panel-sm" style="padding: 16px 18px; border-top: 4px solid var(--bauhaus-green);">
                <div style="font-family: 'Space Mono', monospace; font-size: 0.7rem; font-weight: 700; color: var(--swiss-ink-light); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Admin Puskesos</div>
                <div style="font-family: 'Space Grotesk', sans-serif; font-size: 2.1rem; font-weight: 800; color: var(--bauhaus-green); line-height: 1.1;">{{ $stats['total_puskesos'] }}</div>
                <div style="font-size: 0.72rem; color: var(--swiss-ink-muted); font-weight: 600; margin-top: 4px;">Petugas verifikator desa</div>
            </div>

            <div class="glass-panel glass-panel-sm" style="padding: 16px 18px; border-top: 4px solid var(--glass-purple);">
                <div style="font-family: 'Space Mono', monospace; font-size: 0.7rem; font-weight: 700; color: var(--swiss-ink-light); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Admin Dinas Sosial</div>
                <div style="font-family: 'Space Grotesk', sans-serif; font-size: 2.1rem; font-weight: 800; color: var(--glass-purple); line-height: 1.1;">{{ $stats['total_dinsos'] }}</div>
                <div style="font-size: 0.72rem; color: var(--swiss-ink-muted); font-weight: 600; margin-top: 4px;">Tim verifikasi Linjamsos</div>
            </div>

            <div class="glass-panel glass-panel-sm" style="padding: 16px 18px; border-top: 4px solid var(--bauhaus-yellow);">
                <div style="font-family: 'Space Mono', monospace; font-size: 0.7rem; font-weight: 700; color: var(--swiss-ink-light); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Desa / Kelurahan</div>
                <div style="font-family: 'Space Grotesk', sans-serif; font-size: 2.1rem; font-weight: 800; color: var(--bauhaus-yellow); line-height: 1.1;">{{ $stats['total_desa'] }}</div>
                <div style="font-size: 0.72rem; color: var(--swiss-ink-muted); font-weight: 600; margin-top: 4px;">40 Kecamatan resmi</div>
            </div>
        </div>
    </div>

    <!-- Section 2: Metrik Pelayanan JAMKESDA -->
    <div style="margin-bottom: 28px;">
        <div style="font-family: 'Space Mono', monospace; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: var(--swiss-ink); margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
            <span style="display: inline-block; width: 10px; height: 10px; background: var(--bauhaus-red); border: 1.5px solid var(--swiss-border);"></span>
            <span>SEC.02 // ARUS BERKAS JAMKESDA KABUPATEN CIREBON</span>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px;">
            <div class="glass-panel glass-panel-sm" style="padding: 16px 18px; border-left: 4px solid var(--swiss-ink);">
                <div style="font-family: 'Space Mono', monospace; font-size: 0.7rem; font-weight: 700; color: var(--swiss-ink-light); text-transform: uppercase; margin-bottom: 4px;">Total Masuk</div>
                <div style="font-family: 'Space Grotesk', sans-serif; font-size: 1.85rem; font-weight: 800; color: var(--swiss-ink); line-height: 1.1;">{{ $stats['total_pengajuan'] }}</div>
            </div>

            <div class="glass-panel glass-panel-sm" style="padding: 16px 18px; border-left: 4px solid var(--bauhaus-yellow);">
                <div style="font-family: 'Space Mono', monospace; font-size: 0.7rem; font-weight: 700; color: var(--swiss-ink-light); text-transform: uppercase; margin-bottom: 4px;">Sedang Diproses</div>
                <div style="font-family: 'Space Grotesk', sans-serif; font-size: 1.85rem; font-weight: 800; color: var(--bauhaus-yellow); line-height: 1.1;">{{ $stats['pengajuan_proses'] }}</div>
            </div>

            <div class="glass-panel glass-panel-sm" style="padding: 16px 18px; border-left: 4px solid var(--bauhaus-red);">
                <div style="font-family: 'Space Mono', monospace; font-size: 0.7rem; font-weight: 700; color: var(--swiss-ink-light); text-transform: uppercase; margin-bottom: 4px;">Perlu Perbaikan</div>
                <div style="font-family: 'Space Grotesk', sans-serif; font-size: 1.85rem; font-weight: 800; color: var(--bauhaus-red); line-height: 1.1;">{{ $stats['pengajuan_perbaikan'] }}</div>
            </div>

            <div class="glass-panel glass-panel-sm" style="padding: 16px 18px; border-left: 4px solid var(--bauhaus-green);">
                <div style="font-family: 'Space Mono', monospace; font-size: 0.7rem; font-weight: 700; color: var(--swiss-ink-light); text-transform: uppercase; margin-bottom: 4px;">Rekomendasi Terbit</div>
                <div style="font-family: 'Space Grotesk', sans-serif; font-size: 1.85rem; font-weight: 800; color: var(--bauhaus-green); line-height: 1.1;">{{ $stats['pengajuan_selesai'] }}</div>
            </div>

            <div class="glass-panel glass-panel-sm" style="padding: 16px 18px; border-left: 4px solid var(--swiss-border-subtle);">
                <div style="font-family: 'Space Mono', monospace; font-size: 0.7rem; font-weight: 700; color: var(--swiss-ink-light); text-transform: uppercase; margin-bottom: 4px;">Ditolak</div>
                <div style="font-family: 'Space Grotesk', sans-serif; font-size: 1.85rem; font-weight: 800; color: var(--swiss-ink-faint); line-height: 1.1;">{{ $stats['pengajuan_ditolak'] }}</div>
            </div>
        </div>
    </div>

    <!-- Section 3: Pengajuan Terkini & Aktivitas Log Terakhir -->
    <div style="margin-bottom: 8px;">
        <div style="font-family: 'Space Mono', monospace; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: var(--swiss-ink); margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
            <span style="display: inline-block; width: 10px; height: 10px; background: var(--bauhaus-green); border: 1.5px solid var(--swiss-border);"></span>
            <span>SEC.03 // ARSIP PENGAJUAN TERBARU & AUDIT LOG</span>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(440px, 1fr)); gap: 20px;">

            <!-- Panel 1: Pengajuan Terbaru -->
            <div class="glass-panel" style="padding: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 2px solid var(--swiss-border);">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="glass-badge glass-badge-cyan">JAMKESDA</span>
                        <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.05rem; font-weight: 800; color: var(--swiss-ink); margin: 0;">
                            Pengajuan Terbaru
                        </h3>
                    </div>
                    <a href="{{ route('superadmin.pengajuan.index') }}" style="font-family: 'Space Mono', monospace; font-size: 0.78rem; font-weight: 700; color: var(--bauhaus-blue);">
                        LIHAT SEMUA &rarr;
                    </a>
                </div>

                @if ($recentPengajuans->isEmpty())
                    <div style="text-align: center; padding: 36px 16px; color: var(--swiss-ink-light); font-size: 0.85rem; font-family: 'Space Mono', monospace;">
                        // BELUM ADA PENGAJUAN MASUK DI SISTEM
                    </div>
                @else
                    <div class="glass-table-wrapper">
                        <table class="glass-table">
                            <thead>
                                <tr>
                                    <th>No. Registrasi</th>
                                    <th>Pasien & RS</th>
                                    <th>Desa</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentPengajuans as $item)
                                    <tr>
                                        <td>
                                            <a href="{{ route('superadmin.pengajuan.show', $item->id) }}" style="font-family: 'Space Mono', monospace; font-weight: 700; color: var(--bauhaus-blue);">
                                                {{ $item->nomor_pengajuan }}
                                            </a>
                                            @if ($item->is_urgent)
                                                <span class="glass-badge glass-badge-rose" style="font-size: 0.6rem; margin-left: 4px; padding: 1px 5px;">URGENT</span>
                                            @endif
                                            <div style="font-family: 'Space Mono', monospace; font-size: 0.68rem; color: var(--swiss-ink-light); margin-top: 2px;">
                                                {{ $item->created_at->format('d/m/Y H:i') }}
                                            </div>
                                        </td>
                                        <td>
                                            <strong style="color: var(--swiss-ink);">{{ $item->dataPasien->nama_pasien ?? '-' }}</strong>
                                            <div style="font-size: 0.74rem; color: var(--swiss-ink-muted); margin-top: 2px;">🏥 {{ $item->dataPasien->nama_rumah_sakit ?? '-' }}</div>
                                        </td>
                                        <td style="font-size: 0.82rem; color: var(--swiss-ink);">
                                            {{ $item->desaKelurahan->nama_desa ?? '-' }}
                                        </td>
                                        <td>
                                            <span class="glass-badge {{ $item->status_badge_class }}" style="font-size: 0.68rem;">
                                                {{ $item->status_label }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Panel 2: Aktivitas Sistem Terkini -->
            <div class="glass-panel" style="padding: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 2px solid var(--swiss-border);">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="glass-badge glass-badge-emerald">AUDIT</span>
                        <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.05rem; font-weight: 800; color: var(--swiss-ink); margin: 0;">
                            Log Aktivitas Terkini
                        </h3>
                    </div>
                    <a href="{{ route('superadmin.aktivitas.index') }}" style="font-family: 'Space Mono', monospace; font-size: 0.78rem; font-weight: 700; color: var(--bauhaus-green);">
                        LIHAT SEMUA &rarr;
                    </a>
                </div>

                @if ($recentLogs->isEmpty())
                    <div style="text-align: center; padding: 36px 16px; color: var(--swiss-ink-light); font-size: 0.85rem; font-family: 'Space Mono', monospace;">
                        // BELUM ADA RIWAYAT AKTIVITAS
                    </div>
                @else
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        @foreach ($recentLogs as $log)
                            <div style="display: flex; align-items: flex-start; gap: 12px; padding: 10px; background: var(--swiss-surface-subtle); border: 1px solid var(--swiss-border-subtle); border-radius: var(--radius-micro); font-size: 0.82rem;">
                                <div style="width: 28px; height: 28px; border-radius: var(--radius-micro); background: #ffffff; border: 1.5px solid var(--swiss-border); display: flex; align-items: center; justify-content: center; font-size: 0.85rem; flex-shrink: 0; color: var(--bauhaus-blue); box-shadow: 1px 1px 0px var(--swiss-border);">
                                    ⚡
                                </div>
                                <div style="flex: 1; min-width: 0;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 6px;">
                                        <strong style="color: var(--swiss-ink); font-size: 0.84rem;">{{ $log->user->name ?? 'Sistem Otomatis' }}</strong>
                                        <span style="font-family: 'Space Mono', monospace; font-size: 0.68rem; color: var(--swiss-ink-light); white-space: nowrap;">{{ $log->created_at->diffForHumans() }}</span>
                                    </div>
                                    <div style="color: var(--swiss-ink-muted); margin-top: 2px; font-size: 0.78rem; line-height: 1.4;">
                                        {{ $log->keterangan }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>

@endsection