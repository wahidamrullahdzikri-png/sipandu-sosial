# 03 — Audit Fitur Modul Admin Desa / Puskesos

> **Penanggung Jawab Sesuai Pembagian Tim:** Felisya (berdasarkan pembagian pekerjaan yang ditetapkan pada brief audit; peran Scrum Master tetap tercatat pada struktur tim)  
> **Tanggal Audit:** 20 Desember 2026  
> **Cakupan Pemeriksaan:** `routes/puskesos.php`, 7 Controller di `app/Http/Controllers/Puskesos/`, `resources/views/layouts/puskesos.blade.php`, 8 view di `resources/views/puskesos/`, model & migrasi terkait.  
> **Catatan Penting:** Status *"Tersedia (Perlu verifikasi)"* berarti kode/route/view ditemukan, namun **belum diuji di browser pada sesi audit ini**.

---

## Ringkasan Daftar Fitur (12 Fitur / Alur)

| No | Nama Fitur | Route Name | Method & URI | Status Kode |
|---|---|---|---|---|
| 1 | Dashboard Puskesos Desa | `puskesos.dashboard` | `GET /puskesos/dashboard` | Tersedia (Perlu verifikasi) |
| 2 | Daftar & Filter Pengajuan Wilayah | `puskesos.pengajuan.index` | `GET /puskesos/pengajuan` | Tersedia — **Ada temuan UI & filter draft** |
| 3 | Detail Telaah Berkas Pengajuan Warga | `puskesos.pengajuan.show` | `GET /puskesos/pengajuan/{id}` | Tersedia — **Ada temuan bug 403 tombol "Lihat"** |
| 4 | Pemeriksaan Dokumen & Putusan Verifikasi Desa | `puskesos.pengajuan.putusan` | `POST /puskesos/pengajuan/{id}/putusan-verifikasi` | Tersedia — **Ada temuan state guard** |
| 5 | Manajemen 3 Surat Administrasi Desa | `puskesos.surat.index` | `GET /puskesos/pengajuan/{id}/surat` | Tersedia (Perlu verifikasi) |
| 6 | Simpan Nomor Register & Tanggal Surat Desa | `puskesos.surat.simpan-nomor` | `POST /puskesos/pengajuan/{id}/surat/simpan-nomor` | Tersedia — **Ada temuan nomor acak & unique** |
| 7 | Pratinjau & Cetak Draft 3 Surat Desa | `puskesos.surat.preview` | `GET /puskesos/pengajuan/{id}/surat/preview/{jenis}` | Tersedia — **Ada temuan sanitasi HTML & `{jenis}`** |
| 8 | Unggah Scan Surat Final TTD & Cap Kuwu | `puskesos.surat.upload` | `POST /puskesos/pengajuan/{id}/surat/upload/{jenis}` | Tersedia — **Tidak ada link lihat scan & `{jenis}`** |
| 9 | Teruskan Berkas Lengkap ke Dinas Sosial | `puskesos.pengajuan.teruskan` | `POST /puskesos/pengajuan/{id}/teruskan` | Tersedia — **Ada temuan cek kelengkapan surat** |
| 10 | Pendaftaran Bantuan Langsung Warga (Balai Desa) | `puskesos.bantuan.create` / `.store` | `GET /puskesos/pendaftaran-bantuan/buat`, `POST /puskesos/pendaftaran-bantuan` | Tersedia — **Ada temuan password default & validasi** |
| 11 | Riwayat & Audit Trail Wilayah Desa | `puskesos.riwayat.index` | `GET /puskesos/riwayat` | Tersedia — **Ada temuan UI tabel & pencarian** |
| 12 | Profil Petugas & Informasi Wilayah Desa | `puskesos.profil.index` / `.update` | `GET /puskesos/profil`, `PUT /puskesos/profil` | Tersedia — **Ada temuan bug password_lama null** |

*(Aksi pendukung di layout: tombol **Keluar** → `POST /logout` dari `routes/auth.php`.)*

---

## Rincian Audit Per Fitur

