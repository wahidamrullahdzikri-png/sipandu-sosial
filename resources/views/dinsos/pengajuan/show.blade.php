@extends('layouts.dinsos')

@section('title', 'Telaah Yuridis Berkas № ' . $pengajuan->nomor_pengajuan)
@section('page-title', 'Lembar Telaah Yuridis & Dokumen')
@section('page-subtitle', 'Pemeriksaan Berkas Tingkat Kabupaten — № Reg: ' . $pengajuan->nomor_pengajuan)

@push('styles')
<style>
    .editorial-split-view {
        display: grid;
        grid-template-columns: 1.25fr 1fr;
        gap: 26px;
        align-items: start;
    }

    @media (max-width: 1024px) {
        .editorial-split-view {
            grid-template-columns: 1fr;
        }
    }

    /* Tab switcher berkas */
    .doc-tabs-nav {
        display: flex;
        border-bottom: 2px solid var(--paper-border);
        background: var(--paper-subtle);
    }

    .doc-tab-btn {
        padding: 10px 18px;
        font-family: var(--font-mono);
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        background: transparent;
        border: none;
        border-right: 1px solid var(--paper-rule);
        cursor: pointer;
        color: var(--ink-muted);
        transition: all 0.15s ease;
    }

    .doc-tab-btn.active {
        background: var(--paper-surface);
        color: var(--ink-black);
        border-bottom: 2px solid var(--masthead-red);
        margin-bottom: -2px;
    }

    .doc-item-row {
        padding: 12px 16px;
        border-bottom: 1px solid var(--paper-rule);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #ffffff;
    }

    .doc-item-row:hover {
        background: var(--paper-subtle);
    }

    .doc-audit-title {
        font-family: var(--font-serif);
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--ink-black);
    }

    .doc-audit-sub {
        font-size: 0.72rem;
        color: var(--ink-muted);
        font-family: var(--font-mono);
    }

    /* Audit Silang Data List */
    .cross-audit-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.82rem;
        margin-bottom: 16px;
    }

    .cross-audit-table th {
        width: 38%;
        padding: 6px 10px;
        background: var(--paper-subtle);
        border: 1px solid var(--paper-rule);
        color: var(--ink-muted);
        font-family: var(--font-mono);
        font-size: 0.7rem;
        text-transform: uppercase;
        text-align: left;
    }

    .cross-audit-table td {
        padding: 6px 10px;
        border: 1px solid var(--paper-rule);
        color: var(--ink-black);
        font-weight: 600;
        background: #ffffff;
    }

    /* Sidang Option Cards */
    .decision-radio-box {
        border: 1.5px solid var(--paper-border);
        padding: 14px;
        margin-bottom: 12px;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .decision-radio-box:hover {
        background: var(--paper-subtle);
    }

    .decision-radio-header {
        display: flex;
        align-items: center;
        gap: 8px;
        font-family: var(--font-serif);
        font-size: 1rem;
        font-weight: 700;
        color: var(--ink-black);
    }
</style>
@endpush

@section('content')
    <!-- Masthead Info Bar Berkas -->
    <div class="editorial-box" style="margin-bottom: 22px;">
        <div style="padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; background: var(--paper-surface);">
            <div style="display: flex; align-items: center; gap: 14px;">
                <a href="{{ route('dinsos.pengajuan.index') }}" class="btn-editorial btn-editorial-default btn-editorial-sm">
                    <span>&larr; Meja Berkas</span>
                </a>
                <div>
                    <span style="font-family: var(--font-mono); font-size: 0.72rem; color: var(--ink-muted); text-transform: uppercase;">STATUS BERKAS:</span>
                    <span class="stamp-badge {{ in_array($pengajuan->status, ['selesai', 'disetujui']) ? 'stamp-badge-green' : ($pengajuan->status === 'ditolak' ? 'stamp-badge-red' : ($pengajuan->status === 'perbaikan_dinsos' ? 'stamp-badge-amber' : 'stamp-badge-navy')) }}" style="margin-left: 6px;">
                        {{ $pengajuan->status_label }}
                    </span>
                    @if ($pengajuan->is_urgent)
                        <span class="urgent-flag-stamp" style="font-size: 0.72rem;">KASUS KEDARURATAN (URGENT)</span>
                    @endif
                </div>
            </div>

            <div>
                @if ($pengajuan->status === 'selesai' && $pengajuan->suratRekomendasi)
                    <a href="{{ route('dinsos.rekomendasi.preview', $pengajuan->suratRekomendasi->id) }}" target="_blank" class="btn-editorial btn-editorial-primary">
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
            <div class="editorial-box-header">
                <div class="editorial-box-title">
                    <span>§ BERKAS DOKUMEN BUKTI & LEGALITAS</span>
                </div>
            </div>

            <!-- Tab Switcher -->
            <div class="doc-tabs-nav">
                <button type="button" class="doc-tab-btn active" id="tabBtnPemohon" onclick="switchDocTab('pemohon')">
                    Tab 1: Berkas Warga Pemohon ({{ $pengajuan->dokumenPengajuans->count() }})
                </button>
                <button type="button" class="doc-tab-btn" id="tabBtnDesa" onclick="switchDocTab('desa')">
                    Tab 2: Berkas Legalitas Desa ({{ $pengajuan->suratAdministrasis->count() }})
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
                                <div style="font-size: 0.72rem; color: var(--masthead-red); margin-top: 2px;">
                                    Catatan Puskesos: {{ $doc->catatan_dokumen }}
                                </div>
                            @endif
                        </div>
                        <div>
                            <a href="{{ route('masyarakat.dokumen.show', $doc->id) }}" target="_blank" class="btn-editorial btn-editorial-default btn-editorial-sm">
                                <span>Buka Lampiran</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div style="padding: 30px; text-align: center; color: var(--ink-muted); font-size: 0.85rem;">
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
                                    Nomor: <strong>{{ $sDesa->nomor_surat }}</strong> &bull; Tgl: {{ $sDesa->tanggal_surat?->format('d/m/Y') ?? '-' }}
                                @else
                                    <span style="color: var(--masthead-red);">Belum ada register surat desa</span>
                                @endif
                            </div>
                        </div>
                        <div>
                            @if ($sDesa)
                                <a href="{{ route('dinsos.surat-desa.preview', ['id' => $pengajuan->id, 'jenis' => $k]) }}" target="_blank" class="btn-editorial btn-editorial-default btn-editorial-sm">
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
                <div class="editorial-box-header">
                    <div class="editorial-box-title">
                        <span>§ AUDIT SILANG IDENTITAS & STATUS DTSEN</span>
                    </div>
                </div>

                <div class="editorial-box-body">
                    <table class="cross-audit-table">
                        <tr>
                            <th>Nama Pasien</th>
                            <td>{{ $pengajuan->dataPasien->nama_pasien ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>NIK Pasien</th>
                            <td>{{ $pengajuan->dataPasien->nik_pasien ?? '-' }}</td>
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
                            <td>{{ $pengajuan->dataPasien->nama_rumah_sakit ?? '-' }} (Tgl Rawat: {{ $pengajuan->dataPasien->tanggal_rawat_inap?->format('d/m/Y') ?? '-' }})</td>
                        </tr>
                        <tr>
                            <th>Status DTSEN</th>
                            <td style="color: var(--editorial-navy); font-weight: 700;">{{ $pengajuan->infoSosial?->desil_label ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Keterangan Ekonomi</th>
                            <td style="font-weight: normal; font-size: 0.78rem;">{{ $pengajuan->infoSosial?->keterangan_ekonomi ?: 'Tidak ada catatan tambahan.' }}</td>
                        </tr>
                    </table>

                    @if ($pengajuan->catatan_desa)
                        <div style="padding: 10px 12px; background: var(--editorial-navy-subtle); border-left: 3px solid var(--editorial-navy); font-size: 0.76rem; margin-top: 10px;">
                            <strong>Catatan dari Puskesos Desa:</strong><br>
                            {{ $pengajuan->catatan_desa }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Panel Keputusan Sidang Verifikasi -->
            <div class="editorial-box">
                <div class="editorial-box-header" style="background: var(--ink-black); color: #ffffff;">
                    <div class="editorial-box-title" style="color: #ffffff;">
                        <span>¶ SIDANG PUTUSAN VERIFIKASI KABUPATEN</span>
                    </div>
                </div>

                <div class="editorial-box-body">
                    @if ($pengajuan->status === 'selesai')
                        <div style="padding: 16px; background: var(--stamp-green-subtle); border: 1.5px solid var(--stamp-green); color: var(--stamp-green);">
                            <div style="font-family: var(--font-serif); font-size: 1.05rem; font-weight: 700; margin-bottom: 6px;">
                                Keputusan Final Telah Ditetapkan
                            </div>
                            <p style="font-size: 0.82rem; line-height: 1.5; margin-bottom: 10px;">
                                Pengajuan ini sudah berstatus <strong>Selesai (Rekomendasi Terbit)</strong> sehingga formulir sidang putusan dikunci dan tidak dapat diproses ulang.
                            </p>
                            @if ($pengajuan->suratRekomendasi)
                                <div style="font-family: var(--font-mono); font-size: 0.76rem; margin-bottom: 4px;">
                                    No. Rekomendasi: <strong>{{ $pengajuan->suratRekomendasi->nomor_surat }}</strong>
                                </div>
                            @endif
                            @if ($pengajuan->tanggal_selesai)
                                <div style="font-family: var(--font-mono); font-size: 0.76rem; margin-bottom: 10px;">
                                    Tanggal Selesai: <strong>{{ $pengajuan->tanggal_selesai->translatedFormat('d F Y H:i') }}</strong>
                                </div>
                            @endif
                            @if ($pengajuan->catatan_dinsos)
                                <div style="font-size: 0.78rem; padding: 8px 10px; background: #ffffff; border-left: 3px solid var(--stamp-green); color: var(--ink-black); margin-bottom: 12px;">
                                    <strong>Catatan Akhir Dinsos:</strong> {{ $pengajuan->catatan_dinsos }}
                                </div>
                            @endif
                            @if ($pengajuan->suratRekomendasi)
                                <a href="{{ route('dinsos.rekomendasi.preview', $pengajuan->suratRekomendasi->id) }}" target="_blank" class="btn-editorial btn-editorial-primary btn-editorial-sm">
                                    <span>Lihat Surat Rekomendasi Terbit &rarr;</span>
                                </a>
                            @endif
                        </div>
                    @else
                        @php
                            $selectedPutusan = old('putusan', 'setuju');
                        @endphp
                        <form method="POST" action="{{ route('dinsos.pengajuan.putusan', $pengajuan->id) }}">
                            @csrf

                            @error('putusan')
                                <div style="margin-bottom: 12px; padding: 8px 10px; background: var(--masthead-red-subtle); border-left: 3px solid var(--masthead-red); color: var(--masthead-red); font-size: 0.78rem; font-weight: 700;">
                                    {{ $message }}
                                </div>
                            @enderror

                            <!-- Pilihan 1: Terbitkan Rekomendasi -->
                            <label class="decision-radio-box" style="display: block; border-left: 4px solid var(--stamp-green);">
                                <div class="decision-radio-header">
                                    <input type="radio" name="putusan" value="setuju" {{ $selectedPutusan === 'setuju' ? 'checked' : '' }} onclick="togglePutusanForm('setuju')">
                                    <span style="color: var(--stamp-green);">PILIHAN 1: SETUJUI & TERBITKAN REKOMENDASI</span>
                                </div>
                                <div style="font-size: 0.76rem; color: var(--ink-muted); margin-left: 24px; margin-top: 2px;">
                                    Syarat administratif terpenuhi dan kelaikan jaminan dinyatakan sah. Lanjut ke proses penomoran surat resmi.
                                </div>
                            </label>

                            <!-- Pilihan 2: Kembalikan ke Desa -->
                            <label class="decision-radio-box" style="display: block; border-left: 4px solid var(--stamp-amber);">
                                <div class="decision-radio-header">
                                    <input type="radio" name="putusan" value="perbaikan" {{ $selectedPutusan === 'perbaikan' ? 'checked' : '' }} onclick="togglePutusanForm('perbaikan')">
                                    <span style="color: var(--stamp-amber);">PILIHAN 2: KEMBALIKAN KE DESA (PERBAIKAN)</span>
                                </div>
                                <div style="font-size: 0.76rem; color: var(--ink-muted); margin-left: 24px; margin-top: 2px;">
                                    Ditemukan ketidaksesuaian berkas/surat desa yang membutuhkan klarifikasi atau perbaikan oleh pihak Puskesos.
                                </div>
                            </label>

                            <!-- Pilihan 3: Tolak Permohonan -->
                            <label class="decision-radio-box" style="display: block; border-left: 4px solid var(--masthead-red);">
                                <div class="decision-radio-header">
                                    <input type="radio" name="putusan" value="tolak" {{ $selectedPutusan === 'tolak' ? 'checked' : '' }} onclick="togglePutusanForm('tolak')">
                                    <span style="color: var(--masthead-red);">PILIHAN 3: TOLAK PERMOHONAN (TIDAK MEMENUHI SYARAT)</span>
                                </div>
                                <div style="font-size: 0.76rem; color: var(--ink-muted); margin-left: 24px; margin-top: 2px;">
                                    Pemohon tergolong mampu, memiliki asuransi aktif, atau tidak memenuhi dasar hukum Perbup JAMKESDA.
                                </div>
                            </label>

                            <!-- Form Input Alasan Penolakan (Kondisional) -->
                            <div id="fieldAlasanPenolakan" style="display: {{ $selectedPutusan === 'tolak' ? 'block' : 'none' }}; margin-top: 14px; padding: 12px; background: var(--masthead-red-subtle); border: 1.5px solid var(--masthead-red);">
                                <label style="font-family: var(--font-mono); font-size: 0.72rem; font-weight: 700; color: var(--masthead-red); text-transform: uppercase; display: block; margin-bottom: 4px;">
                                    Dasar Hukum & Berita Acara Alasan Penolakan: <span style="color: var(--masthead-red);">*</span>
                                </label>
                                <textarea name="alasan_penolakan" rows="2" class="editorial-textarea" placeholder="Contoh: Pasien terbukti memiliki kepesertaan aktif BPJS Kesehatan PPU Mandiri...">{{ old('alasan_penolakan') }}</textarea>
                                @error('alasan_penolakan')
                                    <div style="margin-top: 6px; color: var(--masthead-red); font-size: 0.75rem; font-weight: 700;">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Catatan Verifikator Dinsos -->
                            <div style="margin-top: 14px;">
                                <label style="font-family: var(--font-mono); font-size: 0.72rem; font-weight: 700; color: var(--ink-muted); text-transform: uppercase; display: block; margin-bottom: 4px;">
                                    Catatan Telaah Verifikator Linjamsos:
                                </label>
                                <textarea name="catatan_dinsos" rows="2" class="editorial-textarea" placeholder="Catatan resmi dinas...">{{ old('catatan_dinsos', $pengajuan->catatan_dinsos) }}</textarea>
                            </div>

                            <div style="margin-top: 16px;">
                                <button type="submit" class="btn-editorial btn-editorial-primary" style="width: 100%; padding: 10px;">
                                    <span>Tetapkan Putusan Sidang Verifikasi &rarr;</span>
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Riwayat Perubahan Status (Timeline) -->
            <div class="editorial-box">
                <div class="editorial-box-header">
                    <div class="editorial-box-title">
                        <span>§ RIWAYAT PERUBAHAN STATUS (TIMELINE)</span>
                    </div>
                </div>
                <div class="editorial-box-body">
                    @php
                        $timelineHistories = $pengajuan->statusHistories
                            ->unique('id')
                            ->sortBy([['created_at', 'asc'], ['id', 'asc']]);
                    @endphp
                    @if ($timelineHistories->isEmpty())
                        <div style="font-size: 0.8rem; color: var(--ink-muted);">
                            Belum ada riwayat perubahan status tercatat.
                        </div>
                    @else
                        <div style="display: flex; flex-direction: column; gap: 12px;">
                            @foreach ($timelineHistories as $history)
                                <div style="padding: 10px 12px; border-left: 3px solid var(--editorial-navy); background: var(--paper-subtle);">
                                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap;">
                                        <strong style="font-size: 0.82rem; color: var(--ink-black);">
                                            {{ $history->getStatusLabel($history->status_baru) }}
                                        </strong>
                                        <span style="font-family: var(--font-mono); font-size: 0.68rem; color: var(--ink-muted);">
                                            {{ $history->created_at?->format('d/m/Y H:i') ?? '-' }}
                                        </span>
                                    </div>
                                    @if ($history->catatan)
                                        <div style="font-size: 0.78rem; color: var(--ink-charcoal); margin-top: 4px; line-height: 1.45;">
                                            {{ $history->catatan }}
                                        </div>
                                    @endif
                                    <div style="font-family: var(--font-mono); font-size: 0.68rem; color: var(--editorial-navy); margin-top: 4px;">
                                        Oleh: {{ $history->user->name ?? 'Sistem' }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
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
            if (putusanValue === 'tolak') {
                fieldTolak.style.display = 'block';
            } else {
                fieldTolak.style.display = 'none';
            }
        }
    </script>
@endsection

