# 01 — Perbaikan Bug P0: Otorisasi Akses Dokumen & Preview Surat Lintas Role

> **Tanggal Perbaikan:** 20 Desember 2026  
> **Acuan:** [`docs/sprint-2/hasil-pengujian-admin-dinsos.md`](../hasil-pengujian-admin-dinsos.md) (`TC-07`, `TC-08`), [`docs/sprint-2/analisis-root-cause-admin-dinsos.md`](../analisis-root-cause-admin-dinsos.md)  
> **Database Pengujian:** `sipandu_sosial_testing` *(database utama `sipandu_sosial` tidak diubah)*  
> **Backup Sebelum Perubahan:** `C:\laragon\backups\p0-backup-20261220\` (5 file asli disimpan di luar repository Git)

---

## 1. Penyebab Masalah

1. **Dokumen Persyaratan Warga (`TC-07`, dan `TC-25` di Admin Desa):**
   - Route `masyarakat.dokumen.show` (`/masyarakat/dokumen/{id}/view`) dan `masyarakat.dokumen.download` (`/masyarakat/dokumen/{id}/download`) berada di dalam grup `Route::middleware(['auth', 'role:masyarakat'])` pada `routes/masyarakat.php`.
   - `RoleMiddleware` memblokir `puskesos`, `dinsos`, dan `superadmin` dengan **HTTP `403 Forbidden`** sebelum masuk ke `Masyarakat\DokumenController`.
   - Selain itu, `DokumenController` sebelumnya belum memvalidasi isolasi wilayah desa untuk `puskesos`, belum menolak `draft` bagi `dinsos`, dan belum memiliki *path traversal containment check* (`realpath`).
2. **Pratinjau 3 Surat Legalitas Desa (`TC-08`):**
   - `resources/views/dinsos/pengajuan/show.blade.php` menautkan tombol **Lihat Lembaran** ke `route('puskesos.surat.preview', ...)` yang berada di dalam `Route::middleware(['auth', 'role:puskesos'])`.
   - Method `Puskesos\SuratController::preview()` juga mengunci query ke `$user->adminPuskesos->desa_kelurahan_id`, sehingga tidak dapat dipakai langsung oleh Admin Dinsos.

---

## 2. Perubahan yang Dilakukan (Minimal & Terarah)

1. **`routes/masyarakat.php`**
   - Memindahkan route `masyarakat.dokumen.show` dan `masyarakat.dokumen.download` (tanpa mengubah nama route atau URI agar pemanggil di Masyarakat, Puskesos, Dinsos, dan SuperAdmin tetap kompatibel) ke grup terpisah `Route::middleware(['auth', 'role:masyarakat,puskesos,dinsos,superadmin'])`.
   - Seluruh route profil/pengajuan masyarakat lainnya **tetap** `role:masyarakat`.
2. **`app/Http/Controllers/Masyarakat/DokumenController.php`**
   - Menambahkan helper `authorizeAndValidateDocument()`, `isAuthorizedToAccess()`, `canPuskesosAccess()`, `isSafeRelativeStoragePath()`, dan `sanitizeFileName()`.
   - Memvalidasi relasi dokumen ↔ pengajuan, kepemilikan user (`masyarakat`), kecocokan desa (`puskesos`), status bukan `draft` (`dinsos`), dan akses penuh (`superadmin`).
   - Memblokir *path traversal* (`..`, null byte, path absolut, drive letter), memverifikasi `realpath` berada di dalam root `Storage::disk('local')`, tidak membocorkan path internal storage, dan menambahkan header `X-Content-Type-Options: nosniff`.
3. **`routes/dinsos.php`**
   - Menambahkan 1 route khusus di dalam `Route::middleware(['auth', 'role:dinsos'])`:  
     `GET /dinsos/pengajuan/{id}/surat-desa/{jenis}/preview` (`dinsos.surat-desa.preview`).
   - **`routes/puskesos.php` tidak diubah** (tetap ketat `role:puskesos`).
4. **`app/Http/Controllers/Dinsos/PengajuanController.php`**
   - Menambahkan method `previewSuratDesa(int $id, string $jenis)`: whitelist `{jenis}` (`surat_permohonan`, `sktm`, `sptjm`), menolak status `draft` (`403`), memuat desa dari `$pengajuan->desaKelurahan`, menolak jika surat belum terdaftar (`404`), dan meng-escape seluruh nilai dinamis dengan `e()` sebelum `str_replace` ke template HTML.
5. **`resources/views/dinsos/pengajuan/show.blade.php`**
   - Mengubah tautan **Lihat Lembaran** pada Tab 2 dari `route('puskesos.surat.preview', ...)` menjadi `route('dinsos.surat-desa.preview', ...)`.

*(Format kode seluruh 4 file PHP lolos `vendor\bin\pint` — `passed`.)*

---

## 3. File yang Diubah

| File | Jenis Perubahan |
|---|---|
| `routes/masyarakat.php` | Pemisahan grup middleware khusus 2 route dokumen |
| `app/Http/Controllers/Masyarakat/DokumenController.php` | Otorisasi role/kepemilikan/wilayah/status + path containment + sanitasi header |
| `routes/dinsos.php` | Tambah 1 route `dinsos.surat-desa.preview` |
| `app/Http/Controllers/Dinsos/PengajuanController.php` | Tambah method `previewSuratDesa()` (whitelist + guard draft + escape HTML) |
| `resources/views/dinsos/pengajuan/show.blade.php` | Update 1 baris `route(...)` pada tombol `Lihat Lembaran` Tab 2 |

---

## 4. Aturan Otorisasi Setelah Perbaikan

| Aktor / Role | Dokumen Warga (`masyarakat.dokumen.show` / `.download`) | Preview Surat Desa Puskesos (`puskesos.surat.preview`) | Preview Surat Desa Dinsos (`dinsos.surat-desa.preview`) |
|---|---|---|---|
| **Guest (Belum Login)** | `302` → `/login` | `302` → `/login` | `302` → `/login` |
| **Masyarakat** | `200` milik sendiri · `403` milik user lain | `403` | `403` |
| **Admin Desa (`puskesos`)** | `200` desa sendiri · `403` desa lain / tanpa penugasan | `200` desa sendiri · `404` desa lain | `403` |
| **Admin Dinsos (`dinsos`)** | `200` pengajuan non-`draft` · `403` `draft` | `403` *(route lama tetap tertutup)* | `200` pengajuan non-`draft` (`jenis` valid & terdaftar) · `403` `draft` · `404` `jenis`/surat tidak valid |
| **Super Admin (`superadmin`)** | `200` (sesuai kebijakan audit sistem pada `superadmin/pengajuan/show.blade.php`) | `403` | `403` |

---

## 5. Hasil Pengujian Sebelum dan Sesudah

### A. Pengujian Matriks Keamanan Otomatis (30 Skenario — `sipandu_sosial_testing`, `Storage::fake('local')`, Transaction Rollback)
Hasil: **`30 PASS, 0 FAIL`** (database testing tetap bersih setelah rollback).

| Skenario | Diharapkan | Aktual | Status |
|---|---|---|---|
| Guest → doc view / doc download / dinsos surat-desa | `302` | `302` | PASS |
| Warga 1 → dokumen sendiri (`view` draft & `download` submitted) | `200` | `200` | PASS |
| Warga 2 → dokumen milik Warga 1 (`view` & `download`) | `403` | `403` | PASS |
| Warga 1 → `dinsos.surat-desa.preview` | `403` | `403` | PASS |
| Puskesos Desa 1 → dokumen Desa 1 (`view` & `download`) | `200` | `200` | PASS |
| Puskesos Desa 1 → dokumen Desa 2 (`view` & `download`) | `403` | `403` | PASS |
| Puskesos Desa 2 → dokumen Desa 2 (`view`) | `200` | `200` | PASS |
| Puskesos Desa 2 → dokumen Desa 1 (`view`) | `403` | `403` | PASS |
| Puskesos Desa 1 → `dinsos.surat-desa.preview` | `403` | `403` | PASS |
| Dinsos → dokumen non-`draft` (`view` & `download`) | `200` | `200` | PASS |
| Dinsos → dokumen `draft` (`JMK-UJI2-0001`) | `403` | `403` | PASS |
| Dinsos → `surat_permohonan`, `sktm`, `sptjm` preview | `200` | `200` | PASS |
| Dinsos → preview surat pada `draft` | `403` | `403` | PASS |
| Dinsos → preview surat `{jenis}` ilegal | `404` | `404` | PASS |
| Dinsos → route lama `puskesos.surat.preview` | `403` | `403` | PASS |
| Dinsos → dokumen file tidak ada di storage | `404` | `404` | PASS |
| Dinsos → *path traversal* `../../../.env` | `404` | `404` | PASS |
| SuperAdmin → dokumen `view` & `download` | `200` | `200` | PASS |
| SuperAdmin → `dinsos.surat-desa.preview` | `403` | `403` | PASS |
| Escape XSS `<script>alert(1)</script>` pada `previewSuratDesa()` | Ter-escape (`&lt;script&gt;`) | Ter-escape (`YES`) | PASS |

### B. Perbandingan Pengujian Langsung di Browser Chrome (`http://127.0.0.1:8001` — Akun `dinsos`)

