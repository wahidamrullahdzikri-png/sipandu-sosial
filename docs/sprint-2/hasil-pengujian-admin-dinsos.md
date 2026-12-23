# Hasil Pengujian Browser Admin Dinsos — Sprint 2

> **Aplikasi:** SIPANDU SOSIAL (Modul Admin Dinsos / LINJAMSOS)  
> **PIC Pengembang:** Asyifa Lutfi Maulana (Developer 2)  
> **URL Pengujian:** `http://127.0.0.1:8001`  
> **Database Pengujian:** `sipandu_sosial_testing` *(terisolasi dari database utama `sipandu_sosial`)*  
> **Tanggal Pengujian:** 20 Desember 2026  
> **Browser:** Google Chrome (terhubung melalui remote debugging port `9222`)  
> **Catatan Keamanan:** Tidak ada password/kredensial yang ditampilkan pada dokumen maupun screenshot. Tidak ada source code, konfigurasi, akun pengguna, maupun baris database yang diubah selama sesi pengujian ini.

---

## Ringkasan Eksekusi (TC-01 s.d. TC-20)

| Status | Jumlah | Daftar ID Test Case |
|---|---|---|
| **PASS** | **7** | `TC-01`, `TC-02`, `TC-03`, `TC-06`, `TC-13`, `TC-15`, `TC-17` |
| **FAIL** | **10** | `TC-04`, `TC-05`, `TC-07`, `TC-08`, `TC-09`, `TC-14`, `TC-16`, `TC-18`, `TC-19`, `TC-20` |
| **BLOCKED** | **3** | `TC-10`, `TC-11`, `TC-12` *(ditahan sesuai instruksi untuk tidak memodifikasi database pada sesi ini)* |
| **Total** | **20** | **`TC-01` s.d. `TC-20`** |

> **Catatan Bukti Tambahan:** Halaman `/login` juga didokumentasikan pada `TC-00-login.png` (`200 OK`, tanpa error console/network).  
> **Lokasi Screenshot Bukti:** `docs/sprint-2/screenshots-pengujian/admin-dinsos/` (**19 file PNG** hasil tangkapan langsung dari Chrome).

---

## Tabel Lengkap Hasil Pengujian (`TC-01` s.d. `TC-20`)

### TC-01 — Autentikasi & Login Admin Dinsos
- **Nama Fitur:** Autentikasi & Akses (`POST /login` → `/dinsos/dashboard`)
- **Langkah Pengujian:**
  1. Buka `http://127.0.0.1:8001/login`.
  2. Pengguna masuk langsung di Chrome menggunakan akun uji `dinsos` (kredensial tidak direkam di chat/screenshot).
  3. Verifikasi pengalihan ke `/dinsos/dashboard` dan identitas petugas pada header.
- **Hasil yang Diharapkan:** Redirect ke `/dinsos/dashboard`, menampilkan nama petugas & NIP dari `admin_dinsos`.
- **Hasil Aktual:** Redirect berhasil ke `http://127.0.0.1:8001/dinsos/dashboard` (`HTTP 200`). Header menampilkan `VERIFIKATOR LINJAMSOS`, nama `Admin Dinas Sosial`, dan `NIP: 197001012000011001`. *(Catatan minor: tanggal pada ribbon header tampil berbahasa Inggris: `20 DECEMBER 2026` karena `APP_LOCALE=en`.)*
- **Status:** **PASS**
- **Screenshot Bukti:** `TC-00-login.png`, `TC-01-03-dashboard.png`
- **Keterangan Bug:** Catatan minor lokalisasi (`APP_LOCALE=en`).

---

### TC-02 — Hak Akses (RBAC): Akun Non-Dinsos ke `/dinsos/dashboard`
- **Nama Fitur:** Middleware Otorisasi `role:dinsos`
- **Langkah Pengujian:**
  1. Dalam kondisi login sebagai akun `puskesos` (Admin Desa `Arjawinangun`).
  2. Akses langsung URL `http://127.0.0.1:8001/dinsos/dashboard`.
