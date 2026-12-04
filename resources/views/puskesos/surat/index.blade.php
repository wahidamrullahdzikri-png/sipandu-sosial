@extends('layouts.puskesos')

@section('title', 'Penerbitan 3 Surat Administrasi Desa — ' . $pengajuan->nomor_pengajuan)
@section('page-title', 'Penerbitan 3 Dokumen Surat Desa')
@section('page-subtitle', 'Pasien: ' . ($pengajuan->dataPasien->nama_pasien ?? '-') . ' | No. Reg: ' . $pengajuan->nomor_pengajuan)

@push('styles')
<style>
    .surat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
        gap: 24px;
        margin-bottom: 30px;
    }

    .surat-card {
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
        border-top: 5px solid #059669;
    }

    .surat-card:hover {
        transform: translate(-2px, -2px);
        box-shadow: 6px 6px 0px #0f172a;
    }

    .surat-badge-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        padding: 4px 12px;
        border-radius: 8px;
        border: 1.5px solid #0f172a;
        box-shadow: 1.5px 1.5px 0 #0f172a;
        letter-spacing: 0.3px;
    }

    .surat-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
    }

    .surat-title {
        font-size: 1.12rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.35;
        letter-spacing: -0.2px;
    }

    .surat-desc {
        font-size: 0.8rem;
        color: #475569;
        margin-top: 6px;
        line-height: 1.5;
    }

    .esign-box {
        background: #f0fdf4;
        border: 1.5px solid #059669;
        border-radius: 10px;
        padding: 10px 14px;
        margin: 16px 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .esign-qr-icon {
        width: 38px;
        height: 38px;
        background: #059669;
        color: #ffffff;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border: 1.5px solid #0f172a;
    }

    .form-group-custom {
        margin-top: 14px;
        padding-top: 14px;
        border-top: 1.5px dashed rgba(15, 23, 42, 0.15);
    }
</style>
@endpush

@section('content')
    <!-- Banner Navigasi Atas -->
    <div class="glass-card" style="padding: 20px 26px; margin-bottom: 26px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 14px;">
            <a href="{{ route('puskesos.pengajuan.show', $pengajuan->id) }}" class="btn-glass btn-glass-secondary btn-glass-sm">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
                <span>Detail Berkas</span>
            </a>
            <div>
                <span style="font-size: 0.76rem; color: #475569; font-weight: 700;">Pemerintah Desa:</span>
                <strong style="color: #0f172a; font-size: 0.92rem; margin-left: 4px;">{{ $desa->nama_desa ?? '-' }}, Kec. {{ $desa->kecamatan ?? '-' }}</strong>
            </div>
        </div>

        <div>
            <span class="badge-glass badge-green" style="font-size: 0.85rem; padding: 6px 16px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                <span>3 Surat Desa Otomatis Sah & TTD Digital</span>
            </span>
        </div>
    </div>

    <!-- ── GRID 3 SURAT RESMI DESA ── -->
    <div class="surat-grid">
        @foreach ($jenisSurats as $jenisKey => $info)
            @php
                $suratAda = $suratList->get($jenisKey);
                $isFinal = true; // Langsung sah dengan TTD Digital Kuwu
            @endphp

            <div class="glass-card surat-card">
                <div>
                    <div class="surat-header">
                        <span class="surat-badge-status badge-green">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            <span>Sah & TTD Digital Kuwu</span>
                        </span>
                        <span style="font-family: 'JetBrains Mono', monospace; font-size: 0.74rem; font-weight: 800; color: #475569; background: #e2e8f0; padding: 2px 8px; border-radius: 6px; border: 1px solid #0f172a;">
                            DOC-0{{ $loop->iteration }}
                        </span>
                    </div>

                    <div class="surat-title">{{ $info['nama'] }}</div>
                    <div class="surat-desc">{{ $info['deskripsi'] }}</div>

                    <!-- Kotak Informasi E-Sign & Barcode Kuwu -->
                    <div class="esign-box">
                        <div class="esign-qr-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-size: 0.72rem; font-weight: 800; color: #047857; text-transform: uppercase;">
                                TTE Kuwu {{ $desa->nama_desa }}
                            </div>
                            <div style="font-size: 0.75rem; color: #1e293b; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ $desa->nama_kuwu_lurah ?? 'Kuwu / Kepala Desa' }}
                            </div>
                            <div style="font-family: 'JetBrains Mono', monospace; font-size: 0.68rem; color: #64748b;">
                                ID: {{ substr($suratAda?->qr_token ?? 'DS-0000', 0, 16) }}
                            </div>
                        </div>
                    </div>

                    <!-- Form Nomor & Tanggal Register Desa -->
                    <form method="POST" action="{{ route('puskesos.surat.simpan-nomor', $pengajuan->id) }}" class="form-group-custom">
                        @csrf
                        <input type="hidden" name="jenis_surat" value="{{ $jenisKey }}">

                        <div style="margin-bottom: 10px;">
                            <label style="font-size: 0.75rem; font-weight: 800; color: #0f172a; display: block; margin-bottom: 4px;">
                                Nomor Register Surat:
                            </label>
                            <input type="text" name="nomor_surat" value="{{ $suratAda?->nomor_surat ?? $info['nomor_def'] }}" class="glass-input" style="font-size: 0.82rem; font-family: 'JetBrains Mono', monospace; padding: 7px 10px;" required>
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="font-size: 0.75rem; font-weight: 800; color: #0f172a; display: block; margin-bottom: 4px;">
                                Tanggal Surat:
                            </label>
                            <input type="date" name="tanggal_surat" value="{{ $suratAda?->tanggal_surat ? $suratAda->tanggal_surat->format('Y-m-d') : date('Y-m-d') }}" class="glass-input" style="font-size: 0.82rem; padding: 7px 10px;" required>
                        </div>

                        <div style="display: flex; gap: 8px; margin-bottom: 10px;">
                            <button type="submit" class="btn-glass btn-glass-secondary btn-glass-sm" style="flex: 1;" title="Simpan perubahan nomor register">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>Perbarui No/Tgl</span>
                            </button>

                            <a href="{{ route('puskesos.surat.preview', ['id' => $pengajuan->id, 'jenis' => $jenisKey, 'edit' => 1]) }}" target="_blank" class="btn-glass btn-glass-warning btn-glass-sm" title="Edit redaksi draft surat jika ada yang perlu disesuaikan">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                                <span>Edit Teks</span>
                            </a>
                        </div>

                        <div>
                            <a href="{{ route('puskesos.surat.preview', ['id' => $pengajuan->id, 'jenis' => $jenisKey]) }}" target="_blank" class="btn-glass btn-glass-primary btn-glass-sm" style="width: 100%; justify-content: center; padding: 9px 14px;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                                <span>Lihat & Cetak Surat Sah (A4)</span>
                            </a>
                        </div>
                    </form>

                    <!-- Lampiran Scan Fisik Tambahan (Opsional) -->
                    <details style="margin-top: 14px; padding-top: 10px; border-top: 1px dashed rgba(15, 23, 42, 0.12); font-size: 0.74rem;">
                        <summary style="cursor: pointer; font-weight: 700; color: #64748b; user-select: none;">
                            + Lampirkan Scan Fisik Tambahan (Opsional)
                        </summary>
                        <form method="POST" action="{{ route('puskesos.surat.upload', ['id' => $pengajuan->id, 'jenis' => $jenisKey]) }}" enctype="multipart/form-data" style="margin-top: 8px;">
                            @csrf
                            <div style="display: flex; gap: 6px;">
                                <input type="file" name="file_surat" accept="application/pdf,image/*" class="glass-input" style="font-size: 0.72rem; padding: 4px;" required>
                                <button type="submit" class="btn-glass btn-glass-secondary btn-glass-sm" style="flex-shrink: 0; padding: 4px 8px;">
                                    <span>Unggah</span>
                                </button>
                            </div>
                            @if ($suratAda && $suratAda->path_final)
                                <div style="font-size: 0.7rem; color: #059669; margin-top: 4px; font-weight: 700;">
                                    &bull; Berkas fisik terlampir
                                </div>
                            @endif
                        </form>
                    </details>
                </div>
            </div>
        @endforeach
    </div>

    <!-- ── PANEL AKSI FINAL: TERUSKAN KE DINAS SOSIAL ── -->
    <div class="glass-card" style="padding: 32px; text-align: center; background: rgba(255, 255, 255, 0.94);">
        <h3 style="font-size: 1.3rem; font-weight: 800; color: #0f172a; letter-spacing: -0.3px;">
            Serahkan Berkas Lengkap ke Dinas Sosial Kabupaten Cirebon
        </h3>
        <p style="font-size: 0.88rem; color: #475569; max-width: 680px; margin: 8px auto 22px; line-height: 1.6; font-weight: 500;">
            Ketiga surat desa (Surat Permohonan Kuwu/Lurah, SKTM Desa, dan SPTJM Kuwu/Lurah) telah disahkan secara digital dengan barcode tanda tangan resmi Kuwu. Silakan teruskan berkas ke Bidang Linjamsos Dinas Sosial untuk penerbitan Rekomendasi JAMKESDA.
        </p>

        @if ($pengajuan->status === 'diteruskan_ke_dinsos' || in_array($pengajuan->status, ['menunggu_verifikasi_dinsos', 'disetujui', 'selesai']))
            <div style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 28px; background: rgba(209, 250, 229, 0.9); border: 2px solid #0f172a; border-radius: 12px; box-shadow: 3px 3px 0px #0f172a; color: #065f46; font-weight: 800; font-size: 0.92rem;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                <span>Berkas Sudah Resmi Diteruskan ke Dinas Sosial</span>
            </div>
        @else
            <form method="POST" action="{{ route('puskesos.pengajuan.teruskan', $pengajuan->id) }}" onsubmit="return confirm('Apakah Anda yakin 3 dokumen desa sudah siap diserahkan ke Dinas Sosial Kabupaten Cirebon?');">
                @csrf
                <button type="submit" class="btn-glass btn-glass-primary" style="padding: 14px 38px; font-size: 0.95rem; font-weight: 800;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <line x1="22" y1="2" x2="11" y2="13"></line>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                    </svg>
                    <span>Teruskan Berkas Lengkap ke Dinas Sosial</span>
                </button>
            </form>
        @endif
    </div>
@endsection
