# PRODUCT REQUIREMENT DOCUMENT (PRD)
## MODUL PUSKESOS DESA (PUSAT KESEJAHTERAAN SOSIAL)
### SISTEM PELAYANAN DAN PENDATAAN SOSIAL TERPADU (SIPANDU SOSIAL) — KABUPATEN CIREBON

---

## 1. RINGKASAN EKSEKUTIF & TUJUAN MODUL

### 1.1 Definisi & Kedudukan Peran
Admin Puskesos adalah **garda depan (*frontline*) verifikasi wilayah** pada 424 Desa/Kelurahan di 40 Kecamatan se-Kabupaten Cirebon. Setiap akun Admin Puskesos ditugaskan pada 1 wilayah desa spesifik (`desa_kelurahan_id`) dan hanya memiliki wewenang untuk memeriksa, memvalidasi, membuat surat administrasi desa, serta meneruskan permohonan JAMKESDA yang diajukan oleh masyarakat domisili desa tersebut ke Dinas Sosial.

### 1.2 Tujuan Utama Modul
1. Memastikan seluruh permohonan JAMKESDA dari warga desa diverifikasi secara cepat, akurat, dan transparan (target SLA verifikasi desa $\le 24$ jam).
2. Memfasilitasi pemeriksaan berkas per item dokumen (KTP, KK, Surat Rawat Inap RS, Foto Pasien, Foto Rumah, DTSEN, BPJS, SPTM).
3. Mengotomatisasi pembuatan 3 dokumen surat administrasi desa (Surat Permohonan Kuwu/Lurah, SKTM Desa, dan SPTJM Kuwu/Lurah).
4. Menjadi jembatan resmi antara warga pemohon dengan Bidang Linjamsos Dinas Sosial Kabupaten Cirebon.

---

## 2. PANDUAN IDENTITAS VISUAL & TEMA UI/UX

### 2.1 Tema Utama: Transparent Frosted Glassmorphism (Tactile Interface)
Tema visual yang ditetapkan adalah **Transparent Glassmorphism** yang terang, jernih, dan fungsional:
- **Latar Belakang (*Backdrop Canvas*)**: Nuansa *Porcelain Frost / Light Ice Sky* (`#e8f3fa` ke `#d8e8f3`), tidak suram dan bukan abu-abu mati.
- **Kartu & Panel (*Glass Surfaces*)**: Efek kaca transparan (`rgba(255, 255, 255, 0.75)` s.d. `rgba(255, 255, 255, 0.90)`), dengan `backdrop-filter: blur(16px)`, border tipis semi-transparan (`border: 1.5px solid rgba(255, 255, 255, 0.8)`), dan *inner bevel highlight* halus (`inset 0 1px 1.5px #ffffff`).
- **Keterbacaan Tulisan (*High Contrast Legibility*)**: Seluruh teks judul dan isi menggunakan warna *Deep Gov Navy* (`#0f2647`) dan *Slate Charcoal* (`#1e293b`). Dilarang keras menggunakan teks abu-abu pudar di atas latar transparan.
- **Larangan Desain Generik AI**:
  - Dilarang menaruh emoji di setiap judul, tombol, atau tabel. Gunakan icon SVG inline (Heroicons / Lucide) yang proporsional (ukuran 16–20px).
  - Dilarang menggunakan gradasi neon ungu/pink semrawut.
  - Kartu harus memiliki hierarki struktural yang jelas, bukan sekadar tumpukan rounded card identik tanpa fungsi.

### 2.2 Desain Mobile-First & Responsive Breakpoint
Petugas Puskesos sering kali memverifikasi permohonan warga melalui ponsel cerdas di balai desa atau saat kunjungan lapangan ke rumah pasien:
- **Mobile (< 768px)**: Tampilan kartu daftar berkas satu kolom, tombol aksi ukuran sentuh minimum 44px, sticky drawer tombol aksi verifikasi di bagian bawah layar.
- **Tablet / Desktop ($\ge 768px$)**: Split view layar (kiri: detail data & formulir telaah, kanan: pratinjau dokumen/surat berdampingan).

---

## 3. ARSITEKTUR DATABASE & STATE MACHINE PENGAJUAN

### 3.1 Entitas & Relasi Terkait
- `users`: Akun petugas Puskesos (`role = 'puskesos'`).
- `admin_puskesos`: Detail data petugas (`user_id`, `desa_kelurahan_id`, `nama_lengkap`, `nomor_telepon`, `jabatan`).
- `desa_kelurahans`: Wilayah tugas (`nama_desa`, `kecamatan`, `kode_desa`, `nama_kuwu_lurah`, `jabatan_pejabat`, `nip_pejabat`).
- `pengajuans`: Master berkas (`user_id`, `desa_kelurahan_id`, `nomor_pengajuan`, `status`, `catatan_desa`, `is_urgent`).
- `dokumen_pengajuans`: Berkas unggahan warga (`jenis_dokumen`, `path_file`, `status_dokumen`, `catatan_dokumen`).
- `pemeriksaan_dokumens`: Riwayat periksa per dokumen (`dokumen_id`, `pemeriksa_id`, `status`, `catatan`).
- `surat_administrasis`: 3 dokumen resmi desa (`jenis_surat`, `nomor_surat`, `tanggal_surat`, `path_final`, `status`).
- `status_histories`: Audit trail status berkas (`pengajuan_id`, `status_lama`, `status_baru`, `catatan`, `changed_by`).

