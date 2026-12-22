# AUDIT FINAL PROYEK SIPANDU SOSIAL — SPRINT 2 (TUGAS MANDIRI 9)

> **Tanggal Audit:** 22 Desember 2026  
> **Lokasi Proyek Lokal:** `C:\laragon\www\sipandu_sosial`  
> **Repository GitHub:** `https://github.com/wahidamrullahdzikri-png/sipandu-sosial` *(Publik)*  
> **Akun GitHub Developer 2:** `guasyifa9-del` (Asyifa Lutfi Maulana — Modul Admin Dinsos)  
> **Database Pengujian:** `sipandu_sosial_testing` *(database utama `sipandu_sosial` tidak diubah)*

---

## 1. Kondisi Git Lokal dan GitHub

| Aspek | Kondisi Lokal (`C:\laragon\www\sipandu_sosial`) | Kondisi Remote GitHub (`wahidamrullahdzikri-png/sipandu-sosial`) |
|---|---|---|
| **Git Remote (`origin`)** | **Belum dikonfigurasi** (`git remote -v` kosong) | URL: `https://github.com/wahidamrullahdzikri-png/sipandu-sosial.git` |
| **Autentikasi & Akses Collaborator** | `gh` CLI (`2.106.1`) aktif login sebagai **`guasyifa9-del`** (`https`, scope `repo`, `read:org`, `gist`) | `guasyifa9-del` memiliki role **`write`** (`push: true`, `pull: true`) |
| **Branch** | **1 branch:** `main` | **1 branch:** `main` (default branch) |
| **Jumlah Commit** | **1 commit:** `6b654ba` | **1 commit:** `0e4d4b6` |
| **Sinkronisasi / Perbedaan** | Root-commit lokal `6b654ba` (**unrelated history** terhadap `0e4d4b6` karena diinisialisasi lokal dengan `git init -b main`) | **Commit `6b654ba` BELUM tersedia di GitHub** |
| **Pull Request** | — | **0 Pull Request** (baik `open` maupun `closed`) |
| **Pemenuhan Syarat Tugas Mandiri 9** *(min. 2 commit & min. 1 branch tambahan / PR)* | **Belum terpenuhi** (masih 1 commit, 1 branch, tanpa remote) | **Belum terpenuhi** (masih 1 commit `0e4d4b6`, 1 branch `main`, 0 PR) |

**Catatan Kritis Integrasi Git:** Karena commit lokal `6b654ba` dan commit remote `0e4d4b6` memiliki akar riwayat terpisah (*unrelated histories*), **push langsung ke `main` tidak boleh dan tidak akan berhasil tanpa penggabungan riwayat** atau pembuatan branch fitur Developer 2 yang diturunkan dari `0e4d4b6`.

---

## 2. Daftar Branch dan Commit

### A. Repository GitHub (`https://github.com/wahidamrullahdzikri-png/sipandu-sosial`)
- **Branch:**
  - `main` → `0e4d4b6a16fd07635ecf045014e5e5922ece0f8a`
- **Riwayat Commit:**
  1. `0e4d4b6` | `2026-12-04T09:03:55Z` | `Dzikri Wahid Amrullah` (`wahidamrullahdzikri-png`) — *`Initial commit: Aplikasi SIPANDU SOSIAL (JAMKESDA Kab. Cirebon)`*

### B. Repository Lokal (`C:\laragon\www\sipandu_sosial`)
- **Branch:**
  - `main` → `6b654bab749c1c9963191b71051d39c6c29c8b7f`
- **Riwayat Commit:**
  1. `6b654ba` | `2026-12-21 21:07:29 +0700` | `Lutfii` — *`chore(sprint-2): snapshot modul Admin Dinsos, perbaikan P0-P2, dan dokumentasi audit`* (`393` file)
- **File Untracked Lokal Saat Ini:**
  - `docs/sprint-2/GIT-EVIDENCE-DEVELOPER-2.md`
  - `docs/sprint-2/AUDIT-FINAL-TUGAS-9.md` *(dokumen ini)*
  - `docs/sprint-2/screenshots-pengujian/perbaikan-tahap-1.zip`
  - `docs/sprint-2/screenshots-pengujian/perbaikan-tahap-2.zip`

---

## 3. Status Pull Request

- **Jumlah PR di GitHub:** **`0`** (tidak ada PR terbuka, tertutup, maupun ter-merge).
- **Status Ketentuan Minimal 1 Branch Tambahan / PR:** **Belum terpenuhi** — perlu dibuat minimal 1 branch fitur (mis. `feat/admin-dinsos-sprint2`) dari `main` GitHub, melakukan commit perubahan Developer 2 di branch tersebut, lalu membuka **Pull Request** ke `main`.

---

## 4. Bukti Kontribusi Developer 2 (Admin Dinsos)