### 1. Dashboard Puskesos Desa
- **Tujuan & Fungsi:** Menampilkan identitas desa binaan, 5 kartu statistik antrean desa, 8 antrean prioritas terbaru (`menunggu_verifikasi_desa`, `proses_surat_desa`, `perbaikan_desa`), panduan alur verifikasi, dan 5 berkas terakhir yang diserahkan ke Dinsos.
- **Aktor:** Admin Desa / Puskesos (`role:puskesos`) yang terhubung ke `desa_kelurahan_id`.
- **Alur Penggunaan:** Login sebagai Puskesos → diarahkan ke `/puskesos/dashboard` → melihat ringkasan wilayah → klik **"Periksa"**, **"Buat Surat"**, **"Lihat Seluruh Berkas"**, atau **"Daftarkan Warga (Bantuan Langsung)"**.
- **Proses Sistem:** Mengecek `if (!$adminPuskesos || !$adminPuskesos->desa_kelurahan_id)` lalu `abort(403)`. Semua query dibatasi `where('desa_kelurahan_id', $desaId)`.
- **Output:** View `puskesos/dashboard.blade.php` dengan tema *Transparent Frosted Glassmorphism*.
- **File Terkait:** `Puskesos\DashboardController@index`, `routes/puskesos.php:15`, model `Pengajuan`, `AdminPuskesos`, `DesaKelurahan`.
- **Catatan / Risiko:**
  - `total_pengajuan` dan `urgent_count` menghitung status `draft` pada `total_pengajuan` (`:36`).
  - Pada kartu `"Berkas Terakhir Diserahkan"`, status `disetujui` ikut berlabel `"Di Dinsos"` (`:486`), hanya `selesai` yang berlabel `"Rekomendasi Terbit"`.

### 2. Daftar & Filter Pengajuan Wilayah
- **Tujuan & Fungsi:** Daftar seluruh pengajuan warga di desa binaan dengan 6 tab status (lengkap dengan counter), pencarian kata kunci (`nomor_pengajuan`, nama/NIK pasien, RS, nama/NIK pemohon), dan filter *Urgent Only* (paginasi 12 baris).
- **Aktor:** Admin Desa / Puskesos (`role:puskesos`).
- **Input (GET):** `status`, `urgent_only`, `q`.
- **Output:** View `puskesos/pengajuan/index.blade.php`.
- **File Terkait:** `Puskesos\PengajuanController@index`, `routes/puskesos.php:18`.
- **Temuan / Potensi Masalah:**
  - **UI Rusak (CSS Missing):** Memakai `.glass-table` (`:182`) dan `.badge-urgent-tag` (`:211`) yang **hanya didefinisikan di `dashboard.blade.php`**, tidak di `layouts/puskesos.blade.php`! Styling pagination `.sipandu-pagination-*` juga hilang.
  - **Tidak ada null-guard `$adminPuskesos`** (berbeda dari `DashboardController`); jika akun `puskesos` belum punya relasi `admin_puskesos`, akan muncul error 500.
  - **Status `draft` warga ikut tampil** di tab `Semua Berkas` dan counter `$counts['semua']` (`:32,71`).
  - Tidak ada tab khusus untuk berkas `perbaikan_dinsos` atau `ditolak`.

### 3. Detail Telaah Berkas Pengajuan Warga
- **Tujuan & Fungsi:** Menampilkan identitas pasien & rawat inap, pemohon & kondisi ekonomi/DTSEN, timeline audit trail (`status_histories`), serta daftar dokumen persyaratan warga dengan tombol lihat.
- **Aktor:** Admin Desa / Puskesos (`role:puskesos`), terisolasi ke `desa_kelurahan_id` milik petugas.
- **Output:** View `puskesos/pengajuan/show.blade.php`.
- **File Terkait:** `Puskesos\PengajuanController@show`, `routes/puskesos.php:19`.
- **Temuan / Potensi Masalah (KRITIS):**
  - **Bug 403 Forbidden — Tombol "Lihat" Dokumen:** Line 325 menautkan ke `route('masyarakat.dokumen.show', $doc->id)` yang dilindungi middleware `role:masyarakat` (`routes/masyarakat.php:10,24`). Admin Puskesos **akan mendapat HTTP 403** saat membuka dokumen warga!
  - **Class badge status tidak cocok:** Line 176 memakai `$pengajuan->status_badge_class` (`badge-blue`, `badge-yellow`, `badge-red`, `badge-danger`, `badge-secondary`), sedangkan `layouts/puskesos.blade.php` hanya mendefinisikan `badge-cyan`, `badge-green`, `badge-amber`, `badge-rose`, `badge-slate`, `badge-purple`.
  - **Class `.badge-urgent-tag` tidak didefinisikan di layout** (hanya di `dashboard.blade.php`).
  - Tidak ada null-guard `$adminPuskesos`.
  - **Panel formulir verifikasi tetap tampil** meskipun status berkas sudah `diteruskan_ke_dinsos`, `disetujui`, `selesai`, atau `ditolak`.