| Test Case / Cek | Sebelum Perbaikan | Sesudah Perbaikan | Status | Screenshot Bukti |
|---|---|---|---|---|
| **`TC-08`** Tab 2 → **Lihat Lembaran** (`surat_permohonan`) | **`403 Forbidden`** | **`200 OK`** — surat `SURAT PERMOHONAN` Desa Arjawinangun tampil penuh (SKTM juga terverifikasi `200 OK`) | **PASS** | [`FIX-TC-08-surat-desa-200.png`](../screenshots-pengujian/admin-dinsos/FIX-TC-08-surat-desa-200.png) |
| **`TC-07`** Tab 1 → **Buka Lampiran** (`doc 29` metadata-only) | **`403 Forbidden`** | **`404 Not Found`** (lolos otorisasi, file fisik memang tidak ada di data dummy seeder, **tanpa kebocoran path internal**) | **PASS (otorisasi)** — *render PDF fisik di browser belum diuji karena belum ada file dummy fisik* | [`FIX-TC-07-doc-authorized-404.png`](../screenshots-pengujian/admin-dinsos/FIX-TC-07-doc-authorized-404.png) |
| Negatif: Dinsos → dokumen `draft` (`doc 1`) | *(tidak tercapai, terblokir global middleware)* | **`403 Forbidden`** (*"Anda tidak memiliki akses ke dokumen ini."*) | **PASS** | [`FIX-NEG-dinsos-draft-403.png`](../screenshots-pengujian/admin-dinsos/FIX-NEG-dinsos-draft-403.png) |
| Negatif: Dinsos → route lama `puskesos.surat.preview` | `403 Forbidden` | **`403 Forbidden`** (*"Anda tidak memiliki akses ke halaman ini."*) | **PASS** | [`FIX-NEG-old-puskesos-403.png`](../screenshots-pengujian/admin-dinsos/FIX-NEG-old-puskesos-403.png) |

