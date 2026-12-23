@extends('layouts.puskesos')

@section('title', 'Riwayat & Audit Trail Wilayah')
@section('page-title', 'Riwayat & Audit Trail Wilayah')
@section('page-subtitle', 'Jejak Audit Aktivitas & Status Pengajuan Desa ' . ($desa->nama_desa ?? ''))

@section('content')
    <div class="glass-card" style="padding: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <div>
                <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.15rem; font-weight: 700; color: var(--navy-deep);">
                    Log Jejak Status Berkas Wilayah
                </h3>
                <p style="font-size: 0.8rem; color: var(--slate-muted); margin-top: 2px;">
                    Catatan otomatis setiap perubahan status verifikasi dokumen dan penerusan berkas warga
                </p>
            </div>
        </div>

        <form method="GET" action="{{ route('puskesos.riwayat.index') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 10px; margin-bottom: 20px; padding: 14px; background: rgba(248, 250, 252, 0.75); border: 1px solid var(--glass-border-subtle); border-radius: 10px; align-items: end;">
            <div>
                <label style="font-size: 0.72rem; font-weight: 700; color: var(--slate-muted); display: block; margin-bottom: 4px;">Cari No. Reg / Pasien / Catatan</label>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Kata kunci..." class="glass-input" style="font-size: 0.8rem; padding: 7px 10px;">
            </div>
            <div>
                <label style="font-size: 0.72rem; font-weight: 700; color: var(--slate-muted); display: block; margin-bottom: 4px;">Status Baru</label>
                <select name="status" class="glass-select" style="font-size: 0.8rem; padding: 7px 10px;">
                    <option value="">Semua Status</option>
                    <option value="menunggu_verifikasi_desa" {{ request('status') === 'menunggu_verifikasi_desa' ? 'selected' : '' }}>Diajukan ke Desa</option>
                    <option value="perbaikan_desa" {{ request('status') === 'perbaikan_desa' ? 'selected' : '' }}>Perbaikan Desa</option>
                    <option value="proses_surat_desa" {{ request('status') === 'proses_surat_desa' ? 'selected' : '' }}>Proses Surat Desa</option>
                    <option value="diteruskan_ke_dinsos" {{ request('status') === 'diteruskan_ke_dinsos' ? 'selected' : '' }}>Diteruskan ke Dinsos</option>
                    <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui Dinsos</option>
                    <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Rekomendasi Terbit</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div>
                <label style="font-size: 0.72rem; font-weight: 700; color: var(--slate-muted); display: block; margin-bottom: 4px;">Dari Tanggal</label>
                <input type="date" name="dari_tanggal" value="{{ request('dari_tanggal') }}" class="glass-input" style="font-size: 0.8rem; padding: 7px 10px;">
            </div>
            <div>
                <label style="font-size: 0.72rem; font-weight: 700; color: var(--slate-muted); display: block; margin-bottom: 4px;">Sampai Tanggal</label>
                <input type="date" name="sampai_tanggal" value="{{ request('sampai_tanggal') }}" class="glass-input" style="font-size: 0.8rem; padding: 7px 10px;">
            </div>
            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn-glass btn-glass-primary btn-glass-sm" style="flex: 1;">Filter</button>
                @if (request()->hasAny(['q', 'status', 'dari_tanggal', 'sampai_tanggal']))
                    <a href="{{ route('puskesos.riwayat.index') }}" class="btn-glass btn-glass-secondary btn-glass-sm">Reset</a>
                @endif
            </div>
        </form>

        @if ($histories->isEmpty())
            <div style="text-align: center; padding: 48px 20px;">
                <div style="font-weight: 700; color: var(--navy-deep); font-size: 0.95rem;">Belum Ada Riwayat</div>
                <p style="font-size: 0.8rem; color: var(--slate-muted); margin-top: 4px;">
                    Aktivitas perubahan status pengajuan akan dicatat otomatis di sini.
                </p>
            </div>
        @else
            <div style="overflow-x: auto;">
                <table class="glass-table">
                    <thead>
                        <tr>
                            <th>Waktu & Tanggal</th>
                            <th>No. Registrasi</th>
                            <th>Nama Pasien</th>
                            <th>Perubahan Status</th>
                            <th>Catatan / Keterangan</th>
                            <th>Petugas Pelaksana</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($histories as $h)
                            <tr>
                                <td style="white-space: nowrap; font-size: 0.78rem; color: var(--slate-muted);">
                                    {{ $h->created_at->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td>
                                    <a href="{{ route('puskesos.pengajuan.show', $h->pengajuan_id) }}" style="font-family: 'Space Mono', monospace; font-size: 0.82rem; font-weight: 700; color: var(--accent-cyan);">
                                        {{ $h->pengajuan->nomor_pengajuan ?? '-' }}
                                    </a>
                                </td>
                                <td>
                                    <strong style="color: var(--navy-deep); font-size: 0.85rem;">
                                        {{ $h->pengajuan->dataPasien->nama_pasien ?? '-' }}
                                    </strong>
                                </td>
                                <td>
                                    <span class="badge-glass badge-cyan" style="font-size: 0.72rem;">
                                        {{ $h->getStatusLabel($h->status_baru) }}
                                    </span>
                                </td>
                                <td style="font-size: 0.8rem; color: var(--slate-charcoal); max-width: 320px;">
                                    {{ $h->catatan ?: '-' }}
                                </td>
                                <td style="font-size: 0.8rem; font-weight: 600; color: var(--navy-deep);">
                                    {{ $h->user->name ?? 'Sistem' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 20px;">
                {{ $histories->links() }}
            </div>
        @endif
    </div>
@endsection

