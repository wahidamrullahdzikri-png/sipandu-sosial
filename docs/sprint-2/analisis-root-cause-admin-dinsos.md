# Analisis Root Cause Bug Admin Dinsos — Sprint 2

> **Aplikasi:** SIPANDU SOSIAL (Modul Admin Dinsos / LINJAMSOS)  
> **Sumber Data Uji:** [`docs/sprint-2/hasil-pengujian-admin-dinsos.md`](hasil-pengujian-admin-dinsos.md) (`7 PASS`, `10 FAIL`, `3 BLOCKED`)  
> **Tanggal Analisis:** 20 Desember 2026  
> **Metode:** Penelusuran statis *source code* (route, middleware, controller, model, Blade, CSS), pemeriksaan baris database `sipandu_sosial_testing`, serta pencocokan langsung dengan 19 screenshot bukti browser.  
> **Batasan:** Tidak ada source code, database, konfigurasi, maupun data pengujian yang diubah.

---

## 1. Ringkasan Temuan

Seluruh **10 test case `FAIL`** pada pengujian browser Admin Dinsos berhasil ditelusuri ke akar masalah teknis yang **terkonfirmasi langsung di source code** (bukan dugaan). Akar masalah terbagi ke dalam 4 klaster:

| Klaster | TC Terkait | Tingkat Keparahan | Status Konfirmasi |
|---|---|---|---|
| **A. Otorisasi & Privasi** | `TC-07`, `TC-08`, `TC-16` | **KRITIS / TINGGI** | Terkonfirmasi di route, middleware, view, & browser |
| **B. CSS / Frontend & UX Form** | `TC-04`, `TC-05`, `TC-09`, `TC-18`, `TC-20` | **TINGGI / SEDANG** | Terkonfirmasi di Blade/CSS & screenshot |
| **C. Logika Bisnis, Agregat & Cakupan Data** | `TC-03`, `TC-04`, `TC-05`, `TC-14`, `TC-18`, `TC-20` | **SEDANG** | Terkonfirmasi di controller, query DB, & screenshot |
| **D. Integritas Dokumen & Lokalisasi** | `TC-14`, `TC-19` (+ minor `TC-01`, `03`, `05`, `09`, `16`) | **SEDANG / RENDAH** | Terkonfirmasi di template DB, controller, `.env` *(konfirmasi alamat resmi & tujuan surat perlu PO)* |

---

## 2. Analisis Root Cause Per Fokus (1–10)

### 1. `TC-07` & `TC-08` — HTTP `403 Forbidden` pada Akses Dokumen & Preview Surat Lintas Modul
- **Bukti Screenshot:** `TC-07-403-dokumen-warga.png`, `TC-08-403-surat-desa.png`.
- **Sumber Masalah (Terkonfirmasi):**
  - `resources/views/dinsos/pengajuan/show.blade.php:200` menautkan tombol **Buka Lampiran** ke `route('masyarakat.dokumen.show', $doc->id)`.
  - `routes/masyarakat.php:10,24-25` menempatkan route tersebut di dalam grup `Route::middleware(['auth', 'role:masyarakat'])`.
  - Padahal `app/Http/Controllers/Masyarakat/DokumenController.php:22-27,50-55` **sudah memiliki logika otorisasi** `$isAdmin = in_array($user->role, ['puskesos', 'dinsos', 'superadmin'])`. Akibat urutan eksekusi Laravel, `RoleMiddleware` (`app/Http/Middleware/RoleMiddleware.php:34-36`) memblokir `dinsos` dengan HTTP `403` **sebelum controller dipanggil**.
  - `resources/views/dinsos/pengajuan/show.blade.php:237` menautkan tombol **Lihat Lembaran** ke `route('puskesos.surat.preview', ...)`.
  - `routes/puskesos.php:12,27` menempatkan route tersebut di dalam `Route::middleware(['auth', 'role:puskesos'])`, **dan** `Puskesos\SuratController::preview()` (`:108-113`) memaksa query `->where('desa_kelurahan_id', $user->adminPuskesos->desa_kelurahan_id)` — sehingga walau middleware diperlonggar, Dinsos tetap akan gagal (*null pointer* `$adminPuskesos`) jika memakai method Puskesos langsung!