- **Hasil yang Diharapkan:** HTTP `403` dengan pesan *"Anda tidak memiliki akses ke halaman ini."*
- **Hasil Aktual:** Mengembalikan **`HTTP 403 Forbidden`**, judul halaman `Forbidden`, heading `403`, pesan `Anda tidak memiliki akses ke halaman ini.` Console menampilkan 1 error `403 (Forbidden)` yang memang diharapkan.
- **Status:** **PASS**
- **Screenshot Bukti:** `TC-02.png`
- **Keterangan Bug:** Tidak ada bug. *(Catatan minor data seeder: label nama akun `puskesos` tertulis `Admin Puskesos Suranenggala` namun desa yang ditugaskan adalah `Arjawinangun`, `Kec. Arjawinangun`.)*

---

### TC-03 — Dashboard Linjamsos (Meja Redaksi)
- **Nama Fitur:** Meja Redaksi / Dashboard (`GET /dinsos/dashboard`)
- **Langkah Pengujian:**
  1. Buka `/dinsos/dashboard` sebagai `dinsos`.
  2. Periksa 5 kartu statistik, daftar berkas prioritas masuk, distribusi RS, dan putusan sidang terakhir.
- **Hasil yang Diharapkan:** Seluruh metrik, tabel prioritas (urgent di atas), top RS, dan putusan terakhir tampil tanpa error.
- **Hasil Aktual:** `HTTP 200`. 5 kartu angka tampil: Berkas Masuk Kabupaten `2`, Kedaruratan (Urgent) `1`, Rekomendasi Terbit `2`, Perbaikan Desa `0`, Tidak Memenuhi Syarat `1`. Tabel prioritas menempatkan `JMK-UJI2-0005` (badge merah `URGENT`) di urutan pertama, diikuti `JMK-UJI2-0006`. Distribusi RS tampil: Gunung Jati `2`, Waled `2`, Mitra Plumbon `1`, Ciremai `1`, Arjawinangun `1`. Putusan terakhir: `0007` (`DISETUJUI`), `0009` (`DITOLAK`), `0008` (`SELESAI`, `460 / UJI-001 / LINJAMSOS / XII / 2026`).
- **Status:** **PASS**
- **Screenshot Bukti:** `TC-01-03-dashboard.png`
- **Keterangan Bug (Minor):**
  - Kartu **`REKOMENDASI TERBIT`** menampilkan `2` karena ikut menghitung status `disetujui` (`JMK-UJI2-0007`) yang belum memiliki surat rekomendasi terbit.
  - Teks waktu/bulan berbahasa Inggris (`December 2026`, `32 minutes ago`).
  - Minor layout wrap: `1 Pasien` terlipat 2 baris, badge `SELESAI (REKOMENDASI TERBIT)` terlipat 3 baris, `JMK-UJI2-0005` terlipat 2 baris.

---

### TC-04 — Daftar & Filter Pemeriksaan Berkas Masuk
- **Nama Fitur:** Pemeriksaan Berkas Masuk (`GET /dinsos/pengajuan`)
- **Langkah Pengujian:**
  1. Buka `/dinsos/pengajuan`.
  2. Uji pencarian kata kunci `UJI-SPRINT2`, centang `HANYA KASUS KEDARURATAN (URGENT ONLY)`, uji filter `status=menunggu_verifikasi`, cek tautan `EKSPOR CSV DATA`, lalu klik `Reset Filter`.
- **Hasil yang Diharapkan:** Tabel dan badge tampil rapi, filter bekerja akurat, opsi filter lengkap, tombol ekspor mengikuti filter, dan Reset Filter mengembalikan daftar penuh.
- **Hasil Aktual:** `HTTP 200`, `TOTAL: 9 BERKAS` (`draft` `0001` dikecualikan; `menunggu_verifikasi_desa` `0002` & `0010` ikut tampil). Filter `q=UJI-SPRINT2&urgent_only=1` berhasil auto-submit dan menyaring menjadi `TOTAL: 2 BERKAS` (`0002`, `0005`). Filter `status=menunggu_verifikasi` mengembalikan 2 berkas (`0005`, `0006`). `Reset Filter` kembali ke `/dinsos/pengajuan`.
- **Status:** **FAIL**
- **Screenshot Bukti:** `TC-04-pengajuan.png`, `TC-04-pengajuan-filter.png`
- **Keterangan Bug:**
  1. **CSS Hilang:** Class `.table-editorial` tidak didefinisikan di `layouts/dinsos.blade.php` — tabel tampil polos tanpa background header, tanpa border, tanpa padding, dan kolom `Aksi Redaksi` mepet/terpotong di kanan.
  2. **CSS Badge Hilang:** `.urgent-flag-stamp` tampil sebagai teks polos `URGENT` (tanpa kotak merah).
  3. **Filter tidak meneruskan ke Ekspor CSV:** Tautan `EKSPOR CSV DATA` tetap mengarah ke `/dinsos/laporan/export-csv` tanpa parameter filter aktif.
  4. **Filter belum lengkap di UI:** Tidak ada filter `desa_id` maupun rentang tanggal (`tanggal_mulai`/`tanggal_akhir`) meski tersedia di controller; dropdown status tidak mencakup `menunggu_verifikasi_desa`, `proses_surat_desa`, atau `disetujui`.
  5. **Aksesibilitas (console):** `No label associated with a form field (count: 5)`.

