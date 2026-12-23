# 05 — Rencana Pengujian & Panduan Pengujian Manual Browser (Sprint 2)

> **PENTING:** Seluruh test case pada dokumen ini **BELUM DIUJI** melalui browser pada sesi audit ini. Kolom **Hasil Aktual** dan **Status** sengaja diisi `"Belum diuji"` dan hanya boleh diperbarui setelah pengujian benar-benar dijalankan.  
> **Folder Bukti Screenshot:** `docs/sprint-2/screenshots-pengujian/` (saat ini sengaja kosong; **jangan** menaruh gambar ilustrasi atau screenshot palsu).

---

## 1. Prasyarat & Kendala Sebelum Pengujian Browser

### Prasyarat Lingkungan
1. Server aplikasi PHP/Laravel dan web server Laragon berjalan (atau `php artisan serve`) dan URL aplikasi dapat diakses dari browser lokal.
2. Database yang dikonfigurasi pada `.env` sudah aktif, bermigrasi, dan memiliki **data dummy** (pengajuan lintas status, dokumen terunggah di `storage/app/private/`, desa binaan aktif, template surat `TemplateSuratSeeder`).
3. **Catatan Asset Frontend:** Layout Admin Dinsos (`layouts/dinsos.blade.php`) dan Admin Desa (`layouts/puskesos.blade.php`) tidak memanggil `@vite`, sehingga ketiadaan `public/build/manifest.json` tidak memblokir kedua modul ini, namun **tetap memerlukan koneksi internet** untuk memuat Google Fonts CDN (`Plus Jakarta Sans`, `Newsreader`, `Space Mono`, `Space Grotesk`).
4. **Catatan Web Server Apache/Laragon:** Route publik `/verifikasi-rekomendasi/{nomor}` menerima karakter `/` ter-encode (`%2F`). Pada Apache/Laragon, pengaturan `AllowEncodedSlashes` dapat memengaruhi akses URL — **wajib diuji langsung di browser**.

### Kebutuhan Akun Uji (Jangan Menebak Kredensial)
Pengujian membutuhkan akun aktif dengan role berikut (berdasarkan `RoleMiddleware` & `LoginController`):
- **1 akun `role:dinsos`** yang memiliki relasi record `admin_dinsos`.
- **1 akun `role:puskesos`** yang memiliki relasi record `admin_puskesos` dengan `desa_kelurahan_id` terisi (sebaiknya uji juga 1 akun `puskesos` desa lain untuk uji isolasi wilayah).
- **1 akun `role:masyarakat`** (untuk uji penolakan akses RBAC `403`).
- **1 akun nonaktif (`is_active = false`)** (opsional, untuk uji blokir login/middleware).

> **Catatan:** Struktur seeder contoh tersedia pada `database/seeders/UserSeeder.php` (mendefinisikan username contoh per role). Jangan mengasumsikan kredensial seeder sama dengan kredensial database aktif — **konfirmasi akun uji kepada tim / administrator database sebelum pengujian.**

### Kendala Kode yang Sudah Diketahui Sebelum Pengujian Browser
Berdasarkan audit statis, pengujian berikut **diperkirakan akan gagal** bila dijalankan sebelum perbaikan:
- `TC-07` & `TC-08` (Dinsos buka lampiran warga & surat desa) → konflik middleware `role:masyarakat` / `role:puskesos` (**403 Forbidden**).
- `TC-23` (Admin Desa klik tombol *"Lihat"* dokumen warga) → konflik middleware `role:masyarakat` (**403 Forbidden**).
- `TC-04`, `TC-16`, `TC-19`, `TC-21`, `TC-33` → missing CSS `.table-editorial`, `.urgent-flag-stamp`, `.glass-table`, `.badge-urgent-tag`, `.sipandu-pagination-*`.
- `TC-12` → perubahan nama/NIP pejabat pada form rekomendasi tidak disimpan/dipakai oleh `preview` maupun `downloadDocx`.
- `TC-35` → mengisi `password_baru` tanpa `password_lama` berisiko memicu `TypeError` (HTTP 500) di PHP 8.3.

---

## 2. Daftar Test Case (36 Skenario Pengujian)

