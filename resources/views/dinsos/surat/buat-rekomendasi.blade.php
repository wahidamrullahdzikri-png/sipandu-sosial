@extends('layouts.dinsos')

@section('title', 'Penerbitan Surat Rekomendasi Resmi JAMKESDA')
@section('page-title', 'Penerbitan Surat Rekomendasi JAMKESDA')
@section('page-subtitle', 'Otorisasi Resmi Kepala Dinas Sosial Kabupaten Cirebon')

@section('content')
    <div style="max-width: 860px; margin: 0 auto;">
        <div class="editorial-box">
            <div class="editorial-box-header" style="background: var(--ink-black); color: #ffffff;">
                <div class="editorial-box-title" style="color: #ffffff;">
                    <span>§ PENETAPAN REGISTER & TANDA TANGAN REKOMENDASI KABUPATEN</span>
                </div>
            </div>

            <div class="editorial-box-body">
                <!-- Rangkuman Pasien -->
                <div style="padding: 14px; background: var(--paper-subtle); border: 1.5px solid var(--paper-rule); margin-bottom: 22px;">
                    <div style="font-family: var(--font-mono); font-size: 0.7rem; font-weight: 700; color: var(--ink-muted); text-transform: uppercase;">
                        Data Pasien Terverifikasi:
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 6px;">
                        <div>
                            <strong style="font-family: var(--font-serif); font-size: 1.2rem; color: var(--ink-black);">
                                {{ $pengajuan->dataPasien->nama_pasien }}
                            </strong>
                            <div style="font-size: 0.8rem; color: var(--ink-muted);">
                                NIK: {{ $pengajuan->dataPasien->nik_pasien }} &bull; Domisili: Desa {{ $pengajuan->desaKelurahan->nama_desa }}, Kec. {{ $pengajuan->desaKelurahan->kecamatan }}
                            </div>
                        </div>
                        <div style="text-align: right;">
                            <span class="stamp-badge stamp-badge-green">Kelaikan Sah</span>
                            <div style="font-size: 0.74rem; color: var(--ink-muted); margin-top: 4px;">
                                RS: {{ $pengajuan->dataPasien->nama_rumah_sakit }}
                            </div>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('dinsos.rekomendasi.store', $pengajuan->id) }}">
                    @csrf

                    <!-- Nomor Surat Standar Dinas -->
                    <div style="margin-bottom: 18px;">
                        <label style="font-family: var(--font-mono); font-size: 0.74rem; font-weight: 700; color: var(--ink-muted); text-transform: uppercase; display: block; margin-bottom: 4px;">
                            Nomor Surat Rekomendasi Resmi Dinas Sosial <span style="color: var(--masthead-red);">*</span>
                        </label>
                        <input type="text" name="nomor_surat" value="{{ old('nomor_surat', $nomorOtomatis) }}" class="editorial-input" style="font-family: var(--font-mono); font-weight: 700; font-size: 0.95rem; color: var(--editorial-navy);" required>
                        <span style="font-size: 0.72rem; color: var(--ink-muted);">
                            Format standar: <code>460 / [No.Urut] / LINJAMSOS / [Bulan-Romawi] / [Tahun]</code>
                        </span>
                    </div>

                    <!-- Tanggal Penetapan Surat -->
                    <div style="margin-bottom: 18px;">
                        <label style="font-family: var(--font-mono); font-size: 0.74rem; font-weight: 700; color: var(--ink-muted); text-transform: uppercase; display: block; margin-bottom: 4px;">
                            Tanggal Penetapan Surat Rekomendasi <span style="color: var(--masthead-red);">*</span>
                        </label>
                        <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', date('Y-m-d')) }}" class="editorial-input" required>
                    </div>

                    <!-- Pejabat Penandatangan -->
                    <div style="padding: 16px; border: 1.5px solid var(--paper-rule); background: #ffffff; margin-bottom: 20px;">
                        <div style="font-family: var(--font-mono); font-size: 0.72rem; font-weight: 700; color: var(--editorial-navy); text-transform: uppercase; margin-bottom: 10px;">
                            Otoritas Penandatanganan Kepala Dinas Sosial:
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 12px;">
                            <div>
                                <label style="font-size: 0.74rem; font-weight: 700; color: var(--ink-muted); display: block; margin-bottom: 3px;">
                                    Nama Pejabat:
                                </label>
                                <input type="text" name="pejabat_nama" value="{{ old('pejabat_nama', 'Drs. HAFIDZ ISWAHYUDI, M.Si.') }}" class="editorial-input" required>
                            </div>
                            <div>
                                <label style="font-size: 0.74rem; font-weight: 700; color: var(--ink-muted); display: block; margin-bottom: 3px;">
                                    NIP Pejabat:
                                </label>
                                <input type="text" name="pejabat_nip" value="{{ old('pejabat_nip', '19711017 199101 1 003') }}" class="editorial-input">
                            </div>
                        </div>

                        <div>
                            <label style="font-size: 0.74rem; font-weight: 700; color: var(--ink-muted); display: block; margin-bottom: 3px;">
                                Pangkat / Golongan Ruang:
                            </label>
                            <input type="text" name="pejabat_pangkat" value="{{ old('pejabat_pangkat', 'Pembina Utama Muda') }}" class="editorial-input">
                        </div>
                    </div>

                    <!-- Catatan Tambahan -->
                    <div style="margin-bottom: 24px;">
                        <label style="font-family: var(--font-mono); font-size: 0.74rem; font-weight: 700; color: var(--ink-muted); text-transform: uppercase; display: block; margin-bottom: 4px;">
                            Catatan Administrasi Khusus (Opsional):
                        </label>
                        <textarea name="catatan" rows="2" class="editorial-textarea" placeholder="Catatan internal register rekomendasi...">{{ old('catatan') }}</textarea>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <a href="{{ route('dinsos.pengajuan.show', $pengajuan->id) }}" class="btn-editorial btn-editorial-default">
                            <span>&larr; Batal & Kembali</span>
                        </a>

                        <button type="submit" class="btn-editorial btn-editorial-primary" style="padding: 10px 24px;">
                            <span>Sahkan & Terbitkan Surat Rekomendasi &rarr;</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