---

### TC-05 — Detail Telaah Yuridis Berkas
- **Nama Fitur:** Lembar Telaah Yuridis (`GET /dinsos/pengajuan/{id}`)
- **Langkah Pengujian:**
  1. Buka `Buka Telaah` untuk `JMK-UJI2-0005` (`/dinsos/pengajuan/5`).
  2. Periksa informasi identitas, tabel audit silang, DTSEN, catatan desa, keberadaan timeline riwayat, serta perpindahan antara Tab 1 (Berkas Warga Pemohon) dan Tab 2 (Berkas Legalitas Desa).
- **Hasil yang Diharapkan:** Seluruh informasi, badge, dan tab dokumen tampil lengkap & rapi termasuk riwayat perubahan status.
- **Hasil Aktual:** `HTTP 200`. Audit silang tampil lengkap (`Desil 1 (Prioritas DTSEN 1-5)`, catatan desa tampil). Perpindahan Tab 1 (7 dokumen warga) dan Tab 2 (3 surat desa: `440/UJI-005/PERMOHONAN/XII/2026`, `441/UJI-005/SKTM/XII/2026`, `442/UJI-005/SPTJM/XII/2026`) berfungsi normal.
- **Status:** **FAIL**
- **Screenshot Bukti:** `TC-05a-detail-tab1.png`, `TC-05b-detail-tab2.png`
- **Keterangan Bug:**
  1. **CSS Badge Hilang:** `KASUS KEDARURATAN (URGENT)` tampil sebagai teks polos tanpa background merah.
  2. **Timeline tidak dirender:** Controller melakukan eager-load `statusHistories.user`, namun view `dinsos/pengajuan/show.blade.php` tidak menampilkannya.
  3. **Lokalisasi:** Tanggal lahir tampil berbahasa Inggris (`Cirebon, 10 May 1950`).
  4. **Aksesibilitas (console):** `No label associated with a form field (count: 2)`.

---

### TC-06 — Detail Pengajuan ID Tidak Ditemukan (Negatif)
- **Nama Fitur:** Penanganan 404 (`GET /dinsos/pengajuan/{id}`)
- **Langkah Pengujian:** Akses `http://127.0.0.1:8001/dinsos/pengajuan/999999`.
- **Hasil yang Diharapkan:** HTTP `404 Not Found`.
- **Hasil Aktual:** Mengembalikan **`HTTP 404 Not Found`** dengan halaman error standar Laravel. Console mencatat 1 error `404` yang memang diharapkan.
- **Status:** **PASS**
- **Screenshot Bukti:** `TC-06-not-found.png`
- **Keterangan Bug:** Tidak ada bug.

---

### TC-07 — Buka Lampiran Dokumen Warga dari Tab 1
- **Nama Fitur:** Akses Lampiran Warga oleh Admin Dinsos (`Buka Lampiran`)
- **Langkah Pengujian:** Dari `/dinsos/pengajuan/5` Tab 1, klik/buka tautan **`Buka Lampiran`** (`/masyarakat/dokumen/29/view`).
- **Hasil yang Diharapkan:** Admin Dinsos dapat melihat/mengunduh dokumen persyaratan warga.
- **Hasil Aktual:** Mengembalikan **`HTTP 403 Forbidden`** dengan pesan *"Anda tidak memiliki akses ke halaman ini."*
- **Status:** **FAIL (CRITICAL BUG)**
- **Screenshot Bukti:** `TC-07-403-dokumen-warga.png`
- **Keterangan Bug:** Route `masyarakat.dokumen.show` berada di dalam middleware `role:masyarakat` (`routes/masyarakat.php:10,24`), sehingga `RoleMiddleware` memblokir Admin Dinsos sebelum masuk ke `Masyarakat\DokumenController`. **Memblokir tugas verifikasi utama Admin Dinsos.**

