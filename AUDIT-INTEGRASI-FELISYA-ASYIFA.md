# Audit Integrasi Branch Felisya (`feat/admin-desa-sprint2`) dengan PR #1 Asyifa (`feat/admin-dinsos-sprint2`)

**Workspace Branch Felisya:** `C:\laragon\www\sipandu_sosial_branch_desa`  
**Branch Felisya:** `feat/admin-desa-sprint2` (dari `origin/main` `0e4d4b6`)  
**PR Target Pembanding:** PR #1 (`https://github.com/wahidamrullahdzikri-png/sipandu-sosial/pull/1`, branch `feat/admin-dinsos-sprint2`, commit `ba84774`)  
**Tanggal Audit:** 22 Desember 2026  
**Sifat Audit:** Read-only (tanpa commit, push, merge, rebase, cherry-pick, atau perubahan kode).

---

## A. Audit Dependensi Antar-Branch

### 1. `app/Http/Controllers/Masyarakat/DokumenController.php`
- **Pada `origin/main` (`0e4d4b6`):**
  - Method `show()` dan `download()` memeriksa otorisasi dengan `$isAdmin = in_array($user->role, ['puskesos', 'dinsos', 'superadmin']);` **tanpa memeriksa `desa_kelurahan_id`**, lalu memeriksa `Storage::disk('local')->exists($dokumen->path_file)`.
  - Akibatnya, ketika akun `puskesos` mencoba mengakses dokumen milik desa lain yang file dummy-nya tidak ada di disk, sistem lolos dari pengecekan `$isAdmin` lalu berhenti pada pengecekan file fisik dan mengembalikan **HTTP `404`** (bukan **HTTP `403`**). Secara keamanan di `origin/main`, jika file tersebut ada di disk, akun `puskesos` desa lain bahkan bisa membukanya!
- **Pada PR #1 Asyifa (`feat/admin-dinsos-sprint2`):**
  - Asyifa merefaktor `DokumenController.php` dengan `authorizeAndValidateDocument()` → `isAuthorizedToAccess()` → `canPuskesosAccess($user, (int) $pengajuan->desa_kelurahan_id)` **sebelum** memeriksa path dan keberadaan file di `Storage::disk('local')`.
  - Dengan perubahan PR #1, akses `puskesos` ke dokumen desa lain langsung ditolak dengan **HTTP `403 Forbidden`** sebelum menyentuh filesystem.
- **Kesimpulan Dependensi:** Pengujian `PuskesosSecurityAndFeatureTest::test_puskesos_cannot_access_dokumen_from_other_desa` bergantung langsung pada perbaikan `DokumenController.php` di PR #1. Branch Felisya sengaja **tidak** menyalin `DokumenController.php` agar tidak tumpang tindih atau memicu konflik dengan PR #1.

### 2. `routes/masyarakat.php`
- **Pada `origin/main`:** Rute `masyarakat.dokumen.show` (`/masyarakat/dokumen/{id}/view`) dan `masyarakat.dokumen.download` sudah memiliki `withoutMiddleware(['role:masyarakat'])->middleware(['role:masyarakat,puskesos,dinsos,superadmin'])` di dalam grup `role:masyarakat`.
- **Pada PR #1:** Memindahkan kedua rute tersebut ke grup top-level terpisah agar lebih bersih.
- **Pada `feat/admin-desa-sprint2`:** Tidak diubah (tetap sesuai `origin/main`). **Tidak ada konflik**.

### 3. `tests/Feature/PuskesosActionsTest.php`
- **Pada PR #1:** Tidak disentuh sama sekali.
- **Pada `feat/admin-desa-sprint2`:** Menambahkan `DatabaseTransactions` dan setup status awal pengajuan di dalam transaksi agar test terisolasi dan tidak bergantung urutan eksekusi. **Tidak ada konflik**.

### 4. `.gitignore`
- **Pada PR #1:** Menambahkan aturan `/storage/logs/*`, `/storage/framework/...`, `/sipandu_sosial/`, `*.sql`, `*.sqlite`, `*.bak`, dan menghapus `ngrok.exe`.
- **Pada `feat/admin-desa-sprint2`:** Memiliki seluruh aturan tersebut ditambah `/storage/app/backups/` dan `/storage/app/private/`.

---

## B. Audit Konflik File