- **Dampak Tambahan:** Bug `masyarakat.dokumen.show` juga **memblokir Admin Desa (`puskesos`)** pada `TC-25` (`puskesos/pengajuan/show.blade.php:325`).
- **Rekomendasi Perbaikan:**
  1. Pindahkan route akses dokumen (`dokumen.show`/`dokumen.download`) ke grup middleware `['auth', 'role:masyarakat,puskesos,dinsos,superadmin']`, dan **tambahkan isolasi wilayah desa** di `DokumenController` khusus untuk role `puskesos` (`$dokumen->pengajuan->desa_kelurahan_id === $user->adminPuskesos->desa_kelurahan_id`).
  2. Buat endpoint khusus Dinsos (mis. `GET /dinsos/pengajuan/{id}/surat-desa/{jenis}/preview` dan download scan `path_final`) di `routes/dinsos.php` + controller Dinsos (atau service render surat bersama) tanpa ketergantungan pada `$user->adminPuskesos`.
- **Risiko Jika Tidak Diperbaiki:** Admin Dinsos sama sekali tidak dapat memverifikasi dokumen bukti warga maupun legalitas 3 surat desa — alur kerja inti aplikasi ** lumpuh**.

---

### 2. `TC-16` — NIK Penuh 16 Digit Ditampilkan di Halaman Verifikasi Publik
- **Bukti Screenshot:** `TC-16-verifikasi-publik-valid.png` (menampilkan `3209991008880008` utuh).
- **Sumber Masalah (Terkonfirmasi):**
  - `routes/dinsos.php:40-42` sengaja membuka `/verifikasi-rekomendasi/{nomor}` tanpa middleware `auth` untuk pemindaian QR oleh pihak RS.
  - `resources/views/dinsos/surat/verifikasi-publik.blade.php:141` merender `{{ $surat->pengajuan->dataPasien->nik_pasien ?? '-' }}` secara mentah tanpa masking.
  - `app/Http/Controllers/Dinsos/SuratRekomendasiController.php:174-187` juga tidak membatasi query ke `where('status', 'terbit')`.
- **Rekomendasi Perbaikan:**
  1. Masking NIK pada halaman publik (mis. tampilkan 4 digit awal & 4 digit akhir: `3209********0008`) serta pertimbangkan masking sebagian nama/domisili sesuai keputusan PO (Dede Cantika).
  2. Tambahkan filter `where('status', 'terbit')` agar draf/surat batal tidak dianggap sah.
  3. Terapkan `throttle` rate-limiting pada route publik untuk mencegah enumerasi nomor surat.
- **Risiko Jika Tidak Diperbaiki:** Pelanggaran privasi / kebocoran data pribadi sensitif (PII) masyarakat yang dapat diakses publik tanpa autentikasi.

---

