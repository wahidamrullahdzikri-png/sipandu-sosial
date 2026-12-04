@extends('layouts.dinsos')

@section('title', 'Telaah Yuridis Berkas № ' . $pengajuan->nomor_pengajuan)
@section('page-title', 'Lembar Telaah Yuridis & Dokumen')
@section('page-subtitle', 'Pemeriksaan Berkas Tingkat Kabupaten — № Reg: ' . $pengajuan->nomor_pengajuan)

@push('styles')
<style>
    .editorial-split-view {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 28px;
        align-items: start;
    }

    @media (max-width: 1080px) {
        .editorial-split-view {
            grid-template-columns: 1fr;
        }
    }

    /* Tab switcher berkas */
    .doc-tabs-nav {
        display: flex;
        border-bottom: 2.5px solid var(--border-neo);
        background: rgba(241, 245, 249, 0.9);
        overflow-x: auto;
    }

    .doc-tab-btn {
        padding: 13px 22px;
        font-family: var(--font-mono);
        font-size: 0.76rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        background: transparent;
        border: none;
        border-right: 2px solid var(--border-neo);
        cursor: pointer;
        color: var(--ink-muted);
        transition: all 0.15s ease;
        white-space: nowrap;
    }

    .doc-tab-btn:hover {
        background: rgba(255, 255, 255, 0.6);
        color: var(--dinsos-blue);
    }

    .doc-tab-btn.active {
        background: #ffffff;
        color: var(--dinsos-blue);
        border-bottom: 3.5px solid var(--dinsos-blue);
        margin-bottom: -2.5px;
    }

    .doc-item-row {
        padding: 16px 20px;
        border-bottom: 1.5px solid rgba(15, 23, 42, 0.12);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: rgba(255, 255, 255, 0.5);
        transition: background 0.15s ease;
    }

    .doc-item-row:hover {
        background: rgba(255, 255, 255, 0.95);
    }

    .doc-audit-title {
        font-size: 0.94rem;
        font-weight: 800;
        color: var(--ink-black);
    }

    .doc-audit-sub {
        font-size: 0.76rem;
        color: var(--ink-muted);
        font-family: var(--font-mono);
        margin-top: 3px;
        font-weight: 600;
    }

    /* Audit Silang Data List */
    .cross-audit-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 0.84rem;
        margin-bottom: 18px;
        border: 2px solid var(--border-neo);
        border-radius: 12px;
        overflow: hidden;
    }

    .cross-audit-table th {
        width: 38%;
        padding: 10px 14px;
        background: rgba(241, 245, 249, 0.9);
        border-bottom: 1.5px solid var(--border-neo);
        border-right: 1.5px solid var(--border-neo);
        color: var(--ink-black);
        font-family: var(--font-mono);
        font-size: 0.72rem;
        text-transform: uppercase;
        text-align: left;
        font-weight: 800;
    }

    .cross-audit-table td {
        padding: 10px 14px;
        border-bottom: 1.5px solid var(--border-neo);
        color: var(--ink-black);
        font-weight: 700;
        background: rgba(255, 255, 255, 0.7);
    }

    .cross-audit-table tr:last-child th,
    .cross-audit-table tr:last-child td {
        border-bottom: none;
    }

    /* Sidang Option Cards */
    .decision-radio-box {
        border: 2px solid var(--border-neo);
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 14px;
        background: rgba(255, 255, 255, 0.85);
        box-shadow: 2.5px 2.5px 0 var(--border-neo);
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .decision-radio-box:hover {
        transform: translate(-1.5px, -1.5px);
        box-shadow: 4px 4px 0 var(--border-neo);
        background: #ffffff;
    }

    .decision-radio-header {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 0.95rem;
        font-weight: 800;
        letter-spacing: -0.2px;
    }

    .decision-radio-header input[type="radio"] {
        accent-color: var(--dinsos-blue);
        width: 17px;
        height: 17px;
        cursor: pointer;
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
        border: 2.5px solid var(--border-neo);
        box-shadow: 8px 8px 0px var(--border-neo);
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
        border-bottom: 2.5px solid var(--border-neo);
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
        border-top: 2px solid var(--border-neo);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    /* ── Compact Decision Grid ── */
    .putusan-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-bottom: 12px;
    }

    .putusan-card {
        position: relative;
        cursor: pointer;
        user-select: none;
    }

    .putusan-card input[type="radio"] {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .putusan-card-inner {
        padding: 10px 8px;
        border: 2px solid var(--border-neo);
        border-radius: 12px;
        text-align: center;
        background: #ffffff;
        box-shadow: 2px 2px 0 var(--border-neo);
        transition: all 0.15s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .putusan-card:hover .putusan-card-inner {
        transform: translate(-1px, -1px);
        box-shadow: 3px 3px 0 var(--border-neo);
    }

    .putusan-card-setuju input:checked + .putusan-card-inner {
        background: #ecfdf5;
        border-color: #059669;
        box-shadow: 3px 3px 0 #059669;
    }
    .putusan-card-setuju input:checked + .putusan-card-inner .putusan-title { color: #047857; }
    .putusan-card-setuju input:checked + .putusan-card-inner .putusan-icon { background: #059669; color: #fff; }

    .putusan-card-perbaikan input:checked + .putusan-card-inner {
        background: #fffbeb;
        border-color: #d97706;
        box-shadow: 3px 3px 0 #d97706;
    }
    .putusan-card-perbaikan input:checked + .putusan-card-inner .putusan-title { color: #b45309; }
    .putusan-card-perbaikan input:checked + .putusan-card-inner .putusan-icon { background: #d97706; color: #fff; }

    .putusan-card-tolak input:checked + .putusan-card-inner {
        background: #fef2f2;
        border-color: #dc2626;
        box-shadow: 3px 3px 0 #dc2626;
    }
    .putusan-card-tolak input:checked + .putusan-card-inner .putusan-title { color: #b91c1c; }
    .putusan-card-tolak input:checked + .putusan-card-inner .putusan-icon { background: #dc2626; color: #fff; }

    .putusan-icon {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        border: 1.5px solid var(--border-neo);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 4px;
        font-weight: 800;
        font-size: 0.82rem;
        background: #f1f5f9;
        color: var(--ink-charcoal);
    }

    .putusan-title {
        font-family: var(--font-display);
        font-size: 0.8rem;
        font-weight: 800;
        letter-spacing: -0.2px;
        line-height: 1.2;
    }

    .putusan-sub {
        font-size: 0.68rem;
        color: var(--ink-muted);
        font-weight: 600;
        margin-top: 2px;
        line-height: 1.2;
    }

    .putusan-hint {
        padding: 9px 12px;
        border-radius: 10px;
        font-size: 0.76rem;
        font-weight: 600;
        border: 1.5px solid;
        margin-bottom: 12px;
        line-height: 1.4;
    }
    .putusan-hint-setuju { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
    .putusan-hint-perbaikan { background: #fffbeb; border-color: #fde68a; color: #92400e; }
</style>
@endpush

@section('content')
    <!-- Masthead Info Bar Berkas -->
    <div class="editorial-box" style="margin-bottom: 26px;">
        <div style="padding: 18px 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
            <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                <a href="{{ route('dinsos.pengajuan.index') }}" class="btn-editorial btn-editorial-default btn-editorial-sm">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
                    <span>Meja Berkas</span>
                </a>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="font-family: var(--font-mono); font-size: 0.72rem; color: var(--ink-muted); text-transform: uppercase; font-weight: 800;">STATUS BERKAS:</span>
                    <span class="stamp-badge {{ in_array($pengajuan->status, ['selesai', 'disetujui']) ? 'stamp-badge-green' : ($pengajuan->status === 'ditolak' ? 'stamp-badge-red' : ($pengajuan->status === 'perbaikan_dinsos' ? 'stamp-badge-amber' : 'stamp-badge-navy')) }}" style="font-size: 0.78rem;">
                        {{ $pengajuan->status_label }}
                    </span>
                    @if ($pengajuan->is_urgent)
                        <span class="stamp-badge stamp-badge-red" style="font-size: 0.72rem;">KASUS KEDARURATAN (URGENT)</span>
                    @endif
                </div>
            </div>

            <div>
                @if ($pengajuan->status === 'selesai' && $pengajuan->suratRekomendasi)
                    <a href="{{ route('dinsos.rekomendasi.preview', $pengajuan->suratRekomendasi->id) }}" target="_blank" class="btn-editorial btn-editorial-success">
                        <span>Lihat Surat Rekomendasi Terbit &rarr;</span>
                    </a>
                @elseif ($pengajuan->status === 'disetujui')
                    <a href="{{ route('dinsos.rekomendasi.create', $pengajuan->id) }}" class="btn-editorial btn-editorial-primary">
                        <span>Lengkapi Nomor Surat Rekomendasi &rarr;</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- ── 2 Kolom Editorial ── -->
    <div class="editorial-split-view">
        <!-- ── KOLOM KIRI: Berkas Dokumen Terlampir (Tab Pemohon & Tab Desa) ── -->
        <div class="editorial-box">
            <div class="editorial-box-header" style="border-top-color: var(--dinsos-blue);">
                <div class="editorial-box-title">
                    <span>BERKAS DOKUMEN BUKTI & LEGALITAS</span>
                </div>
            </div>

            <!-- Tab Switcher -->
            <div class="doc-tabs-nav">
                <button type="button" class="doc-tab-btn active" id="tabBtnPemohon" onclick="switchDocTab('pemohon')">
                    Tab 1: Berkas Warga Pemohon ({{ $pengajuan->dokumenPengajuans->count() }})
                </button>
                <button type="button" class="doc-tab-btn" id="tabBtnDesa" onclick="switchDocTab('desa')">
                    Tab 2: Legalitas Desa (3 Surat Kuwu)
                </button>
            </div>

            <!-- TAB 1: Berkas Pemohon -->
            <div id="tabContentPemohon">
                @forelse ($pengajuan->dokumenPengajuans as $doc)
                    <div class="doc-item-row">
                        <div>
                            <div class="doc-audit-title">{{ $doc->nama_jenis }}</div>
                            <div class="doc-audit-sub">
                                {{ $doc->nama_file_asli }} &bull; {{ number_format($doc->ukuran_file / 1024, 1) }} KB
                            </div>
                            @if ($doc->catatan_dokumen)
                                <div style="font-size: 0.74rem; color: #b91c1c; margin-top: 3px; font-weight: 700;">
                                    Catatan Puskesos: {{ $doc->catatan_dokumen }}
                                </div>
                            @endif
                        </div>
                        <div>
                            <button type="button" 
                                    onclick="previewDokumen('{{ route('masyarakat.dokumen.show', $doc->id) }}', '{{ addslashes($doc->nama_jenis) }}', '{{ addslashes($doc->nama_file_asli) }}', '{{ strtolower(pathinfo($doc->nama_file_asli, PATHINFO_EXTENSION)) }}')" 
                                    class="btn-editorial btn-editorial-default btn-editorial-sm">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                <span>Lihat Dokumen</span>
                            </button>
                        </div>
                    </div>
                @empty
                    <div style="padding: 36px; text-align: center; color: var(--ink-muted); font-size: 0.88rem;">
                        Tidak ada dokumen pemohon yang terlampir.
                    </div>
                @endforelse
            </div>

            <!-- TAB 2: Berkas Legalitas Desa (3 Dokumen Resmi) -->
            <div id="tabContentDesa" style="display: none;">
                @php
                    $list3Surat = [
                        'surat_permohonan' => '1. Surat Permohonan Kuwu/Lurah ke Kepala Dinas Sosial',
                        'sktm'             => '2. Surat Keterangan Tidak Mampu (SKTM) Desa',
                        'sptjm'            => '3. Surat Pernyataan Tanggung Jawab Mutlak (SPTJM) Kuwu/Lurah',
                    ];
                @endphp

                @foreach ($list3Surat as $k => $labelSurat)
                    @php $sDesa = $suratDesa->get($k); @endphp
                    <div class="doc-item-row">
                        <div>
                            <div class="doc-audit-title">{{ $labelSurat }}</div>
                            <div class="doc-audit-sub">
                                @if ($sDesa)
                                    Nomor: <strong style="color: var(--ink-black);">{{ $sDesa->nomor_surat }}</strong> &bull; Tgl: {{ $sDesa->tanggal_surat?->format('d/m/Y') ?? '-' }}
                                @else
                                    <span style="color: var(--dinsos-rose);">Belum ada register surat desa</span>
                                @endif
                            </div>
                        </div>
                        <div>
                            @if ($sDesa)
                                <a href="{{ route('puskesos.surat.preview', ['id' => $pengajuan->id, 'jenis' => $k]) }}" target="_blank" class="btn-editorial btn-editorial-default btn-editorial-sm">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                                    <span>Lihat Lembaran</span>
                                </a>
                            @else
                                <span class="stamp-badge stamp-badge-amber">Tertunda</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- ── KOLOM KANAN: Lembar Telaah Yuridis & Sidang Putusan ── -->
        <div>
            <!-- Audit Silang Identitas -->
            <div class="editorial-box">
                <div class="editorial-box-header" style="border-top-color: var(--dinsos-blue);">
                    <div class="editorial-box-title">
                        <span>AUDIT SILANG IDENTITAS & STATUS DTSEN</span>
                    </div>
                </div>

                <div class="editorial-box-body">
                    <table class="cross-audit-table">
                        <tr>
                            <th>Nama Pasien</th>
                            <td style="color: var(--ink-black); font-size: 0.94rem;">{{ $pengajuan->dataPasien->nama_pasien ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>NIK Pasien</th>
                            <td style="font-family: var(--font-mono);">{{ $pengajuan->dataPasien->nik_pasien ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tempat / Tgl Lahir</th>
                            <td>{{ $pengajuan->dataPasien->tempat_lahir ?? '-' }}, {{ $pengajuan->dataPasien->tanggal_lahir?->translatedFormat('d F Y') ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Domisili / Desa</th>
                            <td>Desa {{ $pengajuan->desaKelurahan->nama_desa ?? '-' }}, Kec. {{ $pengajuan->desaKelurahan->kecamatan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Pejabat Kuwu</th>
                            <td>{{ $pengajuan->desaKelurahan->nama_kuwu_lurah ?? '-' }} ({{ $pengajuan->desaKelurahan->jabatan_pejabat ?? 'Kuwu' }})</td>
                        </tr>
                        <tr>
                            <th>Rumah Sakit</th>
                            <td style="color: var(--dinsos-blue);">{{ $pengajuan->dataPasien->nama_rumah_sakit ?? '-' }} (Tgl: {{ $pengajuan->dataPasien->tanggal_rawat_inap?->format('d/m/Y') ?? '-' }})</td>
                        </tr>
                        <tr>
                            <th>Status DTSEN</th>
                            <td style="color: var(--ink-black); font-weight: 800;">{{ $pengajuan->infoSosial?->desil_label ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Keterangan Ekonomi</th>
                            <td style="font-weight: 500; font-size: 0.8rem; line-height: 1.5;">{{ $pengajuan->infoSosial?->keterangan_ekonomi ?: 'Tidak ada catatan tambahan.' }}</td>
                        </tr>
                    </table>

                    @if ($pengajuan->catatan_desa)
                        <div style="padding: 12px 16px; background: rgba(239, 246, 255, 0.85); border: 2px solid var(--border-neo); border-radius: 10px; font-size: 0.8rem; margin-top: 10px; line-height: 1.5; box-shadow: 2px 2px 0 var(--border-neo);">
                            <strong style="color: var(--dinsos-blue); font-weight: 800;">Catatan dari Puskesos Desa:</strong><br>
                            <span style="color: var(--ink-charcoal); font-weight: 600;">{{ $pengajuan->catatan_desa }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Panel Keputusan Sidang Verifikasi (Ringkas & Efisien) -->
            <div class="editorial-box">
                <div class="editorial-box-header" style="border-top-color: var(--dinsos-emerald);">
                    <div class="editorial-box-title">
                        <span>PUTUSAN SIDANG VERIFIKASI KABUPATEN</span>
                    </div>
                </div>

                <div class="editorial-box-body">
                    <form method="POST" action="{{ route('dinsos.pengajuan.putusan', $pengajuan->id) }}">
                        @csrf

                        <!-- 3 Pilihan Putusan dalam Grid Kompak -->
                        <div class="putusan-grid">
                            <!-- Pilihan 1: Setuju -->
                            <label class="putusan-card putusan-card-setuju">
                                <input type="radio" name="putusan" value="setuju" checked onclick="togglePutusanForm('setuju')">
                                <div class="putusan-card-inner">
                                    <div class="putusan-icon">✓</div>
                                    <div class="putusan-title">SETUJUI</div>
                                    <div class="putusan-sub">Terbitkan Surat Rekomendasi</div>
                                </div>
                            </label>

                            <!-- Pilihan 2: Kembalikan -->
                            <label class="putusan-card putusan-card-perbaikan">
                                <input type="radio" name="putusan" value="perbaikan" onclick="togglePutusanForm('perbaikan')">
                                <div class="putusan-card-inner">
                                    <div class="putusan-icon">↺</div>
                                    <div class="putusan-title">KEMBALIKAN</div>
                                    <div class="putusan-sub">Minta Perbaikan ke Desa</div>
                                </div>
                            </label>

                            <!-- Pilihan 3: Tolak -->
                            <label class="putusan-card putusan-card-tolak">
                                <input type="radio" name="putusan" value="tolak" onclick="togglePutusanForm('tolak')">
                                <div class="putusan-card-inner">
                                    <div class="putusan-icon">✕</div>
                                    <div class="putusan-title">TOLAK</div>
                                    <div class="putusan-sub">Tidak Memenuhi Syarat</div>
                                </div>
                            </label>
                        </div>

                        <!-- Keterangan Dinamis Singkat Sesuai Pilihan -->
                        <div id="msgSetuju" class="putusan-hint putusan-hint-setuju">
                            <strong>Status:</strong> Syarat administratif terpenuhi dan kelayakan jaminan dinyatakan sah. Lanjut ke proses penomoran surat rekomendasi.
                        </div>

                        <div id="msgPerbaikan" class="putusan-hint putusan-hint-perbaikan" style="display: none;">
                            <strong>Status:</strong> Berkas akan dikembalikan ke Puskesos Desa untuk klarifikasi atau perbaikan dokumen yang kurang.
                        </div>

                        <!-- Form Input Alasan Penolakan (Kondisional) -->
                        <div id="fieldAlasanPenolakan" style="display: none; margin-bottom: 12px; padding: 12px; background: rgba(254, 226, 226, 0.7); border: 2px solid var(--border-neo); border-radius: 10px; box-shadow: 2px 2px 0 var(--border-neo);">
                            <label style="font-family: var(--font-mono); font-size: 0.72rem; font-weight: 800; color: #991b1b; text-transform: uppercase; display: block; margin-bottom: 4px;">
                                Dasar Hukum & Alasan Penolakan: <span style="color: #dc2626;">*</span>
                            </label>
                            <textarea name="alasan_penolakan" rows="2" class="editorial-textarea" placeholder="Contoh: Pasien terbukti memiliki kepesertaan aktif BPJS Kesehatan PPU Mandiri..."></textarea>
                        </div>

                        <!-- Catatan Verifikator Dinsos -->
                        <div style="margin-top: 10px;">
                            <label style="font-family: var(--font-mono); font-size: 0.72rem; font-weight: 800; color: var(--ink-muted); text-transform: uppercase; display: block; margin-bottom: 4px;">
                                Catatan Telaah Verifikator Linjamsos (Opsional):
                            </label>
                            <textarea name="catatan_dinsos" rows="2" class="editorial-textarea" placeholder="Catatan resmi dinas...">{{ $pengajuan->catatan_dinsos }}</textarea>
                        </div>

                        <div style="margin-top: 14px;">
                            <button type="submit" class="btn-editorial btn-editorial-primary" style="width: 100%; padding: 11px; font-size: 0.88rem; justify-content: center;">
                                <span>Tetapkan Putusan Sidang Verifikasi &rarr;</span>
                            </button>
                        </div>
                    </form>
                </div>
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
                    <a id="docModalExternalBtn" href="#" target="_blank" class="btn-editorial btn-editorial-default btn-editorial-sm" title="Buka di tab terpisah">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                        <span>Tab Baru</span>
                    </a>
                    <button type="button" onclick="closeDocPreview()" class="btn-editorial btn-editorial-danger btn-editorial-sm" style="padding: 6px 12px; font-weight: 800;">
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
                <button type="button" onclick="closeDocPreview()" class="btn-editorial btn-editorial-default btn-editorial-sm">
                    <span>Tutup Pratinjau</span>
                </button>
            </div>
        </div>
    </div>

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

        function switchDocTab(tabName) {
            const tabPemohon = document.getElementById('tabContentPemohon');
            const tabDesa = document.getElementById('tabContentDesa');
            const btnPemohon = document.getElementById('tabBtnPemohon');
            const btnDesa = document.getElementById('tabBtnDesa');

            if (tabName === 'pemohon') {
                tabPemohon.style.display = 'block';
                tabDesa.style.display = 'none';
                btnPemohon.classList.add('active');
                btnDesa.classList.remove('active');
            } else {
                tabPemohon.style.display = 'none';
                tabDesa.style.display = 'block';
                btnPemohon.classList.remove('active');
                btnDesa.classList.add('active');
            }
        }

        function togglePutusanForm(putusanValue) {
            const fieldTolak = document.getElementById('fieldAlasanPenolakan');
            const msgSetuju = document.getElementById('msgSetuju');
            const msgPerbaikan = document.getElementById('msgPerbaikan');

            if (msgSetuju) msgSetuju.style.display = (putusanValue === 'setuju') ? 'block' : 'none';
            if (msgPerbaikan) msgPerbaikan.style.display = (putusanValue === 'perbaikan') ? 'block' : 'none';
            if (fieldTolak) fieldTolak.style.display = (putusanValue === 'tolak') ? 'block' : 'none';
        }
    </script>
@endsection