Seluruh kontribusi kode dan dokumentasi Developer 2 tercatat pada snapshot lokal `6b654ba` (**16 file kode yang dimodifikasi**, 5 laporan perbaikan `01`–`05`, serta 56 PNG screenshot):

| Area Admin Dinsos | File Kode Terkait (Di Commit `6b654ba`) | Laporan Perbaikan |
|---|---|---|
| **Dashboard Admin Dinsos** | `app/Http/Controllers/Dinsos/DashboardController.php`, `resources/views/dinsos/dashboard.blade.php`, `resources/views/layouts/dinsos.blade.php` | `04`, `05` |
| **Pengelolaan Pengajuan & Filter CSV** | `app/Models/Pengajuan.php`, `app/Http/Controllers/Dinsos/PengajuanController.php`, `resources/views/dinsos/pengajuan/index.blade.php`, `resources/views/dinsos/pengajuan/show.blade.php` | `01`, `04` |
| **Verifikasi, Validasi, & Proteksi `selesai`** | `app/Http/Controllers/Dinsos/VerifikasiController.php`, `resources/views/dinsos/pengajuan/show.blade.php` | `03`, `04` |
| **Surat Rekomendasi & Verifikasi Publik** | `app/Http/Controllers/Dinsos/SuratRekomendasiController.php`, `resources/views/dinsos/surat/verifikasi-publik.blade.php` | `02`, `03`, `05` |
| **Riwayat Pengajuan (Exclude `draft`)** | `app/Http/Controllers/Dinsos/RiwayatController.php` | `04` |
| **Laporan & Cetak Broadsheet** | `app/Http/Controllers/Dinsos/LaporanController.php`, `resources/views/dinsos/laporan/cetak.blade.php` | `04`, `05` |
| **Hak Akses & Keamanan Dokumen** | `routes/masyarakat.php`, `app/Http/Controllers/Masyarakat/DokumenController.php`, `routes/dinsos.php`, `app/Http/Controllers/Dinsos/PengajuanController.php` | `01` |

*(Catatan: Pada remote GitHub saat ini, kontribusi Developer 2 **belum muncul** karena `6b654ba` belum diintegrasikan dan di-push ke `wahidamrullahdzikri-png/sipandu-sosial`.)*

---

## 5. Ringkasan Hasil Pengujian

| Jenis Pengujian | Hasil Aktual | Referensi Laporan |
|---|---|---|
| **Baseline Browser (`TC-01` s.d. `TC-20`)** | **7 PASS, 10 FAIL, 3 BLOCKED** | [`hasil-pengujian-admin-dinsos.md`](hasil-pengujian-admin-dinsos.md) |
| **Regression Awal (Pasca P0 & 2× P1)** | **13 PASS, 7 FAIL, 0 BLOCKED** *(level TC)* | [`hasil-regression-admin-dinsos.md`](hasil-regression-admin-dinsos.md) |
| **Uji Otomatis Perbaikan `01`–`05`** | P0 (`30/30`), P1 NIK (`17/17`), P1 `selesai` (`25/25`), Tahap 1 (`12/12`), Tahap 2 (`8/8`) → **92 PASS, 0 FAIL** | [`perbaikan/01` s.d. `05`](INDEX-DOKUMENTASI-PERBAIKAN.md) |
| **Pengujian Visual Tahap 1 (Chrome CDP)** | **5 PASS, 0 FAIL** (`TC-04`, `TC-05`, `TC-09`, `TC-20`, `TC-18` CSS) | [`04-perbaikan-ui-validasi-riwayat.md`](perbaikan/04-perbaikan-ui-validasi-riwayat.md) |
| **Pengujian Visual Tahap 2 (Chrome CDP)** | **4 PASS, 0 FAIL** (`TC-03`, `TC-18`, `TC-19`, `TC-14` + cek link `TC-16`) | [`05-perbaikan-logika-preview-laporan.md`](perbaikan/05-perbaikan-logika-preview-laporan.md) |
| **Regression Suite Akhir (`run_regression_dinsos.php`)** | **31 PASS, 0 FAIL** *(rollback transaksi pada `sipandu_sosial_testing`; DB utama & testing utuh)* | [`FINAL-AUDIT-DEVELOPER-2.md`](FINAL-AUDIT-DEVELOPER-2.md) |
| **Bukti Screenshot (`BEFORE` & `AFTER`)** | **56 file PNG** (`admin-dinsos`: 28, `regression-dinsos`: 10, `perbaikan-tahap-1`: 10, `perbaikan-tahap-2`: 8) | [`INDEX-DOKUMENTASI-PERBAIKAN.md`](INDEX-DOKUMENTASI-PERBAIKAN.md) |

---