### 3.2 Alur State Machine Status Berkas di Tingkat Puskesos
```
                     [Masyarakat Submit]
                              │
                              ▼
                ┌───────────────────────────┐
                │ menunggu_verifikasi_desa  │
                └─────────────┬─────────────┘
                              │
             ┌────────────────┴────────────────┐
             ▼                                 ▼
   [Ada Dokumen Salah/Kurang]       [Seluruh Dokumen Valid]
             │                                 │
             ▼                                 ▼
    ┌─────────────────┐             ┌─────────────────────┐
    │ perbaikan_desa  │             │  proses_surat_desa  │
    └────────┬────────┘             └──────────┬──────────┘
             │                                 │
     (Warga Revisi)                 (Cetak/Upload 3 Surat)
             │                                 │
             └─────────────────►               ▼
                                    ┌─────────────────────┐
                                    │diteruskan_ke_dinsos │
                                    └─────────────────────┘
```

1. **`menunggu_verifikasi_desa`**: Berkas baru masuk dari warga desa bersangkutan. Muncul di antrean prioritas Admin Puskesos.
2. **`perbaikan_desa`**: Admin Puskesos mengembalikan berkas karena ada dokumen yang salah/buram/tidak sesuai, disertai alasan detail per item dokumen.
3. **`proses_surat_desa`**: Semua dokumen warga valid. Sistem mengizinkan Puskesos membuat 3 surat resmi desa.
4. **`diteruskan_ke_dinsos`**: Tiga surat desa sudah selesai dan disahkan, berkas resmi diserahkan ke Dinas Sosial Kabupaten Cirebon.

---

## 4. DAFTAR FITUR & SPESIFIKASI HALAMAN MODUL PUSKESOS

### 4.1 Halaman Dashboard Puskesos (`puskesos.dashboard`)
- **Route**: `GET /puskesos/dashboard`
- **Controller**: `App\Http\Controllers\Puskesos\DashboardController@index`
- **Komponen Tampilan**:
  1. *Header Banner Identitas Desa*: Menampilkan Nama Desa Binaan, Kecamatan, Nama Pejabat Kuwu/Lurah saat ini, dan status akun petugas.
  2. *Kartu Metrik Antrean*:
     - Permohonan Baru Masuk (`menunggu_verifikasi_desa`).
     - Kasus Mendesak / Gawat Darurat (`is_urgent = true`).
     - Dalam Proses Surat Desa (`proses_surat_desa`).
     - Berkas Menunggu Revisi Warga (`perbaikan_desa`).
     - Total Berkas Berhasil Diteruskan ke Dinsos.
  3. *Tabel Antrean Verifikasi Cepat*: Berkas terbaru dengan indikator badge tanggal masuk, nama pasien, rumah sakit tujuan, dan tombol langsung "Periksa Berkas".
  4. *Pintasan Operasional*: Tombol "Ajukan atas nama warga (bantuan pendaftaran langsung)" untuk warga miskin yang tidak memiliki ponsel pintar.

---

### 4.2 Halaman Daftar Pengajuan Wilayah (`puskesos.pengajuan.index`)
- **Route**: `GET /puskesos/pengajuan`
- **Filter & Parameter Pencarian**:
  - Kata Kunci: Nomor pengajuan, NIK pasien, nama pasien, nama rumah sakit.
  - Tab Status Cepat: `Semua`, `Perlu Diperiksa`, `Sedang Proses Surat`, `Menunggu Revisi Warga`, `Sudah di Dinsos`, `Rekomendasi Terbit`.
  - Filter Kasus Mendesak (*Urgent Only*).
- **Struktur Kolom Tabel**:
  1. No. Registrasi & Waktu Pengajuan.
  2. Identitas Pasien & Pemohon (Nama, NIK, Status Hubungan).
  3. Fasilitas Kesehatan (Nama RS, Ruang Rawat, Tgl Mulai Rawat).
  4. Status DTSEN & Desil Ekonomi.
  5. Status Berkas (Badge Kaca Transparan berwarna kontras).
  6. Aksi (Tombol "Buka Verifikasi").

---

