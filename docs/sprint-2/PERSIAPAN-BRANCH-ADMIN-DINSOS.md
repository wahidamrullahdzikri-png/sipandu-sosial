# PERSIAPAN BRANCH ADMIN DINSOS — SPRINT 2 (`feat/admin-dinsos-sprint2`)

> **Tanggal:** 22 Desember 2026  
> **PIC Developer 2:** Asyifa Lutfi Maulana (`guasyifa9-del`)  
> **Workspace Asli (Backup/Sumber):** `C:\laragon\www\sipandu_sosial` (`6b654ba` — tidak diubah)  
> **Workspace Branch Baru:** `C:\laragon\www\sipandu_sosial_branch_dinsos`  
> **Repository GitHub:** `https://github.com/wahidamrullahdzikri-png/sipandu-sosial` *(belum di-push & belum dibuat PR)*

---

## 1. Kondisi Repository Sebelum Pemindahan

- **Lokal (`C:\laragon\www\sipandu_sosial`):** 1 branch `main`, 1 root-commit snapshot `6b654bab749c1c9963191b71051d39c6c29c8b7f` (`6b654ba`), tanpa remote `origin`, dengan `AUDIT-FINAL-TUGAS-9.md` dan `GIT-EVIDENCE-DEVELOPER-2.md` tersedia.
- **GitHub (`origin/main`):** 1 branch `main`, 1 commit `0e4d4b6a16fd07635ecf045014e5e5922ece0f8a` (`0e4d4b6`, `2026-12-04T09:03:55Z` oleh `wahidamrullahdzikri-png`), 0 PR. `guasyifa9-del` memiliki akses collaborator `write`.
- Kedua riwayat merupakan *unrelated histories*.

---

## 2. Hasil Pemeriksaan Keamanan `sipandu_sosial.sql` (Commit GitHub `0e4d4b6`)

Pemeriksaan pada `sipandu_sosial.sql` (`242.376` byte, `1.606` baris) di repository publik GitHub menemukan:
- **18 tabel** berisi `INSERT INTO` (termasuk `users`, `admin_dinsos`, `admin_puskesos`, `profil_masyarakats`, `data_pasiens`, `data_pemohons`, `sessions`, `surat_administrasis`, `surat_rekomendasis`).
- Terdeteksi: **`5` hash password Bcrypt**, **`8` nomor 16 digit (pola NIK)**, **`21` nomor telepon (`08...`)**, **`6` alamat email** (termasuk domain `gmail.com`/`yahoo`), dan **`1` `INSERT` tabel `sessions`**. Tidak ditemukan pola API key/token (`AIza`/`ghp_`/`sk-`).
- **Kesimpulan Keamanan SQL:** **Mengandung data sensitif / PII & hash akun** — sesuai aturan, **tidak dilakukan push maupun PR ke GitHub**, dan riwayat GitHub tidak diubah sepihak. Pemindahan hanya disiapkan secara lokal sambil menunggu keputusan pemilik repository (`wahidamrullahdzikri-png`) untuk membersihkan/menangani `sipandu_sosial.sql`.

---

## 3. Baseline & Branch Baru

- **Baseline GitHub:** `origin/main` @ `0e4d4b6a16fd07635ecf045014e5e5922ece0f8a`
- **Nama Branch Baru:** `feat/admin-dinsos-sprint2` (dibuat di workspace terpisah `C:\laragon\www\sipandu_sosial_branch_dinsos`, tanpa menyentuh `main` lokal maupun `C:\laragon\www\sipandu_sosial`).

---

## 4. Daftar File yang Berhasil Dipindahkan

- **Keamanan & Routing (`Commit 1`):**
  - `.gitignore` *(diperketat untuk `*.sql`, `*.sqlite*`, `*.bak`, `/sipandu_sosial/`, log/cache/session)*
  - `routes/masyarakat.php` *(ketergantungan P0: pemisahan grup middleware dokumen agar dapat diakses `dinsos`/`puskesos`/`superadmin` dengan otorisasi di controller)*
  - `app/Http/Controllers/Masyarakat/DokumenController.php` *(ketergantungan P0: otorisasi role/kepemilikan/wilayah/status + path containment + `nosniff`)*
  - `routes/dinsos.php`
  - `app/Http/Controllers/Dinsos/PengajuanController.php`
  - `app/Http/Controllers/Dinsos/VerifikasiController.php`
  - `app/Http/Controllers/Dinsos/SuratRekomendasiController.php`
  - `resources/views/dinsos/surat/verifikasi-publik.blade.php`
- **Fitur, UI, & Laporan Admin Dinsos (`Commit 2`):**
  - `app/Models/Pengajuan.php` *(penambahan `scopeFilterDinsos()`)*
  - `app/Http/Controllers/Dinsos/DashboardController.php`, `LaporanController.php`, `RiwayatController.php`
  - `resources/views/layouts/dinsos.blade.php`
  - `resources/views/dinsos/` (`dashboard`, `laporan/index`, `laporan/cetak`, `pengajuan/index`, `pengajuan/show`, `riwayat/index`, `surat/buat-rekomendasi`, `surat/preview`)
  - `public/images/surat/logo_cirebon.png`, `public/images/surat/tte_bsre.png`
  - `database/seeders/Sprint2TestingSeeder.php`
