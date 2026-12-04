# PRODUCT REQUIREMENT DOCUMENT (PRD)
## MODUL DINAS SOSIAL (BIDANG LINJAMSOS)
### SISTEM PELAYANAN DAN PENDATAAN SOSIAL TERPADU (SIPANDU SOSIAL) — KABUPATEN CIREBON

---

## 1. RINGKASAN EKSEKUTIF & TUJUAN MODUL

### 1.1 Definisi & Kedudukan Peran
Admin Dinas Sosial (Dinsos) berkedudukan di **Bidang Perlindungan dan Jaminan Sosial (Linjamsos) Kabupaten Cirebon**. Modul ini memegang otoritas validasi final tingkat kabupaten untuk seluruh berkas pengajuan JAMKESDA yang telah diverifikasi dan diteruskan oleh 424 Puskesos Desa/Kelurahan se-Kabupaten Cirebon.

### 1.2 Tujuan Utama Modul
1. Menyelenggarakan proses validasi akhir berkas JAMKESDA secara berkeadilan, transparan, dan tepat sasaran.
2. Memeriksa keabsahan ganda (*dual-tier audit*): dokumen permohonan masyarakat dan 3 surat resmi yang disahkan oleh Kuwu/Lurah.
3. Menerbitkan **Surat Rekomendasi Resmi JAMKESDA** yang memuat nomor surat register kabupaten, barcode verifikasi, dan tanda tangan pejabat Kepala Dinas Sosial untuk digunakan di Rumah Sakit rujukan.
4. Memberikan pengawasan kuota anggaran, statistik desil DTSEN, pemantauan rumah sakit, dan ekspor laporan rekapitulasi berkas berkala bagi pimpinan daerah.

---

## 2. PANDUAN IDENTITAS VISUAL & TEMA UI/UX

### 2.1 Tema Utama: Editorial Ink & Paper (The High-End Newspaper)
Sesuai arahan, modul Dinas Sosial menggunakan estetika **Editorial Ink & Paper (Surat Kabar / Lembaran Berita Resmi Daerah Berkelas Tinggi)**:
- **Karakter Visual**: Terinspirasi dari publikasi cetak resmi berkelas tinggi (*The Broadsheet Official Gazette*), berwibawa, serius, memiliki disiplin hierarki laporan jurnalistik yang elegan, dan jauh dari kesan template AI modern yang generik.
- **Palet Warna Tinta & Kertas**:
  - *Warm Linen Newsprint* (`#faf9f5` / `#f4f3ec`): Latar kanvas kertas koran cetak berkualitas tinggi, tidak menyilaukan dan sangat nyaman untuk membaca dokumen panjang.
  - *Deep Carbon Print Ink* (`#121316` / `#1a1d20`): Warna teks hitam pekat cetak untuk daya keterbacaan (*readability*) maksimal.
  - *Masthead Crimson Red* (`#8b1e1b` / `#991b1b`): Warna aksen stempel redaksi/resmi, penanda berkas urgent, penolakan, dan garis pembatas utama.
  - *Editorial Deep Navy* (`#182a46`): Aksen tombol cetak resmi dan tautan dokumen.
- **Tipografi Editorial Berkelas**:
  - Judul laporan & masthead: Font Serif berkarakter koran prestisius (*Playfair Display*, *Merriweather*, *Newsreader*, atau *Georgia*).
  - Teks data & isi tabel: Sans-Serif presisi dan berjarak nyaman (*Plus Jakarta Sans* / *Inter*).
  - Metadata & nomor register: Monospace stempel cetak (*Space Mono* / *IBM Plex Mono*).
- **Struktur Garis & Layout Koran (*Editorial Rules*)**:
  - Penggunaan garis pembatas khas koran: garis tebal atas ganda (*double-line header* `border-top: 3px double #121316`), garis kolom vertikal tipis (*vertical hairline rules* `1px solid #d4d2c8`), dan format kotak rangkuman bertajuk editorial (*callout article box*).
- **Larangan Desain Generik AI**:
  - Tanpa emoji di setiap judul, tombol, dan header kolom. Gunakan simbol tipografis koran formal seperti `§`, `¶`, `—`, `№` atau icon SVG monokrom presisi.
  - Tanpa efek glassmorphism, gradasi ungu/pink, atau kartu melayang yang tidak relevan dengan instansi pemerintahan.

