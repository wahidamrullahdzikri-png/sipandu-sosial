@extends('layouts.superadmin')

@section('title', 'Detail Pengajuan ' . $pengajuan->nomor_pengajuan)
@section('page-title', 'Detail Permohonan & Audit Dokumen')

@section('content')
<div style="max-width: 1000px; margin: 0 auto;">

    <!-- Top Action Bar -->
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; margin-bottom: 22px;">
        <div style="display: flex; align-items: center; gap: 14px;">
            <a href="{{ route('superadmin.pengajuan.index') }}" class="glass-btn glass-btn-sm">
                &larr; Kembali
            </a>
            <div>
                <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.35rem; font-weight: 700; color: var(--text-pure); margin-bottom: 2px;">
                    {{ $pengajuan->nomor_pengajuan }}
                </h2>
                <span style="font-size: 0.8rem; color: var(--text-muted);">
                    Diajukan oleh: <strong style="color: var(--text-pure);">{{ $pengajuan->user->name ?? '-' }}</strong> pada {{ optional($pengajuan->created_at)->format('d/m/Y H:i') ?? '-' }}
                </span>
            </div>
        </div>

        <span class="glass-badge {{ $pengajuan->status_badge_class }}" style="padding: 8px 18px; font-size: 0.85rem;">
            {{ $pengajuan->status_label }}
        </span>
    </div>

    <!-- Detail Data Grid (Liquid Glass) -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; margin-bottom: 24px;">

        <!-- Card Pasien -->
        <div class="glass-panel" style="padding: 22px;">
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid var(--glass-border-subtle);">
                <span style="color: var(--glass-cyan); font-size: 1.1rem;">🏥</span>
                <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 0.95rem; font-weight: 700; color: var(--text-pure); margin: 0;">
                    Data Pasien & Rawat Inap
                </h3>
            </div>
            <table class="glass-table" style="font-size: 0.83rem;">
                <tr><td style="color: var(--text-dim); width: 40%; border-bottom: 1px solid rgba(255,255,255,0.04);">Nama Pasien</td><td style="border-bottom: 1px solid rgba(255,255,255,0.04);"><strong style="color: var(--text-pure);">{{ $pengajuan->dataPasien->nama_pasien ?? '-' }}</strong></td></tr>
                <tr><td style="color: var(--text-dim); border-bottom: 1px solid rgba(255,255,255,0.04);">NIK Pasien</td><td style="border-bottom: 1px solid rgba(255,255,255,0.04); color: var(--text-pure);">{{ $pengajuan->dataPasien->nik_pasien ?? '-' }}</td></tr>
                <tr><td style="color: var(--text-dim); border-bottom: 1px solid rgba(255,255,255,0.04);">Jenis Kelamin</td><td style="border-bottom: 1px solid rgba(255,255,255,0.04);">{{ $pengajuan->dataPasien->jenis_kelamin_label ?? '-' }}</td></tr>
                <tr><td style="color: var(--text-dim); border-bottom: 1px solid rgba(255,255,255,0.04);">TTL</td><td style="border-bottom: 1px solid rgba(255,255,255,0.04);">{{ $pengajuan->dataPasien->tempat_lahir ?? '-' }}, {{ $pengajuan->dataPasien->tanggal_lahir?->format('d/m/Y') }}</td></tr>
                <tr><td style="color: var(--text-dim); border-bottom: 1px solid rgba(255,255,255,0.04);">Rumah Sakit</td><td style="border-bottom: 1px solid rgba(255,255,255,0.04);"><strong style="color: var(--glass-cyan);">{{ $pengajuan->dataPasien->nama_rumah_sakit ?? '-' }}</strong></td></tr>
                <tr><td style="color: var(--text-dim); border-bottom: 1px solid rgba(255,255,255,0.04);">Tgl Rawat Inap</td><td style="border-bottom: 1px solid rgba(255,255,255,0.04);">{{ $pengajuan->dataPasien->tanggal_rawat_inap?->format('d/m/Y') }}</td></tr>
                <tr><td style="color: var(--text-dim); border-bottom: none;">Ruang / Kelas</td><td style="border-bottom: none;">{{ $pengajuan->dataPasien->ruang_kelas ?? '-' }}</td></tr>
            </table>
        </div>

        <!-- Card Pemohon & Wilayah -->
        <div class="glass-panel" style="padding: 22px;">
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid var(--glass-border-subtle);">
                <span style="color: var(--glass-emerald); font-size: 1.1rem;">👤</span>
                <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 0.95rem; font-weight: 700; color: var(--text-pure); margin: 0;">
                    Data Pemohon & Status Sosial
                </h3>
            </div>
            <table class="glass-table" style="font-size: 0.83rem;">
                <tr><td style="color: var(--text-dim); width: 40%; border-bottom: 1px solid rgba(255,255,255,0.04);">Nama Pemohon</td><td style="border-bottom: 1px solid rgba(255,255,255,0.04);"><strong style="color: var(--text-pure);">{{ $pengajuan->dataPemohon->nama_pemohon ?? '-' }}</strong></td></tr>
                <tr><td style="color: var(--text-dim); border-bottom: 1px solid rgba(255,255,255,0.04);">NIK Pemohon</td><td style="border-bottom: 1px solid rgba(255,255,255,0.04); color: var(--text-pure);">{{ $pengajuan->dataPemohon->nik_pemohon ?? '-' }}</td></tr>
                <tr><td style="color: var(--text-dim); border-bottom: 1px solid rgba(255,255,255,0.04);">Hubungan</td><td style="border-bottom: 1px solid rgba(255,255,255,0.04);">{{ $pengajuan->dataPemohon->hubungan_label ?? '-' }}</td></tr>
                <tr><td style="color: var(--text-dim); border-bottom: 1px solid rgba(255,255,255,0.04);">No. Telepon / WA</td><td style="border-bottom: 1px solid rgba(255,255,255,0.04); color: var(--text-pure);">{{ $pengajuan->dataPemohon->nomor_telepon ?? '-' }}</td></tr>
                <tr><td style="color: var(--text-dim); border-bottom: 1px solid rgba(255,255,255,0.04);">Desa Domisili</td><td style="border-bottom: 1px solid rgba(255,255,255,0.04);">Desa {{ $pengajuan->desaKelurahan->nama_desa ?? '-' }} (Kec. {{ $pengajuan->desaKelurahan->kecamatan ?? '-' }})</td></tr>
                <tr><td style="color: var(--text-dim); border-bottom: 1px solid rgba(255,255,255,0.04);">Status DTSEN</td><td style="border-bottom: 1px solid rgba(255,255,255,0.04);"><span class="glass-badge glass-badge-purple">{{ $pengajuan->infoSosial->desil_label ?? '-' }}</span></td></tr>
                <tr><td style="color: var(--text-dim); border-bottom: none;">Kondisi Ekonomi</td><td style="border-bottom: none; font-size: 0.8rem; color: var(--text-subtle);">{{ $pengajuan->infoSosial->keterangan_ekonomi ?: '-' }}</td></tr>
            </table>
        </div>
    </div>

    <!-- Dokumen Persyaratan yang Terlampir -->
    <div class="glass-panel" style="padding: 22px; margin-bottom: 24px;">
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid var(--glass-border-subtle);">
            <span style="color: var(--glass-cyan); font-size: 1.1rem;">📎</span>
            <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 1rem; font-weight: 700; color: var(--text-pure); margin: 0;">
                Dokumen & Berkas Terlampir
            </h3>
        </div>

        @if ($pengajuan->dokumenPengajuans->isEmpty())
            <div style="text-align: center; padding: 28px; color: var(--text-muted); font-size: 0.85rem;">
                Belum ada dokumen yang diunggah.
            </div>
        @else
            <div class="glass-table-wrapper">
                <table class="glass-table">
                    <thead>
                        <tr>
                            <th>Jenis Dokumen</th>
                            <th>Nama File</th>
                            <th>Status Pemeriksaan</th>
                            <th>Catatan Verifikator</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pengajuan->dokumenPengajuans as $dok)
                            <tr>
                                <td>
                                    <strong style="color: var(--text-pure);">{{ $dok->nama_jenis }}</strong>
                                    @if ($dok->versi > 1)
                                        <span class="glass-badge glass-badge-amber" style="font-size: 0.65rem; margin-left: 4px;">v{{ $dok->versi }}</span>
                                    @endif
                                </td>
                                <td style="font-size: 0.8rem; color: var(--text-dim);">
                                    {{ Str::limit($dok->nama_file_asli, 24) }}
                                </td>
                                <td>{!! $dok->status_badge !!}</td>
                                <td style="font-size: 0.8rem; color: var(--glass-rose);">{{ $dok->catatan_dokumen ?: '-' }}</td>
                                <td>
                                    <div style="display: flex; justify-content: center; gap: 6px;">
                                        <a href="{{ route('masyarakat.dokumen.show', $dok->id) }}" target="_blank" class="glass-btn glass-btn-sm" style="color: var(--glass-cyan);">
                                            <span>Lihat</span>
                                        </a>
                                        <a href="{{ route('masyarakat.dokumen.download', $dok->id) }}" class="glass-btn glass-btn-sm">
                                            <span>Unduh</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Audit Trail Perjalanan Status -->
    <div class="glass-panel" style="padding: 22px;">
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid var(--glass-border-subtle);">
            <span style="color: var(--glass-emerald); font-size: 1.1rem;">⏱️</span>
            <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 1rem; font-weight: 700; color: var(--text-pure); margin: 0;">
                Audit Trail Perjalanan Status Permohonan
            </h3>
        </div>

        @if ($pengajuan->statusHistories->isEmpty())
            <div style="text-align: center; padding: 24px; color: var(--text-muted); font-size: 0.85rem;">
                Belum ada catatan riwayat status.
            </div>
        @else
            <div style="display: flex; flex-direction: column; gap: 12px;">
                @foreach ($pengajuan->statusHistories as $h)
                    <div style="display: flex; gap: 14px; padding-bottom: 12px; border-bottom: 1px solid rgba(255, 255, 255, 0.05); font-size: 0.83rem;">
                        <div style="width: 28px; height: 28px; border-radius: 8px; background: rgba(56, 189, 248, 0.12); border: 1px solid rgba(56, 189, 248, 0.25); display: flex; align-items: center; justify-content: center; font-size: 0.85rem; flex-shrink: 0; color: var(--glass-cyan);">
                            🕒
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <div style="display: flex; justify-content: space-between; align-items: center; gap: 6px;">
                                <strong style="color: var(--text-pure); font-size: 0.88rem;">{{ $h->getStatusLabel($h->status_baru) }}</strong>
                                <span style="font-size: 0.72rem; color: var(--text-dim); white-space: nowrap;">{{ $h->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <div style="color: var(--glass-cyan); font-size: 0.75rem; margin-top: 2px;">
                                Oleh: {{ $h->user->name ?? 'Sistem' }} ({{ $h->user->role ?? '-' }})
                            </div>
                            <p style="margin: 4px 0 0; color: var(--text-subtle); font-size: 0.82rem; line-height: 1.4;">{{ $h->catatan ?: '-' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection