# Hasil Regression Testing Admin Dinsos — Sprint 2 (SIPANDU SOSIAL)

> **Tanggal Pengujian:** 20 Desember 2026  
> **PIC Modul:** Asyifa Lutfi Maulana (Developer 2 — Admin Dinsos / `LINJAMSOS`)  
> **URL Pengujian:** `http://127.0.0.1:8001`  
> **Database Pengujian:** `sipandu_sosial_testing` *(terisolasi; database utama `sipandu_sosial` tidak diubah)*  
> **Metode Eksekusi:**
> 1. **Uji Live Browser Chrome** (read-only, tanpa submit mutasi DB) — 11 halaman/endpoint utama, **10 screenshot bukti baru** disimpan di [`screenshots-pengujian/regression-dinsos/`](screenshots-pengujian/regression-dinsos/) *(tidak menimpa maupun menghapus screenshot baseline/perbaikan)*.
> 2. **Uji Otomatis HTTP Kernel (`run_regression_dinsos.php`)** dengan transaksi **`DB::beginTransaction()` → `DB::rollBack()`** dan `Storage::fake('local')` untuk uji PDF fisik `TC-07` — **31 pengecekan: 24 PASS, 7 FAIL**; integritas tabel DB sesudah pengujian kembali identik (`pengajuans: 10→10`, `surat_rekomendasis: 1→1`, `status_histories: 10→10`, `aktivitas_logs: 0→0`).  
> **Catatan Keamanan:** Tidak ada source code aplikasi yang diubah selama regression testing, dan tidak ada password/kredensial yang ditampilkan dalam dokumen atau screenshot.

---

## 1. Rekapitulasi Hasil Regression Testing (`TC-01` s.d. `TC-20`)

| Status | Baseline (Sebelum Perbaikan) | Regression (Sesudah 3 Perbaikan) | Daftar ID Test Case |
|---|---|---|---|
| **PASS** | 7 | **13** | `TC-01`, `TC-02`, `TC-03`, `TC-06`, `TC-07`*, `TC-08`, `TC-10`**, `TC-11`**, `TC-12`**, `TC-13`, `TC-15`, `TC-16`, `TC-17` |
| **FAIL** | 10 | **7** | `TC-04`, `TC-05`, `TC-09`, `TC-14`*(P1 lock PASS, preview FAIL)*, `TC-18`, `TC-19`, `TC-20` |
| **BLOCKED** | 3 | **0** *(di level TC)* | *(Lihat Tabel 4 untuk sub-pemeriksaan fisik yang masih `BLOCKED`)* |
| **NOT TESTED** | 0 | **0** *(di level TC)* | *(Lihat Tabel 4 untuk sub-pemeriksaan visual/lingkungan yang masih `NOT TESTED`)* |
| **Total** | **20** | **20** | **`TC-01` s.d. `TC-20`** |

> `*` **`TC-07`**: Otorisasi & akses file PDF fisik **PASS** (`403` → `404` aman pada Chrome untuk data metadata-only; `200 OK` + `nosniff` pada uji HTTP kernel dengan file PDF virtual). Render visual PDF fisik di Chrome masih **`BLOCKED`** (seeder belum memiliki file PDF fisik).  
> `**` **`TC-10`, `TC-11`, `TC-12`**: Sebelumnya **`BLOCKED`**, kini **PASS via HTTP kernel dengan transaction rollback** agar database `sipandu_sosial_testing` tetap utuh. Eksekusi permanen lewat klik UI Chrome masih **`NOT TESTED`**.

---

## 2. Verifikasi Keberlanjutan 3 Perbaikan Sebelumnya

