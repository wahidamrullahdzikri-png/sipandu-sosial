# Persiapan Branch GitHub Felisya — Admin Desa (Sprint 2)

**Repository Resmi:** `https://github.com/wahidamrullahdzikri-png/sipandu-sosial`  
**Lokasi Workspace Branch Felisya:** `C:\laragon\www\sipandu_sosial_branch_desa`  
**Sumber Perubahan:** `C:\laragon\www\sipandu_sosial_felisya`  
**Tanggal:** 22 Desember 2026

---

## 1. Baseline yang Digunakan
- **Baseline:** `origin/main` terbaru (commit `0e4d4b6` — *Initial commit: Aplikasi SIPANDU SOSIAL (JAMKESDA Kab. Cirebon)*).
- **Status Remote Lainnya (Tidak Disentuh):**
  - PR #1 (`feat/admin-dinsos-sprint2`, commit `ba84774`) — pekerjaan Admin Dinsos (Asyifa), status `OPEN`.
  - PR #2 (`docs/po-sprint2-backlog-uat`, commit `050a55a`) — dokumentasi Product Owner, status `OPEN`.

---

## 2. Branch yang Dibuat
- **Nama Branch:** `feat/admin-desa-sprint2`
- **Asal Branch:** `origin/main` (`0e4d4b6`), dibuat pada clone terpisah `C:\laragon\www\sipandu_sosial_branch_desa`.
- **Status Git:** Perubahan masih berada di working tree lokal (belum di-commit, belum di-push, dan belum di-merge sesuai batasan).

---

## 3. Daftar File yang Dimasukkan ke `feat/admin-desa-sprint2`

### Kode Aplikasi & Route (Khusus Admin Desa / Puskesos)
- `routes/puskesos.php`
- `app/Http/Controllers/Puskesos/Concerns/ResolvesPuskesosContext.php` *(baru)*
- `app/Http/Controllers/Puskesos/DashboardController.php`
- `app/Http/Controllers/Puskesos/PengajuanController.php`
- `app/Http/Controllers/Puskesos/PemeriksaanController.php`
- `app/Http/Controllers/Puskesos/SuratController.php`
- `app/Http/Controllers/Puskesos/PenerusanController.php`
- `app/Http/Controllers/Puskesos/RiwayatController.php`
- `app/Http/Controllers/Puskesos/ProfilController.php`

### Views & Layout Puskesos
- `resources/views/layouts/puskesos.blade.php`
- `resources/views/puskesos/dashboard.blade.php`
- `resources/views/puskesos/pengajuan/index.blade.php`
- `resources/views/puskesos/pengajuan/show.blade.php`
- `resources/views/puskesos/pengajuan/create-bantuan.blade.php`
- `resources/views/puskesos/surat/index.blade.php`
- `resources/views/puskesos/surat/preview.blade.php`
- `resources/views/puskesos/riwayat/index.blade.php`
- `resources/views/puskesos/profil/index.blade.php`

### Test Otomatis, Konfigurasi Git, & Dokumentasi Felisya
- `tests/Feature/PuskesosActionsTest.php`
- `tests/Feature/PuskesosSecurityAndFeatureTest.php` *(baru)*
- `.gitignore`
- `AUDIT-AWAL-ADMIN-DESA-FELISYA.md`
- `HASIL-PENGUJIAN-ADMIN-DESA.md`
- `LOG-PERBAIKAN-ADMIN-DESA.md`
- `AUDIT-FINAL-KESIAPAN-GITHUB-FELISYA.md`
- `PERSIAPAN-BRANCH-FELISYA.md`
- `screenshots-pengujian/admin-desa/*.png` (14 file screenshot aktual)

---