| ID | Aktor | Fitur | Skenario Pengujian | Langkah Pengujian | Hasil yang Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|---|---|---|
| TC-01 | Admin Dinsos | Autentikasi & Akses | Login berhasil sebagai Admin Dinsos | Buka `/login`, masukkan akun role `dinsos` aktif, klik Masuk | Redirect ke `/dinsos/dashboard`, tampil nama petugas & NIP dari `admin_dinsos` | Belum diuji | Belum diuji |
| TC-02 | Admin Desa (Puskesos) | Hak Akses (RBAC) | Akun non-Dinsos mengakses halaman Dinsos | Login sebagai `puskesos` atau `masyarakat`, buka `/dinsos/dashboard` | Sistem menampilkan HTTP `403 Anda tidak memiliki akses ke halaman ini.` | Belum diuji | Belum diuji |
| TC-03 | Admin Dinsos | Dashboard Linjamsos | Memuat statistik, berkas prioritas, distribusi RS, dan putusan terakhir | Buka `/dinsos/dashboard` | 5 kartu angka statistik, tabel maksimal 10 berkas prioritas (urgent di atas), daftar top 6 RS, dan 6 putusan terakhir tampil tanpa error | Belum diuji | Belum diuji |
| TC-04 | Admin Dinsos | Daftar Berkas Masuk | Pencarian & filter multi-kriteria (kata kunci, kecamatan, RS, DTSEN, status, urgent) | Buka `/dinsos/pengajuan`, isi kata kunci dummy, pilih filter kecamatan/status/urgent, klik Terapkan Saringan | Daftar terfilter sesuai kriteria; tombol Reset Filter mengembalikan seluruh data; tampilan tabel & pagination terbaca rapi | Belum diuji | Belum diuji |
| TC-05 | Admin Dinsos | Detail Telaah Yuridis | Membuka detail berkas yang ada | Klik tombol **Buka Telaah** pada salah satu baris di `/dinsos/pengajuan` | Halaman `/dinsos/pengajuan/{id}` tampil lengkap (status, audit silang identitas, DTSEN, catatan desa, tab dokumen) | Belum diuji | Belum diuji |
| TC-06 | Admin Dinsos | Detail Telaah Yuridis (Negatif) | Membuka ID pengajuan yang tidak ada | Akses `/dinsos/pengajuan/999999` | Sistem menampilkan halaman `404 Not Found` | Belum diuji | Belum diuji |
| TC-07 | Admin Dinsos | Telaah Dokumen Warga | Membuka lampiran dokumen warga dari Tab 1 | Pada `/dinsos/pengajuan/{id}` Tab 1, klik **Buka Lampiran** | Dokumen warga terbuka (pratinjau PDF/gambar). *Catatan audit: berisiko 403 karena route berada di `role:masyarakat`.* | Belum diuji | Belum diuji |
| TC-08 | Admin Dinsos | Telaah Surat Desa | Membuka lembaran surat legalitas desa dari Tab 2 | Pindah ke Tab 2 Berkas Legalitas Desa, klik **Lihat Lembaran** | Lembaran surat desa terbuka untuk ditinjau. *Catatan audit: berisiko 403 karena route berada di `role:puskesos`.* | Belum diuji | Belum diuji |
| TC-09 | Admin Dinsos | Sidang Putusan (Negatif) | Menolak permohonan tanpa mengisi alasan penolakan | Pilih **Pilihan 3: Tolak**, kosongkan `alasan_penolakan`, klik Tetapkan Putusan | Validasi gagal (`required_if:putusan,tolak`), tampil pesan koreksi, status berkas tidak berubah | Belum diuji | Belum diuji |
| TC-10 | Admin Dinsos | Sidang Putusan (Positif - Tolak) | Menolak permohonan dengan alasan valid | Pilih **Pilihan 3: Tolak**, isi alasan & catatan dummy, klik Tetapkan Putusan | Redirect ke `/dinsos/pengajuan/{id}`, flash warning tampil, status menjadi `ditolak`, tercatat di `status_histories` & `aktivitas_logs` | Belum diuji | Belum diuji |
| TC-11 | Admin Dinsos | Sidang Putusan (Positif - Perbaikan) | Mengembalikan berkas ke desa untuk perbaikan | Pilih **Pilihan 2: Kembalikan ke Desa**, isi catatan perbaikan, submit | Status berubah menjadi `perbaikan_dinsos`, catatan tersimpan dan muncul di `status_histories` & modul Desa | Belum diuji | Belum diuji |
| TC-12 | Admin Dinsos | Sidang Putusan & Rekomendasi | Menyetujui berkas hingga menerbitkan Surat Rekomendasi | Pilih **Pilihan 1: Setujui**, submit → di `/dinsos/pengajuan/{id}/rekomendasi` verifikasi nomor otomatis & ubah/pertahankan field → klik Sahkan & Terbitkan | Redirect ke `/dinsos/rekomendasi/{id}/preview`, status pengajuan menjadi `selesai`, `tanggal_selesai` terisi, data sesuai DB (*catat jika edit nama pejabat tidak tercermin*) | Belum diuji | Belum diuji |
| TC-13 | Admin Dinsos | Validasi Rekomendasi (Negatif) | Mengirim form surat rekomendasi dengan nomor/tanggal kosong | Di `/dinsos/pengajuan/{id}/rekomendasi`, kosongkan `nomor_surat` dan/atau `tanggal_surat`, submit | Validasi gagal, tidak ada record baru di `surat_rekomendasis` | Belum diuji | Belum diuji |
| TC-14 | Admin Dinsos | Preview & Cetak Rekomendasi | Memeriksa tata letak surat rekomendasi A4 | Buka `/dinsos/rekomendasi/{id}/preview` lalu klik **Cetak A4** | Kop Pemkab Cirebon, logo, 10 baris data pasien/KK, desil DTSEN, pejabat `Drs. HAFIDZ ISWAHYUDI, M.Si.` NIP `19711017 199101 1 003`, dan footer BsrE tampil rapi; bar aksi tersembunyi saat print preview | Belum diuji | Belum diuji |
| TC-15 | Admin Dinsos | Unduh Word `.docx` | Mengunduh surat rekomendasi dalam format `.docx` | Pada halaman preview klik **Unduh Word (.docx)**, buka file dengan MS Word / LibreOffice | File `.docx` terunduh, dapat dibuka tanpa pesan file corrupt, seluruh placeholder `{{...}}` terisi data (uji juga data dummy dengan karakter `&` bila ada) | Belum diuji | Belum diuji |
| TC-16 | Publik / RS | Verifikasi Publik Rekomendasi | Validasi nomor surat yang terdaftar (berisi `/` dan spasi) | Klik **Uji Verifikasi Publik** atau buka `/verifikasi-rekomendasi/{nomor_encoded}` tanpa login | Halaman `200 OK`, tampil badge hijau *"DOKUMEN RESMI TERDAFTAR & SAH"* beserta data surat (*catat paparan NIK penuh sebagai temuan privasi*) | Belum diuji | Belum diuji |
| TC-17 | Publik / RS | Verifikasi Publik (Negatif) | Validasi nomor surat palsu / tidak terdaftar | Buka `/verifikasi-rekomendasi/460%2F000%2FFIKTIF%2F2026` tanpa login | Halaman `200 OK`, tampil badge merah *"NOMOR REKOMENDASI TIDAK DITEMUKAN"* | Belum diuji | Belum diuji |
| TC-18 | Admin Dinsos | Laporan & Rekapitulasi | Mengganti periode laporan (Hari Ini, Minggu Ini, Bulan Ini, Tahun Berjalan) | Buka `/dinsos/laporan`, klik masing-masing pill periode | Ringkasan angka, tabel kecamatan, dan tabel RS berubah sesuai rentang periode tanpa error SQL | Belum diuji | Belum diuji |
| TC-19 | Admin Dinsos | Ekspor CSV & Cetak Laporan | Mengunduh CSV dan membuka cetak broadsheet | Pada `/dinsos/laporan` klik **Ekspor File CSV Data** dan **Cetak Lembaran Broadsheet (A4)** | CSV terunduh UTF-8 dengan 13 kolom & data sesuai periode; halaman cetak menampilkan tabel & TTD `Drs. HAFIDZ ISWAHYUDI, M.Si.` | Belum diuji | Belum diuji |
| TC-20 | Admin Dinsos | Risalah Sidang & Audit Trail | Menampilkan & mencari log perubahan status | Buka `/dinsos/riwayat`, ketik kata kunci nomor pengajuan/nama pasien dummy, klik Cari | Log terfilter sesuai kata kunci; tampilan tabel & pagination terbaca jelas | Belum diuji | Belum diuji |
| TC-21 | Admin Desa (Puskesos) | Autentikasi & Dashboard | Login sebagai Admin Desa & memuat dashboard wilayah | Buka `/login`, masukkan akun `puskesos`, klik Masuk | Redirect ke `/puskesos/dashboard`, tampil nama desa binaan, 5 kartu metrik, antrean prioritas, dan 5 berkas terakhir diserahkan | Belum diuji | Belum diuji |
| TC-22 | Admin Dinsos | Hak Akses (RBAC) | Akun non-Puskesos mengakses halaman Puskesos | Login sebagai `dinsos` atau `masyarakat`, buka `/puskesos/dashboard` | Sistem menampilkan HTTP `403 Anda tidak memiliki akses ke halaman ini.` | Belum diuji | Belum diuji |
| TC-23 | Admin Desa (Puskesos) | Daftar Pengajuan Wilayah | Filter tab status, pencarian kata kunci, dan *Urgent Only* | Buka `/puskesos/pengajuan`, pindah antar 6 tab, centang *Urgent Only*, cari NIK dummy | Data hanya milik desa petugas tersebut, counter tab akurat, hasil pencarian sesuai, tabel rapi | Belum diuji | Belum diuji |
| TC-24 | Admin Desa (Puskesos) | Isolasi Wilayah & 404 (Negatif) | Akses detail pengajuan desa lain atau ID tidak ada | Buka `/puskesos/pengajuan/999999` (atau ID milik desa lain bila tersedia) | Sistem menampilkan HTTP `404 Not Found` | Belum diuji | Belum diuji |
| TC-25 | Admin Desa (Puskesos) | Detail Berkas & Lihat Dokumen | Membuka dokumen persyaratan warga dari halaman telaah | Buka `/puskesos/pengajuan/{id}`, klik tombol **Lihat** pada salah satu dokumen | Dokumen terbuka di tab baru. *Catatan audit: berisiko 403 karena route berada di `role:masyarakat`.* | Belum diuji | Belum diuji |
| TC-26 | Admin Desa (Puskesos) | Putusan Verifikasi (Negatif - Revisi) | Mengembalikan berkas ke warga untuk perbaikan dokumen | Tandai 1 dokumen **Perlu Perbaikan / Buram**, isi catatan, klik **Kembalikan ke Warga** | Status berubah menjadi `perbaikan_desa`, `dokumen_pengajuans.status_dokumen` terupdate, catatan tersimpan di `pemeriksaan_dokumens` & timeline | Belum diuji | Belum diuji |
| TC-27 | Admin Desa (Puskesos) | Putusan Verifikasi (Aturan Otomatis) | Klik Setujui namun ada 1 dokumen ditandai Perlu Perbaikan | Tandai 1 dokumen **Perlu Perbaikan / Buram**, lalu klik **Setujui Dokumen & Proses Surat** | Sistem tetap mengarahkan status ke `perbaikan_desa` (bukan `proses_surat_desa`) sesuai logika server | Belum diuji | Belum diuji |
| TC-28 | Admin Desa (Puskesos) | Putusan Verifikasi (Positif) | Menyetujui seluruh dokumen persyaratan | Tandai semua dokumen **Sesuai / Valid**, klik **Setujui Dokumen & Proses Surat** | Redirect ke `/puskesos/pengajuan/{id}/surat`, status pengajuan menjadi `proses_surat_desa` | Belum diuji | Belum diuji |
| TC-29 | Admin Desa (Puskesos) | 3 Surat Administrasi Desa | Simpan nomor & tanggal, cetak draft 3 surat (`surat_permohonan`, `sktm`, `sptjm`) | Pada `/puskesos/pengajuan/{id}/surat`, klik **Simpan Nomor** pada tiap kartu lalu klik **Cetak Draft** | Flash sukses tampil, data tersimpan & tampil kembali saat refresh, pratinjau cetak A4 menampilkan data pasien & Kuwu sesuai DB | Belum diuji | Belum diuji |
| TC-30 | Admin Desa (Puskesos) | Upload Scan Surat Final (Positif & Negatif) | Mengunggah scan surat valid (PDF/JPG ≤ 5 MB) & uji format tidak valid (`.txt`/`.exe` > 5 MB) | Upload file dummy valid → amati status menjadi *Telah Disahkan Kuwu*; coba upload file `.txt` | File valid tersimpan (status `final` + teks centang); file tidak valid ditolak validasi (`mimes:pdf,jpg,jpeg,png|max:5120`) | Belum diuji | Belum diuji |
| TC-31 | Admin Desa (Puskesos) | Teruskan ke Dinsos (Negatif & Positif) | Coba teruskan saat surat `< 3`, lalu teruskan setelah 3 surat tersimpan | Klik **Teruskan Berkas Lengkap ke Dinas Sosial** saat surat `< 3`, kemudian ulangi saat 3 surat lengkap | Saat `< 3` ditolak dengan flash error; saat 3 surat lengkap status berubah `diteruskan_ke_dinsos` & muncul di antrean Admin Dinsos | Belum diuji | Belum diuji |
| TC-32 | Admin Desa (Puskesos) | Bantuan Langsung Warga (Negatif) | Validasi NIK bukan 16 digit / file wajib kosong | Buka `/puskesos/pendaftaran-bantuan/buat`, isi NIK `< 16` digit dan biarkan dokumen kosong, submit | Validasi gagal menampilkan pesan error dan input teks lama dipertahankan (`old()`) | Belum diuji | Belum diuji |
| TC-33 | Admin Desa (Puskesos) | Bantuan Langsung Warga (Positif) | Mendaftarkan warga dummy lengkap dengan 7 dokumen | Isi seluruh data dummy + centang urgent + unggah 7 file dummy PDF/JPG kecil, submit | Redirect ke detail pengajuan baru (`JMK-YYYYMMDD-XXXX`), status `menunggu_verifikasi_desa`, badge urgent tampil | Belum diuji | Belum diuji |
| TC-34 | Admin Desa (Puskesos) | Riwayat & Audit Trail Desa | Menampilkan riwayat perubahan status khusus wilayah desa | Buka `/puskesos/riwayat` | Tabel riwayat hanya berisi aktivitas pengajuan desa petugas, link nomor pengajuan menuju halaman detail yang valid | Belum diuji | Belum diuji |
| TC-35 | Admin Desa (Puskesos) | Profil Petugas (Positif & Negatif) | Memperbarui profil akun & uji ubah password tanpa `password_lama` | Buka `/puskesos/profil`, ubah nama/no. HP → simpan; uji isi `password_baru` tanpa `password_lama` | Perubahan nama/no. HP tersimpan & tampil kembali; uji `password_baru` tanpa `password_lama` dicatat apakah mengembalikan error validasi atau error 500 | Belum diuji | Belum diuji |
| TC-36 | Admin Desa & Admin Dinsos | Integrasi End-to-End & Logout | Alur penuh Desa → Dinsos → Rekomendasi → Verifikasi Publik → Logout | Jalankan pengajuan dummy dari TC-33 sampai TC-16, lalu klik **Keluar** pada masing-masing panel | Seluruh perubahan status tersinkron antara Puskesos & Dinsos; setelah logout, akses ulang ke `/dinsos/dashboard` atau `/puskesos/dashboard` redirect ke `/login` | Belum diuji | Belum diuji |

