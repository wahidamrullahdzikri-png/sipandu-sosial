# BUKTI GIT — DEVELOPER 2 (ADMIN DINSOS · SPRINT 2)

> **Proyek:** SIPANDU SOSIAL — Kab. Cirebon  
> **PIC Modul Admin Dinsos (`LINJAMSOS`):** Asyifa Lutfi Maulana (Developer 2)  
> **Tujuan:** Melengkapi bukti Git lokal untuk laporan *Tugas Mandiri 9 — Sprint Planning & Daily Stand-up Log (Sprint 2)* secara jujur tanpa rekayasa tanggal/riwayat maupun push ke remote.

---

## 1. Status Repository & Identitas Commit

| Item | Nilai Aktual |
|---|---|
| **Status Repository** | Repository Git lokal aktif di `c:\laragon\www\sipandu_sosial\.git` (`git version 2.52.0.windows.1`) |
| **Remote Repository** | Tidak ada remote yang dikonfigurasi; **tidak dilakukan `git push`** |
| **Branch Aktif** | `main` |
| **Commit Hash Aktual (Full)** | `6b654bab749c1c9963191b71051d39c6c29c8b7f` |
| **Commit Hash (Short)** | `6b654ba` |
| **Author** | `Lutfii` |
| **Tanggal & Waktu Commit Aktual** | `2026-12-21 21:07:29 +0700` *(waktu aktual pembuatan snapshot; tidak di-backdate)* |
| **Pesan Commit** | `chore(sprint-2): snapshot modul Admin Dinsos, perbaikan P0-P2, dan dokumentasi audit` |
| **Total File dalam Snapshot** | `393` file |

---

## 2. Daftar File Pekerjaan Developer 2 yang Masuk ke Commit `6b654ba`

### A. 16 File Kode yang Dimodifikasi / Diperbaiki (P0, P1, Tahap 1, Tahap 2)
1. `routes/masyarakat.php` *(pemisahan grup middleware dokumen lintas role — P0)*
2. `app/Http/Controllers/Masyarakat/DokumenController.php` *(otorisasi role/kepemilikan/wilayah/status + path containment — P0)*
3. `routes/dinsos.php` *(tambah route `dinsos.surat-desa.preview` — P0)*
4. `app/Http/Controllers/Dinsos/PengajuanController.php` *(tambah `previewSuratDesa()` P0 + `filterDinsos()` Tahap 1)*
5. `app/Http/Controllers/Dinsos/SuratRekomendasiController.php` *(masking NIK & filter `terbit` P1 + kunci `selesai` P1 + fix `%252F`, duplikasi RT/RW, tujuan dinamis, & escaping HTML/XML Tahap 2)*
6. `resources/views/dinsos/surat/verifikasi-publik.blade.php` *(tampilkan `$nikTersamarkan` — P1)*
7. `app/Http/Controllers/Dinsos/VerifikasiController.php` *(guard server-side status `selesai` P1 + pesan validasi Bahasa Indonesia Tahap 1)*
8. `resources/views/dinsos/pengajuan/show.blade.php` *(tautan surat desa P0 + panel read-only `selesai` P1 + `old()` & timeline `statusHistories` Tahap 1)*
9. `app/Models/Pengajuan.php` *(tambah `scopeFilterDinsos()` — Tahap 1)*
10. `app/Http/Controllers/Dinsos/LaporanController.php` *(teruskan filter ke `exportCsv()` Tahap 1 + perbaiki logika `REKOMENDASI TERBIT` & query ANSI SQL Tahap 2)*
11. `app/Http/Controllers/Dinsos/RiwayatController.php` *(kecualikan `draft` dari risalah Dinsos — Tahap 1)*
12. `resources/views/layouts/dinsos.blade.php` *(CSS global `.table-editorial`, `.reg-stamp`, `.urgent-flag-stamp`, `.sipandu-pagination-*` — Tahap 1)*
13. `resources/views/dinsos/dashboard.blade.php` *(hapus duplikasi CSS tabel/badge — Tahap 1)*
14. `resources/views/dinsos/pengajuan/index.blade.php` *(teruskan filter aktif ke tombol `Ekspor CSV Data` — Tahap 1)*
15. `app/Http/Controllers/Dinsos/DashboardController.php` *(hitung `rekomendasi_bulan` dari `surat_rekomendasis` berstatus `terbit` — Tahap 2)*
16. `resources/views/dinsos/laporan/cetak.blade.php` *(samakan kop resmi Dinsos, logo `logo_cirebon.png`, & tahun dinamis — Tahap 2)*

### B. Dokumentasi Audit, Pengujian, & Bukti Screenshot (`docs/sprint-2/`)
- Audit & Perencanaan: `01-audit-struktur-proyek.md` s.d. `08-definition-of-done.md`, `analisis-root-cause-admin-dinsos.md`, `FINAL-AUDIT-DEVELOPER-2.md`
- Database Testing Docs: `docs/sprint-2/database-testing/01` s.d. `06` *(tanpa password)*
- Hasil Pengujian & Perbaikan: `hasil-pengujian-admin-dinsos.md`, `hasil-regression-admin-dinsos.md`, `perbaikan/01` s.d. `05`, `INDEX-DOKUMENTASI-PERBAIKAN.md`
- Screenshot Bukti (**56 file PNG**): `screenshots-pengujian/admin-dinsos/` (`28`), `regression-dinsos/` (`10`), `perbaikan-tahap-1/` (`10`), `perbaikan-tahap-2/` (`8`)

*(Seluruh `393` file proyek lain selain folder/file yang diabaikan `.gitignore` juga tersimpan dalam root snapshot commit `6b654ba`.)*

---

## 3. Ringkasan Perubahan pada `.gitignore`

Sebelum commit dibuat, `.gitignore` diperketat agar file sensitif, dependensi, database lokal, dan cache/log tidak ikut masuk ke repository:
- Ditambahkan: `*.sql`, `*.sqlite`, `*.sqlite3`, `*.bak`
- Ditambahkan: `/storage/logs/*` (`!/storage/logs/.gitignore`), `/storage/framework/cache/data/*`, `/storage/framework/sessions/*`, `/storage/framework/testing/*`, `/storage/framework/views/*`
- Ditambahkan: `/sipandu_sosial/` *(mencegah salinan folder bersarang berisi `.env`, `vendor/`, dan `database.sqlite` ikut ter-track)*
- Dipertahankan: `.env`, `.env.backup`, `.env.production`, `/vendor`, `/node_modules`, `*.log`, `/storage/*.key`, `/auth.json`

---

## 4. Bukti Bahwa File Rahasia & Database Lokal Tidak Ikut Dicommit

1. **Output `git status --ignored --short`:**
   - `!! .env`
   - `!! database/database.sqlite`
   - `!! sipandu_sosial/`
   - `!! storage/logs/laravel.log`
   - `!! vendor/`
2. **Pemeriksaan isi commit `6b654ba`:**
   - **0 file** `.env` / `.env.*` (kecuali `.env.example` yang memang template publik).
   - **0 file** `.sqlite` / `.sql` / `.bak` / `.log`.
   - **0 file** dari `vendor/` maupun `node_modules/`.
   - **0 file kredensial testing lokal** — kredensial testing tetap tersimpan di luar repository (`C:\laragon\backups\akun-testing-lokal-sipandu-sosial.txt`) dan seluruh backup kode/database tetap aman di `C:\laragon\backups\`.
