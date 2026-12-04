@extends('layouts.dinsos')

@section('title', 'Penerbitan Surat Rekomendasi Resmi JAMKESDA')
@section('page-title', 'Penerbitan Surat Rekomendasi JAMKESDA')
@section('page-subtitle', 'Otorisasi Resmi Kepala Dinas Sosial Kabupaten Cirebon')

@section('content')
    <div style="max-width: 880px; margin: 0 auto;">
        <div class="editorial-box">
            <div class="editorial-box-header" style="border-top-color: var(--dinsos-blue);">
                <div class="editorial-box-title">
                    <span>PENETAPAN REGISTER & TANDA TANGAN REKOMENDASI KABUPATEN</span>
                </div>
            </div>

            <div class="editorial-box-body">
                <!-- Rangkuman Pasien -->
                <div style="padding: 18px 22px; background: rgba(239, 246, 255, 0.8); border: 2px solid var(--border-neo); border-radius: 12px; margin-bottom: 24px; box-shadow: 2.5px 2.5px 0 var(--border-neo);">
                    <div style="font-family: var(--font-mono); font-size: 0.72rem; font-weight: 800; color: var(--dinsos-blue); text-transform: uppercase;">
                        Data Pasien Terverifikasi:
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 6px; flex-wrap: wrap; gap: 12px;">
                        <div>
                            <strong style="font-family: var(--font-display); font-size: 1.35rem; font-weight: 800; color: var(--ink-black);">
                                {{ $pengajuan->dataPasien->nama_pasien }}
                            </strong>
                            <div style="font-size: 0.84rem; color: var(--ink-muted); margin-top: 2px; font-weight: 600;">
                                NIK: <span style="font-family: var(--font-mono);">{{ $pengajuan->dataPasien->nik_pasien }}</span> &bull; Domisili: Desa {{ $pengajuan->desaKelurahan->nama_desa }}, Kec. {{ $pengajuan->desaKelurahan->kecamatan }}
                            </div>
                        </div>
                        <div style="text-align: right;">
                            <span class="stamp-badge stamp-badge-green" style="font-size: 0.8rem;">✓ Kelayakan Sah</span>
                            <div style="font-size: 0.8rem; color: var(--dinsos-blue); font-weight: 800; margin-top: 4px;">
                                RS: {{ $pengajuan->dataPasien->nama_rumah_sakit }}
                            </div>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('dinsos.rekomendasi.store', $pengajuan->id) }}" enctype="multipart/form-data">
                    @csrf

                    <!-- Nomor Surat Standar Dinas -->
                    <div style="margin-bottom: 20px;">
                        <label style="font-family: var(--font-mono); font-size: 0.76rem; font-weight: 800; color: var(--ink-black); text-transform: uppercase; display: block; margin-bottom: 5px;">
                            Nomor Surat Rekomendasi Resmi Dinas Sosial <span style="color: var(--dinsos-rose);">*</span>
                        </label>
                        <input type="text" name="nomor_surat" value="{{ old('nomor_surat', $nomorOtomatis) }}" class="editorial-input" style="font-family: var(--font-mono); font-weight: 800; font-size: 0.95rem; color: var(--dinsos-blue);" required>
                        <span style="font-size: 0.74rem; color: var(--ink-muted); margin-top: 4px; display: block; font-weight: 600;">
                            Format standar: <code>460 / [No.Urut] / LINJAMSOS / [Bulan-Romawi] / [Tahun]</code>
                        </span>
                    </div>

                    <!-- Tanggal Penetapan Surat -->
                    <div style="margin-bottom: 20px;">
                        <label style="font-family: var(--font-mono); font-size: 0.76rem; font-weight: 800; color: var(--ink-black); text-transform: uppercase; display: block; margin-bottom: 5px;">
                            Tanggal Penetapan Surat Rekomendasi <span style="color: var(--dinsos-rose);">*</span>
                        </label>
                        <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', date('Y-m-d')) }}" class="editorial-input" required>
                    </div>

                    <!-- Pejabat Penandatangan -->
                    <div style="padding: 18px 20px; border: 2px solid var(--border-neo); border-radius: 12px; background: rgba(255, 255, 255, 0.9); margin-bottom: 22px; box-shadow: 2.5px 2.5px 0 var(--border-neo);">
                        <div style="font-family: var(--font-mono); font-size: 0.74rem; font-weight: 800; color: var(--dinsos-blue); text-transform: uppercase; margin-bottom: 12px;">
                            Otoritas Penandatanganan Kepala Dinas Sosial:
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 14px;">
                            <div>
                                <label style="font-size: 0.78rem; font-weight: 800; color: var(--ink-black); display: block; margin-bottom: 4px;">
                                    Nama Pejabat:
                                </label>
                                <input type="text" name="pejabat_nama" value="{{ old('pejabat_nama', 'Drs. HAFIDZ ISWAHYUDI, M.Si.') }}" class="editorial-input" required>
                            </div>
                            <div>
                                <label style="font-size: 0.78rem; font-weight: 800; color: var(--ink-black); display: block; margin-bottom: 4px;">
                                    NIP Pejabat:
                                </label>
                                <input type="text" name="pejabat_nip" value="{{ old('pejabat_nip', '19711017 199101 1 003') }}" class="editorial-input">
                            </div>
                        </div>

                        <div>
                            <label style="font-size: 0.78rem; font-weight: 800; color: var(--ink-black); display: block; margin-bottom: 4px;">
                                Pangkat / Golongan Ruang:
                            </label>
                            <input type="text" name="pejabat_pangkat" value="{{ old('pejabat_pangkat', 'Pembina Utama Muda') }}" class="editorial-input">
                        </div>
                    </div>

                    <!-- Unggah Scan Berkas Fisik (Opsional) -->
                    <div style="margin-bottom: 22px; padding: 16px 20px; border: 2px dashed var(--border-neo); border-radius: 12px; background: rgba(248, 250, 252, 0.9);">
                        <label style="font-family: var(--font-mono); font-size: 0.76rem; font-weight: 800; color: var(--ink-black); text-transform: uppercase; display: block; margin-bottom: 4px;">
                            Unggah Dokumen Final / Scan Fisik Bertanda Tangan (Opsional):
                        </label>
                        <p style="font-size: 0.74rem; color: var(--ink-muted); margin: 0 0 10px;">
                            Jika dokumen fisik telah dicetak dan ditandatangani basah, Anda dapat mengunggah file scan (.PDF / .JPG / .PNG maks 10MB) agar dapat diakses langsung oleh Puskesos dan Warga pemohon.
                        </p>
                        <input type="file" name="dokumen_final" accept=".pdf,.jpg,.jpeg,.png" class="editorial-input" style="padding: 8px; background: #fff;">
                    </div>

                    <!-- Catatan Tambahan -->
                    <div style="margin-bottom: 26px;">
                        <label style="font-family: var(--font-mono); font-size: 0.76rem; font-weight: 800; color: var(--ink-muted); text-transform: uppercase; display: block; margin-bottom: 5px;">
                            Catatan Administrasi Khusus (Opsional):
                        </label>
                        <textarea name="catatan" rows="2" class="editorial-textarea" placeholder="Catatan internal register rekomendasi...">{{ old('catatan') }}</textarea>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
                        <a href="{{ route('dinsos.pengajuan.show', $pengajuan->id) }}" class="btn-editorial btn-editorial-default">
                            <span>&larr; Kembali ke Telaah</span>
                        </a>

                        <button type="submit" class="btn-editorial btn-editorial-success" style="padding: 12px 30px; font-size: 0.92rem;">
                            <span>Sahkan & Terbitkan Surat Rekomendasi Resmi &rarr;</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
