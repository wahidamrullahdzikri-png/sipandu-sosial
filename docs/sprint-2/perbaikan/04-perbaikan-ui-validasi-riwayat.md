# 04 — Perbaikan Regression Admin Dinsos Tahap 1 (UI, Validasi, dan Riwayat)

> **Tanggal Perbaikan:** 20–21 Desember 2026  
> **Acuan:** [`docs/sprint-2/hasil-regression-admin-dinsos.md`](../hasil-regression-admin-dinsos.md) (`TC-04`, `TC-05`, `TC-09`, `TC-18`, `TC-20`)  
> **Database Pengujian:** `sipandu_sosial_testing` *(database utama `sipandu_sosial` tidak diubah)*  
> **Backup Sebelum Perubahan:** `C:\laragon\backups\p2-tahap1-20261220\` (9 file asli di luar repository Git)

---

## 1. Penyebab Setiap Masalah

1. **`TC-04` — Filter Tidak Diteruskan ke Ekspor CSV:**
   - `resources/views/dinsos/pengajuan/index.blade.php` menautkan tombol **Ekspor CSV Data** ke `route('dinsos.laporan.export-csv')` tanpa parameter query string filter aktif.
   - `app/Http/Controllers/Dinsos/LaporanController.php::exportCsv()` hanya membaca filter `periode` (`bulan_ini` default) dan mengabaikan filter pencarian/wilayah/RS/DTSEN/status/urgent dari halaman pengajuan.
2. **`TC-05` — Timeline Riwayat Status Tidak Tampil:**
   - `Dinsos\PengajuanController::show()` sudah melakukan eager loading `statusHistories.user`, tetapi `resources/views/dinsos/pengajuan/show.blade.php` belum merender panel riwayat tersebut.
3. **`TC-09` — Validasi Formulir Putusan Mereset Radio & Pesan Berbahasa Inggris:**
   - `app/Http/Controllers/Dinsos/VerifikasiController.php::putusan()` memanggil `$request->validate([...])` tanpa pesan kustom Bahasa Indonesia.
   - `resources/views/dinsos/pengajuan/show.blade.php` memberi atribut `checked` statis pada radio `setuju` dan `display: none` statis pada `#fieldAlasanPenolakan`, tanpa memulihkan `old('putusan')`, `old('alasan_penolakan')`, maupun `old('catatan_dinsos')`.
4. **`TC-20` — Riwayat Dinsos Menampilkan Status `draft`:**
   - `app/Http/Controllers/Dinsos/RiwayatController.php::index()` memuat seluruh `StatusHistory` tanpa mengecualikan catatan berstatus `draft` maupun pengajuan yang masih berstatus `draft`.
5. **CSS Layout Admin Dinsos (`TC-04`, `TC-05`, `TC-18`, `TC-20`):**
   - Class `.table-editorial`, `.reg-stamp`, dan `.urgent-flag-stamp` hanya didefinisikan di dalam `@push('styles')` milik `resources/views/dinsos/dashboard.blade.php`, sehingga halaman lain tampil tanpa styling tabel/badge.
   - Class `.sipandu-pagination-*` yang dipakai oleh `resources/views/vendor/pagination/custom.blade.php` belum didefinisikan sama sekali di `resources/views/layouts/dinsos.blade.php`.

---

## 2. File yang Diubah & Perubahan yang Dilakukan

| File | Perubahan |
|---|---|
| `app/Models/Pengajuan.php` | Menambahkan `scopeFilterDinsos(Builder $query, Request $request): Builder` agar logika filter daftar pengajuan dan ekspor CSV berbagi satu sumber yang konsisten. |
| `app/Http/Controllers/Dinsos/PengajuanController.php` | Memanggil `->filterDinsos($request)` di `index()` menggantikan blok filter duplikat. |
| `app/Http/Controllers/Dinsos/LaporanController.php` | Memperbarui `exportCsv()` agar meneruskan `->filterDinsos($request)` saat filter pengajuan aktif, sekaligus mempertahankan filter `periode` (`hari_ini`, `minggu_ini`, `bulan_ini`, `tahun_ini`, `kustom`). |
| `app/Http/Controllers/Dinsos/VerifikasiController.php` | Menambahkan pesan validasi kustom Bahasa Indonesia pada `putusan()` tanpa mengubah aturan validasi maupun alur bisnis. |
| `app/Http/Controllers/Dinsos/RiwayatController.php` | Mengecualikan `status_baru === 'draft'` dan pengajuan berstatus `draft` di `index()`, tetap mempertahankan pencarian `q` & paginasi. |
| `resources/views/layouts/dinsos.blade.php` | Menambahkan definisi CSS `.table-editorial`, `.reg-stamp`, `.urgent-flag-stamp`, dan `.sipandu-pagination-*` sesuai tema broadsheet Dinsos. |
| `resources/views/dinsos/dashboard.blade.php` | Menghapus definisi CSS duplikat `.table-editorial`, `.reg-stamp`, `.urgent-flag-stamp` yang kini dimuat global dari layout. |
| `resources/views/dinsos/pengajuan/index.blade.php` | Meneruskan `request()->only([...])` (filter aktif) ke tautan `route('dinsos.laporan.export-csv', ...)`. |
| `resources/views/dinsos/pengajuan/show.blade.php` | Memulihkan `old('putusan', 'setuju')`, `old('alasan_penolakan')`, `old('catatan_dinsos')`, tampilan kondisional `#fieldAlasanPenolakan`, pesan `@error`, serta merender panel **`§ RIWAYAT PERUBAHAN STATUS (TIMELINE)`** secara kronologis (`created_at` → `id`) bebas duplikasi (`unique('id')`). |