| No | Perbaikan | Test Case | Status Sebelum Perbaikan | Status Regression | Bukti Utama |
|---|---|---|---|---|---|
| 1 | **P0** — Otorisasi akses dokumen lintas role & preview surat desa Dinsos | `TC-07`, `TC-08` | `FAIL` (`403 Forbidden`) | **PASS (tanpa regresi)** | Chrome: `TC-07` `404` aman tanpa path leak, `TC-08` `200 OK` ([`REG-TC-08-surat-desa-200.png`](screenshots-pengujian/regression-dinsos/REG-TC-08-surat-desa-200.png)). Kernel: doc fisik `200 + nosniff`, `draft` `403`, cross-desa `403`, route lama `403`, ilegal `{jenis}` `404`. |
| 2 | **P1** — Masking NIK & pembatasan `status = 'terbit'` verifikasi publik | `TC-16` | `FAIL` (NIK 16 digit terbuka) | **PASS (tanpa regresi)** | Chrome: `200 OK`, badge hijau sah, NIK `3209********0008`, NIK penuh tidak tampil ([`REG-TC-16-nik-masked.png`](screenshots-pengujian/regression-dinsos/REG-TC-16-nik-masked.png)). Kernel: `draft` ditolak `TIDAK DITEMUKAN`, NIK DB utuh. |
| 3 | **P1** — Proteksi formulir & endpoint putusan pengajuan `selesai` | `TC-14` *(sub-fitur lock)* | `FAIL` (`<form>` aktif pada `selesai`) | **PASS (tanpa regresi)** | Chrome: tidak ada `<form>`, panel read-only `Keputusan Final Telah Ditetapkan` tampil ([`REG-TC-14-selesai-terkunci.png`](screenshots-pengujian/regression-dinsos/REG-TC-14-selesai-terkunci.png)). Kernel: bypass `POST /putusan`, `GET /rekomendasi`, `POST /rekomendasi` ditolak `302`; status tetap `selesai`. |

---

## 3. Tabel Perbandingan Lengkap (`TC-01` s.d. `TC-20`)