### 4. Pemeriksaan Dokumen Per-Item & Putusan Verifikasi Desa
- **Tujuan & Fungsi:** Menyimpan hasil pemeriksaan per dokumen (`sesuai` atau `perlu_diperbaiki` beserta catatan), menentukan status baru (`proses_surat_desa` atau `perbaikan_desa`), mencatat `pemeriksaan_dokumens`, `status_histories`, dan `aktivitas_logs`.
- **Aktor:** Admin Desa / Puskesos (`role:puskesos`).
- **Input (POST):** `keputusan` (`required|in:setujui,minta_perbaikan`), `catatan_desa`, `pemeriksaan[dokumen_id][status]`, `pemeriksaan[dokumen_id][catatan]`.
- **Proses Sistem:** Otomatis mengubah status ke `perbaikan_desa` jika `$keputusan === 'minta_perbaikan'` **atau** ada minimal satu dokumen yang ditandai tidak valid.
- **Output:** Jika `proses_surat_desa` → redirect ke `puskesos.surat.index`. Jika `perbaikan_desa` → redirect ke `puskesos.pengajuan.show`.
- **File Terkait:** `Puskesos\PemeriksaanController@putusan`, `routes/puskesos.php:22`, model `DokumenPengajuan`, `PemeriksaanDokumen`, `Pengajuan`, `StatusHistory`, `AktivitasLog`.
- **Temuan / Potensi Masalah:**
  - **Tidak ada state guard:** Putusan desa dapat dikirim ulang pada berkas yang sudah diteruskan/disetujui/selesai/ditolak di Dinsos sehingga bisa menimpa status!
  - Tidak ada null-guard `$adminPuskesos`.
  - Kolom `puskesos_id` dan `catatan_puskesos` di `pengajuans` tidak diisi (memakai `catatan_desa`).
  - Radio button di view (`show.blade.php:335`) secara default memilih **`sesuai`** bahkan untuk dokumen yang statusnya masih `menunggu_pemeriksaan`, berisiko petugas tidak sengaja menyetujui dokumen yang belum dilihat.

### 5. Manajemen 3 Surat Administrasi Desa
- **Tujuan & Fungsi:** Menampilkan 3 kartu surat wajib desa (`surat_permohonan`, `sktm`, `sptjm`) lengkap dengan status, form nomor/tanggal, tombol cetak draft, form upload scan final, dan tombol **"Teruskan Berkas Lengkap ke Dinas Sosial"**.
- **Aktor:** Admin Desa / Puskesos (`role:puskesos`).
- **Output:** View `puskesos/surat/index.blade.php`.
- **File Terkait:** `Puskesos\SuratController@index`, `routes/puskesos.php:25`.
- **Temuan / Potensi Masalah:**
  - `$semuaSuratLengkap` (`SuratController.php:58`) hanya mengecek `count($suratList) >= 3` tanpa memvalidasi bahwa seluruh surat sudah `status === 'final'` (sudah diunggah scan TTD & cap Kuwu).
  - Tidak ada null-guard `$adminPuskesos`.
  - Nomor draft default memakai `rand(10, 99)` (`generateNomorDraft:212`) — bukan counter berurutan (`desa_kelurahans.nomor_surat_terakhir` tidak dipakai).