---

## 3. ARSITEKTUR DATABASE & STATE MACHINE PENGAJUAN TINGKAT KABUPATEN

### 3.1 Entitas & Relasi Terkait
- `users`: Akun pegawai Dinsos (`role = 'dinsos'`).
- `admin_dinsos`: Detail profil petugas (`user_id`, `nip`, `nama_lengkap`, `jabatan`, `nomor_telepon`).
- `pengajuans`: Master pengajuan yang masuk (`status`, `catatan_dinsos`, `tanggal_selesai`, `alasan_penolakan`).
- `surat_administrasis`: 3 surat pengantar dari desa (Surat Kuwu, SKTM, SPTJM).
- `surat_rekomendasis`: Surat rekomendasi akhir yang diterbitkan Dinsos (`pengajuan_id`, `nomor_surat`, `tanggal_surat`, `path_dokumen`, `status`, `dibuat_oleh`).
- `pengaturans`: Data konfigurasi dinas (`dinas_nama`, `kepala_dinas_nama`, `kepala_dinas_nip`, `kepala_dinas_pangkat`, `nomor_kontak`).

### 3.2 Alur State Machine Tingkat Dinas Sosial
```
                 [Diteruskan oleh Puskesos Desa]
                                │
                                ▼
                 ┌─────────────────────────────┐
                 │    diteruskan_ke_dinsos     │
                 │(menunggu_verifikasi_dinsos) │
                 └──────────────┬──────────────┘
                                │
          ┌─────────────────────┼─────────────────────┐
          ▼                     ▼                     ▼
[Berkas Cacat/Kurang]   [Syarat Terpenuhi]    [Tidak Layak Jaminan]
          │                     │                     │
          ▼                     ▼                     ▼
┌──────────────────┐    ┌───────────────┐     ┌───────────────┐
│ perbaikan_dinsos │    │   disetujui   │     │    ditolak    │
└─────────┬────────┘    └───────┬───────┘     └───────────────┘
          │                     │
(Dikembalikan ke Desa)  (Terbitkan Surat Rekomendasi)
          │                     │
          └─────────────────►   ▼
                        ┌───────────────┐
                        │    selesai    │
                        └───────────────┘
```

1. **`diteruskan_ke_dinsos` / `menunggu_verifikasi_dinsos`**: Berkas masuk dari desa dalam keadaan lengkap (dokumen pasien + 3 surat desa).
2. **`perbaikan_dinsos`**: Tim Dinsos mendapati ketidaksesuaian data (misal: tanggal rawat inap di surat rumah sakit berbeda dengan pengantar desa). Berkas dikembalikan ke desa untuk klarifikasi/revisi.
3. **`disetujui`**: Tim Dinsos menyetujui kelaikan jaminan. Sistem mengunci data dan menyiapkan draf surat rekomendasi.
4. **`selesai`**: Surat Rekomendasi Resmi JAMKESDA diterbitkan lengkap dengan nomor registrasi dinas dan tanda tangan Kepala Dinas. Pasien/Puskesos dapat langsung mengunduh/mencetak dokumen.
5. **`ditolak`**: Pasien secara yuridis tidak memenuhi kriteria (misal: memiliki jaminan aktif BPJS Mandiri, desil tergolong mampu dan tidak masuk kriteria kedaruratan), disertai berita acara alasan penolakan.

---

## 4. DAFTAR FITUR & SPESIFIKASI HALAMAN MODUL DINSOS

