# 03 — Perbaikan P1: Proteksi Formulir & Endpoint Putusan Pengajuan Selesai

> **Tanggal Perbaikan:** 20 Desember 2026  
> **Acuan:** [`docs/sprint-2/hasil-pengujian-admin-dinsos.md`](../hasil-pengujian-admin-dinsos.md) (`TC-14`), [`docs/sprint-2/analisis-root-cause-admin-dinsos.md`](../analisis-root-cause-admin-dinsos.md)  
> **Database Pengujian:** `sipandu_sosial_testing` *(database utama `sipandu_sosial` tidak diubah)*  
> **Backup Sebelum Perubahan:** `C:\laragon\backups\p1-proteksi-selesai-20261220\` (3 file asli di luar repository Git)

---

## 1. Audit Endpoint Pengubah Keputusan / Status Admin Dinsos

Seluruh route di `routes/dinsos.php` diperiksa. Endpoint yang dapat membuka formulir atau mengubah keputusan/status pengajuan adalah:

| Route Name | Method & URI | Controller Method | Perlu Proteksi `selesai`? |
|---|---|---|---|
| `dinsos.pengajuan.putusan` | `POST /dinsos/pengajuan/{id}/putusan` | `VerifikasiController@putusan` | **Ya** (ubah status `disetujui`/`perbaikan_dinsos`/`ditolak`) |
| `dinsos.rekomendasi.create` | `GET /dinsos/pengajuan/{id}/rekomendasi` | `SuratRekomendasiController@create` | **Ya** (form terbitkan ulang surat rekomendasi) |
| `dinsos.rekomendasi.store` | `POST /dinsos/pengajuan/{id}/rekomendasi` | `SuratRekomendasiController@store` | **Ya** (`updateOrCreate` dapat menimpa nomor/tanggal surat & log) |
| `dinsos.rekomendasi.preview` | `GET /dinsos/rekomendasi/{id}/preview` | `SuratRekomendasiController@preview` | Tidak (read-only — tetap dapat diakses) |
| `dinsos.rekomendasi.download-docx` | `GET /dinsos/rekomendasi/{id}/unduh-docx` | `SuratRekomendasiController@downloadDocx` | Tidak (read-only — tetap dapat diakses) |

---

## 2. Penyebab Masalah

1. `resources/views/dinsos/pengajuan/show.blade.php` merender `<form>` `Sidang Putusan Verifikasi Kabupaten` tanpa memeriksa `$pengajuan->status`.
2. `app/Http/Controllers/Dinsos/VerifikasiController.php::putusan()` tidak memeriksa apakah pengajuan sudah berstatus `selesai`.
3. `app/Http/Controllers/Dinsos/SuratRekomendasiController.php::create()` dan `store()` tidak memeriksa apakah pengajuan sudah berstatus `selesai`, sehingga surat rekomendasi dapat dibuka/diterbitkan ulang lewat akses URL/POST langsung.

---

## 3. Perubahan yang Dilakukan & File yang Diubah

| File | Perubahan |
|---|---|
| `app/Http/Controllers/Dinsos/VerifikasiController.php` | Menambahkan guard server-side di awal `putusan()` (sebelum validasi & transaksi): jika `$pengajuan->status === 'selesai'`, redirect ke `dinsos.pengajuan.show` dengan flash `error` `'Pengajuan ini sudah berstatus selesai dan keputusan tidak dapat diubah kembali.'` |
| `app/Http/Controllers/Dinsos/SuratRekomendasiController.php` | Menambahkan guard server-side di awal `create()` dan `store()`: jika `$pengajuan->status === 'selesai'`, redirect ke `dinsos.pengajuan.show` dengan flash `error` `'Pengajuan ini sudah berstatus selesai dan surat rekomendasi tidak dapat diterbitkan ulang.'` |
| `resources/views/dinsos/pengajuan/show.blade.php` | Menyembunyikan `<form>` putusan saat `$pengajuan->status === 'selesai'` dan menggantinya dengan panel read-only **`Keputusan Final Telah Ditetapkan`** (menampilkan nomor rekomendasi, tanggal selesai, catatan akhir Dinsos, dan tautan **Lihat Surat Rekomendasi Terbit**). Status lain tetap menampilkan formulir normal. |

*(Tidak ada status baru yang ditambahkan. Format kode lolos `vendor\bin\pint` — `passed`.)*

---

## 4. Hasil Pengujian (`sipandu_sosial_testing`)

### A. Pengujian Otomatis HTTP Kernel (`25 PASS, 0 FAIL` — transaksi di-rollback)

> Catatan teknis: pada skrip uji mandiri `scratch/verify_selesai_lock.php`, middleware CSRF di-bypass **khusus di memori skrip uji** untuk menyimulasikan request `POST` sintetis di driver sesi `array`. Middleware CSRF aplikasi asli **tidak diubah dan tetap aktif**.

| Kelompok Skenario | Jumlah Uji | Hasil |
|---|---|---|
| UI `selesai` (`JMK-UJI2-0008`): HTTP `200`, form disembunyikan, panel final & link preview tampil | 4 | 4 PASS |
| Bypass `POST /putusan` pada `selesai` (`setuju`, `perbaikan`, `tolak`) → ditolak `302` + flash `error` | 3 | 3 PASS |
| Bypass `GET` & `POST /rekomendasi` pada `selesai` → ditolak `302` + flash `error` | 2 | 2 PASS |
| Integritas DB pasca-percobaan bypass (`status`, `catatan_dinsos`, `alasan_penolakan`, `nomor_surat`, `0` row baru di `status_histories` & `aktivitas_logs`) | 6 | 6 PASS |
| Pengajuan non-`selesai` (`JMK-UJI2-0005` `diteruskan_ke_dinsos`): form tampil & `POST perbaikan` berfungsi normal (di-rollback) | 2 | 2 PASS |
| Regresi: preview rekomendasi & form rekomendasi `disetujui` (`JMK-UJI2-0007`) tetap HTTP `200` | 2 | 2 PASS |
| RBAC: `guest` (`302`), `puskesos` (`403`), `masyarakat` (`403`) pada `POST /putusan` & `POST /rekomendasi` | 6 | 6 PASS |
| **Total Otomatis** | **25** | **25 PASS, 0 FAIL** |

### B. Pengujian Live di Browser Chrome (`http://127.0.0.1:8001` — Akun `dinsos`)