### 6. Simpan Nomor Register & Tanggal Surat Desa
- **Tujuan & Fungsi:** Menyimpan/memperbarui nomor register agenda dan tanggal untuk salah satu dari 3 jenis surat desa (`surat_administrasis` berstatus `draft`).
- **Input (POST):** `jenis_surat` (`in:surat_permohonan,sktm,sptjm`), `nomor_surat` (`required|string|max:100`), `tanggal_surat` (`required|date`).
- **File Terkait:** `Puskesos\SuratController@simpanNomor`, `routes/puskesos.php:26`.
- **Temuan / Potensi Masalah:**
  - Jika surat yang sebelumnya sudah `status === 'final'` (sudah diunggah scan) disimpan ulang nomornya, controller **menurunkan statusnya kembali menjadi `draft`** (`:88`) meskipun `path_final` masih ada!
  - Tidak ada constraint `UNIQUE (pengajuan_id, jenis_surat)` di database maupun validasi duplikasi `nomor_surat`.

### 7. Pratinjau & Cetak Draft 3 Surat Desa
- **Tujuan & Fungsi:** Mengisi placeholder template HTML dari tabel `template_surats` (memprioritaskan template khusus desa jika ada, lalu fallback ke template global) untuk dicetak A4 dari browser.
- **Input:** `{id}` (`pengajuans.id`), `{jenis}` (`surat_permohonan`, `sktm`, `sptjm`).
- **Output:** View `puskesos/surat/preview.blade.php`.
- **File Terkait:** `Puskesos\SuratController@preview`, `routes/puskesos.php:27`, model `TemplateSurat`.
- **Temuan / Potensi Masalah:**
  - Parameter `{jenis}` **tidak divalidasi** terhadap whitelist `['surat_permohonan', 'sktm', 'sptjm']`.
  - `preview.blade.php:103` merender `{!! $renderedHtml !!}` hasil `str_replace` mentah tanpa escaping data pasien (potensi XSS jika nama/alamat mengandung HTML).
  - Route berada dalam `role:puskesos` sehingga **Admin Dinsos terkena 403** saat membuka dari Tab 2 halaman telaah Dinsos.

### 8. Unggah Scan Surat Final TTD & Cap Kuwu
- **Tujuan & Fungsi:** Mengunggah berkas PDF/JPG/JPEG/PNG (maks 5 MB) ke `storage/app/private/surat_desa/{id}` (disk `local`) dan mengubah status surat menjadi `final`.
- **Input (POST multipart):** `file_surat` (`required|file|mimes:pdf,jpg,jpeg,png|max:5120`), `nomor_surat` (opsional), `tanggal_surat` (opsional).
- **File Terkait:** `Puskesos\SuratController@upload`, `routes/puskesos.php:28`.
- **Temuan / Potensi Masalah:**
  - **Tidak ada route/tombol untuk melihat atau mengunduh ulang** berkas scan `path_final` yang telah diunggah (`puskesos/surat/index.blade.php:160-163` hanya menampilkan teks centang).
  - Jika `nomor_surat` kosong dan belum tersimpan sebelumnya, fallback memakai `rand(100, 999)` (`:186`).
  - Parameter `{jenis}` tidak divalidasi terhadap whitelist.

### 9. Teruskan Berkas Lengkap ke Dinas Sosial
- **Tujuan & Fungsi:** Mengubah status pengajuan menjadi `diteruskan_ke_dinsos`, menambahkan baris `status_histories`, dan mencatat `aktivitas_logs`.
- **Input (POST):** `{id}` (`pengajuans.id`).
- **File Terkait:** `Puskesos\PenerusanController@teruskan`, `routes/puskesos.php:31`.
- **Temuan / Potensi Masalah:**
  - **Validasi kelengkapan lemah:** Hanya mengecek `$pengajuan->suratAdministrasis()->count() < 3` (`:29-30`), tidak memastikan 3 jenis surat **unik** dan tidak mewajibkan `status === 'final'` / `path_final` terisi. Berkas yang baru diisi nomor draft (tanpa scan TTD Kuwu) sudah bisa diteruskan!
  - Tidak ada state guard (misal status sudah `diteruskan_ke_dinsos`, `disetujui`, `selesai`, atau `ditolak`).
  - Kolom `diteruskan_at` pada `pengajuans` tidak diisi.
  - Tidak ada null-guard `$adminPuskesos`.