---

### TC-08 — Lihat Lembaran Surat Desa dari Tab 2
- **Nama Fitur:** Akses Pratinjau 3 Surat Legalitas Desa oleh Admin Dinsos (`Lihat Lembaran`)
- **Langkah Pengujian:** Dari `/dinsos/pengajuan/5` Tab 2, klik/buka tautan **`Lihat Lembaran`** (`/puskesos/pengajuan/5/surat/preview/surat_permohonan`).
- **Hasil yang Diharapkan:** Admin Dinsos dapat meninjau lembaran surat permohonan, SKTM, dan SPTJM desa.
- **Hasil Aktual:** Mengembalikan **`HTTP 403 Forbidden`** dengan pesan *"Anda tidak memiliki akses ke halaman ini."*
- **Status:** **FAIL (CRITICAL BUG)**
- **Screenshot Bukti:** `TC-08-403-surat-desa.png`
- **Keterangan Bug:** Route `puskesos.surat.preview` berada di dalam middleware `role:puskesos` (`routes/puskesos.php:12,27`), sehingga `RoleMiddleware` memblokir Admin Dinsos. **Memblokir audit legalitas surat desa.**

---

### TC-09 — Validasi Sidang Putusan Tolak Tanpa Alasan (Negatif)
- **Nama Fitur:** Validasi Putusan Verifikasi (`POST /dinsos/pengajuan/{id}/putusan`)
- **Langkah Pengujian:**
  1. Buka `/dinsos/pengajuan/6` (`JMK-UJI2-0006`, status `diteruskan_ke_dinsos`).
  2. Pilih radio `PILIHAN 3: TOLAK PERMOHONAN` (muncul kolom `fieldAlasanPenolakan`).
  3. Kosongkan `alasan_penolakan`, lalu klik `Tetapkan Putusan Sidang Verifikasi`.
- **Hasil yang Diharapkan:** Validasi gagal, tampil pesan koreksi berbahasa Indonesia, status berkas tidak berubah, dan pilihan form pengguna tetap terjaga.
- **Hasil Aktual:** Validasi server **berhasil menolak** submit dan status tetap `DITERUSKAN KE DINSOS` (tidak mengubah DB). Namun:
  - Pesan error berbahasa Inggris: `The alasan penolakan field is required when putusan is tolak.`
  - Setelah redirect kembali, pilihan radio **ter-reset ke `PILIHAN 1: SETUJUI`** dan textarea `fieldAlasanPenolakan` kembali tersembunyi.
- **Status:** **FAIL** *(bug UX & pesan bahasa Inggris; validasi backend sendiri berjalan)*
- **Screenshot Bukti:** `TC-09-validasi-tolak.png`
- **Keterangan Bug:** Form tidak memulihkan `old('putusan')` saat gagal validasi dan tidak memiliki pesan validasi kustom berbahasa Indonesia.

---

### TC-10 — Sidang Putusan Tolak dengan Alasan Valid (Positif)
- **Nama Fitur:** Putusan Tolak (`POST /dinsos/pengajuan/{id}/putusan`)
- **Langkah Pengujian:** Tidak dijalankan (akan mengubah status baris `JMK-UJI2-0006` di database).
- **Hasil yang Diharapkan:** Status berubah menjadi `ditolak`, `alasan_penolakan` tersimpan, tercatat di `status_histories` & `aktivitas_logs`.
- **Hasil Aktual:** **Belum dijalankan** untuk mematuhi instruksi *"Jangan mengubah source code atau database."*
- **Status:** **BLOCKED**
- **Screenshot Bukti:** —
- **Keterangan Bug:** Menunggu persetujuan pengguna untuk menjalankan aksi tulis (POST) pada `sipandu_sosial_testing`.

---