- **Dokumentasi & Bukti Pengujian (`Commit 3` + laporan ini):**
  - `docs/sprint-2/` (`01`–`08`, `database-testing/01`–`06`, `hasil-pengujian-admin-dinsos.md`, `analisis-root-cause-admin-dinsos.md`, `hasil-regression-admin-dinsos.md`, `perbaikan/01`–`05`, `INDEX-DOKUMENTASI-PERBAIKAN.md`, `FINAL-AUDIT-DEVELOPER-2.md`, `GIT-EVIDENCE-DEVELOPER-2.md`, `AUDIT-FINAL-TUGAS-9.md`, `PERSIAPAN-BRANCH-ADMIN-DINSOS.md`, serta `56` PNG di `screenshots-pengujian/`).

---

## 5. Daftar File yang Sengaja Tidak Dipindahkan

| File / Folder | Alasan Tidak Dipindahkan |
|---|---|
| `.env`, `database/database.sqlite`, `vendor/`, `node_modules/`, `storage/logs/*`, `storage/framework/sessions/*` | File rahasia, dependensi, database lokal, dan file sementara (diabaikan `.gitignore`). |
| `docs/sprint-2/*.zip` (`database-testing.zip`, `perbaikan-tahap-1.zip`, `perbaikan-tahap-2.zip`) | Arsip ZIP sementara; seluruh isi dokumen & screenshot aslinya sudah dipindahkan. |
| `docs/sprint-2/audit/` | Salinan duplikat dokumen `01`–`08` yang sudah ada di `docs/sprint-2/`. |
| `database/seeders/TemplateSuratSeeder.php` | Mengandung perubahan template Puskesos (`surat_permohonan`, `sktm`, `sptjm`) sebelum Sprint 2; dikembalikan ke `0e4d4b6` agar tidak menimpa pekerjaan modul Admin Desa. |
| Perubahan modul Masyarakat / Puskesos / SuperAdmin lainnya & `sipandu_sosial/` bersarang | Bukan bagian kontribusi Developer 2. |

---

## 6. Rencana & Hasil Commit pada `feat/admin-dinsos-sprint2`

1. **`056fb53`** — `fix(admin-dinsos): perbaiki keamanan dokumen lintas-role dan validasi verifikasi` (`8` file)
2. **`2c29bea`** — `feat(admin-dinsos): lengkapi dashboard, pengajuan, surat rekomendasi, riwayat, dan laporan` (`14` file)
3. **`6b0600a`** — `docs(sprint-2): lengkapi dokumentasi audit, perbaikan 01-05, dan bukti pengujian Admin Dinsos` (`82` file)
4. *(Commit dokumen laporan ini ditambahkan setelah seluruh pengujian selesai)*

*(Seluruh commit menggunakan identitas aktual `Lutfii <guasyifa9@gmail.com>`.)*

---

## 7. Hasil Pengujian Aktual di Branch Baru (`feat/admin-dinsos-sprint2`)

- **Pemeriksaan Syntax PHP (`php -l`):** `21` file PHP berubah → **0 error**.
- **Pengujian Regression Suite (`run_regression_branch.php`, transaksi rollback pada `sipandu_sosial_testing`):** **`29 PASS, 2 FAIL`** dari `31` pengecekan.
  - **Penyebab 2 FAIL (`TC-08` HTTP `500`):** `Dinsos\PengajuanController::previewSuratDesa()` memanggil `view('puskesos.surat.preview')`, dan baseline `0e4d4b6` milik repository GitHub memiliki versi view/middleware Puskesos tanggal 4 Desember 2026 (sebelum pembaruan modul Puskesos oleh Felisya). Selain itu, `php artisan route:list` pada baseline `0e4d4b6` gagal karena `routes/web.php` di `0e4d4b6` mereferensikan `VerifikasiSuratController` yang tidak ada di `0e4d4b6`.
  - **Pada workspace terintegrasi lokal (`6b654ba`):** seluruh `31/31` pengecekan regression suite sebelumnya **PASS** (dan uji otomatis `01`–`05`: `92 PASS, 0 FAIL`; visual Chrome: `9 PASS, 0 FAIL`).
- **Pemeriksaan `git status` & Keamanan:** Bersih; `0` file `.env`, `.sql`, `.sqlite`, `.bak`, `vendor/`, atau password testing ikut ter-commit.

---

## 8. Status Kesiapan Push & Pull Request serta Tindak Lanjut

- **Status Saat Ini:** Branch `feat/admin-dinsos-sprint2` dan commit sudah siap secara lokal dan telah diaudit, **BELUM di-push dan BELUM dibuat PR**.
- **Penghambat Publikasi:**
  1. **Temuan `sipandu_sosial.sql` di `origin/main` (`0e4d4b6`)** yang memuat hash password & data pribadi — menunggu keputusan `wahidamrullahdzikri-png` (penghapusan/pembersihan history atau konfirmasi repo privat).
  2. **Ketergantungan `TC-08` (`puskesos.surat.preview`)** yang membutuhkan sinkronisasi pembaruan modul Puskesos (Felisya) ke `main` agar `TC-08` berjalan `200 OK` saat PR digabungkan.