### 10. Pendaftaran Bantuan Langsung Warga (On-the-spot Balai Desa)
- **Tujuan & Fungsi:** Memfasilitasi petugas Puskesos mendaftarkan warga tanpa smartphone secara langsung di balai desa. Membuat akun `users` (bila NIK belum terdaftar), `pengajuans`, `data_pemohons`, `data_pasiens`, `info_sosials`, dan mengunggah 7 dokumen wajib.
- **Aktor:** Admin Desa / Puskesos (`role:puskesos`).
- **Input (POST multipart):** Data pemohon, pasien & rawat inap, status DTSEN, flag `is_urgent`, dan 7 file wajib (`ktp_pasien`, `kartu_keluarga`, `surat_rawat_inap`, `foto_kondisi_pasien`, `foto_rumah_pasien`, `bukti_dtsen`, `bukti_bukan_bpjs`).
- **Output:** Redirect ke `puskesos.pengajuan.show` dengan nomor `JMK-YYYYMMDD-XXXX`.
- **File Terkait:** `Puskesos\PengajuanController@createBantuan` & `@storeBantuan`, `routes/puskesos.php:34-35`, `resources/views/puskesos/pengajuan/create-bantuan.blade.php`.
- **Temuan / Potensi Masalah:**
  - **Password default hardcoded (Keamanan):** Baris 189 membuat akun baru dengan password statis `'warga12345'` (terlalu lemah dan seragam).
  - **Validasi kurang ketat:**
    - `hubungan_pasien` & `status_dtsen` hanya divalidasi `string` (tidak `in:...` sesuai enum DB).
    - `sptm_pribadi` dan `keterangan_ekonomi` **tidak diwajibkan** untuk Desil 6–10 / `belum_tahu` (berbeda dari form Masyarakat).
    - Dropdown `status_dtsen` di view hanya menyediakan `desil_1`–`desil_6` dan `belum_tahu` (tidak ada `desil_7`–`desil_10`).
  - Tidak ada pengecekan `nik_pemohon` unik/konflik atau null-guard `$adminPuskesos`.
  - Jika penyimpanan file gagal sebagian lalu rollback DB, file yang sudah terlanjur tersimpan di disk `local` tidak dibersihkan (*orphan files*).

### 11. Riwayat & Audit Trail Wilayah Desa
- **Tujuan & Fungsi:** Menampilkan log perubahan status (`status_histories`) khusus untuk pengajuan milik desa binaan petugas (paginasi 15 baris).
- **File Terkait:** `Puskesos\RiwayatController@index`, `routes/puskesos.php:38`, `resources/views/puskesos/riwayat/index.blade.php`.
- **Temuan / Potensi Masalah:**
  - **UI Rusak (CSS Missing):** Memakai `.glass-table` (`:29`) dan pagination `.sipandu-pagination-*` yang tidak didefinisikan di `layouts/puskesos.blade.php`.
  - Tidak ada fitur pencarian/filter tanggal atau status.
  - Tidak ada null-guard `$adminPuskesos`.

### 12. Profil Petugas & Informasi Wilayah Desa
- **Tujuan & Fungsi:** Menampilkan kartu informasi wilayah desa binaan (read-only) dan formulir pembaruan profil akun petugas (nama, email, no. HP, serta ubah password opsional).
- **Input (PUT):** `nama_lengkap`, `nomor_hp`, `email` (`unique:users,email,{id}`), `password_lama` (`nullable`), `password_baru` (`nullable|min:6|confirmed`).
- **File Terkait:** `Puskesos\ProfilController@index` & `@update`, `routes/puskesos.php:41-42`, `resources/views/puskesos/profil/index.blade.php`.
- **Temuan / Potensi Masalah:**
  - **Potensi Error 500 (`TypeError` PHP 8.3):** `password_lama` divalidasi `nullable` (`:37`). Jika petugas mengisi `password_baru` namun membiarkan `password_lama` kosong, `Hash::check(null, $user->password)` (`:42`) berisiko melempar `TypeError` karena parameter pertama bertipe `string`!
  - Label menu bertuliskan **"Profil & Data Desa"**, namun data desa (nama Kuwu, alamat kantor, telepon) bersifat **read-only** (hanya dapat diubah oleh Super Admin).
  - Password baru minimal 6 karakter (sebaiknya konfirmasi standar keamanan tim, misal min. 8 karakter).