### 3. `TC-04`, `TC-05`, `TC-18`, `TC-20` — CSS Tabel & Badge Tidak Termuat
- **Bukti Screenshot:** `TC-04-pengajuan.png`, `TC-04-pengajuan-filter.png`, `TC-05a-detail-tab1.png`, `TC-18-laporan.png`, `TC-20-riwayat.png`.
- **Sumber Masalah (Terkonfirmasi):**
  - Definisi CSS `.table-editorial` (`:79-108`) dan `.urgent-flag-stamp` (`:136-147`) **hanya ditulis di dalam `@push('styles')` pada `resources/views/dinsos/dashboard.blade.php`**, tidak di layout induk `resources/views/layouts/dinsos.blade.php`.
  - Halaman lain yang memakainya tidak mendapat styling tersebut:
    - `resources/views/dinsos/pengajuan/index.blade.php:129,149` (`.table-editorial`, `.urgent-flag-stamp`)
    - `resources/views/dinsos/pengajuan/show.blade.php:145` (`.urgent-flag-stamp`)
    - `resources/views/dinsos/laporan/index.blade.php:152,196` (`.table-editorial`)
    - `resources/views/dinsos/riwayat/index.blade.php:28` (`.table-editorial`)
  - **Temuan serupa lintas modul (untuk diwaspadai):** Class pagination `.sipandu-pagination-*` dari `resources/views/vendor/pagination/custom.blade.php` (didaftarkan di `AppServiceProvider.php:23`) juga tidak didefinisikan di `layouts/dinsos.blade.php` maupun `layouts/puskesos.blade.php`.
- **Rekomendasi Perbaikan:** Pindahkan rule `.table-editorial`, `.reg-stamp`, `.urgent-flag-stamp`, serta tambahkan styling `.sipandu-pagination-*` ke `resources/views/layouts/dinsos.blade.php` (dan lakukan hal serupa untuk `.glass-table`/`.badge-urgent-tag` di `layouts/puskesos.blade.php`).
- **Risiko Jika Tidak Diperbaiki:** Tampilan tabel tidak terbaca/terpotong di desktop maupun mobile dan indikator kedaruratan (`URGENT`) tidak menonjol bagi verifikator.

---

### 4. `TC-03` & `TC-18` — Ketidaksesuaian Perhitungan `REKOMENDASI TERBIT`
- **Bukti Screenshot:** `TC-01-03-dashboard.png`, `TC-18-laporan.png` (menampilkan `2` padahal hanya `JMK-UJI2-0008` yang punya surat terbit; `RS Mitra Plumbon` menampilkan `1 TERBIT` untuk `JMK-UJI2-0007` yang masih `disetujui` tanpa record `surat_rekomendasis`).
- **Sumber Masalah (Terkonfirmasi di Kode & DB):**
  - `app/Http/Controllers/Dinsos/DashboardController.php:29`:
    `Pengajuan::whereIn('status', ['disetujui', 'selesai'])->where('updated_at', '>=', $thisMonth)->count()`
  - `app/Http/Controllers/Dinsos/LaporanController.php:28,36,45`:
    Menghitung `whereIn('status', ['disetujui', 'selesai'])` pada kartu `total_rekomendasi`, `rekapKecamatan`, dan `rekapRs` dengan sintaks kutip ganda SQL (`in ("disetujui", "selesai")`).
  - Bukti DB `sipandu_sosial_testing`: `JMK-UJI2-0007` berstatus `disetujui` dengan `surat_rekomendasis = NULL`, sedangkan `JMK-UJI2-0008` berstatus `selesai` dengan `surat_rekomendasis.status = 'terbit'`.
  - Selain itu, `DashboardController.php:29` menyaring `updated_at` alih-alih `surat_rekomendasis.tanggal_surat` atau `pengajuans.tanggal_selesai`, serta label `urgent_hari_ini` (`:28`) tidak memfilter tanggal hari ini.
- **Rekomendasi Perbaikan:**
  1. Pisahkan metrik `disetujui` (*Menunggu Penomoran*) dari `selesai` / `whereHas('suratRekomendasi', fn($q) => $q->where('status', 'terbit'))` (*Rekomendasi Terbit*).
  2. Gunakan `tanggal_selesai` atau `surat_rekomendasis.tanggal_surat` untuk metrik bulanan (bukan `updated_at`).
  3. Ganti kutip ganda SQL `"disetujui", "selesai"` di `LaporanController.php:36,45` menjadi kutip tunggal `'disetujui', 'selesai'`.
  4. Selaraskan label atau query `urgent_hari_ini` (dan tampilkan metrik `total_proses` yang sudah dihitung).