### 4.1 Halaman Meja Redaksi & Dashboard Linjamsos (`dinsos.dashboard`)
- **Route**: `GET /dinsos/dashboard`
- **Controller**: `App\Http\Controllers\Dinsos\DashboardController@index`
- **Konsep Layout "Editorial Masthead"**:
  1. *Masthead Koran Resmi*: Tajuk resmi "LEMBARAN KENDALI & AUDIT PELAYANAN JAMKESDA — DINAS SOSIAL KABUPATEN CIREBON", memuat tanggal masehi dan hijriah lengkap, edisi sistem, dan nama verifikator yang bertugas.
  2. *Warta Angka (*Lead Statistics Headline*)**:
     - Berkas Menunggu Verifikasi Kabupaten (`diteruskan_ke_dinsos`).
     - Kasus Gawat Darurat Hari Ini (*Urgent Cases*).
     - Rekomendasi Terbit Bulan Berjalan (*Issued Guarantees*).
     - Berkas Dalam Klarifikasi / Perbaikan (`perbaikan_dinsos`).
     - Total Pemohon Ditolak & Rasionya.
  3. *Kolom Berita Masuk Utama (*Front-Page Inflow Grid*)**:
     Tabel bergaya koran resmi yang menampilkan permohonan prioritas (terutama yang berstatus *urgent* rawat intensif/ICU) lengkap dengan lama waktu tunggu sejak diteruskan desa.
  4. *Rangkuman Distribusi Rumah Sakit*: Rekapitulasi jumlah pasien terbagi di RSUD Gunung Jati, RSUD Waled, RSUD Arjawinangun, dan RS swasta mitra.

---

### 4.2 Halaman Meja Pemeriksaan Berkas Masuk (`dinsos.pengajuan.index`)
- **Route**: `GET /dinsos/pengajuan`
- **Filter Berita & Arsip Komprehensif**:
  - Filter Wilayah: Berdasarkan 40 Kecamatan dan 424 Desa.
  - Filter Fasilitas Kesehatan: Berdasarkan Rumah Sakit yang merawat.
  - Filter Desil DTSEN: Desil 1–5 (Prioritas), Desil 6–10, atau Non-DTSEN.
  - Filter Kategori: Seluruh Kasus vs Khusus Kedaruratan (*Urgent Only*).
  - Filter Rentang Tanggal: Berdasarkan tanggal masuk permohonan.
- **Tampilan Grid Cetak**:
  - Menyajikan data dalam format baris tabel koran yang rapi, padat informasi, dengan tipografi yang tegas dan nomor registrasi yang dapat diklik langsung untuk membuka berkas telaah.

---

### 4.3 Lembar Telaah Yuridis & Dokumen (`dinsos.pengajuan.show`)
- **Route**: `GET /dinsos/pengajuan/{id}`
- **Struktur 2 Kolom Editorial**:
  - **Kolom Kiri (Dokumen Berkas Terlampir)**:
    - *Tab 1: Berkas Unggahan Pemohon* (KTP, KK, Surat Rawat Inap, Foto Pasien, Foto Rumah, Bukti DTSEN, BPJS, SPTM).
    - *Tab 2: Berkas Legalitas Desa* (Surat Permohonan Kuwu/Lurah, SKTM Desa, SPTJM Kuwu/Lurah).
    - Penampil PDF dan gambar terintegrasi dengan fungsi rotasi, zoom, dan pemeriksa stempel/tanda tangan basah.
  - **Kolom Kanan (Formulir Telaah & Keputusan Dinas)**:
    1. *Audit Silang Identitas*: Verifikasi kecocokan NIK, nama lengkap, dan domisili antara KTP pemohon dengan surat Kuwu.
    2. *Pemeriksaan DTSEN & Indikasi Ekonomi*: Membandingkan foto rumah dan keterangan kondisi ekonomi riil pasien.
    3. *Catatan Koreksi Internal*: Catatan antar-verifikator Linjamsos sebelum berkas disahkan.
    4. *Panel Keputusan Sidang*:
       - **Pilihan 1: Terbitkan Rekomendasi (Setuju)** $\rightarrow$ Membuka form penomoran surat dinas.
       - **Pilihan 2: Kembalikan ke Desa (Perbaikan)** $\rightarrow$ Memasukkan rincian dokumen yang diragukan.
       - **Pilihan 3: Tolak Permohonan (Tidak Memenuhi Syarat)** $\rightarrow$ Memilih dasar hukum dan alasan penolakan tertulis.

---