## 4. Daftar File yang Dikecualikan (Tidak Dimasukkan)
1. **File Lintas Modul (Bukan Kontribusi Inti Admin Desa):**
   - `tests/Feature/DinsosActionsTest.php` (tetap sesuai `origin/main` agar tidak bersinggungan dengan PR #1 Asyifa).
   - `tests/Feature/MasyarakatModuleTest.php` (tetap sesuai `origin/main`).
   - `tests/Feature/EndToEndFlowTest.php` (tetap sesuai `origin/main`).
   - Seluruh file `app/Http/Controllers/Dinsos/*`, `app/Http/Controllers/Masyarakat/*`, `resources/views/dinsos/*`, `routes/dinsos.php`, `routes/masyarakat.php`.
2. **File Sensitif, Dependensi, & Sementara (Ter-ignore oleh `.gitignore`):**
   - `.env`, `vendor/`, `node_modules/`, `public/build/`
   - `storage/app/backups/`, `storage/app/private/`, `storage/logs/*`, `storage/framework/*`

---

## 5. Konflik & Ketergantungan yang Ditemukan
1. **Konflik Ringan `.gitignore` dengan PR #1 (`feat/admin-dinsos-sprint2`):**
   - PR #1 juga memodifikasi `.gitignore` pada bagian `/storage/logs/*` s.d. `*.bak`. Cabang `feat/admin-desa-sprint2` menambahkan `/storage/app/backups/` dan `/storage/app/private/` di bawah `/storage/*.key`. Jika PR #1 di-merge lebih dulu ke `main`, cukup selesaikan konflik baris `.gitignore` dengan mempertahankan kedua blok aturan.
2. **Ketergantungan Lintas Modul pada `DokumenController.php`:**
   - Pada `origin/main` (sebelum PR #1 Asyifa di-merge), `App\Http\Controllers\Masyarakat\DokumenController` masih memeriksa keberadaan file sebelum otorisasi desa (`404` alih-alih `403`). Perubahan otorisasi `DokumenController.php` dimiliki oleh PR #1 (`feat/admin-dinsos-sprint2`), sehingga **tidak diambil** ke branch Felisya agar tidak menimbulkan konflik PR.

---

## 6. Hasil Pengujian pada Branch `feat/admin-desa-sprint2`
Pengujian dijalankan langsung di `C:\laragon\www\sipandu_sosial_branch_desa` terhadap database `sipandu_sosial_felisya`:
- **Suite Puskesos (`PuskesosModuleTest`, `PuskesosActionsTest`, `PuskesosSecurityAndFeatureTest`):** **19/20 PASS, 1 FAIL** (59 assertions).
  - *1 FAIL:* `PuskesosSecurityAndFeatureTest::test_puskesos_cannot_access_dokumen_from_other_desa` mengharapkan `403` namun menerima `404` karena `DokumenController.php` di `origin/main` belum memiliki perbaikan urutan otorisasi dari PR #1 (`feat/admin-dinsos-sprint2`).
- **Full Suite (`php artisan test`):** **38/40 PASS, 2 FAIL** (114 assertions).
  - *FAIL 1:* `EndToEndFlowTest::test_complete_jamkesda_lifecycle_end_to_end` (baris 134 — test bawaan repo mengharapkan redirect ke `/puskesos/pengajuan/{id}`, sedangkan alur terbaru mengarahkan `setujui` ke `/puskesos/pengajuan/{id}/surat`).
  - *FAIL 2:* `PuskesosSecurityAndFeatureTest::test_puskesos_cannot_access_dokumen_from_other_desa` (404 vs 403 karena ketergantungan PR #1 di atas).

---

## 7. Hasil Pemeriksaan Keamanan
- `git status --short` memastikan **tidak ada** `.env`, `vendor/`, `node_modules/`, `storage/app/backups/`, `storage/app/private/`, log, cache, atau dump SQL yang masuk daftar tracked/untracked.
- `git diff --check` melaporkan **0 error whitespace**, hanya pemberitahuan `new blank line at EOF` pada beberapa file Blade.
- Tidak ada password pengujian atau NIK asli pada file dokumentasi yang disiapkan.

---

## 8. Status Kesiapan Pull Request
**SIAP UNTUK COMMIT & PULL REQUEST (Dengan Catatan Urutan Merge):**
- Seluruh perubahan kode Admin Desa terisolasi bersih dari `origin/main` tanpa menyentuh file PR #1 (Asyifa) maupun modul Masyarakat (Dzikri).
- **Rekomendasi Urutan Merge:** Merge **PR #1 (`feat/admin-dinsos-sprint2`)** terlebih dahulu ke `main` agar perbaikan `DokumenController.php` masuk, lalu rebase/merge `feat/admin-desa-sprint2` (menyelesaikan konflik trivial `.gitignore`), sehingga `test_puskesos_cannot_access_dokumen_from_other_desa` menjadi `403 PASS` dan seluruh 20/20 test Puskesos lulus di `main`.