*(Format 5 file PHP lolos `vendor\bin\pint` — `passed`. Tiga perbaikan P0/P1 sebelumnya dan `layouts/puskesos.blade.php` tidak diubah.)*

---

## 3. Hasil Pengujian (`sipandu_sosial_testing`)

### A. Pengujian Otomatis Terarah Tahap 1 (`verify_tahap1.php` — `12 PASS, 0 FAIL`, transaksi di-rollback)

| Skenario | Hasil Aktual | Status |
|---|---|---|
| `TC-04-a` URL tautan `Ekspor CSV Data` membawa query filter aktif (`q=UJI-SPRINT2&urgent_only=1`) | Query string terpasang pada `href` | **PASS** |
| `TC-04-b` Hasil unduhan CSV terfilter sesuai daftar (`q=UJI-SPRINT2&urgent_only=1`) | 2 baris data (`JMK-UJI2-0002`, `JMK-UJI2-0005`) | **PASS** |
| `TC-04-c` Filter `periode=tahun_ini` tetap berfungsi | 9 baris data non-draft | **PASS** |
| `TC-05-a` Panel timeline `RIWAYAT PERUBAHAN STATUS (TIMELINE)` tampil sesuai DB | Tampil & sesuai jumlah `status_histories` | **PASS** |
| `TC-09-a` Validasi tolak tanpa alasan menghasilkan pesan Bahasa Indonesia | `"Dasar hukum dan alasan penolakan wajib diisi apabila permohonan ditolak."` | **PASS** |
| `TC-09-b` Redirect pasca-gagal validasi memulihkan radio `tolak`, kotak alasan, & `catatan_dinsos` | `tolak` `checked`, `#fieldAlasanPenolakan` `display: block`, catatan terjaga | **PASS** |
| `TC-20` `/dinsos/riwayat` mengecualikan `draft` (`JMK-UJI2-0001`), pencarian tetap berjalan | `JMK-UJI2-0001` tidak muncul; `JMK-UJI2-0008` & search normal | **PASS** |
| `CSS` (`.table-editorial`, `.urgent-flag-stamp`, `.sipandu-pagination-container`) di 5 halaman (`dashboard`, `pengajuan`, `show`, `laporan`, `riwayat`) | Seluruh 5 halaman memuat ketiga aturan CSS | **PASS** |

### B. Regression Suite Lengkap Admin Dinsos (`run_regression_dinsos.php` — rollback transaksi)

- **Hasil:** **`29 PASS, 2 FAIL`** dari `31` pengecekan otomatis *(naik dari `24 PASS, 7 FAIL` sebelum Tahap 1)*.
- **Integritas DB pasca-uji:** `pengajuans: 10→10`, `surat_rekomendasis: 1→1`, `status_histories: 10→10`, `aktivitas_logs: 0→0`.
- **Status 3 Perbaikan Sebelumnya:**
  - P0 akses dokumen (`TC-07`, `TC-08`): **PASS (0 regresi)**.
  - P1 masking NIK & status `terbit` (`TC-16`): **PASS (0 regresi)**.
  - P1 penguncian status `selesai` (`TC-14`): **PASS (0 regresi)**.
- **2 Cek yang Masih FAIL (di luar ruang lingkup Tahap 1):**
  - `TC-14` preview rekomendasi (`%252F` double-encoding, duplikasi `RT/RW`, hardcoded `di S U M B E R`).
  - `TC-19` kop surat cetak laporan (`No. 1 / 321053` ≠ `No. 16 / 321728`).

### C. Pengujian Live Browser Chrome & Perbandingan BEFORE / AFTER (`perbaikan-tahap-1/`)

Pengujian visual langsung dijalankan melalui Chrome Remote Debugging port `9222` (profil `C:\ChromeRemoteDebug`, endpoint `http://127.0.0.1:9222/json/list`, akun `dinsos` pada `http://127.0.0.1:8001`).