### TC-11 — Sidang Putusan Kembalikan ke Desa / Perbaikan (Positif)
- **Nama Fitur:** Putusan Perbaikan (`POST /dinsos/pengajuan/{id}/putusan`)
- **Langkah Pengujian:** Tidak dijalankan (akan mengubah status baris di database).
- **Hasil yang Diharapkan:** Status berubah menjadi `perbaikan_dinsos`, catatan tersimpan dan tampil pada sisi desa.
- **Hasil Aktual:** **Belum dijalankan** untuk mematuhi instruksi *"Jangan mengubah source code atau database."*
- **Status:** **BLOCKED**
- **Screenshot Bukti:** —
- **Keterangan Bug:** Menunggu persetujuan pengguna untuk menjalankan aksi tulis (POST) pada `sipandu_sosial_testing`.

---

### TC-12 — Persetujuan & Penerbitan Surat Rekomendasi (Positif)
- **Nama Fitur:** Putusan Setuju & Terbit Rekomendasi (`POST /dinsos/pengajuan/{id}/rekomendasi`)
- **Langkah Pengujian:** Tidak dijalankan (akan mengubah status pengajuan & membuat record `surat_rekomendasis` baru).
- **Hasil yang Diharapkan:** Redirect ke halaman preview rekomendasi, status menjadi `selesai`, `tanggal_selesai` terisi.
- **Hasil Aktual:** **Belum dijalankan** untuk mematuhi instruksi *"Jangan mengubah source code atau database."* *(Catatan audit kode: `pejabat_nama`/`nip`/`pangkat` yang diedit di form tidak disimpan ke DB karena kolom tidak ada di `surat_rekomendasis`.)*
- **Status:** **BLOCKED**
- **Screenshot Bukti:** —
- **Keterangan Bug:** Menunggu persetujuan pengguna untuk menjalankan aksi tulis (POST) pada `sipandu_sosial_testing`.

---

### TC-13 — Form Surat Rekomendasi & Validasi Negatif
- **Nama Fitur:** Form Penetapan Register Surat Rekomendasi (`GET /dinsos/pengajuan/{id}/rekomendasi`)
- **Langkah Pengujian:**
  1. Buka `/dinsos/pengajuan/7/rekomendasi` (`JMK-UJI2-0007`, status `disetujui`).
  2. Periksa nilai default form (`nomor_surat`, `tanggal_surat`, `pejabat_nama`, `pejabat_nip`, `pejabat_pangkat`).
  3. Kosongkan `nomor_surat` lalu klik `Sahkan & Terbitkan Surat Rekomendasi`.
- **Hasil yang Diharapkan:** Nilai default pejabat sesuai `Drs. HAFIDZ ISWAHYUDI, M.Si.` / `19711017 199101 1 003`, dan submit nomor kosong ditolak.
- **Hasil Aktual:** `HTTP 200`. Default sesuai: `nomor_surat = 460 / 002 / LINJAMSOS / XII / 2026`, `tanggal_surat = 2026-12-20`, `pejabat_nama = Drs. HAFIDZ ISWAHYUDI, M.Si.`, `pejabat_nip = 19711017 199101 1 003`, `pejabat_pangkat = Pembina Utama Muda`. Submit dengan `nomor_surat` kosong dicegah oleh validasi HTML5 `required` (`Please fill out this field.`). Tidak ada data DB yang berubah.
- **Status:** **PASS**
- **Screenshot Bukti:** `TC-13-form-rekomendasi.png`
- **Keterangan Bug (Minor):** Informasi `$suratDesa` yang dikirim controller tidak ditampilkan di form; console mencatat `No label associated with a form field (count: 6)`.

---

### TC-14 — Pratinjau & Cetak Surat Rekomendasi Format A4
- **Nama Fitur:** Preview Surat Rekomendasi (`GET /dinsos/rekomendasi/1/preview`)
- **Langkah Pengujian:**
  1. Buka `/dinsos/rekomendasi/1/preview` (`JMK-UJI2-0008`, `460 / UJI-001 / LINJAMSOS / XII / 2026`).
  2. Periksa logo, gambar TTE BsrE, kop surat, 10 baris data pasien/KK, pejabat penandatangan, tombol aksi, dan tautan `Uji Verifikasi Publik`.
