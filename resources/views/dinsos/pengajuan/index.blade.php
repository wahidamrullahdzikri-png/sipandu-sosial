@extends('layouts.dinsos')

@section('title', 'Pemeriksaan Berkas Masuk — Linjamsos')
@section('page-title', 'Meja Pemeriksaan Berkas Masuk')
@section('page-subtitle', 'Arsip & Verifikasi Pengajuan JAMKESDA Seluruh Wilayah Kabupaten Cirebon')

@section('content')
    <!-- ── Filter Berita & Arsip Broadsheet ── -->
    <div class="editorial-box" style="margin-bottom: 26px;">
        <div class="editorial-box-header" style="border-top-color: var(--dinsos-blue);">
            <div class="editorial-box-title" style="font-size: 1.05rem;">
                <span>FILTER PENELUSURAN ARSIP BERKAS KABUPATEN</span>
            </div>
            <div>
                <span style="font-family: var(--font-mono); font-size: 0.74rem; font-weight: 800; color: #ffffff; background: var(--dinsos-blue); padding: 5px 12px; border-radius: 8px; border: 1.5px solid var(--border-neo); box-shadow: 2px 2px 0 var(--border-neo);">
                    TOTAL: {{ $pengajuans->total() }} BERKAS
                </span>
            </div>
        </div>

        <div class="editorial-box-body" style="background: rgba(248, 250, 252, 0.7);">
            <form method="GET" action="{{ route('dinsos.pengajuan.index') }}">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 18px;">
                    <!-- Kata Kunci -->
                    <div>
                        <label style="font-family: var(--font-mono); font-size: 0.72rem; font-weight: 800; color: var(--ink-muted); text-transform: uppercase; display: block; margin-bottom: 5px;">
                            Kata Kunci Pencarian:
                        </label>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="No. Reg / NIK / Nama Pasien..." class="editorial-input">
                    </div>

                    <!-- Kecamatan -->
                    <div>
                        <label style="font-family: var(--font-mono); font-size: 0.72rem; font-weight: 800; color: var(--ink-muted); text-transform: uppercase; display: block; margin-bottom: 5px;">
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
                        <label style="font-family: var(--font-mono); font-size: 0.72rem; font-weight: 800; color: var(--ink-muted); text-transform: uppercase; display: block; margin-bottom: 5px;">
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
                        <label style="font-family: var(--font-mono); font-size: 0.72rem; font-weight: 800; color: var(--ink-muted); text-transform: uppercase; display: block; margin-bottom: 5px;">
                            Kategori DTSEN:
                        </label>
                        <select name="desil" class="editorial-select" onchange="this.form.submit()">
                            <option value="">-- Seluruh Desil --</option>
                            <option value="prioritas_1_5" {{ request('desil') === 'prioritas_1_5' ? 'selected' : '' }}>Desil 1–5 (Prioritas Kemiskinan)</option>
                            <option value="desil_6_10" {{ request('desil') === 'desil_6_10' ? 'selected' : '' }}>Desil 6–10 (Kondisi Khusus)</option>
                            <option value="belum_tahu" {{ request('desil') === 'belum_tahu' ? 'selected' : '' }}>Belum Mengetahui Desil</option>
                        </select>
                    </div>

                    <!-- Status Berkas -->
                    <div>
                        <label style="font-family: var(--font-mono); font-size: 0.72rem; font-weight: 800; color: var(--ink-muted); text-transform: uppercase; display: block; margin-bottom: 5px;">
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

                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; padding-top: 14px; border-top: 2px dashed rgba(15, 23, 42, 0.15);">
                    <div>
                        <label style="display: inline-flex; align-items: center; gap: 8px; font-family: var(--font-mono); font-size: 0.78rem; font-weight: 800; color: #991b1b; cursor: pointer; background: #fee2e2; padding: 7px 14px; border-radius: 8px; border: 1.5px solid var(--border-neo); box-shadow: 2px 2px 0 var(--border-neo);">
                            <input type="checkbox" name="urgent_only" value="1" {{ request('urgent_only') ? 'checked' : '' }} onchange="this.form.submit()" style="accent-color: #dc2626; width: 16px; height: 16px;">
                            <span>● KHUSUS KASUS KEDARURATAN (URGENT)</span>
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
                <span>DAFTAR PERMOHONAN KABUPATEN</span>
            </div>
            <div>
                <a href="{{ route('dinsos.laporan.export-csv') }}" class="btn-editorial btn-editorial-default btn-editorial-sm">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                    <span>Ekspor CSV Data</span>
                </a>
            </div>
        </div>

        <div class="editorial-box-body" style="padding: 0;">
            @if ($pengajuans->isEmpty())
                <div style="text-align: center; padding: 56px 20px;">
                    <div style="width: 56px; height: 56px; margin: 0 auto 14px; background: rgba(37, 99, 235, 0.1); border: 2px solid var(--border-neo); border-radius: 14px; box-shadow: 2.5px 2.5px 0 var(--border-neo); display: flex; align-items: center; justify-content: center;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0f172a" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </div>
                    <div style="font-size: 1.05rem; font-weight: 800; color: var(--ink-black);">Data Tidak Ditemukan</div>
                    <p style="font-size: 0.84rem; color: var(--ink-muted); margin-top: 4px;">Tidak ditemukan dokumen permohonan yang sesuai dengan filter pencarian.</p>
                </div>
            @else
                <div style="overflow-x: auto;">
                    <table class="table-editorial" style="width: 100%; border-collapse: separate; border-spacing: 0;">
                        <thead>
                            <tr>
                                <th style="border-bottom: 2.5px solid var(--border-neo); background: rgba(241, 245, 249, 0.9); padding: 13px 18px; font-family: var(--font-mono); font-size: 0.72rem; font-weight: 800; text-transform: uppercase;">№ Register & Tgl</th>
                                <th style="border-bottom: 2.5px solid var(--border-neo); background: rgba(241, 245, 249, 0.9); padding: 13px 18px; font-family: var(--font-mono); font-size: 0.72rem; font-weight: 800; text-transform: uppercase;">Identitas Pasien & NIK</th>
                                <th style="border-bottom: 2.5px solid var(--border-neo); background: rgba(241, 245, 249, 0.9); padding: 13px 18px; font-family: var(--font-mono); font-size: 0.72rem; font-weight: 800; text-transform: uppercase;">Wilayah Asal Desa / Kec</th>
                                <th style="border-bottom: 2.5px solid var(--border-neo); background: rgba(241, 245, 249, 0.9); padding: 13px 18px; font-family: var(--font-mono); font-size: 0.72rem; font-weight: 800; text-transform: uppercase;">Faskes & Rawat Inap</th>
                                <th style="border-bottom: 2.5px solid var(--border-neo); background: rgba(241, 245, 249, 0.9); padding: 13px 18px; font-family: var(--font-mono); font-size: 0.72rem; font-weight: 800; text-transform: uppercase;">Desil DTSEN</th>
                                <th style="border-bottom: 2.5px solid var(--border-neo); background: rgba(241, 245, 249, 0.9); padding: 13px 18px; font-family: var(--font-mono); font-size: 0.72rem; font-weight: 800; text-transform: uppercase;">Status Berkas</th>
                                <th style="border-bottom: 2.5px solid var(--border-neo); background: rgba(241, 245, 249, 0.9); padding: 13px 18px; font-family: var(--font-mono); font-size: 0.72rem; font-weight: 800; text-transform: uppercase; text-align: right;">Aksi Redaksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengajuans as $p)
                                <tr>
                                    <td style="padding: 15px 18px; border-bottom: 1.5px solid rgba(15, 23, 42, 0.12);">
                                        <a href="{{ route('dinsos.pengajuan.show', $p->id) }}" style="font-family: var(--font-mono); font-size: 0.84rem; font-weight: 800; color: var(--dinsos-blue); text-decoration: underline;">
                                            {{ $p->nomor_pengajuan }}
                                        </a>
                                        @if ($p->is_urgent)
                                            <span style="display: inline-block; font-family: var(--font-mono); font-size: 0.68rem; font-weight: 800; color: #ffffff; background: var(--dinsos-rose); border: 1.5px solid var(--border-neo); box-shadow: 1.5px 1.5px 0 var(--border-neo); padding: 2px 7px; border-radius: 6px; margin-left: 6px;">URGENT</span>
                                        @endif
                                        <div style="font-family: var(--font-mono); font-size: 0.72rem; color: var(--ink-muted); margin-top: 2px; font-weight: 600;">
                                            {{ $p->created_at->format('d/m/Y H:i') }}
                                        </div>
                                    </td>

                                    <td style="padding: 15px 18px; border-bottom: 1.5px solid rgba(15, 23, 42, 0.12);">
                                        <strong style="color: var(--ink-black); font-size: 0.92rem; display: block; font-weight: 800;">
                                            {{ $p->dataPasien->nama_pasien ?? 'Pasien' }}
                                        </strong>
                                        <span style="font-family: var(--font-mono); font-size: 0.74rem; color: var(--ink-muted); font-weight: 600;">
                                            NIK: {{ $p->dataPasien->nik_pasien ?? '-' }}
                                        </span>
                                    </td>

                                    <td style="padding: 15px 18px; border-bottom: 1.5px solid rgba(15, 23, 42, 0.12);">
                                        <strong style="font-size: 0.88rem; color: var(--ink-black); font-weight: 800;">
                                            Desa {{ $p->desaKelurahan->nama_desa ?? '-' }}
                                        </strong>
                                        <div style="font-size: 0.74rem; color: var(--ink-muted); font-weight: 600;">
                                            Kec. {{ $p->desaKelurahan->kecamatan ?? '-' }}
                                        </div>
                                    </td>

                                    <td style="padding: 15px 18px; border-bottom: 1.5px solid rgba(15, 23, 42, 0.12);">
                                        <span style="font-weight: 800; color: var(--ink-black);">
                                            {{ $p->dataPasien->nama_rumah_sakit ?? '-' }}
                                        </span>
                                        <div style="font-size: 0.72rem; color: var(--ink-muted); font-weight: 600;">
                                            Rawat: {{ $p->dataPasien->tanggal_rawat_inap?->format('d/m/Y') ?? '-' }}
                                        </div>
                                    </td>

                                    <td style="padding: 15px 18px; border-bottom: 1.5px solid rgba(15, 23, 42, 0.12);">
                                        <span class="stamp-badge stamp-badge-mono" style="font-size: 0.72rem;">
                                            {{ $p->infoSosial?->desil_label ?? '-' }}
                                        </span>
                                    </td>

                                    <td style="padding: 15px 18px; border-bottom: 1.5px solid rgba(15, 23, 42, 0.12);">
                                        <span class="stamp-badge {{ in_array($p->status, ['selesai', 'disetujui']) ? 'stamp-badge-green' : ($p->status === 'ditolak' ? 'stamp-badge-red' : ($p->status === 'perbaikan_dinsos' ? 'stamp-badge-amber' : 'stamp-badge-navy')) }}">
                                            {{ $p->status_label }}
                                        </span>
                                    </td>

                                    <td style="padding: 15px 18px; border-bottom: 1.5px solid rgba(15, 23, 42, 0.12); text-align: right; white-space: nowrap;">
                                        <a href="{{ route('dinsos.pengajuan.show', $p->id) }}" class="btn-editorial btn-editorial-primary btn-editorial-sm">
                                            <span>Buka Telaah</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="padding: 20px;">
                    {{ $pengajuans->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