| ID | Nama Fitur | Baseline | Regression | Metode Uji | Perubahan Hasil & Ringkasan Temuan Aktual | Screenshot Bukti Baru |
|---|---|---|---|---|---|---|
| `TC-01` | Autentikasi & Login Admin Dinsos | PASS | **PASS** | Chrome (sesi aktif) + Kernel | **Tetap PASS.** `HTTP 200`, identitas `Admin Dinas Sosial` / `NIP: 197001012000011001` tampil. Catatan minor `APP_LOCALE=en`. *(Submit ulang form `/login` tidak dilakukan agar sesi tetap utuh.)* | [`REG-TC-03-dashboard.png`](screenshots-pengujian/regression-dinsos/REG-TC-03-dashboard.png) |
| `TC-02` | Hak Akses (RBAC) Non-Dinsos ke `/dinsos/dashboard` | PASS | **PASS** | Kernel | **Tetap PASS.** `puskesos=403`, `warga_uji=403`, `guest=302`. *(Belum diuji logout/login ulang di Chrome pada sesi ini.)* | — *(baseline: [`TC-02.png`](screenshots-pengujian/admin-dinsos/TC-02.png))* |
| `TC-03` | Dashboard Linjamsos (Meja Redaksi) | PASS | **PASS** | Chrome + Kernel | **Tetap PASS.** `HTTP 200`, 5 kartu statistik, `JMK-UJI2-0005` (`URGENT`) teratas, 0 error console. Catatan minor: `REKOMENDASI TERBIT = 2` masih menghitung `disetujui` (`0007`) + `selesai` (`0008`), bulan berbahasa Inggris. | [`REG-TC-03-dashboard.png`](screenshots-pengujian/regression-dinsos/REG-TC-03-dashboard.png) |
| `TC-04` | Daftar & Filter Pemeriksaan Berkas Masuk | FAIL | **FAIL** | Chrome + Kernel | **Tetap FAIL (belum masuk cakupan 3 perbaikan).** Filter `q=UJI-SPRINT2&urgent_only=1` menghasilkan `TOTAL: 2 BERKAS`, namun `.table-editorial` & `.urgent-flag-stamp` masih tanpa CSS dan `href` `EKSPOR CSV DATA` masih `.../export-csv` (tanpa query string filter). Console: `No label associated with a form field (count: 5)`. | [`REG-TC-04-pengajuan-filter.png`](screenshots-pengujian/regression-dinsos/REG-TC-04-pengajuan-filter.png) |
| `TC-05` | Detail Telaah Yuridis Berkas | FAIL | **FAIL** | Chrome + Kernel | **Tetap FAIL (sebagian membaik pada tautan Tab 2).** `HTTP 200`, Tab 2 kini mengarah ke `dinsos.surat-desa.preview`. Namun badge `KASUS KEDARURATAN (URGENT)` masih polos dan timeline `statusHistories` belum dirender. Console: `No label associated with a form field (count: 2)`. | [`REG-TC-05-detail-tab2.png`](screenshots-pengujian/regression-dinsos/REG-TC-05-detail-tab2.png) |
| `TC-06` | Detail Pengajuan ID Tidak Ditemukan (Negatif) | PASS | **PASS** | Kernel | **Tetap PASS.** `GET /dinsos/pengajuan/999999` → `HTTP 404`. | — *(baseline: [`TC-06-not-found.png`](screenshots-pengujian/admin-dinsos/TC-06-not-found.png))* |
| `TC-07` | Buka Lampiran Dokumen Warga (Tab 1) | FAIL | **PASS*** | Chrome + Kernel (`Storage::fake`) | **MEMBAIK (`FAIL → PASS*` karena Perbaikan P0).** Chrome `doc 29` (metadata-only) berubah dari `403` menjadi **`404 Not Found` tanpa kebocoran path internal**. Kernel: `doc 1` (`draft`) = `403`, `doc 29` (PDF virtual) = `200 OK` + `X-Content-Type-Options: nosniff`, `puskesos` Desa1=`200` vs Desa2=`403`. | — *(bukti perbaikan: [`FIX-TC-07-doc-authorized-404.png`](screenshots-pengujian/admin-dinsos/FIX-TC-07-doc-authorized-404.png))* |
| `TC-08` | Lihat Lembaran Surat Desa (Tab 2) | FAIL | **PASS** | Chrome + Kernel | **MEMBAIK (`FAIL → PASS` karena Perbaikan P0).** Chrome `dinsos.surat-desa.preview` **`200 OK`** tanpa error. Kernel: `surat_permohonan`/`sktm`/`sptjm` = `200`, route lama `puskesos.surat.preview` = `403`, `{jenis}` ilegal = `404`, `draft` = `403`. | [`REG-TC-08-surat-desa-200.png`](screenshots-pengujian/regression-dinsos/REG-TC-08-surat-desa-200.png) |
| `TC-09` | Validasi Sidang Putusan Tolak Tanpa Alasan | FAIL | **FAIL** | Kernel (rollback) | **Tetap FAIL (belum masuk cakupan perbaikan).** Backend menolak submit (`302`, status tetap `diteruskan_ke_dinsos`), namun pesan error masih Bahasa Inggris (`The alasan penolakan field is required when putusan is tolak.`) dan `show.blade.php` belum memulihkan `old('putusan')`. | — *(baseline: [`TC-09-validasi-tolak.png`](screenshots-pengujian/admin-dinsos/TC-09-validasi-tolak.png))* |
| `TC-10` | Sidang Putusan Tolak dengan Alasan Valid | BLOCKED | **PASS** | Kernel (rollback) | **DIBUKA & PASS (`BLOCKED → PASS` via rollback).** `POST /dinsos/pengajuan/6/putusan` (`putusan=tolak`, `alasan_penolakan='Uji penolakan Sprint 2'`) → `302`, status menjadi `ditolak`, `alasan_penolakan` tersimpan, `+1 status_histories`, `+1 aktivitas_logs`. Di-rollback bersih. | — *(uji otomatis rollback)* |
| `TC-11` | Sidang Putusan Kembalikan ke Desa / Perbaikan | BLOCKED | **PASS** | Kernel (rollback) | **DIBUKA & PASS (`BLOCKED → PASS` via rollback).** `POST /dinsos/pengajuan/5/putusan` (`putusan=perbaikan`, `catatan_dinsos='Uji minta perbaikan dari Dinsos'`) → `302`, status menjadi `perbaikan_dinsos`, catatan tersimpan, `+1 status_histories`, `+1 aktivitas_logs`. Di-rollback bersih. | — *(uji otomatis rollback)* |
| `TC-12` | Persetujuan & Penerbitan Surat Rekomendasi | BLOCKED | **PASS** | Kernel (rollback) | **DIBUKA & PASS (`BLOCKED → PASS` via rollback, dengan catatan minor).** `setuju` → `disetujui` → `POST /rekomendasi` → `selesai`, `tanggal_selesai` terisi, redirect ke `/dinsos/rekomendasi/{id}/preview`. **Catatan terkonfirmasi dinamis:** perubahan manual `pejabat_nama` pada form **tidak muncul** di preview (`custom_pejabat_in_preview=N`). | — *(uji otomatis rollback)* |
| `TC-13` | Form Surat Rekomendasi & Validasi Negatif | PASS | **PASS** | Kernel (rollback) | **Tetap PASS.** `GET /dinsos/pengajuan/7/rekomendasi` → `200 OK` dengan default `Drs. HAFIDZ ISWAHYUDI, M.Si.`, `19711017 199101 1 003`, `Pembina Utama Muda`. `POST` nomor/tanggal kosong ditolak `302` (`rek_delta=0`). | — *(baseline: [`TC-13-form-rekomendasi.png`](screenshots-pengujian/admin-dinsos/TC-13-form-rekomendasi.png))* |
| `TC-14` | Preview & Cetak Rekomendasi A4 + Proteksi `selesai` | FAIL | **FAIL** *(sebagian diperbaiki)* | Chrome + Kernel (rollback) | **PERBAIKAN P1 BERHASIL, namun defect preview P2 masih ada.**<br>• **P1 Lock `selesai`: PASS** — `/dinsos/pengajuan/8` tanpa `<form>`, panel read-only tampil; bypass `POST /putusan`, `GET/POST /rekomendasi` ditolak `302`.<br>• **Preview P2: FAIL** — duplikasi `RT 001 / RW 002`, hardcoded `di S U M B E R`, double-encoding `%252F` pada `UJI VERIFIKASI PUBLIK`. Kop `No. 16 / (0231) 321728`, logo, TTE & penandatangan sesuai. | [`REG-TC-14-selesai-terkunci.png`](screenshots-pengujian/regression-dinsos/REG-TC-14-selesai-terkunci.png)<br>[`REG-TC-14-preview-rekomendasi.png`](screenshots-pengujian/regression-dinsos/REG-TC-14-preview-rekomendasi.png) |
| `TC-15` | Unduh Surat Rekomendasi Word (`.docx`) | PASS | **PASS** | Kernel | **Tetap PASS.** `HTTP 200`, MIME `wordprocessingml.document`, `28778` byte, ZIP/XML `word/document.xml` berisi `HAFIDZ` & `460 / UJI-001`, tanpa sisa placeholder `{{`. | — *(file biner `.docx`)* |
| `TC-16` | Verifikasi Publik Rekomendasi Valid | FAIL | **PASS** | Chrome + Kernel (rollback) | **MEMBAIK (`FAIL → PASS` karena Perbaikan P1).** Chrome `200 OK`, badge hijau `DOKUMEN RESMI TERDAFTAR & SAH`, NIK tersamarkan **`3209********0008`**, NIK penuh `3209991008880008` tidak tampil. Kernel: surat `draft` ditolak `TIDAK DITEMUKAN`, NIK asli DB utuh. *(Catatan: belum ada `throttle`, tanggal masih Inggris.)* | [`REG-TC-16-nik-masked.png`](screenshots-pengujian/regression-dinsos/REG-TC-16-nik-masked.png) |
| `TC-17` | Verifikasi Publik Nomor Tidak Terdaftar | PASS | **PASS** | Kernel | **Tetap PASS.** `HTTP 200`, badge merah `NOMOR REKOMENDASI TIDAK DITEMUKAN`. | — *(baseline: [`TC-17-verifikasi-publik-invalid.png`](screenshots-pengujian/admin-dinsos/TC-17-verifikasi-publik-invalid.png))* |
| `TC-18` | Rekapitulasi & Laporan Eksekutif | FAIL | **FAIL** | Chrome + Kernel | **Tetap FAIL (belum masuk cakupan perbaikan).** 4 periode (`hari_ini`, `minggu_ini`, `bulan_ini`, `tahun_ini`) `HTTP 200`, namun `.table-editorial` masih tanpa CSS dan baris **`RS Mitra Plumbon`** masih menampilkan **`1 TERBIT`** padahal `JMK-UJI2-0007` belum punya surat rekomendasi. | [`REG-TC-18-laporan.png`](screenshots-pengujian/regression-dinsos/REG-TC-18-laporan.png) |
| `TC-19` | Ekspor CSV & Cetak Broadsheet Laporan | FAIL | **FAIL** | Chrome + Kernel | **Tetap FAIL (belum masuk cakupan perbaikan).** CSV `200 OK` UTF-8 (`13` kolom, `10` baris termasuk header); cetak `200 OK`, penandatangan `Drs. HAFIDZ ISWAHYUDI, M.Si.` sesuai. Namun kop cetak masih **`Jl. Sunan Drajat No. 1 Sumber • Telp: (0231) 321053`** (berbeda dari `No. 16 / (0231) 321728` di Surat Rekomendasi) dan judul `TAHUN 2026` statis. | [`REG-TC-19-cetak-laporan.png`](screenshots-pengujian/regression-dinsos/REG-TC-19-cetak-laporan.png) |
| `TC-20` | Risalah Sidang & Audit Trail Kabupaten | FAIL | **FAIL** | Chrome + Kernel | **Tetap FAIL (belum masuk cakupan perbaikan).** `HTTP 200` dan pencarian `JMK-UJI2-0008` berfungsi, tetapi `.table-editorial` masih tanpa CSS dan entri **`DRAFT`** (`JMK-UJI2-0001`) masih tampil di risalah kabupaten. | [`REG-TC-20-riwayat.png`](screenshots-pengujian/regression-dinsos/REG-TC-20-riwayat.png) |