- **Hasil yang Diharapkan:** Seluruh elemen sesuai template `jamkesda.docx`, data rapi tanpa duplikasi, dan tautan validasi benar.
- **Hasil Aktual:** `HTTP 200`. Logo (`logo_cirebon.png`) dan gambar TTE (`tte_bsre.png`) tampil. Kop: `Jln. Sunan Drajat No. 16 Telp./Fax. (0231) 321728 SUMBER`. Pejabat: `Drs. HAFIDZ ISWAHYUDI, M.Si.` / `Pembina Utama Muda NIP. 19711017 199101 1 003`. Namun ditemukan beberapa cacat data/tampilan.
- **Status:** **FAIL**
- **Screenshot Bukti:** `TC-14-preview-rekomendasi.png`
- **Keterangan Bug:**
  1. **Double-encoding URL:** Tautan `UJI VERIFIKASI PUBLIK` ter-encode ganda menjadi `460+%252F+UJI-001+%252F+LINJAMSOS+%252F+XII+%252F+2026` (karena `route(..., urlencode(...))` melakukan encode kedua kalinya).
  2. **Duplikasi RT/RW pada Alamat:** Tampil `Blok Pengujian RT 001 / RW 002 (Data Fiktif) RT 001 / RW 002 Desa Arjawinangun Kec. Arjawinangun`.
  3. **Hardcoded Tujuan & Fallback:** Baris tujuan tertulis `di S U M B E R` meskipun RS tujuan adalah `RSUD Gunung Jati Cirebon` (Kota Cirebon); `Pekerjaan` pasien/KK menggunakan fallback statis (`Belum/Tidak Bekerja` / `Buruh Harian Lepas`).
  4. **Lokalisasi & Wrapping:** Bulan tampil Inggris (`20 December 2026`, `10 August 1988`); teks NIP terlipat di dua baris (`19711017 199101` / `1 003`).
  5. **Temuan terkait di `/dinsos/pengajuan/8`:** Panel formulir `Sidang Putusan` tetap aktif/dapat diubah walau status berkas sudah `SELESAI (REKOMENDASI TERBIT)`.

---

### TC-15 — Unduh Surat Rekomendasi Word (`.docx`)
- **Nama Fitur:** Download DOCX (`GET /dinsos/rekomendasi/1/unduh-docx`)
- **Langkah Pengujian:** Klik / picu permintaan unduh ke `/dinsos/rekomendasi/1/unduh-docx` dan periksa header respons jaringan melalui DevTools.
- **Hasil yang Diharapkan:** Respons `200 OK` dengan tipe MIME `.docx` dan nama file sesuai nomor surat.
- **Hasil Aktual:** Respons **`HTTP 200`**, `Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document`, `Content-Disposition: attachment; filename=Surat_Rekomendasi_JAMKESDA_460___UJI-001___LINJAMSOS___XII___2026.docx`, `Content-Length: 28778` byte. *(Catatan: pembukaan isi visual file `.docx` di Microsoft Word / LibreOffice belum dilakukan secara manual.)*
- **Status:** **PASS** *(verifikasi respons unduhan browser)*
- **Screenshot Bukti:** *(unduhan file biner — tidak ada halaman tampilan browser)*
- **Keterangan Bug:** Disarankan tetap uji buka file hasil unduhan di MS Word / LibreOffice dan uji data dengan karakter `&` (risiko XML unescaped dari audit kode).

---

### TC-16 — Verifikasi Publik Rekomendasi Valid (Tanpa Login / Publik)
- **Nama Fitur:** Validasi Keaslian Publik (`GET /verifikasi-rekomendasi/{nomor}`)
- **Langkah Pengujian:** Buka URL dari tombol `Uji Verifikasi Publik` untuk `460 / UJI-001 / LINJAMSOS / XII / 2026`.
- **Hasil yang Diharapkan:** Badge hijau *"DOKUMEN RESMI TERDAFTAR & SAH"* dengan informasi ringkas yang aman bagi privasi publik.
- **Hasil Aktual:** `HTTP 200`. Badge hijau `DOKUMEN RESMI TERDAFTAR & SAH` tampil dan data cocok walaupun URL ter-double-encode (`%252F`). **Namun halaman publik menampilkan NIK penuh 16 digit (`3209991008880008`) tanpa masking.** *(Selain itu tanggal terbit tampil Inggris: `20 December 2026`.)*
- **Status:** **FAIL (PRIVACY / PII DEFECT)**
- **Screenshot Bukti:** `TC-16-verifikasi-publik-valid.png`
- **Keterangan Bug:** Paparan data pribadi sensitif (NIK penuh) pada endpoint publik tanpa autentikasi atau masking (mis. `320999******0008`). Perlu juga pengujian ulang di Apache/Laragon (`AllowEncodedSlashes`).

