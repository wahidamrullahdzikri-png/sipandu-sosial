@extends('layouts.dinsos')

@section('title', 'Pemeriksaan Berkas Masuk — Linjamsos')
@section('page-title', 'Meja Pemeriksaan Berkas Masuk')
@section('page-subtitle', 'Arsip & Warta Pengajuan JAMKESDA Seluruh Wilayah Kabupaten Cirebon')

@section('content')
    <!-- ── Filter Berita & Arsip Broadsheet ── -->
    <div class="editorial-box" style="margin-bottom: 24px;">
        <div class="editorial-box-header">
            <div class="editorial-box-title" style="font-size: 0.95rem;">
                <span>§ FILTER PENELUSURAN ARSIP BERKAS KABUPATEN</span>
            </div>
            <div>
                <span style="font-family: var(--font-mono); font-size: 0.72rem; color: var(--ink-muted);">TOTAL: {{ $pengajuans->total() }} BERKAS</span>
            </div>
        </div>

        <div class="editorial-box-body" style="background: var(--paper-subtle);">
            <form method="GET" action="{{ route('dinsos.pengajuan.index') }}">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 14px;">
                    <!-- Kata Kunci -->
                    <div>
                        <label style="font-family: var(--font-mono); font-size: 0.7rem; font-weight: 700; color: var(--ink-muted); text-transform: uppercase; display: block; margin-bottom: 4px;">
                            Kata Kunci Pencarian:
                        </label>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="No. Reg / NIK / Nama Pasien..." class="editorial-input">
                    </div>

                    <!-- Kecamatan -->
                    <div>
                        <label style="font-family: var(--font-mono); font-size: 0.7rem; font-weight: 700; color: var(--ink-muted); text-transform: uppercase; display: block; margin-bottom: 4px;">
                            Kecamatan:
                        </label>
                        <select name="kecamatan" class="editorial-select" onchange="this.form.submit()">
                            <option value="">-- Seluruh Kecamatan (40) --</option>
                            @foreach ($daftarKecamatan as $kec)
                                <option value="{{ $kec }}" {{ request('kecamatan') === $kec ? 'selected' : '' }}>{{ $kec }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Rumah Sakit -->
                    <div>
                        <label style="font-family: var(--font-mono); font-size: 0.7rem; font-weight: 700; color: var(--ink-muted); text-transform: uppercase; display: block; margin-bottom: 4px;">
                            Rumah Sakit Rujukan:
                        </label>
                        <select name="rumah_sakit" class="editorial-select" onchange="this.form.submit()">
                            <option value="">-- Seluruh Rumah Sakit --</option>
                            <option value="Gunung Jati" {{ request('rumah_sakit') === 'Gunung Jati' ? 'selected' : '' }}>RSUD Gunung Jati</option>
                            <option value="Waled" {{ request('rumah_sakit') === 'Waled' ? 'selected' : '' }}>RSUD Waled</option>
                            <option value="Arjawinangun" {{ request('rumah_sakit') === 'Arjawinangun' ? 'selected' : '' }}>RSUD Arjawinangun</option>
                            <option value="Ciremai" {{ request('rumah_sakit') === 'Ciremai' ? 'selected' : '' }}>RS Ciremai</option>
                            <option value="Mitra Plumbon" {{ request('rumah_sakit') === 'Mitra Plumbon' ? 'selected' : '' }}>RS Mitra Plumbon</option>
                        </select>
                    </div>

                    <!-- Status Desil DTSEN -->
                    <div>
                        <label style="font-family: var(--font-mono); font-size: 0.7rem; font-weight: 700; color: var(--ink-muted); text-transform: uppercase; display: block; margin-bottom: 4px;">
                            Kategori DTSEN:
                        </label>
                        <select name="desil" class="editorial-select" onchange="this.form.submit()">
                            <option value="">-- Seluruh Desil --</option>
                            <option value="prioritas_1_5" {{ request('desil') === 'prioritas_1_5' ? 'selected' : '' }}>Desil 1–5 (Prioritas Kemiskinan Ekstrem & Miskin)</option>
                            <option value="desil_6_10" {{ request('desil') === 'desil_6_10' ? 'selected' : '' }}>Desil 6–10 (Kondisi Khusus / Katastropik)</option>
                            <option value="belum_tahu" {{ request('desil') === 'belum_tahu' ? 'selected' : '' }}>Belum Mengetahui Desil</option>
                        </select>
                    </div>

                    <!-- Status Berkas -->
                    <div>
                        <label style="font-family: var(--font-mono); font-size: 0.7rem; font-weight: 700; color: var(--ink-muted); text-transform: uppercase; display: block; margin-bottom: 4px;">
                            Status Verifikasi:
                        </label>
                        <select name="status" class="editorial-select" onchange="this.form.submit()">
                            <option value="semua">-- Semua Status --</option>
                            <option value="menunggu_verifikasi" {{ request('status') === 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi Dinsos</option>
                            <option value="rekomendasi_terbit" {{ request('status') === 'rekomendasi_terbit' ? 'selected' : '' }}>Rekomendasi Terbit / Selesai</option>
                            <option value="perbaikan_dinsos" {{ request('status') === 'perbaikan_dinsos' ? 'selected' : '' }}>Perbaikan Desa</option>
                            <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; padding-top: 10px; border-top: 1px solid var(--paper-rule);">
                    <div>
                        <label style="display: inline-flex; align-items: center; gap: 6px; font-family: var(--font-mono); font-size: 0.76rem; font-weight: 700; color: var(--masthead-red); cursor: pointer;">
                            <input type="checkbox" name="urgent_only" value="1" {{ request('urgent_only') ? 'checked' : '' }} onchange="this.form.submit()">
                            <span>● HANYA KASUS KEDARURATAN (URGENT ONLY)</span>
                        </label>
                    </div>

                    <div style="display: flex; gap: 10px;">
                        @if (request()->hasAny(['q', 'kecamatan', 'rumah_sakit', 'desil', 'status', 'urgent_only']))
                            <a href="{{ route('dinsos.pengajuan.index') }}" class="btn-editorial btn-editorial-default btn-editorial-sm">
                                <span>Reset Filter</span>
                            </a>
                        @endif
                        <button type="submit" class="btn-editorial btn-editorial-primary btn-editorial-sm">
                            <span>Terapkan Saringan</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- ── Tabel Broadsheet Berkas Masuk ── -->
    <div class="editorial-box">
        <div class="editorial-box-header">
            <div class="editorial-box-title">
                <span>§ WARTA DAFTAR PERMOHONAN KABUPATEN</span>
            </div>
            <div>
                <a href="{{ route('dinsos.laporan.export-csv', request()->only(['q', 'kecamatan', 'desa_id', 'rumah_sakit', 'desil', 'status', 'urgent_only', 'tanggal_mulai', 'tanggal_akhir'])) }}" class="btn-editorial btn-editorial-default btn-editorial-sm">
                    <span>Ekspor CSV Data</span>
                </a>
            </div>
        </div>

        <div class="editorial-box-body" style="padding: 0;">
            @if ($pengajuans->isEmpty())
                <div style="text-align: center; padding: 48px 20px; font-family: var(--font-serif); font-size: 1.1rem; color: var(--ink-muted);">
                    — Tidak ditemukan dokumen permohonan yang sesuai dengan filter pencarian —
                </div>
            @else
                <div style="overflow-x: auto;">
                    <table class="table-editorial">
                        <thead>
                            <tr>
                                <th>№ Register & Tgl</th>
                                <th>Identitas Pasien & NIK</th>
                                <th>Wilayah Asal Desa / Kec</th>
                                <th>Faskes & Rawat Inap</th>
                                <th>Desil DTSEN</th>
                                <th>Status Berkas</th>
                                <th style="text-align: right;">Aksi Redaksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengajuans as $p)
                                <tr>
                                    <td>
                                        <a href="{{ route('dinsos.pengajuan.show', $p->id) }}" class="reg-stamp">
                                            {{ $p->nomor_pengajuan }}
                                        </a>
                                        @if ($p->is_urgent)
                                            <span class="urgent-flag-stamp">URGENT</span>
                                        @endif
                                        <div style="font-family: var(--font-mono); font-size: 0.7rem; color: var(--ink-muted); margin-top: 2px;">
                                            {{ $p->created_at->format('d/m/Y H:i') }}
                                        </div>
                                    </td>

                                    <td>
                                        <strong style="color: var(--ink-black); font-size: 0.9rem; display: block;">
                                            {{ $p->dataPasien->nama_pasien ?? 'Pasien' }}
                                        </strong>
                                        <span style="font-family: var(--font-mono); font-size: 0.72rem; color: var(--ink-muted);">
                                            NIK: {{ $p->dataPasien->nik_pasien ?? '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        <strong style="font-size: 0.85rem; color: var(--ink-charcoal);">
                                            Desa {{ $p->desaKelurahan->nama_desa ?? '-' }}
                                        </strong>
                                        <div style="font-size: 0.74rem; color: var(--ink-light);">
                                            Kec. {{ $p->desaKelurahan->kecamatan ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <span style="font-weight: 600; color: var(--ink-charcoal);">
                                            {{ $p->dataPasien->nama_rumah_sakit ?? '-' }}
                                        </span>
                                        <div style="font-size: 0.72rem; color: var(--ink-light);">
                                            Rawat: {{ $p->dataPasien->tanggal_rawat_inap?->format('d/m/Y') ?? '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <span class="stamp-badge stamp-badge-mono" style="font-size: 0.7rem;">
                                            {{ $p->infoSosial?->desil_label ?? '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="stamp-badge {{ in_array($p->status, ['selesai', 'disetujui']) ? 'stamp-badge-green' : ($p->status === 'ditolak' ? 'stamp-badge-red' : ($p->status === 'perbaikan_dinsos' ? 'stamp-badge-amber' : 'stamp-badge-navy')) }}">
                                            {{ $p->status_label }}
                                        </span>
                                    </td>

                                    <td style="text-align: right; white-space: nowrap;">
                                        <a href="{{ route('dinsos.pengajuan.show', $p->id) }}" class="btn-editorial btn-editorial-primary btn-editorial-sm">
                                            <span>Buka Telaah</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="padding: 18px;">
                    {{ $pengajuans->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