---

## 4. Temuan Regresi Baru & Sub-Pengujian yang Masih `BLOCKED` / `NOT TESTED`

### A. Temuan Regresi Baru
- **0 regresi baru** akibat ketiga perbaikan (P0 akses dokumen, P1 masking NIK, P1 kunci `selesai`).
- **Catatan perilaku yang kini terkonfirmasi secara dinamis (sebelumnya hanya temuan audit statis):** pada `TC-12`, input edit manual `pejabat_nama` / `pejabat_nip` / `pejabat_pangkat` di form penerbitan surat rekomendasi **tidak tersimpan / tidak tercermin** pada halaman preview (`custom_pejabat_in_preview=N`) karena kolom tersebut belum ada pada tabel `surat_rekomendasis`.

### B. Daftar Sub-Pemeriksaan yang Masih `BLOCKED` / `NOT TESTED`

| Kategori | Sub-Skenario | Status | Alasan |
|---|---|---|---|
| Dokumen Fisik (`TC-07`) | Pratinjau visual file PDF sungguhan di Chrome | **BLOCKED** | Data dummy `sipandu_sosial_testing` bersifat metadata-only (file PDF fisik belum tersedia di `storage/app/private/`); sudah terverifikasi `200 + nosniff` di HTTP kernel dengan `Storage::fake('local')`. |
| Verifikasi Publik (`TC-16`) | Tampilan visual surat `draft` di Chrome | **NOT TESTED** | `sipandu_sosial_testing` hanya memiliki 1 baris `surat_rekomendasis` berstatus `terbit`; penolakan `draft` sudah terverifikasi via HTTP kernel rollback. |
| Unduhan `.docx` (`TC-15`) | Membuka file `.docx` hasil unduhan di MS Word / LibreOffice | **NOT TESTED** | Hanya integritas ZIP/XML (`word/document.xml`) yang diperiksa otomatis pada sesi ini. |
| Aksi Tulis UI (`TC-10`, `TC-11`, `TC-12`) | Klik submit permanen melalui browser Chrome | **NOT TESTED** | Sengaja ditahan di browser agar isi `sipandu_sosial_testing` tidak berubah; alur backend sudah terverifikasi **PASS** via HTTP kernel transaction rollback. |
| Autentikasi UI (`TC-01`, `TC-02`) | Logout, submit ulang form `/login`, dan login sebagai `puskesos` di Chrome | **NOT TESTED** *(sesi ini)* | Sesi aktif `dinsos` dipertahankan selama pengujian; RBAC sudah terverifikasi via HTTP kernel dan baseline `TC-02.png`. |
| Web Server Produksi (`TC-16`) | Akses URL `%2F` pada Apache/Laragon (`AllowEncodedSlashes`) | **NOT TESTED** | Pengujian dijalankan melalui `php artisan serve` (`127.0.0.1:8001`). |
| Modul Lain (`TC-21` s.d. `TC-36`) | Pengujian browser penuh Admin Desa (Puskesos) & alur E2E | **NOT TESTED** | Di luar ruang lingkup regression Admin Dinsos ini. |

