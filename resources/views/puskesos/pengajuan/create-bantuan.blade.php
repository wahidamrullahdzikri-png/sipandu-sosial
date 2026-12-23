@extends('layouts.puskesos')

@section('title', 'Bantuan Pendaftaran Langsung Warga')
@section('page-title', 'Bantuan Pendaftaran Warga')
@section('page-subtitle', 'Pendaftaran On-the-spot di Balai Desa ' . ($desa->nama_desa ?? ''))

@section('content')
    <div style="max-width: 980px; margin: 0 auto;">
        <!-- Banner Informasi Layanan Balai Desa -->
        <div class="glass-card" style="padding: 20px 24px; margin-bottom: 24px; background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(224, 242, 254, 0.85)); border-left: 5px solid var(--accent-cyan);">
            <div style="display: flex; align-items: flex-start; gap: 14px;">
                <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(2, 132, 199, 0.15); color: var(--accent-cyan); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                </div>
                <div>
                    <h4 style="font-family: 'Space Grotesk', sans-serif; font-size: 1rem; font-weight: 700; color: var(--navy-deep);">
                        Layanan Pendampingan Mandiri Balai Desa
                    </h4>
                    <p style="font-size: 0.82rem; color: var(--slate-charcoal); margin-top: 3px; line-height: 1.5;">
                        Formulir ini dikhususkan bagi petugas Puskesos untuk membantu warga rentan, lanjut usia, atau keluarga pasien yang datang langsung ke balai desa tanpa memiliki gawai cerdas (*smartphone*). Berkas yang didaftarkan akan langsung masuk ke antrean verifikasi desa.
                    </p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('puskesos.bantuan.store') }}" enctype="multipart/form-data">
            @csrf

            <!-- ── BAGIAN 1: IDENTITAS PEMOHON (Keluarga / Pengurus) ── -->
            <div class="glass-card" style="padding: 26px; margin-bottom: 22px;">
                <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.1rem; font-weight: 700; color: var(--navy-deep); margin-bottom: 16px; padding-bottom: 8px; border-bottom: 1.5px solid var(--glass-border-subtle); display: flex; align-items: center; gap: 8px;">
                    <span style="display: inline-flex; width: 26px; height: 26px; background: var(--accent-cyan); color: #fff; border-radius: 50%; font-size: 0.8rem; align-items: center; justify-content: center; font-weight: 700;">1</span>
                    <span>Data Pemohon (Keluarga yang Hadir di Balai Desa)</span>
                </h3>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">
                            NIK Pemohon (16 Digit) <span style="color: var(--accent-rose);">*</span>
                        </label>
                        <input type="text" name="nik_pemohon" value="{{ old('nik_pemohon') }}" maxlength="16" placeholder="3209..." class="glass-input" required>
                    </div>

                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">
                            Nama Lengkap Pemohon <span style="color: var(--accent-rose);">*</span>
                        </label>
                        <input type="text" name="nama_pemohon" value="{{ old('nama_pemohon') }}" placeholder="Sesuai KTP" class="glass-input" required>
                    </div>

                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">
                            Hubungan dengan Pasien <span style="color: var(--accent-rose);">*</span>
                        </label>
                        <select name="hubungan_pasien" class="glass-select" required>
                            <option value="">-- Pilih Hubungan --</option>
                            <option value="diri_sendiri" {{ old('hubungan_pasien') === 'diri_sendiri' ? 'selected' : '' }}>Diri Sendiri (Pasien Langsung)</option>
                            <option value="orang_tua" {{ old('hubungan_pasien') === 'orang_tua' ? 'selected' : '' }}>Orang Tua (Ayah / Ibu)</option>
                            <option value="anak" {{ old('hubungan_pasien') === 'anak' ? 'selected' : '' }}>Anak Kandung</option>
                            <option value="pasangan" {{ old('hubungan_pasien') === 'pasangan' ? 'selected' : '' }}>Suami / Istri</option>
                            <option value="saudara" {{ old('hubungan_pasien') === 'saudara' ? 'selected' : '' }}>Saudara Kandung</option>
                            <option value="keluarga_lainnya" {{ old('hubungan_pasien') === 'keluarga_lainnya' ? 'selected' : '' }}>Keluarga Lainnya / Kuasa</option>
                        </select>
                    </div>

                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">
                            Nomor Telepon / WhatsApp Pemohon <span style="color: var(--accent-rose);">*</span>
                        </label>
                        <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon') }}" placeholder="08..." class="glass-input" required>
                    </div>
                </div>

                <div style="margin-top: 14px;">
                    <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">
                        Alamat Tempat Tinggal Pemohon <span style="color: var(--accent-rose);">*</span>
                    </label>
                    <input type="text" name="alamat_pemohon" value="{{ old('alamat_pemohon') }}" placeholder="Nama Jalan / Blok / Dusun..." class="glass-input" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 14px;">
                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">RT</label>
                        <input type="text" name="rt_pemohon" value="{{ old('rt_pemohon', '001') }}" class="glass-input">
                    </div>
                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">RW</label>
                        <input type="text" name="rw_pemohon" value="{{ old('rw_pemohon', '001') }}" class="glass-input">
                    </div>
                </div>
            </div>

            <!-- ── BAGIAN 2: IDENTITAS PASIEN & RAWAT INAP ── -->
            <div class="glass-card" style="padding: 26px; margin-bottom: 22px;">
                <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.1rem; font-weight: 700; color: var(--navy-deep); margin-bottom: 16px; padding-bottom: 8px; border-bottom: 1.5px solid var(--glass-border-subtle); display: flex; align-items: center; gap: 8px;">
                    <span style="display: inline-flex; width: 26px; height: 26px; background: var(--accent-cyan); color: #fff; border-radius: 50%; font-size: 0.8rem; align-items: center; justify-content: center; font-weight: 700;">2</span>
                    <span>Data Pasien & Fasilitas Kesehatan (Rumah Sakit)</span>
                </h3>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">
                            NIK Pasien (16 Digit) <span style="color: var(--accent-rose);">*</span>
                        </label>
                        <input type="text" name="nik_pasien" value="{{ old('nik_pasien') }}" maxlength="16" placeholder="3209..." class="glass-input" required>
                    </div>

                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">
                            Nama Lengkap Pasien <span style="color: var(--accent-rose);">*</span>
                        </label>
                        <input type="text" name="nama_pasien" value="{{ old('nama_pasien') }}" placeholder="Nama pasien sesuai KTP" class="glass-input" required>
                    </div>

                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">
                            Jenis Kelamin Pasien <span style="color: var(--accent-rose);">*</span>
                        </label>
                        <select name="jenis_kelamin" class="glass-select" required>
                            <option value="">-- Pilih --</option>
                            <option value="laki_laki" {{ old('jenis_kelamin') === 'laki_laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="perempuan" {{ old('jenis_kelamin') === 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">
                            Tempat Lahir Pasien <span style="color: var(--accent-rose);">*</span>
                        </label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', 'Cirebon') }}" class="glass-input" required>
                    </div>

                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">
                            Tanggal Lahir Pasien <span style="color: var(--accent-rose);">*</span>
                        </label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="glass-input" required>
                    </div>

                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">
                            Rumah Sakit Tempat Dirawat <span style="color: var(--accent-rose);">*</span>
                        </label>
                        <select name="nama_rumah_sakit" class="glass-select" required>
                            <option value="">-- Pilih Rumah Sakit Rujukan --</option>
                            <option value="RSUD Gunung Jati Cirebon" {{ old('nama_rumah_sakit') === 'RSUD Gunung Jati Cirebon' ? 'selected' : '' }}>RSUD Gunung Jati Cirebon</option>
                            <option value="RSUD Waled Kabupaten Cirebon" {{ old('nama_rumah_sakit') === 'RSUD Waled Kabupaten Cirebon' ? 'selected' : '' }}>RSUD Waled Kabupaten Cirebon</option>
                            <option value="RSUD Arjawinangun Kabupaten Cirebon" {{ old('nama_rumah_sakit') === 'RSUD Arjawinangun Kabupaten Cirebon' ? 'selected' : '' }}>RSUD Arjawinangun Kabupaten Cirebon</option>
                            <option value="RS Ciremai Cirebon" {{ old('nama_rumah_sakit') === 'RS Ciremai Cirebon' ? 'selected' : '' }}>RS Ciremai Cirebon</option>
                            <option value="RS Sumber Hurip" {{ old('nama_rumah_sakit') === 'RS Sumber Hurip' ? 'selected' : '' }}>RS Sumber Hurip</option>
                            <option value="RS Mitra Plumbon" {{ old('nama_rumah_sakit') === 'RS Mitra Plumbon' ? 'selected' : '' }}>RS Mitra Plumbon</option>
                            <option value="RS Permata Cirebon" {{ old('nama_rumah_sakit') === 'RS Permata Cirebon' ? 'selected' : '' }}>RS Permata Cirebon</option>
                        </select>
                    </div>

                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">
                            Tanggal Mulai Rawat Inap <span style="color: var(--accent-rose);">*</span>
                        </label>
                        <input type="date" name="tanggal_rawat_inap" value="{{ old('tanggal_rawat_inap', date('Y-m-d')) }}" class="glass-input" required>
                    </div>

                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">
                            Ruangan / Kelas Rawat
                        </label>
                        <input type="text" name="ruang_kelas" value="{{ old('ruang_kelas', 'Kelas III') }}" class="glass-input">
                    </div>
                </div>

                <div style="margin-top: 14px;">
                    <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">
                        Alamat Domisili Pasien <span style="color: var(--accent-rose);">*</span>
                    </label>
                    <input type="text" name="alamat_pasien" value="{{ old('alamat_pasien') }}" placeholder="Alamat tinggal pasien di Desa {{ $desa->nama_desa ?? '' }}" class="glass-input" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 14px;">
                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">RT</label>
                        <input type="text" name="rt_pasien" value="{{ old('rt_pasien', '001') }}" class="glass-input">
                    </div>
                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">RW</label>
                        <input type="text" name="rw_pasien" value="{{ old('rw_pasien', '001') }}" class="glass-input">
                    </div>
                </div>

                <div style="margin-top: 18px; padding: 14px; background: rgba(254, 226, 226, 0.4); border: 1.5px solid var(--accent-rose-border); border-radius: 8px;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <input type="checkbox" name="is_urgent" value="1" {{ old('is_urgent') ? 'checked' : '' }} style="width: 18px; height: 18px;">
                        <div>
                            <span style="font-size: 0.88rem; font-weight: 700; color: var(--accent-rose);">Tandai Sebagai Kasus Mendesak / Gawat Darurat (ICU / HCU)</span>
                            <span style="display: block; font-size: 0.74rem; color: var(--slate-muted);">Centang jika pasien dalam kondisi kritis dan membutuhkan penanganan rekomendasi prioritas tinggi.</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- ── BAGIAN 3: DATA SOSIAL & DTSEN ── -->
            <div class="glass-card" style="padding: 26px; margin-bottom: 22px;">
                <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.1rem; font-weight: 700; color: var(--navy-deep); margin-bottom: 16px; padding-bottom: 8px; border-bottom: 1.5px solid var(--glass-border-subtle); display: flex; align-items: center; gap: 8px;">
                    <span style="display: inline-flex; width: 26px; height: 26px; background: var(--accent-cyan); color: #fff; border-radius: 50%; font-size: 0.8rem; align-items: center; justify-content: center; font-weight: 700;">3</span>
                    <span>Status DTSEN & Keterangan Kondisi Ekonomi</span>
                </h3>

                <div style="margin-bottom: 16px;">
                    <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">
                        Kategori DTSEN Pasien <span style="color: var(--accent-rose);">*</span>
                    </label>
                    <select name="status_dtsen" id="status_dtsen" class="glass-select" required>
                        <option value="">-- Pilih Desil DTSEN --</option>
                        <option value="desil_1" {{ old('status_dtsen') === 'desil_1' ? 'selected' : '' }}>Desil 1 (Sangat Miskin / Prioritas Utama)</option>
                        <option value="desil_2" {{ old('status_dtsen') === 'desil_2' ? 'selected' : '' }}>Desil 2 (Miskin)</option>
                        <option value="desil_3" {{ old('status_dtsen') === 'desil_3' ? 'selected' : '' }}>Desil 3 (Hampir Miskin)</option>
                        <option value="desil_4" {{ old('status_dtsen') === 'desil_4' ? 'selected' : '' }}>Desil 4 (Rentan Miskin)</option>
                        <option value="desil_5" {{ old('status_dtsen') === 'desil_5' ? 'selected' : '' }}>Desil 5 (Menengah Bawah)</option>
                        <option value="desil_6" {{ old('status_dtsen') === 'desil_6' ? 'selected' : '' }}>Desil 6 (Kondisi Khusus / Katastropik)</option>
                        <option value="desil_7" {{ old('status_dtsen') === 'desil_7' ? 'selected' : '' }}>Desil 7 (Kondisi Khusus / Katastropik)</option>
                        <option value="desil_8" {{ old('status_dtsen') === 'desil_8' ? 'selected' : '' }}>Desil 8 (Kondisi Khusus / Katastropik)</option>
                        <option value="desil_9" {{ old('status_dtsen') === 'desil_9' ? 'selected' : '' }}>Desil 9 (Kondisi Khusus / Katastropik)</option>
                        <option value="desil_10" {{ old('status_dtsen') === 'desil_10' ? 'selected' : '' }}>Desil 10 (Kondisi Khusus / Katastropik)</option>
                        <option value="belum_tahu" {{ old('status_dtsen') === 'belum_tahu' ? 'selected' : '' }}>Belum Mengetahui Desil DTSEN</option>
                    </select>
                </div>

                <div>
                    <label style="font-size: 0.8rem; font-weight: 700; color: var(--slate-charcoal); display: block; margin-bottom: 5px;">
                        Keterangan Kondisi Ekonomi Riil Warga
                    </label>
                    <textarea name="keterangan_ekonomi" rows="3" class="glass-textarea" placeholder="Jelaskan kondisi ekonomi, pekerjaan kepala keluarga, atau alasan mendesak ketidakmampuan biaya pengobatan...">{{ old('keterangan_ekonomi') }}</textarea>
                </div>
            </div>

            <!-- ── BAGIAN 4: UNGGAH DOKUMEN FISIK YANG DIBAWA WARGA ── -->
            <div class="glass-card" style="padding: 26px; margin-bottom: 24px;">
                <h3 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.1rem; font-weight: 700; color: var(--navy-deep); margin-bottom: 16px; padding-bottom: 8px; border-bottom: 1.5px solid var(--glass-border-subtle); display: flex; align-items: center; gap: 8px;">
                    <span style="display: inline-flex; width: 26px; height: 26px; background: var(--accent-cyan); color: #fff; border-radius: 50%; font-size: 0.8rem; align-items: center; justify-content: center; font-weight: 700;">4</span>
                    <span>Unggah Berkas Fisik / Foto Dokumen (Maks. 5MB per file)</span>
                </h3>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--navy-deep); display: block; margin-bottom: 4px;">
                            1. Foto / Scan KTP Pasien <span style="color: var(--accent-rose);">*</span>
                        </label>
                        <input type="file" name="dokumen[ktp_pasien]" accept="image/*,application/pdf" class="glass-input" required>
                    </div>

                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--navy-deep); display: block; margin-bottom: 4px;">
                            2. Scan Kartu Keluarga (KK) <span style="color: var(--accent-rose);">*</span>
                        </label>
                        <input type="file" name="dokumen[kartu_keluarga]" accept="image/*,application/pdf" class="glass-input" required>
                    </div>

                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--navy-deep); display: block; margin-bottom: 4px;">
                            3. Surat Rawat Inap RS <span style="color: var(--accent-rose);">*</span>
                        </label>
                        <input type="file" name="dokumen[surat_rawat_inap]" accept="image/*,application/pdf" class="glass-input" required>
                    </div>

                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--navy-deep); display: block; margin-bottom: 4px;">
                            4. Foto Pasien di Ruang Rawat <span style="color: var(--accent-rose);">*</span>
                        </label>
                        <input type="file" name="dokumen[foto_kondisi_pasien]" accept="image/*,application/pdf" class="glass-input" required>
                    </div>

                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--navy-deep); display: block; margin-bottom: 4px;">
                            5. Foto Tampak Depan Rumah <span style="color: var(--accent-rose);">*</span>
                        </label>
                        <input type="file" name="dokumen[foto_rumah_pasien]" accept="image/*,application/pdf" class="glass-input" required>
                    </div>

                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--navy-deep); display: block; margin-bottom: 4px;">
                            6. Bukti DTSEN <span style="color: var(--accent-rose);">*</span>
                        </label>
                        <input type="file" name="dokumen[bukti_dtsen]" accept="image/*,application/pdf" class="glass-input" required>
                    </div>

                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--navy-deep); display: block; margin-bottom: 4px;">
                            7. Bukti Bukan BPJS / Tunggakan <span style="color: var(--accent-rose);">*</span>
                        </label>
                        <input type="file" name="dokumen[bukti_bukan_bpjs]" accept="image/*,application/pdf" class="glass-input" required>
                    </div>

                    <div>
                        <label style="font-size: 0.8rem; font-weight: 700; color: var(--navy-deep); display: block; margin-bottom: 4px;">
                            8. SPTM Pribadi <span id="sptmRequiredMark" style="color: var(--accent-rose); display: none;">*</span>
                            <span style="font-weight: 500; color: var(--slate-muted); font-size: 0.72rem;">(Wajib Desil 6–10 / Belum Tahu)</span>
                        </label>
                        <input type="file" name="dokumen[sptm_pribadi]" id="sptm_pribadi_input" accept="image/*,application/pdf" class="glass-input">
                    </div>
                </div>
            </div>

            <script>
                (function () {
                    const select = document.getElementById('status_dtsen');
                    const sptmInput = document.getElementById('sptm_pribadi_input');
                    const mark = document.getElementById('sptmRequiredMark');
                    const highDesils = ['desil_6', 'desil_7', 'desil_8', 'desil_9', 'desil_10', 'belum_tahu'];
                    function syncRequirement() {
                        const needed = highDesils.includes(select.value);
                        sptmInput.required = needed;
                        mark.style.display = needed ? 'inline' : 'none';
                    }
                    select.addEventListener('change', syncRequirement);
                    syncRequirement();
                })();
            </script>

            <!-- Tombol Submit -->
            <div style="display: flex; justify-content: flex-end; gap: 14px; margin-bottom: 40px;">
                <a href="{{ route('puskesos.dashboard') }}" class="btn-glass btn-glass-secondary">
                    <span>Batal</span>
                </a>
                <button type="submit" class="btn-glass btn-glass-primary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    <span>Simpan & Daftarkan Permohonan Warga</span>
                </button>
            </div>
        </form>
    </div>
@endsection