- **Risiko Jika Tidak Diperbaiki:** Laporan eksekutif dan angka penyerapan bantuan menjadi **tidak akurat** (melebih-lebihkan jumlah surat rekomendasi yang sudah benar-benar terbit).

---

### 5. `TC-19` — Ketidaksesuaian Alamat, Telepon, Logo & Tahun pada Kop Surat Laporan
- **Bukti Screenshot:** `TC-19-cetak-laporan.png` vs `TC-14-preview-rekomendasi.png`.
- **Sumber Masalah (Terkonfirmasi):**
  - `resources/views/dinsos/laporan/cetak.blade.php:105` menuliskan alamat hardcoded **`Jl. Sunan Drajat No. 1 Sumber • Telp: (0231) 321053`** (tanpa logo Kab. Cirebon).
  - `app/Http/Controllers/SuperAdmin/PengaturanController.php:22-23` juga menyimpan data yang sama (`No. 1`, `(0231) 321053`).
  - Sebaliknya, template resmi dari `templates/jamkesda.docx` dan `database/seeders/TemplateSuratSeeder.php:209` (juga baris `template_surats.id=4` di DB `sipandu_sosial_testing`, `has_321728 = 1135`) mencantumkan **`Jln. Sunan Drajat No. 16 Telp./Fax. (0231) 321728 SUMBER`**.
  - `resources/views/dinsos/laporan/cetak.blade.php:107` juga menuliskan **`TAHUN 2026`** secara statis, bukan dinamis dari rentang periode / `date('Y')`.
- **Catatan Dugaan / Perlu Konfirmasi PO:** Alamat/telepon resmi terkini Dinas Sosial Kabupaten Cirebon (*No. 1 / 321053* atau *No. 16 / 321728*) **harus dikonfirmasi ke Product Owner / pihak Dinas Sosial** sebelum diseragamkan.
- **Rekomendasi Perbaikan:** Setelah alamat resmi dikonfirmasi, simpan di satu sumber terpusat (`config/` atau tabel pengaturan) dan gunakan bersama di `cetak.blade.php`, `TemplateSuratSeeder.php`, serta `PengaturanController.php`; sertakan `logo_cirebon.png` dan ganti `TAHUN 2026` menjadi dinamis berdasarkan `$dateRange`.
- **Risiko Jika Tidak Diperbaiki:** Menurunkan kredibilitas dokumen resmi dinas dan membingungkan penerima surat/auditor.

---

### 6. `TC-14` — Duplikasi Alamat RT/RW, Double Encoding URL, Lokasi `di SUMBER`, & Form Aktif pada Berkas Selesai
Terdapat **4 penyebab terpisah** pada satu halaman preview & detail berkas selesai:

#### 6a. Duplikasi RT/RW pada Alamat Surat Rekomendasi
- **Bukti:** Screenshot `TC-14-preview-rekomendasi.png` & query DB `JMK-UJI2-0008`: `alamat_pasien = 'Blok Pengujian RT 001 / RW 002 (Data Fiktif)'`, `rt = '001'`, `rw = '002'`.
- **Sumber Masalah (Terkonfirmasi):** `SuratRekomendasiController.php:254-256` selalu menambahkan `"RT {$rt} / RW {$rw}"` tanpa memeriksa apakah string `RT`/`RW` sudah terdapat pada `$alamatJalan`. Pola input serupa juga terdapat pada `Sprint2TestingSeeder.php` dan `SamplePengajuanSeeder.php:61`.
- **Rekomendasi:** Cek pola regex `stripos`/`preg_match('/\brt\b/i', $alamatJalan)` sebelum menempelkan RT/RW di controller, serta rapikan format data contoh seeder agar tidak menggabungkan RT/RW ke kolom `alamat_pasien`.