| Skenario | URL | HTTP | Hasil Aktual | Status | Screenshot |
|---|---|---|---|---|---|
| **Sebelum perbaikan** (`JMK-UJI2-0008` `selesai`) | `/dinsos/pengajuan/8` | `200` | `<form>` putusan, 3 radio, textarea, & tombol submit aktif dan dapat diedit | Baseline bug | [`BEFORE-TC-14-selesai-form-aktif.png`](../screenshots-pengujian/admin-dinsos/BEFORE-TC-14-selesai-form-aktif.png) |
| **Sesudah perbaikan** (`JMK-UJI2-0008` `selesai`) | `/dinsos/pengajuan/8` | `200` | `<form>` hilang total; panel read-only **`Keputusan Final Telah Ditetapkan`** tampil beserta `No. Rekomendasi`, `Tanggal Selesai`, `Catatan Akhir Dinsos`, & link preview; 0 error | **PASS** | [`AFTER-TC-14-selesai-terkunci.png`](../screenshots-pengujian/admin-dinsos/AFTER-TC-14-selesai-terkunci.png) |
| **Akses langsung** `GET /dinsos/pengajuan/8/rekomendasi` | Redirect → `/dinsos/pengajuan/8` | `200` *(pasca redirect)* | Alert merah **`[PERINGATAN] Pengajuan ini sudah berstatus selesai dan surat rekomendasi tidak dapat diterbitkan ulang.`** tampil; 0 error | **PASS** | [`AFTER-TC-14-rekomendasi-ditolak.png`](../screenshots-pengujian/admin-dinsos/AFTER-TC-14-rekomendasi-ditolak.png) |
| **Regresi non-`selesai`** (`JMK-UJI2-0005` `diteruskan_ke_dinsos`) | `/dinsos/pengajuan/5` | `200` | Formulir putusan tetap tampil lengkap & aktif (tidak di-submit); 0 error baru | **PASS** | [`AFTER-REGRESI-0005-form-aktif.png`](../screenshots-pengujian/admin-dinsos/AFTER-REGRESI-0005-form-aktif.png) |

---

## 5. Risiko & Pekerjaan yang Masih Tertunda

1. **Status `ditolak` dan `draft` belum dikunci:** Sesuai ruang lingkup tugas ini, hanya status `selesai` yang dikunci. Perlu keputusan PO apakah pengajuan berstatus `ditolak` juga bersifat final (tidak boleh diputus ulang) dan apakah `draft` warga harus ditolak `403` pada `Dinsos\PengajuanController::show()` / `putusan()`.
2. **State guard sisi Admin Desa (Puskesos):** `Puskesos\PemeriksaanController::putusan()` dan `PenerusanController::teruskan()` juga belum mengunci pengajuan yang sudah berstatus `diteruskan_ke_dinsos`/`selesai`/`ditolak`.
3. **Pengujian `POST` langsung melalui curl/browser dengan CSRF:** Validasi *bypass* `POST` pada `selesai` diuji via HTTP kernel (`25/25 PASS`).
4. **Lokalisasi tanggal:** `Tanggal Selesai` masih tampil `19 December 2026 13:34` karena `APP_LOCALE=en`.