| Test Case | Kondisi BEFORE | Kondisi AFTER (Terverifikasi di Chrome) | Status | Screenshot BEFORE / AFTER |
|---|---|---|---|---|
| **`TC-04`** Filter & Ekspor CSV | Tabel polos tanpa CSS, badge `URGENT` teks polos, `EKSPOR CSV DATA` membuang query filter | Tabel `.table-editorial` (`rgb(241, 238, 228)` header, garis & padding rapi), badge merah `URGENT` (`rgb(139, 30, 27)`), `TOTAL: 2 BERKAS`, `href` `EKSPOR CSV DATA` membawa `?q=UJI-SPRINT2&urgent_only=1` | **PASS** | [`BEFORE-TC-04-pengajuan-filter.png`](../screenshots-pengujian/perbaikan-tahap-1/BEFORE-TC-04-pengajuan-filter.png)<br>[`AFTER-TC-04-pengajuan-filter.png`](../screenshots-pengujian/perbaikan-tahap-1/AFTER-TC-04-pengajuan-filter.png) |
| **`TC-05`** Timeline Riwayat | Badge `URGENT` teks polos & tidak ada panel timeline riwayat | Badge merah `KASUS KEDARURATAN (URGENT)` tampil; panel **`§ RIWAYAT PERUBAHAN STATUS (TIMELINE)`** tampil (`Diteruskan ke Dinas Sosial · 14/12/2026 13:34 · Oleh: Admin Puskesos Suranenggala`) tanpa duplikasi | **PASS** | [`BEFORE-TC-05-detail-tab2.png`](../screenshots-pengujian/perbaikan-tahap-1/BEFORE-TC-05-detail-tab2.png)<br>[`AFTER-TC-05-detail-timeline.png`](../screenshots-pengujian/perbaikan-tahap-1/AFTER-TC-05-detail-timeline.png) |
| **`TC-09`** Validasi Putusan | Error berbahasa Inggris & radio ter-reset ke `setuju` | Status tetap `DITERUSKAN KE DINSOS`; pesan error Bahasa Indonesia (`Dasar hukum dan alasan penolakan wajib diisi apabila permohonan ditolak.`) tampil; radio `tolak` tetap `checked`, `#fieldAlasanPenolakan` tetap terbuka (`display: block`), dan `catatan_dinsos` (`Catatan uji validasi Tahap 1`) terjaga | **PASS** | [`BEFORE-TC-09-validasi-tolak.png`](../screenshots-pengujian/perbaikan-tahap-1/BEFORE-TC-09-validasi-tolak.png)<br>[`AFTER-TC-09-validasi-putusan.png`](../screenshots-pengujian/perbaikan-tahap-1/AFTER-TC-09-validasi-putusan.png) |
| **`TC-20`** Riwayat Dinsos | Tabel polos tanpa CSS & entri `JMK-UJI2-0001` (`DRAFT`) tampil | Tabel `.table-editorial` rapi; **`JMK-UJI2-0001` (`DRAFT`) tidak tampil**; entri non-draft (`JMK-UJI2-0008`, `0010`, dll.) tetap tampil | **PASS** | [`BEFORE-TC-20-riwayat.png`](../screenshots-pengujian/perbaikan-tahap-1/BEFORE-TC-20-riwayat.png)<br>[`AFTER-TC-20-riwayat.png`](../screenshots-pengujian/perbaikan-tahap-1/AFTER-TC-20-riwayat.png) |
| **`TC-18`** CSS Laporan | Kedua tabel `.table-editorial` polos & judul kolom menempel | Kedua tabel rekapitulasi (`40 Kecamatan` & `Rumah Sakit Rujukan`) rapi dengan header `rgb(241, 238, 228)` & padding sel `12px 14px` *(catatan: metrik `RS Mitra Plumbon` `1 TERBIT` tetap ada di luar cakupan CSS Tahap 1)* | **PASS (CSS)** | [`BEFORE-TC-18-laporan.png`](../screenshots-pengujian/perbaikan-tahap-1/BEFORE-TC-18-laporan.png)<br>[`AFTER-TC-18-laporan.png`](../screenshots-pengujian/perbaikan-tahap-1/AFTER-TC-18-laporan.png) |

---

## 4. Risiko yang Belum Terselesaikan

1. **Temuan `TC-18` di luar cakupan CSS:** Meskipun CSS tabel laporan kini rapi, metrik `REKOMENDASI TERBIT` pada `LaporanController` masih menghitung status `disetujui` yang belum punya surat rekomendasi (`RS Mitra Plumbon` `1 TERBIT`) dan masih memakai kutip ganda SQL (`in ("disetujui", "selesai")`).
2. **Temuan P2 lain dari Regression Baseline:** `TC-14` preview (`%252F`, duplikasi `RT/RW`, hardcoded `di S U M B E R`, `pekerjaan` fallback, escape XML/HTML), `TC-19` inkonsistensi kop surat & tahun `2026` statis, `APP_LOCALE=en`, `throttle` verifikasi publik, dan pengujian modul Admin Desa (`TC-21` s.d. `TC-36`).