#### 6b. Double-Encoding `%252F` pada Tautan `UJI VERIFIKASI PUBLIK`
- **Bukti:** URL hasil klik di `TC-16`: `/verifikasi-rekomendasi/460+%252F+UJI-001+%252F+LINJAMSOS+%252F+XII+%252F+2026`.
- **Sumber Masalah (Terkonfirmasi):**
  - `SuratRekomendasiController.php:126` memanggil `route('rekomendasi.verifikasi-publik', urlencode($surat->nomor_surat))`.
  - Helper `route()` Laravel kembali meng-encode karakter `%` dari hasil `urlencode()` menjadi `%25`, sehingga `%2F` berubah menjadi **`%252F`**.
  - Kebetulan permintaan tetap `200 OK` di `php artisan serve` karena Laravel routing mendekode URL sekali dan `verifikasiPublik()` (`:176`) memanggil `urldecode($nomor)` untuk kedua kalinya.
- **Rekomendasi (Perhatikan Jebakan Regresi!):** Ubah arsitektur verifikasi ke **kode token/hash acak** atau **query parameter** (`/verifikasi-rekomendasi?nomor=...`) agar tidak bergantung pada karakter `/` di path URL (yang juga bermasalah pada `AllowEncodedSlashes` di Apache/Laragon). Jika tetap memakai path param, hapus `urlencode()` dan sesuaikan `urldecode()` secara bersamaan — jangan ubah satu sisi saja.

#### 6c. Hardcoded `di S U M B E R` untuk RS di Kota Cirebon
- **Bukti:** `database/seeders/TemplateSuratSeeder.php:242` (`has_sumber = 2658` di tabel `template_surats.id=4`) dan screenshot `TC-14-preview-rekomendasi.png`.
- **Sumber Masalah (Terkonfirmasi — Kontradiksi Domain):** File master `templates/jamkesda.docx` aslinya menulis `di S U M B E R` **selaras** dengan paragraf isi *"meminta bantuan kepada Dinas Kesehatan Kabupaten Cirebon"* (yang memang berlokasi di Sumber). Namun `SuratRekomendasiController.php:228-230` mengisi `{{TUJUAN}}` dengan `'Direktur ' . $namaRs` (mis. `RSUD Gunung Jati Cirebon` di Kota Cirebon).
- **Rekomendasi (Perlu Konfirmasi PO):** Konfirmasi apakah surat resmi memang ditujukan kepada **Kepala Dinas Kesehatan Kabupaten Cirebon di SUMBER** (sesuai isi `jamkesda.docx`) atau kepada **Direktur RS masing-masing** (lalu jadikan lokasi kota dinamis sesuai RS).

#### 6d. Form `Sidang Putusan` Tetap Aktif pada Berkas Status `SELESAI`
- **Bukti:** Temuan pada `/dinsos/pengajuan/8` saat `TC-14`.
- **Sumber Masalah (Terkonfirmasi):**
  - `resources/views/dinsos/pengajuan/show.blade.php:313-370` merender form `Sidang Putusan` tanpa kondisi status.
  - `app/Http/Controllers/Dinsos/VerifikasiController.php:18-53` juga tidak memiliki *state guard* untuk menolak perubahan status dari berkas yang sudah `selesai` atau `ditolak` (maupun yang masih `draft` / `menunggu_verifikasi_desa`).
- **Rekomendasi:** Nonaktifkan/sembunyikan form di Blade dan **wajib** tambahkan validasi state guard di backend (`VerifikasiController::putusan()`).
- **Catatan Tambahan `TC-14`:** Kolom `pekerjaan` tidak ada di `data_pasiens`/`data_pemohons` (`SuratRekomendasiController.php:252,260`), sehingga selalu fallback hardcoded. Juga `{!! $renderedHtml !!}` (`preview.blade.php:145`) belum meng-escape nilai input user (`e()`), dan `downloadDocx()` (`:158`) belum memakai `htmlspecialchars(..., ENT_XML1)`.
- **Risiko Jika Tidak Diperbaiki:** Surat resmi cetak dapat salah alamat/format, tautan verifikasi gagal di Apache/Laragon, keputusan final `selesai` bisa tertimpa secara tidak sengaja, dan risiko XSS/korupsi XML `.docx`.

