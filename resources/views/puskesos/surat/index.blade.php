@extends('layouts.puskesos')

@section('title', 'Penerbitan 3 Surat Administrasi Desa — ' . $pengajuan->nomor_pengajuan)
@section('page-title', 'Penerbitan 3 Dokumen Surat Desa')
@section('page-subtitle', 'Pasien: ' . ($pengajuan->dataPasien->nama_pasien ?? '-') . ' | No. Reg: ' . $pengajuan->nomor_pengajuan)

@push('styles')
<style>
    .surat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 22px;
        margin-bottom: 28px;
    }

    .surat-card {
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.2s ease;
        border-top: 4px solid var(--accent-cyan);
    }

    .surat-badge-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        padding: 3px 10px;
        border-radius: 20px;
    }

    .surat-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
    }

    .surat-title {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--navy-deep);
        line-height: 1.3;
    }

    .surat-desc {
        font-size: 0.78rem;
        color: var(--slate-muted);
        margin-top: 4px;
        line-height: 1.5;
    }

    .form-group-custom {
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid var(--glass-border-subtle);
    }
</style>
@endpush

@section('content')
    <!-- Banner Navigasi Atas -->
    <div class="glass-card" style="padding: 18px 24px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <a href="{{ route('puskesos.pengajuan.show', $pengajuan->id) }}" class="btn-glass btn-glass-secondary btn-glass-sm">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
                <span>Detail Berkas</span>
            </a>
            <div>
                <span style="font-size: 0.75rem; color: var(--slate-muted);">Pemerintah Desa:</span>
                <strong style="color: var(--navy-deep); font-size: 0.88rem;">{{ $desa->nama_desa ?? '-' }}, Kec. {{ $desa->kecamatan ?? '-' }}</strong>
            </div>
        </div>

        <div>
            @if ($semuaSuratLengkap)
                <span class="badge-glass badge-green" style="font-size: 0.85rem; padding: 6px 14px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    <span>3 Surat Desa Siap Diteruskan</span>
                </span>
            @else
                <span class="badge-glass badge-amber" style="font-size: 0.85rem; padding: 6px 14px;">
                    <span>Lengkapi nomor & cetak 3 surat</span>
                </span>
            @endif
        </div>
    </div>

    <!-- ── GRID 3 SURAT RESMI DESA ── -->
    <div class="surat-grid">
        @foreach ($jenisSurats as $jenisKey => $info)
            @php
                $suratAda = $suratList->get($jenisKey);
                $isFinal = $suratAda && $suratAda->status === 'final';
            @endphp

            <div class="glass-card surat-card" style="border-top-color: {{ $isFinal ? 'var(--accent-green)' : 'var(--accent-cyan)' }};">
                <div>
                    <div class="surat-header">
                        <span class="surat-badge-status {{ $isFinal ? 'badge-green' : ($suratAda ? 'badge-amber' : 'badge-slate') }}">
                            {{ $isFinal ? 'Telah Disahkan Kuwu' : ($suratAda ? 'Draf Siap Cetak' : 'Belum Diberi Nomor') }}
                        </span>
                        <span style="font-family: 'Space Mono', monospace; font-size: 0.72rem; color: var(--slate-light);">
                            DOC-0{{ $loop->iteration }}
                        </span>
                    </div>

                    <div class="surat-title">{{ $info['nama'] }}</div>
                    <div class="surat-desc">{{ $info['deskripsi'] }}</div>

                    <!-- Form Set Nomor & Tanggal -->
                    <form method="POST" action="{{ route('puskesos.surat.simpan-nomor', $pengajuan->id) }}" class="form-group-custom">
                        @csrf
                        <input type="hidden" name="jenis_surat" value="{{ $jenisKey }}">

                        <div style="margin-bottom: 10px;">
                            <label style="font-size: 0.75rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 3px;">
                                Nomor Register Agenda Desa:
                            </label>
                            <input type="text" name="nomor_surat" value="{{ $suratAda?->nomor_surat ?? $info['nomor_def'] }}" class="glass-input" style="font-size: 0.8rem; font-family: 'Space Mono', monospace; padding: 6px 10px;" {{ $isTahapSurat ? 'required' : 'disabled' }}>
                        </div>

                        <div style="margin-bottom: 12px;">
                            <label style="font-size: 0.75rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 3px;">
                                Tanggal Surat:
                            </label>
                            <input type="date" name="tanggal_surat" value="{{ $suratAda?->tanggal_surat ? $suratAda->tanggal_surat->format('Y-m-d') : date('Y-m-d') }}" class="glass-input" style="font-size: 0.8rem; padding: 6px 10px;" {{ $isTahapSurat ? 'required' : 'disabled' }}>
                        </div>

                        <div style="display: flex; gap: 8px;">
                            @if ($isTahapSurat)
                            <button type="submit" class="btn-glass btn-glass-secondary btn-glass-sm" style="flex: 1;">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                                <span>Simpan Nomor</span>
                            </button>
                            @endif

                            <a href="{{ route('puskesos.surat.preview', ['id' => $pengajuan->id, 'jenis' => $jenisKey]) }}" target="_blank" class="btn-glass btn-glass-primary btn-glass-sm" style="{{ $isTahapSurat ? '' : 'flex: 1;' }}">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                                <span>Cetak Draft</span>
                            </a>
                        </div>
                    </form>

                    <!-- Form Unggah Scan TTD & Cap Kuwu -->
                    @if ($isTahapSurat)
                    <form method="POST" action="{{ route('puskesos.surat.upload', ['id' => $pengajuan->id, 'jenis' => $jenisKey]) }}" enctype="multipart/form-data" style="margin-top: 14px; padding-top: 10px; border-top: 1px dashed var(--glass-border-subtle);">
                        @csrf
                        <label style="font-size: 0.74rem; font-weight: 700; color: var(--navy-deep); display: block; margin-bottom: 4px;">
                            Unggah Scan Surat Bertanda Tangan & Cap Kuwu:
                        </label>
                        <div style="display: flex; gap: 8px;">
                            <input type="file" name="file_surat" accept="application/pdf,image/*" class="glass-input" style="font-size: 0.74rem; padding: 4px;" required>
                            <button type="submit" class="btn-glass btn-glass-success btn-glass-sm" style="flex-shrink: 0;">
                                <span>Upload</span>
                            </button>
                        </div>
                    </form>
                    @endif

                    @if ($suratAda && $suratAda->path_final)
                        <div style="margin-top: 10px; padding: 8px 10px; background: var(--accent-green-light); border: 1px solid var(--accent-green-border); border-radius: 8px; display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap;">
                            <span style="font-size: 0.72rem; color: var(--accent-green); font-weight: 700;">
                                Scan resmi tersimpan
                            </span>
                            <div style="display: flex; gap: 6px;">
                                <a href="{{ route('puskesos.surat.scan', ['id' => $pengajuan->id, 'jenis' => $jenisKey]) }}" target="_blank" class="btn-glass btn-glass-secondary btn-glass-sm" style="padding: 4px 10px; font-size: 0.72rem;">
                                    Lihat Scan
                                </a>
                                <a href="{{ route('puskesos.surat.download', ['id' => $pengajuan->id, 'jenis' => $jenisKey]) }}" class="btn-glass btn-glass-primary btn-glass-sm" style="padding: 4px 10px; font-size: 0.72rem;">
                                    Unduh
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <!-- ── PANEL AKSI FINAL: TERUSKAN KE DINAS SOSIAL ── -->
    <div class="glass-card" style="padding: 26px; text-align: center; background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(240, 248, 255, 0.9));">
        <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.25rem; font-weight: 700; color: var(--navy-deep);">
            Serahkan Berkas Lengkap ke Dinas Sosial Kabupaten Cirebon
        </h3>
        <p style="font-size: 0.85rem; color: var(--slate-charcoal); max-width: 650px; margin: 8px auto 20px; line-height: 1.6;">
            Setelah ketiga surat desa (Surat Permohonan Kuwu/Lurah, SKTM Desa, dan SPTJM Kuwu/Lurah) selesai diregister dan dicap basah, silakan serahkan berkas ke Bidang Linjamsos Dinas Sosial untuk diterbitkan Surat Rekomendasi Resmi JAMKESDA.
        </p>

        @if ($pengajuan->status === 'diteruskan_ke_dinsos' || in_array($pengajuan->status, ['menunggu_verifikasi_dinsos', 'disetujui', 'selesai']))
            <div style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 24px; background: var(--accent-green-light); border: 1.5px solid var(--accent-green-border); border-radius: 30px; color: var(--accent-green); font-weight: 700; font-size: 0.9rem;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                <span>Berkas Sudah Resmi Diteruskan ke Dinas Sosial</span>
            </div>
        @else
            <form method="POST" action="{{ route('puskesos.pengajuan.teruskan', $pengajuan->id) }}" onsubmit="return confirm('Apakah Anda yakin 3 dokumen desa sudah lengkap dan siap diserahkan ke Dinas Sosial Kabupaten Cirebon?');">
                @csrf
                <button type="submit" class="btn-glass btn-glass-primary" style="padding: 12px 32px; font-size: 0.95rem; font-weight: 700;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="22" y1="2" x2="11" y2="13"></line>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                    </svg>
                    <span>Teruskan Berkas Lengkap ke Dinas Sosial</span>
                </button>
            </form>
        @endif
    </div>
@endsection