---

## 5. Rekomendasi Pekerjaan Berikutnya (Urutan Prioritas)

1. **Perbaikan UI/CSS & Validasi (`TC-04`, `TC-05`, `TC-09`, `TC-18`, `TC-20`):**
   - Pindahkan definisi CSS `.table-editorial`, `.urgent-flag-stamp`, dan `.sipandu-pagination-*` ke `resources/views/layouts/dinsos.blade.php`.
   - Tambahkan pemulihan `old('putusan')` dan pesan validasi Bahasa Indonesia pada `resources/views/dinsos/pengajuan/show.blade.php` + `VerifikasiController`, serta ubah `APP_LOCALE=id`.
2. **Perbaikan Konsistensi Data, Ekspor & Dokumen (`TC-03`, `TC-04`, `TC-05`, `TC-14`, `TC-18`, `TC-19`, `TC-20`):**
   - Ubah metrik `REKOMENDASI TERBIT` agar menghitung `surat_rekomendasis` berstatus `terbit` (bukan status `disetujui`) dan hapus kutip ganda SQL di `LaporanController`.
   - Teruskan query string filter aktif ke tautan `EKSPOR CSV DATA`; render timeline `statusHistories` di detail pengajuan; kecualikan `draft` dari `/dinsos/riwayat`.
   - Perbaiki double-encoding `%252F`, duplikasi `RT/RW`, hardcoded `di S U M B E R`, kop cetak laporan (`No. 16 / (0231) 321728`), tahun dinamis, serta escape XML/HTML (`downloadDocx()` & `preview.blade.php`).
3. **Keamanan & State Guard Lanjutan:**
   - Tambahkan `throttle` pada route `/verifikasi-rekomendasi/{nomor}`.
   - Konfirmasi PO untuk penguncian status `ditolak` dan blokir akses `draft` pada `Dinsos\PengajuanController::show()` + guard status di sisi Puskesos (`PemeriksaanController::putusan()`, `PenerusanController::teruskan()`).
   - Terapkan whitelist `{jenis}` dan escape `e()` di `Puskesos\SuratController::preview()`.
4. **Penutupan Cakupan Pengujian:**
   - Tambahkan minimal 1 file PDF dummy fisik untuk menutup render visual `TC-07` di Chrome.
   - Uji URL `/verifikasi-rekomendasi/{nomor}` di Apache/Laragon.
   - Lanjutkan pengujian browser penuh Admin Desa (`TC-21` s.d. `TC-35`) dan E2E (`TC-36`).