### 4.4 Modul Penerbitan Surat Rekomendasi Resmi (`dinsos.rekomendasi.create` / `store`)
- **Route**: `POST /dinsos/pengajuan/{id}/rekomendasi`
- **Spesifikasi Surat Rekomendasi JAMKESDA**:
  1. *Kop Surat*: Lambang Daerah Kabupaten Cirebon dan identitas resmi Pemerintah Kabupaten Cirebon — Dinas Sosial.
  2. *Nomor Surat*: Format otomatis standar dinas: `460 / [No.Urut] / LINJAMSOS / [Bulan-Romawi] / [Tahun]` (dapat disesuaikan secara manual jika nomor register buku agenda telah disiapkan).
  3. *Data Pasien & Penjaminan*: Nama pasien, NIK, tanggal lahir, nama kepala keluarga, alamat desa/kecamatan, rumah sakit tujuan, diagnosa/ruang rawat inap.
  4. *Klausul Penjaminan*: Ketentuan pertanggungan pembiayaan pelayanan kesehatan sesuai Perbup Cirebon.
  5. *Pengesahan Resmi*: Memuat nama, NIP, dan pangkat Kepala Dinas Sosial (atau Plt/Kabid yang didelegasikan) beserta QR-Code autentikasi digital keabsahan surat.
  6. *Output Dokumen*: File PDF beresolusi tinggi ukuran A4 siap cetak dan otomatis tersimpan di storage lokal aplikasi.

---

### 4.5 Modul Laporan & Rekapitulasi Berkas Linjamsos (`dinsos.laporan.index`)
- **Route**: `GET /dinsos/laporan`
- **Fitur Ekspor & Laporan Cetak**:
  1. *Laporan Periodik*: Laporan Harian, Mingguan, Bulanan, dan Tahunan.
  2. *Rekapitulasi Berdasarkan Kecamatan*: Menampilkan persebaran angka kemiskinan dan penyerapan JAMKESDA di 40 kecamatan.
  3. *Rekapitulasi Berdasarkan Rumah Sakit*: Total pasien yang ditanggung per rumah sakit rujukan.
  4. *Format Ekspor*:
     - **Cetak Lembaran Berita Rekapitulasi (PDF Berformat Broadsheet/Koran Resmi)**.
     - **Ekspor Data Excel / CSV** untuk keperluan sinkronisasi dengan Bapelitbangda atau Dinas Kesehatan.

---

## 5. PERSYARATAN TEKNIS & INTEGRASI KODE

1. **Middleware & Hak Akses**:
   ```php
   Route::middleware(['auth', 'role:dinsos'])->prefix('dinsos')->name('dinsos.')->group(...)
   ```
2. **Kueri Data Global Kabupaten**:
   Berbeda dengan Puskesos yang terikat pada 1 desa, Admin Dinsos memiliki wewenang untuk membaca seluruh pengajuan dari seluruh desa se-Kabupaten Cirebon yang telah berstatus `diteruskan_ke_dinsos` ke atas.
3. **Penyimpanan Dokumen Rekomendasi**:
   Surat rekomendasi yang terbit disimpan pada direktori terlindung:
   `storage/app/rekomendasi_jamkesda/{tahun}/{pengajuan_id}/rekomendasi_{nomor}.pdf`.
4. **Verifikasi Keaslian QR-Code**:
   QR-Code pada surat rekomendasi mengarah ke URL publik verifikasi cepat:
   `Route::get('/verifikasi-rekomendasi/{hash}', [VerifikasiController::class, 'verify'])`
   untuk memudahkan pihak loket kasir Rumah Sakit memeriksa keaslian surat tanpa perlu login ke dalam sistem.

---

## 6. DEFINITION OF DONE (DOD) DINSOS
- [ ] Tampilan visual mencerminkan konsep **Editorial Ink & Paper (The High-End Newspaper)** dengan tipografi editorial yang rapi, garis *editorial rules*, dan tanpa elemen generik AI.
- [ ] Admin Dinsos dapat memeriksa seluruh dokumen pemohon dan dokumen desa secara berdampingan (*split preview*).
- [ ] Alur penerbitan Surat Rekomendasi menghasilkan output dokumen PDF resmi A4 lengkap dengan barcode dan data pejabat yang tersimpan di pengaturan.
- [ ] Fungsi pencarian dan filter multi-kriteria (Kecamatan, Desa, Rumah Sakit, Status, Kategori Urgent) bekerja instan dan akurat.
- [ ] Fitur ekspor laporan periodik (PDF & Excel/CSV) dapat diunduh tanpa kendala.