---

## 3. Panduan Pengujian Manual Browser (Per Test Case)

Gunakan **data dummy** yang jelas (contoh prefix nama pasien: `UJI-SPRINT2-`) agar tidak tertukar dengan data penting. Jangan menghapus data pengguna yang sudah ada.

Format penamaan screenshot bukti: `docs/sprint-2/screenshots-pengujian/<ID>.png` (contoh: `TC-01.png`). Untuk test case yang memiliki kondisi positif & negatif, simpan sebagai `TC-30a-valid.png` dan `TC-30b-invalid.png`.

| ID | Kondisi Awal | Akun / Role | Data Uji Aman | Lokasi Screenshot Bukti |
|---|---|---|---|---|
| TC-01 | Belum login | Akun aktif `dinsos` | Kredensial resmi dari tim/DB | `docs/sprint-2/screenshots-pengujian/TC-01.png` |
| TC-02 | Login sebagai `puskesos` / `masyarakat` | Akun `puskesos` / `masyarakat` | URL `/dinsos/dashboard` | `docs/sprint-2/screenshots-pengujian/TC-02.png` |
| TC-03 | Login sebagai `dinsos` | Akun `dinsos` | Minimal 1 berkas dummy `diteruskan_ke_dinsos` | `docs/sprint-2/screenshots-pengujian/TC-03.png` |
| TC-04 | Login sebagai `dinsos` | Akun `dinsos` | Kata kunci nama/NIK dummy, filter kecamatan & urgent | `docs/sprint-2/screenshots-pengujian/TC-04.png` |
| TC-05 | Ada berkas dummy di daftar | Akun `dinsos` | ID berkas dummy | `docs/sprint-2/screenshots-pengujian/TC-05.png` |
| TC-06 | Login sebagai `dinsos` | Akun `dinsos` | ID `999999` | `docs/sprint-2/screenshots-pengujian/TC-06.png` |
| TC-07 | Berkas dummy punya dokumen warga | Akun `dinsos` | Dokumen PDF/JPG dummy | `docs/sprint-2/screenshots-pengujian/TC-07.png` |
| TC-08 | Berkas dummy punya surat desa | Akun `dinsos` | Surat `surat_permohonan`/`sktm`/`sptjm` | `docs/sprint-2/screenshots-pengujian/TC-08.png` |
| TC-09 | Berkas dummy terbuka di telaah Dinsos | Akun `dinsos` | `alasan_penolakan` dikosongkan | `docs/sprint-2/screenshots-pengujian/TC-09.png` |
| TC-10 | Berkas dummy khusus skenario tolak | Akun `dinsos` | Alasan: `"Uji penolakan Sprint 2"` | `docs/sprint-2/screenshots-pengujian/TC-10.png` |
| TC-11 | Berkas dummy khusus skenario perbaikan | Akun `dinsos` | Catatan: `"Uji minta perbaikan dari Dinsos"` | `docs/sprint-2/screenshots-pengujian/TC-11.png` |
| TC-12 | Berkas dummy siap disetujui | Akun `dinsos` | Nomor uji unik: `460 / UJI-01 / LINJAMSOS / XII / 2026` | `docs/sprint-2/screenshots-pengujian/TC-12.png` |
| TC-13 | Halaman `/dinsos/pengajuan/{id}/rekomendasi` | Akun `dinsos` | `nomor_surat` kosong | `docs/sprint-2/screenshots-pengujian/TC-13.png` |
| TC-14 | Rekomendasi TC-12 sudah terbit | Akun `dinsos` | Preview & dialog Print A4 browser | `docs/sprint-2/screenshots-pengujian/TC-14.png` |
| TC-15 | Rekomendasi TC-12 sudah terbit | Akun `dinsos` | File hasil unduhan `.docx` dibuka di Word/LibreOffice | `docs/sprint-2/screenshots-pengujian/TC-15.png` |
| TC-16 | Logout / jendela Incognito | Publik (tanpa login) | Nomor surat uji TC-12 | `docs/sprint-2/screenshots-pengujian/TC-16.png` |
| TC-17 | Jendela Incognito | Publik (tanpa login) | `460/000/FIKTIF/2026` | `docs/sprint-2/screenshots-pengujian/TC-17.png` |
| TC-18 | Login sebagai `dinsos` | Akun `dinsos` | Pill `hari_ini`, `minggu_ini`, `bulan_ini`, `tahun_ini` | `docs/sprint-2/screenshots-pengujian/TC-18.png` |
| TC-19 | Login sebagai `dinsos` | Akun `dinsos` | Periode `bulan_ini` / `tahun_ini` | `docs/sprint-2/screenshots-pengujian/TC-19.png` |
| TC-20 | Ada histori dummy di DB | Akun `dinsos` | Kata kunci nomor pengajuan dummy | `docs/sprint-2/screenshots-pengujian/TC-20.png` |
| TC-21 | Belum login | Akun aktif `puskesos` | Kredensial resmi dari tim/DB | `docs/sprint-2/screenshots-pengujian/TC-21.png` |
| TC-22 | Login sebagai `dinsos` / `masyarakat` | Akun `dinsos` / `masyarakat` | URL `/puskesos/dashboard` | `docs/sprint-2/screenshots-pengujian/TC-22.png` |
| TC-23 | Ada beberapa berkas dummy di desa | Akun `puskesos` | Tab status + centang *Urgent Only* | `docs/sprint-2/screenshots-pengujian/TC-23.png` |
| TC-24 | Login sebagai `puskesos` | Akun `puskesos` | ID `999999` / ID desa lain | `docs/sprint-2/screenshots-pengujian/TC-24.png` |
| TC-25 | Berkas dummy punya dokumen warga | Akun `puskesos` | Dokumen PDF/JPG dummy | `docs/sprint-2/screenshots-pengujian/TC-25.png` |
| TC-26 | Berkas dummy `menunggu_verifikasi_desa` | Akun `puskesos` | Catatan: `"Uji revisi foto buram"` | `docs/sprint-2/screenshots-pengujian/TC-26.png` |
| TC-27 | Berkas dummy `menunggu_verifikasi_desa` | Akun `puskesos` | 1 item `perlu_diperbaiki`, klik Setujui | `docs/sprint-2/screenshots-pengujian/TC-27.png` |
| TC-28 | Berkas dummy siap disetujui desa | Akun `puskesos` | Semua item `sesuai` | `docs/sprint-2/screenshots-pengujian/TC-28.png` |
| TC-29 | Status berkas `proses_surat_desa` | Akun `puskesos` | Nomor uji `440/UJI-01/DS/XII/2026` dkk. | `docs/sprint-2/screenshots-pengujian/TC-29.png` |
| TC-30 | Halaman manajemen 3 surat | Akun `puskesos` | File dummy `sample.pdf` (< 1 MB) & `invalid.txt` | `docs/sprint-2/screenshots-pengujian/TC-30a-valid.png` & `TC-30b-invalid.png` |
| TC-31 | Berkas dengan `< 3` surat lalu `3` surat | Akun `puskesos` | Data TC-29 & TC-30 | `docs/sprint-2/screenshots-pengujian/TC-31.png` |
| TC-32 | Form `/puskesos/pendaftaran-bantuan/buat` | Akun `puskesos` | NIK `"12345"` tanpa upload file | `docs/sprint-2/screenshots-pengujian/TC-32.png` |
| TC-33 | Form `/puskesos/pendaftaran-bantuan/buat` | Akun `puskesos` | Nama `"UJI-SPRINT2 Pasien"`, NIK dummy 16 digit, 7 file dummy PDF/JPG | `docs/sprint-2/screenshots-pengujian/TC-33.png` |
| TC-34 | Ada aktivitas pada desa petugas | Akun `puskesos` | Data hasil TC-26 s.d. TC-33 | `docs/sprint-2/screenshots-pengujian/TC-34.png` |
| TC-35 | Halaman `/puskesos/profil` | Akun `puskesos` | Ubah nama sementara lalu kembalikan; uji password_lama kosong | `docs/sprint-2/screenshots-pengujian/TC-35.png` |
| TC-36 | Gabungan alur TC-33 → TC-16 | `puskesos` → `dinsos` → publik | Berkas dummy khusus E2E Sprint 2 | `docs/sprint-2/screenshots-pengujian/TC-36.png` |

---

## 4. Prosedur Pencatatan Hasil Pengujian

Saat tim benar-benar menjalankan pengujian manual di browser:
1. Isi kolom **Hasil Aktual** dengan fakta yang terjadi (termasuk pesan error atau HTTP status code jika gagal).
2. Ubah **Status** menjadi salah satu: `Lulus`, `Gagal`, atau `Terblokir`.
3. Simpan screenshot layar penuh (beserta URL bar browser) ke `docs/sprint-2/screenshots-pengujian/` sesuai nama file pada tabel di atas.
4. Untuk setiap status `Gagal` atau `Terblokir`, buat entri baru pada `07-impediment-log.md` atau item bug pada backlog.