Perbandingan daftar file yang diubah oleh `feat/admin-desa-sprint2` vs `origin/main..origin/feat/admin-dinsos-sprint2` (PR #1):

| Aspek Pemeriksaan | Hasil Audit |
|---|---|
| File Admin Dinsos (`app/Http/Controllers/Dinsos/*`, `resources/views/dinsos/*`, `routes/dinsos.php`) | **0 file** disentuh di branch Felisya. |
| File Masyarakat (`app/Http/Controllers/Masyarakat/*`, `routes/masyarakat.php`) | **0 file** disentuh di branch Felisya. |
| File `app/Models/Pengajuan.php` & `database/seeders/*` | **0 file** disentuh di branch Felisya. |
| File yang beririsan antara PR #1 dan branch Felisya | **Hanya 1 file:** `.gitignore` (konflik sangat ringan/trivial pada blok `/storage/`). |
| Risiko menimpa pekerjaan Asyifa | **Tidak ada** — seluruh perubahan Felisya terisolasi di `routes/puskesos.php`, `app/Http/Controllers/Puskesos/*`, `resources/views/layouts/puskesos.blade.php`, `resources/views/puskesos/*`, `tests/Feature/Puskesos*`, serta dokumentasi/screenshot Admin Desa. |

---

## C. Audit Test

1. **Mengapa `PuskesosSecurityAndFeatureTest::test_puskesos_cannot_access_dokumen_from_other_desa` gagal (1 FAIL dari 20 test Puskesos) pada `feat/admin-desa-sprint2`?**
   - Karena `feat/admin-desa-sprint2` di-branch dari `origin/main` yang masih memakai `DokumenController.php` versi lama (cek `$isAdmin` tanpa cek `desa_kelurahan_id`, lalu cek `Storage::exists()`), sehingga mengembalikan `404` alih-alih `403`.
2. **Apakah kegagalan tersebut selesai setelah PR #1 masuk ke `main`?**
   - **Ya.** Pada salinan `sipandu_sosial_felisya` yang sudah memiliki `DokumenController.php` versi PR #1, test yang sama terbukti **PASS (HTTP `403`)** dan seluruh **20/20** test Puskesos lulus.
3. **Apakah `EndToEndFlowTest` merupakan kegagalan terpisah?**
   - **Ya.** `EndToEndFlowTest::test_complete_jamkesda_lifecycle_end_to_end` adalah test integrasi lintas modul bawaan `origin/main` (tidak disentuh oleh PR #1 maupun branch Felisya). Test tersebut gagal di baris 134 (mengharapkan redirect ke `puskesos.pengajuan.show` setelah `putusan-verifikasi` `setujui`, sedangkan alur terbaru mengarahkan ke `puskesos.surat.index`) dan baris 211 (ekspektasi NIK tidak ter-masking pada halaman verifikasi publik Dinsos).
4. **Test yang harus dijalankan setelah integrasi (pasca-merge PR #1 dan branch Felisya):**
   - `php artisan test tests/Feature/PuskesosModuleTest.php tests/Feature/PuskesosActionsTest.php tests/Feature/PuskesosSecurityAndFeatureTest.php` (ekspektasi: **20/20 PASS**).
   - `php artisan test tests/Feature/DinsosModuleTest.php tests/Feature/DinsosActionsTest.php tests/Feature/MasyarakatModuleTest.php` (ekspektasi: **17/17 PASS**).
   - Pembaruan terpisah pada `EndToEndFlowTest.php` (disepakati bersama tim Felisya, Asyifa, Dzikri) agar selaras dengan redirect `puskesos.surat.index` dan masking NIK Dinsos, lalu jalankan `php artisan test` penuh.

---

## D. Urutan Integrasi & Rekomendasi Pasca PR #1 Di-merge

1. **Langkah 1 — Merge PR #1 (`feat/admin-dinsos-sprint2`) ke `main`:**
   - Memasukkan perbaikan `DokumenController.php`, `routes/masyarakat.php`, modul Admin Dinsos, dan `.gitignore` milik Asyifa.
2. **Langkah 2 — Sinkronkan Branch `feat/admin-desa-sprint2` dengan `main` terbaru:**
   - Commit perubahan Felisya di `feat/admin-desa-sprint2`, lalu lakukan `git fetch origin` dan `git rebase origin/main` (atau `git merge origin/main`).
   - Pada konflik `.gitignore`, pertahankan seluruh aturan keamanan dari PR #1 **dan** tambahkan `/storage/app/backups/` serta `/storage/app/private/`.
3. **Langkah 3 — Verifikasi Ulang & Buka Pull Request Felisya:**
   - Jalankan suite Puskesos (`20/20 PASS`) serta regresi Dinsos & Masyarakat (`17/17 PASS`).
   - Push `feat/admin-desa-sprint2` dan buka PR ke `main`.
4. **Langkah 4 — Penyelarasan `EndToEndFlowTest` (Pasca-Merge Kedua PR):**
   - Buat PR kecil terpisah untuk menyelaraskan `EndToEndFlowTest.php` (menambahkan `DatabaseTransactions`, memperbarui assertion redirect `puskesos.surat.index`, dan masking NIK publik Dinsos).