---

### TC-17 — Verifikasi Publik Nomor Tidak Terdaftar (Negatif)
- **Nama Fitur:** Validasi Keaslian Publik (`GET /verifikasi-rekomendasi/{nomor}`)
- **Langkah Pengujian:** Buka `http://127.0.0.1:8001/verifikasi-rekomendasi/460%20%2F%20000%20%2F%20FIKTIF%20%2F%202026`.
- **Hasil yang Diharapkan:** Badge merah *"NOMOR REKOMENDASI TIDAK DITEMUKAN"*.
- **Hasil Aktual:** `HTTP 200`, tampil badge merah `✕ NOMOR REKOMENDASI TIDAK DITEMUKAN` dengan nomor yang di-echo rapi: `460 / 000 / FIKTIF / 2026`.
- **Status:** **PASS**
- **Screenshot Bukti:** `TC-17-verifikasi-publik-invalid.png`
- **Keterangan Bug:** Tidak ada bug.

---

### TC-18 — Rekapitulasi & Laporan Eksekutif
- **Nama Fitur:** Laporan Rekapitulasi (`GET /dinsos/laporan`)
- **Langkah Pengujian:** Buka `/dinsos/laporan`, uji 4 pill periode (`hari_ini`, `minggu_ini`, `bulan_ini`, `tahun_ini`), periksa tampilan tabel kecamatan & RS, serta tautan ekspor/cetak.
- **Hasil yang Diharapkan:** Statistik & 2 tabel rekapitulasi terformat rapi dan akurat sesuai periode.
- **Hasil Aktual:** `HTTP 200`. Keempat pill periode memperbarui parameter `?periode=` pada tautan ekspor & cetak. Nilai `Total: 9`, `Rekomendasi Terbit: 2`, `Urgent: 2`, `Perbaikan: 0`, `Ditolak: 1`.
- **Status:** **FAIL**
- **Screenshot Bukti:** `TC-18-laporan.png`
- **Keterangan Bug:**
  1. **CSS Hilang:** Kedua tabel `.table-editorial` (`REKAPITULASI 40 KECAMATAN` & `REKAPITULASI RUMAH SAKIT RUJUKAN`) tampil polos tanpa border, padding, atau background header (judul kolom saling menempel).
  2. **Akurasi Angka:** `REKOMENDASI TERBIT` menghitung status `disetujui` (`RS Mitra Plumbon` menampilkan `1 TERBIT` padahal `JMK-UJI2-0007` belum punya surat rekomendasi).
  3. **Filter Kustom Tidak Ada:** Controller mendukung `periode=kustom` (`start_date`/`end_date`), tetapi UI tidak menyediakan date picker kustom.

---

### TC-19 — Ekspor CSV & Cetak Broadsheet Laporan
- **Nama Fitur:** Ekspor CSV (`GET /dinsos/laporan/export-csv`) & Cetak Laporan (`GET /dinsos/laporan/cetak`)
- **Langkah Pengujian:**
  1. Picu unduhan `Ekspor File CSV Data` untuk `periode=tahun_ini` dan cek header respons.
  2. Buka `/dinsos/laporan/cetak?periode=tahun_ini`.
- **Hasil yang Diharapkan:** CSV terunduh UTF-8; halaman cetak menampilkan tabel lengkap & kop resmi yang konsisten dengan Dinas Sosial.
- **Hasil Aktual:**
  - **CSV:** `HTTP 200`, `Content-Type: text/csv; charset=UTF-8`, `Content-Disposition: attachment; filename="Laporan_Rekapitulasi_JAMKESDA_20261220_141259.csv"`.
  - **Cetak Broadsheet:** `HTTP 200`, tabel berbingkai rapi menampilkan 9 baris (draft `0001` dikecualikan), tanda tangan `Drs. HAFIDZ ISWAHYUDI, M.Si.` / `Pembina Utama Muda NIP. 19711017 199101 1 003`.