### 4.3 Halaman Telaah & Verifikasi Dokumen (`puskesos.pengajuan.show`)
- **Route**: `GET /puskesos/pengajuan/{id}`
- **Fungsionalitas Utama**:
  1. **Ringkasan Data Pasien & Pemohon**: NIK, KK, Alamat RT/RW, Tanggal Mulai Rawat Inap, Keterangan Ekonomi.
  2. **Pemeriksaan Dokumen Persyaratan Interaktif**:
     Daftar seluruh dokumen yang diunggah warga:
     - KTP Pasien
     - Kartu Keluarga (KK)
     - Surat Rawat Inap RS
     - Foto Pasien di Ruang Rawat
     - Foto Tampak Depan Rumah
     - Bukti Tangkapan Layar DTSEN
     - Bukti Status Kepesertaan Bukan BPJS / Tunggakan
     - SPTM Pribadi (Khusus Desil 6–10 atau belum tahu desil)
     
     *Setiap dokumen memiliki kontrol aksi*:
     - Pratinjau Cepat (*Quick View Modal / In-page Zoom*).
     - Tombol Radio: **Valid / Diterima** ATAU **Perlu Perbaikan / Ditolak**.
     - Kolom Catatan Koreksi per item (Contoh: "Foto KTP buram dan terpotong di bagian NIK, mohon foto ulang lebih jelas").
  3. **Keputusan Verifikasi Desa**:
     - *Jika Semua Valid*: Tombol "Setujui Dokumen & Lanjut ke Pembuatan Surat Desa". Status pengajuan berubah menjadi `proses_surat_desa`.
     - *Jika Ada Yang Ditolak*: Tombol "Kirim Catatan Perbaikan ke Warga". Status berubah menjadi `perbaikan_desa`. Pemohon akan melihat instruksi perbaikan dokumen di portal masyarakat.

---

### 4.4 Halaman Penerbitan 3 Surat Administrasi Desa (`puskesos.surat.create` / `index`)
- **Route**: `GET /puskesos/pengajuan/{id}/surat` & `POST /puskesos/pengajuan/{id}/surat/generate`
- **Aturan Pembuatan 3 Dokumen Wajib Desa**:
  1. **Surat Permohonan Rekomendasi JAMKESDA dari Desa ke Kepala Dinas Sosial**:
     - Memuat kop surat resmi desa, nomor surat desa, data pasien, dan permohonan jaminan.
  2. **Surat Keterangan Tidak Mampu (SKTM) Desa**:
     - Memuat identitas kepala keluarga, desil sosial, dan pernyataan ketidakmampuan biaya pengobatan.
  3. **Surat Pernyataan Tanggung Jawab Mutlak (SPTJM) Kuwu / Lurah**:
     - Pernyataan mutlak integritas pejabat Kuwu bermaterai Rp 10.000 atas kebenaran kondisi ekonomi warganya.
- **Mekanisme Penerbitan**:
  - *Otomatisasi Draft*: Sistem menyusun draf PDF menggunakan data permohonan yang sudah divalidasi.
  - *Nomor Surat*: Admin Puskesos memasukkan nomor surat register buku agenda desa.
  - *Penandatanganan*: Draf dicetak untuk ditandatangani dan dicap basah oleh Kuwu/Lurah, kemudian Admin Puskesos mengunggah scan surat resmi yang telah dicap.
  - *Tombol Final*: "Teruskan Berkas Lengkap ke Dinas Sosial". Status berubah menjadi `diteruskan_ke_dinsos`.

---

### 4.5 Fitur Bantuan Pendaftaran Warga Langsung (*On-the-spot Register*)
- **Route**: `GET /puskesos/pendaftaran-bantuan/create`
- **Tujuan**: Membantu warga rentan/lansia yang tidak memiliki ponsel/akses internet untuk mendaftar langsung di balai desa.
- **Alur**: Admin Puskesos mengisikan data pemohon, data pasien, memilih status DTSEN, mengunggah berkas fisik yang dibawa warga, dan secara otomatis langsung masuk tahap verifikasi desa tanpa menunggu draft masyarakat.

---

## 5. PERSYARATAN TEKNIS & INTEGRASI KODE

1. **Middleware & Hak Akses**:
   ```php
   Route::middleware(['auth', 'role:puskesos'])->prefix('puskesos')->name('puskesos.')->group(...)
   ```
2. **Scope Data Wilayah Wajib**:
   Setiap kueri query Eloquent pengajuan pada modul ini **wajib** disaring berdasarkan desa tugas petugas yang sedang login:
   ```php
   $desaId = auth()->user()->adminPuskesos->desa_kelurahan_id;
   $pengajuan = Pengajuan::where('desa_kelurahan_id', $desaId)->findOrFail($id);
   ```
3. **Pencatatan Audit Trail Otomatis**:
   Setiap perubahan status dan verifikasi dokumen harus mencatat entri baru ke `StatusHistory` dan `AktivitasLog` untuk akuntabilitas hukum.

---

## 6. DEFINITION OF DONE (DOD) PUSKESOS
- [ ] Admin Puskesos hanya bisa melihat dan memproses data dari desa tugasnya sendiri.
- [ ] Formulir verifikasi dokumen dapat menyimpan status persetujuan per item berkas beserta catatan perbaikan.
- [ ] Fitur pembuatan 3 surat desa (Permohonan Kuwu, SKTM, SPTJM) terintegrasi template dinamis PDF.
- [ ] Desain Glassmorphism transparan terang teraplikasi konsisten dengan teks berbobot kontras tinggi dan sepenuhnya bebas dari elemen dekoratif AI yang tidak perlu.
- [ ] Responsif sempurna pada layar mobile 375px s.d. desktop 1440px.