---

### 7. `TC-04` — Tombol `EKSPOR CSV DATA` Mengabaikan Filter Aktif
- **Bukti Screenshot:** `TC-04-pengajuan-filter.png`.
- **Sumber Masalah (Terkonfirmasi):**
  - `resources/views/dinsos/pengajuan/index.blade.php:116` merender `href="{{ route('dinsos.laporan.export-csv') }}"` statis tanpa `request()->query()`.
  - `app/Http/Controllers/Dinsos/LaporanController.php:59-68` hanya membaca parameter `periode` (`start_date`/`end_date`) dengan default `'bulan_ini'`; **tidak** membaca filter `q`, `kecamatan`, `desa_id`, `rumah_sakit`, `desil`, `status`, maupun `urgent_only`.
- **Rekomendasi:** Teruskan `request()->query()` pada tautan ekspor, dan tambahkan dukungan filter yang sama (sebaiknya diekstrak ke *query scope* atau *service* bersama antara `PengajuanController@index` dan `LaporanController@exportCsv`) serta mitigasi *CSV formula injection*.
- **Risiko Jika Tidak Diperbaiki:** Admin Dinsos mengira mengunduh hasil filter, padahal menerima data seluruh periode `bulan_ini` (potensi salah pelaporan).

---

### 8. `TC-05` — Riwayat Status (`statusHistories`) Tidak Tampil di Halaman Detail
- **Bukti Screenshot:** `TC-05a-detail-tab1.png`, `TC-05b-detail-tab2.png`.
- **Sumber Masalah (Terkonfirmasi):**
  - `app/Http/Controllers/Dinsos/PengajuanController.php:135` **sudah melakukan eager-load** `'statusHistories.user'` (serta `'dokumenPengajuans.pemeriksaans'` pada `:132`).
  - Namun `resources/views/dinsos/pengajuan/show.blade.php` (406 baris) **sama sekali tidak memiliki blok Blade** yang menampilkan `$pengajuan->statusHistories` (berbeda dari `puskesos/pengajuan/show.blade.php:290-302` yang sudah memiliki komponen timeline).
- **Rekomendasi:** Tambahkan kartu timeline **Riwayat & Audit Berkas** di `dinsos/pengajuan/show.blade.php` menggunakan komponen/style editorial broadsheet dan `$sh->getStatusLabel($sh->status_baru)`.
- **Risiko Jika Tidak Diperbaiki:** Verifikator Dinsos tidak dapat melihat jejak keputusan sebelumnya (siapa yang memeriksa, kapan, dan catatan revisi) langsung pada layar telaah.

---

### 9. `TC-09` — Radio Button Kembali ke `SETUJUI` Setelah Validasi Tolak Gagal
- **Bukti Screenshot:** `TC-09-validasi-tolak.png`.
- **Sumber Masalah (Terkonfirmasi):**
  - `resources/views/dinsos/pengajuan/show.blade.php:319` menulis atribut `checked` permanen pada radio `value="setuju"` tanpa memeriksa `old('putusan', 'setuju')`.
  - Baris 350 menulis `style="display: none;"` permanen pada `#fieldAlasanPenolakan` tanpa memeriksa `old('putusan') === 'tolak'`.
  - Baris 354 & 362 juga tidak memakai `old('alasan_penolakan')` dan `old('catatan_dinsos')`.
  - `VerifikasiController.php:23-27` tidak menyediakan pesan validasi kustom berbahasa Indonesia (dan `APP_LOCALE=en` di `.env`).