- **Status:** **FAIL**
- **Screenshot Bukti:** `TC-19-cetak-laporan.png`
- **Keterangan Bug:**
  1. **Inkonsistensi Kop Surat:** Halaman cetak laporan mencantumkan **`Jl. Sunan Drajat No. 1 Sumber • Telp: (0231) 321053`** (tanpa logo), berbeda dengan template resmi `jamkesda.docx` / preview surat rekomendasi (**`Jln. Sunan Drajat No. 16 Telp./Fax. (0231) 321728 SUMBER`**).
  2. **Tahun Hardcoded:** Judul tertulis `TAHUN 2026` statis.

---

### TC-20 — Risalah Sidang & Audit Trail Kabupaten
- **Nama Fitur:** Riwayat & Audit Trail (`GET /dinsos/riwayat`)
- **Langkah Pengujian:** Buka `/dinsos/riwayat`, amati tampilan tabel & jenis status yang tampil, lalu cari `JMK-UJI2-0008`.
- **Hasil yang Diharapkan:** Tabel rapi dengan riwayat putusan tingkat kabupaten dan pencarian berfungsi.
- **Hasil Aktual:** `HTTP 200`. Pencarian `JMK-UJI2-0008` berhasil menyaring menjadi 1 baris.
- **Status:** **FAIL**
- **Screenshot Bukti:** `TC-20-riwayat.png`, `TC-20-riwayat-search.png`
- **Keterangan Bug:**
  1. **CSS Hilang:** Tabel `.table-editorial` tampil polos tanpa padding, border, atau background header (teks menempel pada batas badge).
  2. **Cakupan Data Berlebihan:** Entri status **`DRAFT`** (`JMK-UJI2-0001`) serta seluruh aktivitas tingkat desa/warga (`0002`, `0003`, `0004`, `0010`) ikut tampil pada risalah sidang kabupaten.

---

## Ringkasan Prioritas Bug Ditemukan

| Prioritas | TC Terkait | Ringkasan Bug |
|---|---|---|
| **KRITIS** | `TC-07`, `TC-08` | Konflik `RoleMiddleware` menyebabkan Admin Dinsos menerima **HTTP `403 Forbidden`** saat membuka lampiran warga maupun lembaran surat desa. |
| **TINGGI** | `TC-16` | Halaman verifikasi publik mengekspos **NIK lengkap 16 digit** tanpa masking (risiko privasi/PII). |
| **TINGGI** | `TC-04`, `TC-05`, `TC-18`, `TC-20` | Class CSS `.table-editorial` dan `.urgent-flag-stamp` tidak dimuat di `layouts/dinsos.blade.php` sehingga tabel & badge rusak di 4 halaman. |
| **SEDANG** | `TC-03`, `TC-18` | Metrik `REKOMENDASI TERBIT` menghitung status `disetujui` yang belum memiliki surat rekomendasi terbit. |
| **SEDANG** | `TC-14`, `TC-19` | Inkonsistensi kop surat laporan (`No. 1 / 321053`) vs rekomendasi (`No. 16 / 321728`), duplikasi RT/RW pada alamat surat rekomendasi, double-encoding `%252F` tautan verifikasi publik, hardcoded `di S U M B E R`, dan form `Sidang Putusan` tetap aktif pada status `selesai`. |
| **SEDANG** | `TC-04`, `TC-05`, `TC-09`, `TC-20` | `EKSPOR CSV DATA` tidak meneruskan filter aktif; `statusHistories` tidak dirender di halaman detail; gagal validasi tolak mereset radio ke `setuju`; `draft` tampil di `/dinsos/riwayat`. |
| **RENDAH** | `TC-01`, `TC-03`, `TC-05`, `TC-09`, `TC-14`, `TC-16` | Lokalisasi Bahasa Inggris (`APP_LOCALE=en`) pada tanggal/bulan, `diffForHumans()`, dan pesan validasi; peringatan aksesibilitas `<label>` pada form filter/telaah/rekomendasi. |

---

## Catatan Tindak Lanjut
1. Pengujian `TC-10`, `TC-11`, dan `TC-12` dapat dijalankan setelah Anda menyetujui eksekusi aksi tulis (POST) pada database pengujian `sipandu_sosial_testing`.
2. Seluruh perbaikan kode belum dilakukan sesuai aturan pengujian (*temukan & dokumentasikan dahulu, jangan diubah sebelum diminta*).
3. Disarankan menguji ulang URL `/verifikasi-rekomendasi/{nomor}` di web server Apache/Laragon setelah perbaikan double-encoding tautan.
