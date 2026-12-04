@extends('layouts.puskesos')

@section('title', 'Telaah Berkas ' . $pengajuan->nomor_pengajuan)
@section('page-title', 'Telaah & Verifikasi Berkas')
@section('page-subtitle', 'Nomor Registrasi: ' . $pengajuan->nomor_pengajuan)

@push('styles')
<style>
    .telaah-layout {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 28px;
        align-items: start;
    }

    @media (max-width: 1080px) {
        .telaah-layout {
            grid-template-columns: 1fr;
        }
    }

    .info-group-title {
        font-size: 1.05rem;
        font-weight: 800;
        color: #0f172a;
        padding-bottom: 12px;
        border-bottom: 2px solid #0f172a;
        margin-bottom: 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        letter-spacing: -0.2px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 10px 0;
        font-size: 0.84rem;
        border-bottom: 1.5px dashed rgba(15, 23, 42, 0.15);
    }

    .info-label {
        color: #475569;
        font-weight: 700;
        width: 38%;
    }

    .info-value {
        color: #0f172a;
        font-weight: 800;
        width: 62%;
        text-align: right;
    }

    /* Dokumen Item Checklist Card */
    .doc-check-card {
        padding: 18px 20px;
        margin-bottom: 18px;
        background: rgba(255, 255, 255, 0.92);
        border: 2px solid #0f172a;
        box-shadow: 3px 3px 0px #0f172a;
        border-radius: 12px;
        transition: all 0.15s ease;
    }

    .doc-check-card:hover {
        transform: translate(-1.5px, -1.5px);
        box-shadow: 4.5px 4.5px 0px #0f172a;
    }

    .doc-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
    }

    .doc-title {
        font-weight: 800;
        font-size: 0.92rem;
        color: #0f172a;
    }

    .doc-desc {
        font-size: 0.76rem;
        color: #64748b;
        margin-top: 3px;
        font-family: 'JetBrains Mono', monospace;
    }

    .doc-actions {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .doc-status-radio {
        display: flex;
        gap: 12px;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1.5px solid rgba(15, 23, 42, 0.1);
        font-size: 0.82rem;
    }

    .radio-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-weight: 800;
        padding: 6px 12px;
        border-radius: 8px;
        border: 1.5px solid #0f172a;
        background: #ffffff;
        box-shadow: 2px 2px 0px #0f172a;
        transition: all 0.15s ease;
    }

    .radio-label:hover {
        transform: translate(-1px, -1px);
        box-shadow: 3px 3px 0px #0f172a;
    }

    .radio-label input[type="radio"] {
        accent-color: #0284c7;
        width: 15px;
        height: 15px;
    }

    /* Timeline */
    .timeline {
        position: relative;
        padding-left: 24px;
        margin-top: 16px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 7px;
        top: 6px;
        bottom: 6px;
        width: 2.5px;
        background: #0f172a;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 20px;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -21px;
        top: 4px;
        width: 11px;
        height: 11px;
        border-radius: 50%;
        background: #0284c7;
        border: 2px solid #0f172a;
        box-shadow: 1.5px 1.5px 0px #0f172a;
    }

    .timeline-time {
        font-size: 0.74rem;
        color: #64748b;
        font-family: 'JetBrains Mono', monospace;
        font-weight: 600;
    }

    .timeline-title {
        font-size: 0.86rem;
        font-weight: 800;
        color: #0f172a;
        margin-top: 2px;
    }

    .timeline-desc {
        font-size: 0.78rem;
        color: #334155;
        margin-top: 4px;
        background: rgba(255, 255, 255, 0.7);
        border: 1px solid #0f172a;
        padding: 6px 10px;
        border-radius: 6px;
        box-shadow: 1.5px 1.5px 0 #0f172a;
    }

    .badge-urgent-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #fee2e2;
        color: #991b1b;
        border: 1.5px solid #0f172a;
        box-shadow: 2px 2px 0px #0f172a;
        font-size: 0.7rem;
        font-family: 'JetBrains Mono', monospace;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 8px;
    }

    /* Neo-Glass Document Preview Modal */
    .doc-modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(15, 23, 42, 0.75);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .doc-modal-backdrop.active {
        display: flex;
    }

    .doc-modal-window {
        background: #ffffff;
        border: 2.5px solid #0f172a;
        box-shadow: 8px 8px 0px #0f172a;
        border-radius: 16px;
        width: 100%;
        max-width: 960px;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        animation: modalPopIn 0.15s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes modalPopIn {
        from { transform: scale(0.96); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .doc-modal-header {
        padding: 16px 22px;
        background: rgba(241, 245, 249, 0.95);
        border-bottom: 2.5px solid #0f172a;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
    }

    .doc-modal-body {
        padding: 20px;
        overflow: auto;
        flex: 1;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 380px;
    }

    .doc-modal-footer {
        padding: 14px 22px;
        background: rgba(255, 255, 255, 0.95);
        border-top: 2px solid #0f172a;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }
</style>
@endpush

@section('content')
    <!-- Status Header Banner -->
    <div class="glass-card" style="padding: 20px 26px; margin-bottom: 26px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
            <a href="{{ route('puskesos.pengajuan.index') }}" class="btn-glass btn-glass-secondary btn-glass-sm">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
                <span>Kembali ke Daftar</span>
            </a>
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 0.74rem; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 800; color: #475569;">STATUS:</span>
                <span class="badge-glass {{ $pengajuan->status_badge_class }}" style="font-size: 0.82rem;">
                    {{ $pengajuan->status_label }}
                </span>
                @if ($pengajuan->is_urgent)
                    <span class="badge-urgent-tag">KASUS MENDESAK (URGENT)</span>
                @endif
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            @if ($pengajuan->suratRekomendasi)
                <a href="{{ route('dinsos.rekomendasi.preview', $pengajuan->suratRekomendasi->id) }}" target="_blank" class="btn-glass btn-glass-primary">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                    <span>Surat Rekomendasi Dinsos</span>
                </a>
            @endif

            @if ($pengajuan->status === 'proses_surat_desa')
                <a href="{{ route('puskesos.surat.index', $pengajuan->id) }}" class="btn-glass btn-glass-warning">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                    <span>Lanjutkan Pembuatan 3 Surat Desa</span>
                </a>
            @elseif (in_array($pengajuan->status, ['diteruskan_ke_dinsos', 'menunggu_verifikasi_dinsos', 'disetujui', 'selesai']))
                <a href="{{ route('puskesos.surat.index', $pengajuan->id) }}" class="btn-glass btn-glass-secondary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                    <span>Lihat 3 Surat Desa Terbit</span>
                </a>
            @endif
        </div>
    </div>

    @if ($pengajuan->suratRekomendasi)
        <!-- Kartu Akses Surat Rekomendasi Resmi Dinsos untuk Puskesos -->
        <div class="glass-card" style="margin-bottom: 26px; padding: 22px 26px; border-left: 6px solid #10b981; background: linear-gradient(135deg, rgba(236, 253, 245, 0.95) 0%, rgba(255, 255, 255, 0.95) 100%);">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                <div style="display: flex; align-items: flex-start; gap: 16px;">
                    <div style="width: 44px; height: 44px; border-radius: 12px; background: #10b981; border: 2px solid #0f172a; box-shadow: 2px 2px 0 #0f172a; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 1.4rem; font-weight: 900; flex-shrink: 0;">
                        ✓
                    </div>
                    <div>
                        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                            <span style="font-size: 1.1rem; font-weight: 800; color: #065f46; letter-spacing: -0.3px;">
                                Surat Rekomendasi JAMKESDA Resmi Telah Diterbitkan Dinas Sosial
                            </span>
                            <span class="badge-glass badge-green" style="font-size: 0.72rem;">TERBIT RESMI</span>
                        </div>
                        <div style="font-size: 0.84rem; color: #334155; margin-top: 4px;">
                            Nomor Surat: <strong style="font-family: 'JetBrains Mono', monospace; color: #0f172a;">{{ $pengajuan->suratRekomendasi->nomor_surat }}</strong>
                            &bull; Tanggal Penetapan: <strong>{{ $pengajuan->suratRekomendasi->tanggal_surat?->translatedFormat('d F Y') ?? '-' }}</strong>
                        </div>
                        <div style="font-size: 0.76rem; color: #64748b; margin-top: 3px;">
                            Petugas Puskesos dapat melihat lembaran rekomendasi berotentikasi barcode, mencetak untuk arsip desa, atau mengunduh format Word (.docx).
                        </div>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ route('dinsos.rekomendasi.preview', $pengajuan->suratRekomendasi->id) }}" target="_blank" class="btn-glass btn-glass-primary">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                        <span>Lihat & Cetak Lembaran A4</span>
                    </a>
                    <a href="{{ route('dinsos.rekomendasi.download-docx', $pengajuan->suratRekomendasi->id) }}" class="btn-glass btn-glass-secondary">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                        <span>Unduh Word (.DOCX)</span>
                    </a>
                    @if ($pengajuan->suratRekomendasi->path_dokumen)
                        <a href="{{ route('dinsos.rekomendasi.download-berkas', $pengajuan->suratRekomendasi->id) }}" class="btn-glass btn-glass-warning">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                            <span>Unduh Scan Fisik</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Telaah Split Layout -->
    <div class="telaah-layout">
        <!-- ── KOLOM KIRI: Identitas Pasien, Pemohon & Riwayat ── -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
            <!-- Kartu Data Pasien & Rawat Inap -->
            <div class="glass-card" style="padding: 26px;">
                <div class="info-group-title">
                    <span>Identitas Pasien & Rumah Sakit</span>
                    <span class="badge-glass badge-cyan">Pasien</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Nama Lengkap Pasien</span>
                    <span class="info-value" style="color: #0f172a; font-size: 0.95rem;">{{ $pengajuan->dataPasien->nama_pasien ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">NIK Pasien</span>
                    <span class="info-value" style="font-family: 'JetBrains Mono', monospace;">{{ $pengajuan->dataPasien->nik_pasien ?? '-' }}</span>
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
                    <span class="info-value" style="color: #0284c7;">{{ $pengajuan->dataPasien->nama_rumah_sakit ?? '-' }}</span>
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
            <div class="glass-card" style="padding: 26px;">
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
                    <span class="info-value" style="font-family: 'JetBrains Mono', monospace;">{{ $pengajuan->dataPemohon->nik_pemohon ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Hubungan dengan Pasien</span>
                    <span class="info-value">{{ $pengajuan->dataPemohon->hubungan_label ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Nomor Telepon / WA</span>
                    <span class="info-value">{{ $pengajuan->dataPemohon->nomor_telepon ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Status DTSEN</span>
                    <span class="info-value" style="color: #0f172a;">{{ $pengajuan->infoSosial?->desil_label ?? '-' }}</span>
                </div>
                <div style="margin-top: 14px; padding: 14px 16px; background: rgba(255, 255, 255, 0.85); border: 2px solid #0f172a; border-radius: 10px; box-shadow: 2px 2px 0 #0f172a;">
                    <div style="font-size: 0.74rem; font-weight: 800; color: #475569; text-transform: uppercase;">Keterangan Ekonomi Pemohon:</div>
                    <div style="font-size: 0.84rem; color: #0f172a; margin-top: 4px; line-height: 1.55; font-weight: 600;">
                        {{ $pengajuan->infoSosial?->keterangan_ekonomi ?: 'Tidak ada catatan tambahan kondisi ekonomi.' }}
                    </div>
                </div>
            </div>

            <!-- Kartu Riwayat Status & Catatan -->
            <div class="glass-card" style="padding: 26px;">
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
                        <div style="font-size: 0.82rem; color: #64748b;">Belum ada riwayat tercatat.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- ── KOLOM KANAN: Formulir Pemeriksaan Dokumen & Putusan ── -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
            <div class="glass-card" style="padding: 26px;">
                <div class="info-group-title">
                    <span>Pemeriksaan Dokumen Persyaratan</span>
                    <span style="font-size: 0.76rem; color: #475569; font-weight: 800; font-family: 'JetBrains Mono', monospace;">{{ $pengajuan->dokumenPengajuans->count() }} BERKAS</span>
                </div>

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
                                    <button type="button" 
                                            onclick="previewDokumen('{{ route('masyarakat.dokumen.show', $doc->id) }}', '{{ addslashes($doc->nama_jenis) }}', '{{ addslashes($doc->nama_file_asli) }}', '{{ strtolower(pathinfo($doc->nama_file_asli, PATHINFO_EXTENSION)) }}')" 
                                            class="btn-glass btn-glass-secondary btn-glass-sm">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                        <span>Lihat Dokumen</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Pilihan status dokumen -->
                            <div class="doc-status-radio">
                                <label class="radio-label" style="color: #047857;">
                                    <input type="radio" name="pemeriksaan[{{ $doc->id }}][status]" value="sesuai" {{ $doc->status_dokumen === 'sesuai' || $doc->status_dokumen === 'menunggu_pemeriksaan' ? 'checked' : '' }}>
                                    <span>Sesuai / Valid</span>
                                </label>

                                <label class="radio-label" style="color: #b91c1c;">
                                    <input type="radio" name="pemeriksaan[{{ $doc->id }}][status]" value="perlu_diperbaiki" {{ in_array($doc->status_dokumen, ['perlu_diperbaiki', 'tidak_sesuai', 'tidak_terbaca']) ? 'checked' : '' }}>
                                    <span>Perlu Perbaikan / Buram</span>
                                </label>
                            </div>

                            <!-- Catatan per item -->
                            <div style="margin-top: 10px;">
                                <input type="text" name="pemeriksaan[{{ $doc->id }}][catatan]" value="{{ $doc->catatan_dokumen }}" placeholder="Catatan koreksi untuk dokumen ini (opsional jika valid)..." class="glass-input" style="font-size: 0.8rem; padding: 7px 12px;">
                            </div>
                        </div>
                    @endforeach

                    <!-- Panel Putusan Verifikasi Desa -->
                    <div style="margin-top: 26px; padding: 22px; background: rgba(255, 255, 255, 0.95); border: 2.5px solid #0f172a; border-radius: 14px; box-shadow: 4px 4px 0px #0f172a;">
                        <h4 style="font-size: 1.05rem; font-weight: 800; color: #0f172a; margin-bottom: 6px;">
                            Keputusan Verifikasi Desa
                        </h4>
                        <p style="font-size: 0.82rem; color: #475569; margin-bottom: 16px; line-height: 1.5;">
                            Tentukan tindakan verifikasi untuk berkas ini. Jika seluruh dokumen valid, sistem akan mengizinkan pembuatan 3 Surat Administrasi Desa.
                        </p>

                        <div style="margin-bottom: 16px;">
                            <label style="font-size: 0.8rem; font-weight: 800; color: #0f172a; display: block; margin-bottom: 6px;">
                                Catatan Keseluruhan Petugas Puskesos (terbaca oleh Warga):
                            </label>
                            <textarea name="catatan_desa" rows="3" class="glass-textarea" placeholder="Tuliskan catatan verifikasi atau arahan dokumen yang harus diperbaiki warga...">{{ $pengajuan->catatan_desa }}</textarea>
                        </div>

                        <div style="display: flex; gap: 14px; flex-wrap: wrap;">
                            <button type="submit" name="keputusan" value="setujui" class="btn-glass btn-glass-success" style="flex: 1;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>Setujui Dokumen & Proses Surat</span>
                            </button>

                            <button type="submit" name="keputusan" value="minta_perbaikan" class="btn-glass btn-glass-danger" style="flex: 1;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                <span>Kembalikan ke Warga (Perbaikan)</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ── Neo-Glass In-Page Document Preview Modal ── -->
    <div id="docPreviewModal" class="doc-modal-backdrop" onclick="closeDocPreviewOnBackdrop(event)">
        <div class="doc-modal-window">
            <div class="doc-modal-header">
                <div>
                    <h3 id="docModalTitle" style="font-size: 1.15rem; font-weight: 800; color: #0f172a; margin: 0;">Pratinjau Dokumen</h3>
                    <div id="docModalSub" style="font-size: 0.78rem; color: #64748b; font-family: 'JetBrains Mono', monospace; margin-top: 3px; font-weight: 600;"></div>
                </div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <a id="docModalExternalBtn" href="#" target="_blank" class="btn-glass btn-glass-secondary btn-glass-sm" title="Buka di tab terpisah">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                        <span>Tab Baru</span>
                    </a>
                    <button type="button" onclick="closeDocPreview()" class="btn-glass btn-glass-danger btn-glass-sm" style="padding: 6px 12px; font-weight: 800;">
                        ✕
                    </button>
                </div>
            </div>

            <div class="doc-modal-body">
                <!-- Image Container -->
                <div id="docImageWrapper" style="display: none; width: 100%; text-align: center;">
                    <img id="docModalImg" src="" alt="Pratinjau Dokumen" style="max-width: 100%; max-height: 65vh; border: 2.5px solid #0f172a; border-radius: 12px; box-shadow: 4px 4px 0 #0f172a; object-fit: contain;">
                </div>

                <!-- PDF / Iframe Container -->
                <div id="docIframeWrapper" style="display: none; width: 100%; height: 68vh;">
                    <iframe id="docModalIframe" src="" style="width: 100%; height: 100%; border: 2.5px solid #0f172a; border-radius: 12px; background: #fff;"></iframe>
                </div>
            </div>

            <div class="doc-modal-footer">
                <div style="font-size: 0.8rem; color: #475569; font-weight: 600;">
                    💡 Tips: Gunakan tombol ESC pada keyboard atau klik di luar kotak untuk menutup pratinjau.
                </div>
                <button type="button" onclick="closeDocPreview()" class="btn-glass btn-glass-secondary btn-glass-sm">
                    <span>Tutup Pratinjau</span>
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function previewDokumen(url, title, filename, ext) {
            const modal = document.getElementById('docPreviewModal');
            const modalTitle = document.getElementById('docModalTitle');
            const modalSub = document.getElementById('docModalSub');
            const externalBtn = document.getElementById('docModalExternalBtn');
            const imgWrapper = document.getElementById('docImageWrapper');
            const iframeWrapper = document.getElementById('docIframeWrapper');
            const imgEl = document.getElementById('docModalImg');
            const iframeEl = document.getElementById('docModalIframe');

            modalTitle.textContent = title;
            modalSub.textContent = filename;
            externalBtn.href = url;

            const imageExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp'];
            if (imageExtensions.includes(ext.toLowerCase())) {
                imgEl.src = url;
                imgWrapper.style.display = 'block';
                iframeWrapper.style.display = 'none';
                iframeEl.src = '';
            } else {
                iframeEl.src = url;
                iframeWrapper.style.display = 'block';
                imgWrapper.style.display = 'none';
                imgEl.src = '';
            }

            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeDocPreview() {
            const modal = document.getElementById('docPreviewModal');
            const imgEl = document.getElementById('docModalImg');
            const iframeEl = document.getElementById('docModalIframe');

            modal.classList.remove('active');
            imgEl.src = '';
            iframeEl.src = '';
            document.body.style.overflow = '';
        }

        function closeDocPreviewOnBackdrop(e) {
            if (e.target.id === 'docPreviewModal') {
                closeDocPreview();
            }
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDocPreview();
            }
        });
    </script>
    @endpush
@endsection