- **Rekomendasi:** Gunakan `old('putusan', 'setuju') === 'tolak' ? 'checked' : ''`, tampilkan `#fieldAlasanPenolakan` saat `old('putusan') === 'tolak'`, isi `old()` pada kedua textarea, tambahkan pesan validasi Bahasa Indonesia, dan ubah `APP_LOCALE=id` (dengan paket lang `id`).
- **Risiko Jika Tidak Diperbaiki:** Risiko tinggi **kesalahan manusia (*human error*)** — admin yang awalnya ingin menolak namun lupa alasan bisa tidak sengaja menekan kirim lagi dalam kondisi radio sudah kembali ke **`SETUJUI`**.

---

### 10. `TC-20` — Status `DRAFT` & Aktivitas Tingkat Desa Tampil di Risalah Sidang Dinsos
- **Bukti Screenshot:** `TC-20-riwayat.png`.
- **Sumber Masalah (Terkonfirmasi di Kode & DB):**
  - `app/Http/Controllers/Dinsos/RiwayatController.php:16` menjalankan `StatusHistory::with([...])` **tanpa filter `whereNotIn('status_baru', ['draft'])` maupun filter cakupan tingkat kabupaten**.
  - Bukti DB `sipandu_sosial_testing`: tabel `status_histories` memuat baris `draft` (1), `menunggu_verifikasi_desa` (2), `perbaikan_desa` (1), dan `proses_surat_desa` (1) yang seluruhnya ikut dikembalikan ke halaman `/dinsos/riwayat`.
- **Rekomendasi:** Minimal kecualikan `draft` (`where('status_baru', '!=', 'draft')`) dan tambahkan filter UI status/tingkat (`Kabupaten` vs `Semua Tahap`), tanggal, dan aktor.
- **Risiko Jika Tidak Diperbaiki:** Riwayat kabupaten tercampur oleh draf pribadi warga yang belum pernah diajukan ke desa maupun Dinsos.

---

## 3. Urutan Prioritas Perbaikan yang Direkomendasikan

| Tahap | Item Perbaikan | File Utama yang Perlu Diubah | Dampak Perubahan |
|---|---|---|---|
| **P0 — Kritis (Wajib Dulu)** | 1. Perbaiki `403` akses dokumen warga (`TC-07`, & sekaligus `TC-25` Admin Desa!) | `routes/masyarakat.php`, `app/Http/Controllers/Masyarakat/DokumenController.php` | Membuka fungsi verifikasi dokumen bagi Puskesos & Dinsos; tambahkan cek isolasi desa untuk `puskesos` |
| **P0 — Kritis (Wajib Dulu)** | 2. Buat endpoint preview/download surat desa khusus Dinsos (`TC-08`) | `routes/dinsos.php`, `app/Http/Controllers/Dinsos/PengajuanController.php` (atau controller baru), `resources/views/dinsos/pengajuan/show.blade.php` | Membuka audit 3 surat desa bagi Dinsos tanpa merusak isolasi Puskesos |
| **P1 — Tinggi** | 3. Masking NIK publik + filter `status = 'terbit'` + throttle (`TC-16`) | `resources/views/dinsos/surat/verifikasi-publik.blade.php`, `SuratRekomendasiController.php`, `routes/dinsos.php` | Melindungi privasi/PII & mencegah enumerasi |
| **P1 — Tinggi** | 4. Pindahkan CSS `.table-editorial`, `.urgent-flag-stamp`, & pagination ke layout (`TC-04`, `05`, `18`, `20`) | `resources/views/layouts/dinsos.blade.php`, `resources/views/dinsos/dashboard.blade.php` | Memulihkan keterbacaan 4 halaman Dinsos sekaligus |
| **P1 — Tinggi** | 5. Tambahkan state guard putusan + pulihkan `old()` radio/textarea (`TC-09`, `TC-14`) | `VerifikasiController.php`, `resources/views/dinsos/pengajuan/show.blade.php` | Mencegah penimpaan status final & kesalahan klik setuju |
| **P2 — Sedang** | 6. Perbaiki agregat `REKOMENDASI TERBIT` & kutip ganda SQL (`TC-03`, `TC-18`) | `DashboardController.php`, `LaporanController.php`, `resources/views/dinsos/laporan/index.blade.php` | Angka dashboard & laporan akurat serta portabel SQL |
| **P2 — Sedang** | 7. Sinkronisasi kop surat, duplikasi RT/RW, encoding URL publik, escaping HTML/XML (`TC-14`, `TC-19`) | `SuratRekomendasiController.php`, `TemplateSuratSeeder.php`, `resources/views/dinsos/laporan/cetak.blade.php`, `PengaturanController.php` | Konsistensi dokumen resmi & keamanan XSS/XML *(tunggu konfirmasi PO untuk alamat & tujuan surat)* |
| **P2 — Sedang** | 8. Ekspor CSV mengikuti filter, tampilkan `statusHistories` di detail, filter `draft` di `/dinsos/riwayat` (`TC-04`, `05`, `20`) | `LaporanController.php`, `pengajuan/index.blade.php`, `pengajuan/show.blade.php`, `RiwayatController.php` | Akurasi pelaporan & jejak audit lebih jelas |
| **P3 — Rendah** | 9. Lokalisasi Bahasa Indonesia (`APP_LOCALE=id` + pesan validasi) & perbaikan atribut `<label for>` | `.env` (disepakati tim), `VerifikasiController.php`, form Blade Dinsos | Konsistensi bahasa & aksesibilitas |

