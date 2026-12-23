@extends('layouts.puskesos')

@section('title', 'Telaah Berkas ' . $pengajuan->nomor_pengajuan)
@section('page-title', 'Telaah & Verifikasi Berkas')
@section('page-subtitle', 'Nomor Registrasi: ' . $pengajuan->nomor_pengajuan)

@push('styles')
<style>
    .telaah-layout {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        align-items: start;
    }

    @media (max-width: 1024px) {
        .telaah-layout {
            grid-template-columns: 1fr;
        }
    }

    .info-group-title {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--navy-deep);
        padding-bottom: 8px;
        border-bottom: 1px solid var(--glass-border-subtle);
        margin-bottom: 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 6px 0;
        font-size: 0.82rem;
        border-bottom: 1px dashed rgba(210, 225, 240, 0.6);
    }

    .info-label {
        color: var(--slate-muted);
        font-weight: 600;
        width: 40%;
    }

    .info-value {
        color: var(--slate-charcoal);
        font-weight: 700;
        width: 60%;
        text-align: right;
    }

    /* Dokumen Item Checklist Card */
    .doc-check-card {
        padding: 16px;
        margin-bottom: 14px;
        background: rgba(255, 255, 255, 0.85);
        border: 1.5px solid var(--glass-border-subtle);
        border-radius: 10px;
        transition: all 0.2s ease;
    }

    .doc-check-card:hover {
        border-color: var(--accent-cyan);
        box-shadow: var(--glass-shadow-sm);
    }

    .doc-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 10px;
    }

    .doc-title {
        font-weight: 700;
        font-size: 0.88rem;
        color: var(--navy-deep);
    }

    .doc-desc {
        font-size: 0.74rem;
        color: var(--slate-muted);
        margin-top: 2px;
    }

    .doc-actions {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .doc-status-radio {
        display: flex;
        gap: 12px;
        margin-top: 10px;
        padding-top: 8px;
        border-top: 1px solid rgba(226, 232, 240, 0.8);
        font-size: 0.8rem;
    }

    .radio-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        font-weight: 600;
    }

    /* Timeline */
    .timeline {
        position: relative;
        padding-left: 20px;
        margin-top: 12px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 6px;
        top: 4px;
        bottom: 4px;
        width: 2px;
        background: var(--glass-border-subtle);
    }

    .timeline-item {
        position: relative;
        margin-bottom: 16px;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -18px;
        top: 4px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--accent-cyan);
        border: 2px solid #ffffff;
    }

    .timeline-time {
        font-size: 0.72rem;
        color: var(--slate-light);
    }

    .timeline-title {
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--navy-deep);
    }

    .timeline-desc {
        font-size: 0.76rem;
        color: var(--slate-muted);
        margin-top: 2px;
    }
</style>
@endpush