## 6. Daftar Kendala & Sub-Pengujian yang Belum Selesai

| Item | Status | Keterangan |
|---|---|---|
| **`TC-07` Render visual PDF fisik di Chrome** | **BLOCKED** | Seeder `sipandu_sosial_testing` metadata-only tanpa file PDF fisik. Otorisasi `404` aman (Chrome) & `200 + nosniff` (`Storage::fake('local')`) sudah **PASS**. |
| **`TC-15` Pembukaan `.docx` di MS Word / LibreOffice** | **NOT TESTED** | HTTP `200 OK`, MIME `.docx`, dan validitas XML (`DOMDocument::loadXML`) sudah **PASS**. |
| **`TC-16` Uji URL di Apache/Laragon (`AllowEncodedSlashes`)** | **NOT TESTED** | Pengujian dijalankan via `php artisan serve` (`127.0.0.1:8001`). Double-encoding `%252F` sudah dihilangkan. |
| **`TC-10`, `TC-11`, `TC-12` Klik submit permanen di UI Chrome** | **NOT TESTED** *(di browser)* | Ditahan di Chrome agar DB testing tidak termutasi; alur backend sudah **PASS** via rollback transaksi. |
| **`TC-16` Tampilan visual surat `draft` di Chrome** | **NOT TESTED** *(di browser)* | Penolakan `draft` sudah **PASS** via rollback transaksi. |
| **Modul Admin Desa (`TC-21` s.d. `TC-36`)** | **NOT TESTED** | Cakupan anggota tim lain (Felisya). |

---

## 7. Hasil Pemeriksaan Keamanan Repository

| Pemeriksaan | Lokal (`6b654ba`) | Remote GitHub (`0e4d4b6`) |
|---|---|---|
| **`.env` tidak terunggah** | **AMAN** (`0` `.env`; hanya `.env.example`) | **AMAN** (`0` `.env`; hanya `.env.example`) |
| **Database lokal / dump SQL tidak terunggah** | **AMAN** (`0` `.sqlite`/`.sql`/`.bak` — diblokir `.gitignore`) | **TEMUAN:** file **`sipandu_sosial.sql`** ada di commit `0e4d4b6` pada repo publik GitHub |
| **Password, token, atau API key** | **AMAN** (`0` temuan pattern API key/token; kredensial testing berada di luar repo `C:\laragon\backups\`) | *(Tidak ditemukan `.env`, namun dump `sipandu_sosial.sql` perlu dicek tim apakah mengandung data sensitif)* |
| **Backup & file sementara** | **AMAN** (`vendor/`, `node_modules/`, `storage/logs/*.log`, `storage/framework/sessions/*`, `sipandu_sosial/` diabaikan `.gitignore`) | **AMAN** (`vendor/` dan `node_modules/` tidak terunggah) |
| **`.gitignore` sesuai** | **SESUAI** (sudah mencakup `.env`, `*.sql`, `*.sqlite`, `*.sqlite3`, `*.bak`, `/vendor`, `/node_modules`, `/sipandu_sosial/`, log/cache/session) | **Belum diperbarui** (`.gitignore` di `0e4d4b6` belum mengecualikan `*.sql` & `*.sqlite`) |

---

## 8. Daftar Kekurangan yang Masih Perlu Ditindaklanjuti

1. **Integrasi GitHub untuk Tugas Mandiri 9 (Prioritas Utama):**
   - Menambahkan remote `origin` (`https://github.com/wahidamrullahdzikri-png/sipandu-sosial.git`) pada repo lokal.
   - Membuat branch fitur Developer 2 berbasis commit remote `0e4d4b6` (mis. `feat/admin-dinsos-sprint2`), memindahkan/menerapkan perubahan Developer 2 dalam minimal 1–2 commit yang rapi atas nama `guasyifa9-del`, lalu melakukan `git push` ke branch tersebut (bukan force push ke `main`) dan membuat **Pull Request** ke `main`.
2. **Kebersihan File Untracked Lokal:**
   - Memutuskan apakah `perbaikan-tahap-1.zip` & `perbaikan-tahap-2.zip` perlu dipindahkan ke luar repo (`C:\laragon\backups\`) sebelum commit/push agar tidak menambah ukuran repository.
3. **Keamanan File `sipandu_sosial.sql` di GitHub (`0e4d4b6`):**
   - Berkoordinasi dengan pemilik repo (`wahidamrullahdzikri-png`) terkait keberadaan `sipandu_sosial.sql` pada `Initial commit` di repository publik.
4. **Penutupan Sub-Pengujian Lingkungan (Opsional / Tim):**
   - Uji visual PDF fisik (`TC-07`), buka `.docx` di Word/LibreOffice (`TC-15`), dan uji `AllowEncodedSlashes` di Apache/Laragon (`TC-16`).