> **Fakta vs Dugaan:** Seluruh penyebab teknis di atas **sudah terkonfirmasi langsung** dari source code & database. Satu-satunya hal yang masih berstatus **perlu konfirmasi bisnis/PO** adalah: (a) alamat & telepon resmi terkini Dinas Sosial (`No. 1 / 321053` vs `No. 16 / 321728`), (b) tujuan surat rekomendasi resmi (`Kepala Dinkes Kab. Cirebon di SUMBER` vs `Direktur RS`), (c) kebijakan apakah kolom `pekerjaan` pasien/KK dan pejabat dinamis perlu ditambahkan ke skema DB, dan (d) aturan masking nama/NIK pada halaman publik.

---

## 4. Kesimpulan: Lanjut Uji Admin Desa atau Perbaiki Kritis Terlebih Dahulu?

**Rekomendasi: PERBAIKI BLOCKER KRITIS (`P0`) TERLEBIH DAHULU sebelum melanjutkan pengujian penuh Admin Desa, atau lanjutkan pengujian Admin Desa dengan kesadaran penuh bahwa `TC-25` pasti akan `FAIL 403`.**

Alasan berbasis bukti:
1. Bug `P0` **`routes/masyarakat.php:10,24` (`role:masyarakat`)** yang menyebabkan `TC-07` `403` pada Admin Dinsos **adalah bug yang persis sama** yang memblokir tombol *"Lihat"* dokumen warga di Admin Desa (`TC-25`, sudah terkonfirmasi `HTTP 403` saat verifikasi HTTP kernel database testing).
2. Jika tujuan tim saat ini adalah **mendapatkan baseline QA Sprint 2 lengkap sebelum sprint perbaikan**, pengujian Admin Desa (`TC-21` s.d. `TC-35`) **tetap layak dijalankan segera** (karena 11 dari 12 fitur Admin Desa lain tidak terhalang bug Dinsos selain `TC-25`), sehingga seluruh bug kedua modul dapat diperbaiki dalam **satu siklus perbaikan terpadu**.
3. Namun jika tujuannya adalah **menyelesaikan Demo / Sprint Review atau menguji alur E2E (`TC-36`) sampai PASS**, maka **wajib selesaikan perbaikan `P0` (`TC-07`, `TC-08`, `TC-25`) dan `P1` (`TC-16` PII, CSS layout, state guard + `old()`) terlebih dahulu**, lalu jalankan *re-test* beserta `TC-10`, `TC-11`, dan `TC-12`.