@section('content')
    <!-- Status Header Banner -->
    <div class="glass-card" style="padding: 18px 24px; margin-bottom: 22px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <a href="{{ route('puskesos.pengajuan.index') }}" class="btn-glass btn-glass-secondary btn-glass-sm">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
                <span>Kembali</span>
            </a>
            @php
                $puskesosBadgeClass = match ($pengajuan->status) {
                    'menunggu_verifikasi_desa' => 'badge-cyan',
                    'proses_surat_desa' => 'badge-amber',
                    'perbaikan_desa', 'perbaikan_dinsos', 'ditolak' => 'badge-rose',
                    'diteruskan_ke_dinsos', 'menunggu_verifikasi_dinsos' => 'badge-purple',
                    'disetujui', 'selesai' => 'badge-green',
                    default => 'badge-slate',
                };
            @endphp
            <div>
                <span style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 700; color: var(--slate-light);">STATUS SAAT INI:</span>
                <span class="badge-glass {{ $puskesosBadgeClass }}" style="margin-left: 6px; font-size: 0.82rem;">
                    {{ $pengajuan->status_label }}
                </span>
                @if ($pengajuan->is_urgent)
                    <span class="badge-urgent-tag" style="margin-left: 8px;">KASUS MENDESAK (URGENT)</span>
                @endif
            </div>
        </div>

        <div>
            @if ($pengajuan->status === 'proses_surat_desa')
                <a href="{{ route('puskesos.surat.index', $pengajuan->id) }}" class="btn-glass btn-glass-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                    <span>Lanjutkan Pembuatan 3 Surat Desa</span>
                </a>
            @elseif (in_array($pengajuan->status, ['diteruskan_ke_dinsos', 'menunggu_verifikasi_dinsos', 'disetujui', 'selesai']))
                <a href="{{ route('puskesos.surat.index', $pengajuan->id) }}" class="btn-glass btn-glass-secondary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                    <span>Lihat 3 Surat Desa Terbit</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Telaah Split Layout -->
    <div class="telaah-layout">
        <!-- ── KOLOM KIRI: Identitas Pasien, Pemohon & Riwayat ── -->
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <!-- Kartu Data Pasien & Rawat Inap -->
            <div class="glass-card" style="padding: 22px;">
                <div class="info-group-title">
                    <span>Identitas Pasien & Rumah Sakit</span>
                    <span class="badge-glass badge-cyan">Pasien</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Nama Lengkap Pasien</span>
                    <span class="info-value" style="color: var(--navy-deep); font-size: 0.95rem;">{{ $pengajuan->dataPasien->nama_pasien ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">NIK Pasien</span>
                    <span class="info-value" style="font-family: 'Space Mono', monospace;">{{ $pengajuan->dataPasien->nik_pasien ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tempat / Tgl Lahir</span>
                    <span class="info-value">{{ $pengajuan->dataPasien->tempat_lahir ?? '-' }}, {{ $pengajuan->dataPasien->tanggal_lahir?->translatedFormat('d F Y') ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Jenis Kelamin</span>
                    <span class="info-value">{{ $pengajuan->dataPasien->jenis_kelamin_label ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Alamat KTP Pasien</span>
                    <span class="info-value">{{ $pengajuan->dataPasien->alamat_pasien ?? '-' }} RT {{ $pengajuan->dataPasien->rt ?? '-' }} / RW {{ $pengajuan->dataPasien->rw ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Desa & Kecamatan</span>
                    <span class="info-value">Desa {{ $pengajuan->desaKelurahan->nama_desa ?? '-' }}, Kec. {{ $pengajuan->desaKelurahan->kecamatan ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Rumah Sakit Rawat</span>
                    <span class="info-value" style="color: var(--accent-cyan);">{{ $pengajuan->dataPasien->nama_rumah_sakit ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tanggal Masuk Rawat</span>
                    <span class="info-value">{{ $pengajuan->dataPasien->tanggal_rawat_inap?->translatedFormat('d F Y') ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Ruang / Kelas</span>
                    <span class="info-value">{{ $pengajuan->dataPasien->ruang_kelas ?? 'Kelas III' }}</span>
                </div>
            </div>

            <!-- Kartu Data Pemohon & Indikasi Ekonomi -->
            <div class="glass-card" style="padding: 22px;">
                <div class="info-group-title">
                    <span>Pemohon & Indikasi Sosial Ekonomi</span>
                    <span class="badge-glass badge-amber">{{ $pengajuan->infoSosial?->desil_label ?? 'DTSEN' }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Nama Pemohon</span>
                    <span class="info-value">{{ $pengajuan->dataPemohon->nama_pemohon ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">NIK Pemohon</span>
                    <span class="info-value" style="font-family: 'Space Mono', monospace;">{{ $pengajuan->dataPemohon->nik_pemohon ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Hubungan dengan Pasien</span>
                    <span class="info-value">{{ $pengajuan->dataPemohon->hubungan_label ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nomor Telepon / WhatsApp</span>
                    <span class="info-value">{{ $pengajuan->dataPemohon->nomor_telepon ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Status DTSEN</span>
                    <span class="info-value" style="color: var(--navy-deep);">{{ $pengajuan->infoSosial?->desil_label ?? '-' }}</span>
                </div>
                <div style="margin-top: 12px; padding: 12px; background: rgba(248, 250, 252, 0.8); border: 1px solid var(--glass-border-subtle); border-radius: 8px;">
                    <div style="font-size: 0.74rem; font-weight: 700; color: var(--slate-muted); text-transform: uppercase;">Keterangan Ekonomi Pemohon:</div>
                    <div style="font-size: 0.82rem; color: var(--slate-charcoal); margin-top: 4px; line-height: 1.5;">
                        {{ $pengajuan->infoSosial?->keterangan_ekonomi ?: 'Tidak ada catatan tambahan kondisi ekonomi.' }}
                    </div>
                </div>
            </div>

            <!-- Kartu Riwayat Status & Catatan -->
            <div class="glass-card" style="padding: 22px;">
                <div class="info-group-title">
                    <span>Audit Trail Riwayat Berkas</span>
                </div>

                <div class="timeline">
                    @forelse ($pengajuan->statusHistories as $sh)
                        <div class="timeline-item">
                            <div class="timeline-time">{{ $sh->created_at->translatedFormat('d M Y, H:i') }} &bull; Oleh: {{ $sh->user->name ?? 'Sistem' }}</div>
                            <div class="timeline-title">{{ $sh->getStatusLabel($sh->status_baru) }}</div>
                            @if ($sh->catatan)
                                <div class="timeline-desc">{{ $sh->catatan }}</div>
                            @endif
                        </div>
                    @empty
                        <div style="font-size: 0.8rem; color: var(--slate-muted);">Belum ada riwayat tercatat.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- ── KOLOM KANAN: Formulir Pemeriksaan Dokumen & Putusan ── -->
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div class="glass-card" style="padding: 24px;">
                <div class="info-group-title">
                    <span>Pemeriksaan Dokumen Persyaratan</span>
                    <span style="font-size: 0.74rem; color: var(--slate-muted);">{{ $pengajuan->dokumenPengajuans->count() }} Dokumen Terunggah</span>
                </div>

                @php
                    $isTahapDesa = in_array($pengajuan->status, ['menunggu_verifikasi_desa', 'perbaikan_desa', 'proses_surat_desa'], true);
                @endphp

                @if ($isTahapDesa)
                <form method="POST" action="{{ route('puskesos.pengajuan.putusan', $pengajuan->id) }}">
                    @csrf

                    @foreach ($pengajuan->dokumenPengajuans as $doc)
                        <div class="doc-check-card">
                            <div class="doc-header">
                                <div>
                                    <div class="doc-title">{{ $doc->nama_jenis }}</div>
                                    <div class="doc-desc">{{ $doc->nama_file_asli }} ({{ number_format($doc->ukuran_file / 1024, 1) }} KB)</div>
                                </div>
                                <div class="doc-actions">
                                    <a href="{{ route('masyarakat.dokumen.show', $doc->id) }}" target="_blank" class="btn-glass btn-glass-secondary btn-glass-sm">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                        <span>Lihat</span>
                                    </a>
                                </div>
                            </div>

                            <!-- Pilihan status dokumen -->
                            <div class="doc-status-radio">
                                <label class="radio-label" style="color: var(--accent-green);">
                                    <input type="radio" name="pemeriksaan[{{ $doc->id }}][status]" value="sesuai" {{ $doc->status_dokumen === 'sesuai' ? 'checked' : '' }} required>
                                    <span>Sesuai / Valid</span>
                                </label>

                                <label class="radio-label" style="color: var(--accent-rose);">
                                    <input type="radio" name="pemeriksaan[{{ $doc->id }}][status]" value="perlu_diperbaiki" {{ in_array($doc->status_dokumen, ['perlu_diperbaiki', 'tidak_sesuai', 'tidak_terbaca']) ? 'checked' : '' }}>
                                    <span>Perlu Perbaikan / Buram</span>
                                </label>
                            </div>

                            <!-- Catatan per item -->
                            <div style="margin-top: 8px;">
                                <input type="text" name="pemeriksaan[{{ $doc->id }}][catatan]" value="{{ $doc->catatan_dokumen }}" placeholder="Catatan koreksi untuk dokumen ini (opsional jika valid)..." class="glass-input" style="font-size: 0.78rem; padding: 6px 10px;">
                            </div>
                        </div>
                    @endforeach

                    <!-- Panel Putusan Verifikasi Desa -->
                    <div style="margin-top: 24px; padding: 18px; background: rgba(255, 255, 255, 0.95); border: 1.5px solid var(--glass-border); border-radius: 12px; box-shadow: var(--glass-shadow-sm);">
                        <h4 style="font-family: 'Space Grotesk', sans-serif; font-size: 1rem; font-weight: 700; color: var(--navy-deep); margin-bottom: 8px;">
                            Keputusan Verifikasi Desa
                        </h4>
                        <p style="font-size: 0.78rem; color: var(--slate-muted); margin-bottom: 14px;">
                            Tentukan tindakan verifikasi untuk berkas ini. Jika seluruh dokumen valid, sistem akan mengizinkan pembuatan 3 Surat Administrasi Desa.
                        </p>

                        <div style="margin-bottom: 14px;">
                            <label style="font-size: 0.78rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 4px;">
                                Catatan Keseluruhan dari Petugas Puskesos (akan terbaca oleh Warga):
                            </label>
                            <textarea name="catatan_desa" rows="3" class="glass-textarea" placeholder="Tuliskan catatan verifikasi atau arahan dokumen yang harus diperbaiki warga...">{{ $pengajuan->catatan_desa }}</textarea>
                        </div>

                        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                            <button type="submit" name="keputusan" value="setujui" class="btn-glass btn-glass-success" style="flex: 1;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>Setujui Dokumen & Proses Surat</span>
                            </button>

                            <button type="submit" name="keputusan" value="minta_perbaikan" class="btn-glass btn-glass-danger" style="flex: 1;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                <span>Kembalikan ke Warga (Perbaikan)</span>
                            </button>
                        </div>
                    </div>
                </form>
                @else
                    @foreach ($pengajuan->dokumenPengajuans as $doc)
                        <div class="doc-check-card">
                            <div class="doc-header">
                                <div>
                                    <div class="doc-title">{{ $doc->nama_jenis }}</div>
                                    <div class="doc-desc">{{ $doc->nama_file_asli }} ({{ number_format($doc->ukuran_file / 1024, 1) }} KB)</div>
                                </div>
                                <div class="doc-actions">
                                    <a href="{{ route('masyarakat.dokumen.show', $doc->id) }}" target="_blank" class="btn-glass btn-glass-secondary btn-glass-sm">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                        <span>Lihat</span>
                                    </a>
                                </div>
                            </div>
                            <div style="margin-top: 8px; padding-top: 8px; border-top: 1px solid rgba(226, 232, 240, 0.8); font-size: 0.78rem; display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <span style="font-weight: 700; color: {{ $doc->status_dokumen === 'sesuai' ? 'var(--accent-green)' : 'var(--accent-rose)' }};">
                                    Status: {{ $doc->status_dokumen === 'sesuai' ? 'Sesuai / Valid' : ucfirst(str_replace('_', ' ', $doc->status_dokumen)) }}
                                </span>
                                @if ($doc->catatan_dokumen)
                                    <span style="color: var(--slate-muted);">Catatan: {{ $doc->catatan_dokumen }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach

                    <div style="margin-top: 20px; padding: 16px; background: rgba(241, 245, 249, 0.85); border: 1.5px solid var(--glass-border-subtle); border-radius: 12px;">
                        <div style="font-family: 'Space Grotesk', sans-serif; font-size: 0.95rem; font-weight: 700; color: var(--navy-deep); margin-bottom: 4px;">
                            Form Verifikasi Desa Terkunci (Mode Baca)
                        </div>
                        <p style="font-size: 0.78rem; color: var(--slate-muted); line-height: 1.5;">
                            Berkas ini telah melewati tahap verifikasi desa (status saat ini: <strong>{{ $pengajuan->status_label }}</strong>), sehingga putusan verifikasi tidak dapat diubah lagi oleh Admin Puskesos.
                        </p>
                        @if ($pengajuan->catatan_desa)
                            <div style="margin-top: 10px; padding: 10px 12px; background: #ffffff; border: 1px solid var(--glass-border-subtle); border-radius: 8px; font-size: 0.8rem; color: var(--slate-charcoal);">
                                <strong>Catatan Desa:</strong> {{ $pengajuan->catatan_desa }}
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