---

## 6. Risiko yang Masih Tersisa (Di Luar Cakupan P0 Ini)

1. **Kebijakan status `menunggu_verifikasi_desa` bagi Dinsos:** Saat ini Dinsos masih diizinkan membuka dokumen pengajuan non-`draft` (selaras dengan `Dinsos\PengajuanController::index()`). Perlu konfirmasi Product Owner apakah Dinsos seharusnya **hanya** boleh membuka berkas mulai status `diteruskan_ke_dinsos` ke atas.
2. **Halaman `Dinsos\PengajuanController::show()` belum menolak `draft`:** Akses langsung URL `/dinsos/pengajuan/{id_draft}` masih dapat menampilkan metadata teks `draft` meskipun dokumen lampiran & preview surat desa kini sudah ditolak `403`.
3. **File scan basah final (`path_final`) surat desa belum memiliki endpoint lihat/unduh** untuk Admin Desa maupun Admin Dinsos.
4. **`Puskesos\SuratController::preview()`** belum memvalidasi whitelist `{jenis}` dan belum meng-escape nilai input dengan `e()` (berbeda dengan `Dinsos\PengajuanController::previewSuratDesa()` yang sudah aman).
5. **Render PDF fisik di browser (`TC-07` & `TC-25`):** Belum diuji dengan file PDF sungguhan di `storage/app/private/` karena data seeder `sipandu_sosial_testing` berupa metadata saja.
6. **Bug P1/P2 lain dari audit Admin Dinsos** (masking NIK publik `TC-16`, CSS layout `.table-editorial`/`.urgent-flag-stamp`, state guard + `old()` putusan `TC-09`, agregat `REKOMENDASI TERBIT`, kop laporan `TC-19`, filter ekspor CSV `TC-04`, timeline `statusHistories` `TC-05`, dan filter `draft` di `/dinsos/riwayat` `TC-20`) **belum diubah** pada tahap ini.
