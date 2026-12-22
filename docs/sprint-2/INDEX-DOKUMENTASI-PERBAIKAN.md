# Indeks Dokumentasi Perbaikan — Sprint 2 (SIPANDU SOSIAL)

> **Tanggal Pembaruan:** 20 Desember 2026  
> **Fokus Modul:** Admin Dinsos (`LINJAMSOS`) — PIC: Asyifa Lutfi Maulana (Developer 2)  
> **Environment Pengujian:** `http://127.0.0.1:8001` · Database: `sipandu_sosial_testing` *(database utama `sipandu_sosial` tidak diubah)*  
> **Catatan Pengarsipan:** Seluruh screenshot disimpan di lokasi asli [`docs/sprint-2/screenshots-pengujian/admin-dinsos/`](screenshots-pengujian/admin-dinsos/) **tanpa duplikasi dan tanpa penghapusan file**.

---

## 1. Daftar Perbaikan & Ringkasan Hasil Pengujian

| No | Prioritas | Perbaikan | Laporan | Screenshot Sebelum | Screenshot Sesudah | Hasil Uji Otomatis | Hasil Uji Browser Chrome |
|---|---|---|---|---|---|---|---|
| 1 | **P0** | Otorisasi akses dokumen lintas role & endpoint preview surat desa khusus Dinsos (`TC-07`, `TC-08`) | [`01-perbaikan-akses-dokumen.md`](perbaikan/01-perbaikan-akses-dokumen.md) | [`TC-07-403-dokumen-warga.png`](screenshots-pengujian/admin-dinsos/TC-07-403-dokumen-warga.png)<br>[`TC-08-403-surat-desa.png`](screenshots-pengujian/admin-dinsos/TC-08-403-surat-desa.png) | [`FIX-TC-08-surat-desa-200.png`](screenshots-pengujian/admin-dinsos/FIX-TC-08-surat-desa-200.png)<br>[`FIX-TC-07-doc-authorized-404.png`](screenshots-pengujian/admin-dinsos/FIX-TC-07-doc-authorized-404.png)<br>[`FIX-NEG-dinsos-draft-403.png`](screenshots-pengujian/admin-dinsos/FIX-NEG-dinsos-draft-403.png)<br>[`FIX-NEG-old-puskesos-403.png`](screenshots-pengujian/admin-dinsos/FIX-NEG-old-puskesos-403.png) | **30 PASS, 0 FAIL** *(rollback transaksi, `Storage::fake('local')`)* | **4 skenario screenshot: 4 PASS** *(+ cek cepat `sktm` `200 OK`)* — *catatan: `TC-07` di Chrome `404` aman karena seeder metadata-only* |
| 2 | **P1** | Masking NIK (`3209********0008`) & pembatasan `status = 'terbit'` pada verifikasi publik (`TC-16`) | [`02-masking-nik-verifikasi-publik.md`](perbaikan/02-masking-nik-verifikasi-publik.md) | [`TC-16-verifikasi-publik-valid.png`](screenshots-pengujian/admin-dinsos/TC-16-verifikasi-publik-valid.png) | [`FIX-TC-16-nik-masked.png`](screenshots-pengujian/admin-dinsos/FIX-TC-16-nik-masked.png) | **17 PASS, 0 FAIL** *(rollback transaksi)* | **`TC-16` PASS, `TC-17` PASS** *(skenario surat `draft` belum diuji visual di Chrome)* |
| 3 | **P1** | Proteksi formulir & endpoint putusan/rekomendasi pada pengajuan `selesai` (`TC-14`) | [`03-proteksi-putusan-pengajuan-selesai.md`](perbaikan/03-proteksi-putusan-pengajuan-selesai.md) | [`BEFORE-TC-14-selesai-form-aktif.png`](screenshots-pengujian/admin-dinsos/BEFORE-TC-14-selesai-form-aktif.png) | [`AFTER-TC-14-selesai-terkunci.png`](screenshots-pengujian/admin-dinsos/AFTER-TC-14-selesai-terkunci.png)<br>[`AFTER-TC-14-rekomendasi-ditolak.png`](screenshots-pengujian/admin-dinsos/AFTER-TC-14-rekomendasi-ditolak.png)<br>[`AFTER-REGRESI-0005-form-aktif.png`](screenshots-pengujian/admin-dinsos/AFTER-REGRESI-0005-form-aktif.png) | **25 PASS, 0 FAIL** *(rollback transaksi)* | **3 skenario screenshot: 3 PASS** |
| 4 | **P2 (Tahap 1)** | Filter Ekspor CSV (`TC-04`), Timeline (`TC-05`), Validasi `old()` + ID (`TC-09`), Exclude `draft` Riwayat (`TC-20`), & CSS Layout Dinsos | [`04-perbaikan-ui-validasi-riwayat.md`](perbaikan/04-perbaikan-ui-validasi-riwayat.md) | [`BEFORE-TC-04-pengajuan-filter.png`](screenshots-pengujian/perbaikan-tahap-1/BEFORE-TC-04-pengajuan-filter.png)<br>[`BEFORE-TC-05-detail-tab2.png`](screenshots-pengujian/perbaikan-tahap-1/BEFORE-TC-05-detail-tab2.png)<br>[`BEFORE-TC-09-validasi-tolak.png`](screenshots-pengujian/perbaikan-tahap-1/BEFORE-TC-09-validasi-tolak.png)<br>[`BEFORE-TC-18-laporan.png`](screenshots-pengujian/perbaikan-tahap-1/BEFORE-TC-18-laporan.png)<br>[`BEFORE-TC-20-riwayat.png`](screenshots-pengujian/perbaikan-tahap-1/BEFORE-TC-20-riwayat.png) | [`AFTER-TC-04-pengajuan-filter.png`](screenshots-pengujian/perbaikan-tahap-1/AFTER-TC-04-pengajuan-filter.png)<br>[`AFTER-TC-05-detail-timeline.png`](screenshots-pengujian/perbaikan-tahap-1/AFTER-TC-05-detail-timeline.png)<br>[`AFTER-TC-09-validasi-putusan.png`](screenshots-pengujian/perbaikan-tahap-1/AFTER-TC-09-validasi-putusan.png)<br>[`AFTER-TC-20-riwayat.png`](screenshots-pengujian/perbaikan-tahap-1/AFTER-TC-20-riwayat.png)<br>[`AFTER-TC-18-laporan.png`](screenshots-pengujian/perbaikan-tahap-1/AFTER-TC-18-laporan.png) | **12 PASS, 0 FAIL** (`verify_tahap1.php`) + Regression suite **29 PASS, 2 FAIL** *(0 regresi)* | **5 skenario visual: 5 PASS** *(via CDP Chrome 9222)* |
| 5 | **P2 (Tahap 2)** | Logika `REKOMENDASI TERBIT` (`TC-03`/`TC-18`), Kop Cetak Laporan (`TC-19`), Preview Surat & Escaping (`TC-14`) | [`05-perbaikan-logika-preview-laporan.md`](perbaikan/05-perbaikan-logika-preview-laporan.md) | [`BEFORE-TC-03-dashboard.png`](screenshots-pengujian/perbaikan-tahap-2/BEFORE-TC-03-dashboard.png)<br>[`BEFORE-TC-18-laporan.png`](screenshots-pengujian/perbaikan-tahap-2/BEFORE-TC-18-laporan.png)<br>[`BEFORE-TC-19-cetak-laporan.png`](screenshots-pengujian/perbaikan-tahap-2/BEFORE-TC-19-cetak-laporan.png)<br>[`BEFORE-TC-14-preview-rekomendasi.png`](screenshots-pengujian/perbaikan-tahap-2/BEFORE-TC-14-preview-rekomendasi.png) | [`AFTER-TC-03-dashboard.png`](screenshots-pengujian/perbaikan-tahap-2/AFTER-TC-03-dashboard.png)<br>[`AFTER-TC-18-laporan.png`](screenshots-pengujian/perbaikan-tahap-2/AFTER-TC-18-laporan.png)<br>[`AFTER-TC-19-cetak-laporan.png`](screenshots-pengujian/perbaikan-tahap-2/AFTER-TC-19-cetak-laporan.png)<br>[`AFTER-TC-14-preview-rekomendasi.png`](screenshots-pengujian/perbaikan-tahap-2/AFTER-TC-14-preview-rekomendasi.png) | **8 PASS, 0 FAIL** (`verify_tahap2.php`) + Regression suite **31 PASS, 0 FAIL** *(0 regresi)* | **4 skenario visual + cek link publik: PASS** *(via CDP Chrome 9222)* |

**Akumulasi Pengujian Terarah atas 3 Perbaikan:**
- Pengujian otomatis (HTTP kernel pada `sipandu_sosial_testing`, seluruh mutasi di-rollback): **72 PASS, 0 FAIL** (`30 + 17 + 25`).
- Pengujian ulang live di Browser Chrome: seluruh skenario yang diuji **PASS** sesuai batasan catatan di atas (belum ada screenshot file PDF fisik `TC-07`, belum ada screenshot visual `draft` untuk `TC-16`).
- **Regression Testing Menyeluruh `TC-01` s.d. `TC-20` ([`hasil-regression-admin-dinsos.md`](hasil-regression-admin-dinsos.md)):** **13 PASS, 7 FAIL, 0 BLOCKED, 0 NOT TESTED** pada level TC *(naik dari baseline `7 PASS, 10 FAIL, 3 BLOCKED`; uji otomatis rollback `31` cek: `24 PASS, 7 FAIL`; **0 regresi baru**; seluruh 3 perbaikan tetap utuh; 10 screenshot di [`screenshots-pengujian/regression-dinsos/`](screenshots-pengujian/regression-dinsos/))* .

---

## 2. Lokasi Backup File Asli (Di Luar Repository Git)

| Perbaikan | Folder Backup |
|---|---|
| Database utama `sipandu_sosial` | `C:\laragon\backups\sipandu_sosial_backup_20261220.sql` |
| P0 — Akses dokumen (5 file) | `C:\laragon\backups\p0-backup-20261220\` |
| P1 — Masking NIK (2 file) | `C:\laragon\backups\p1-masking-nik-20261220\` |
| P1 — Proteksi `selesai` (3 file) | `C:\laragon\backups\p1-proteksi-selesai-20261220\` |
| P2 Tahap 1 — UI, Validasi, Riwayat (9 file) | `C:\laragon\backups\p2-tahap1-20261220\` |
| P2 Tahap 2 — Logika, Preview, Laporan (4 file) | `C:\laragon\backups\p3-tahap2-20261221\` |

---

## 3. Dokumen Pendukung Sprint 2

- Audit awal & backlog:
  - [`01-audit-struktur-proyek.md`](01-audit-struktur-proyek.md)
  - [`02-audit-admin-dinsos.md`](02-audit-admin-dinsos.md)
  - [`03-audit-admin-desa.md`](03-audit-admin-desa.md)
  - [`04-sprint-backlog.md`](04-sprint-backlog.md)
  - [`05-rencana-pengujian.md`](05-rencana-pengujian.md)
  - [`06-daily-standup-template.md`](06-daily-standup-template.md)
  - [`07-impediment-log.md`](07-impediment-log.md)
  - [`08-definition-of-done.md`](08-definition-of-done.md)
- Pengujian & RCA Admin Dinsos:
  - [`hasil-pengujian-admin-dinsos.md`](hasil-pengujian-admin-dinsos.md) *(baseline sebelum perbaikan: 7 PASS, 10 FAIL, 3 BLOCKED)*
  - [`analisis-root-cause-admin-dinsos.md`](analisis-root-cause-admin-dinsos.md)
  - [`hasil-regression-admin-dinsos.md`](hasil-regression-admin-dinsos.md) *(regression pasca 3 perbaikan: **13 PASS, 7 FAIL, 0 BLOCKED, 0 NOT TESTED** pada level TC; 0 regresi baru; 10 screenshot baru di [`screenshots-pengujian/regression-dinsos/`](screenshots-pengujian/regression-dinsos/))*
- Persiapan database pengujian:
  - [`database-testing/01-audit-database.md`](database-testing/01-audit-database.md) s.d. [`database-testing/06-panduan-akun-testing.md`](database-testing/06-panduan-akun-testing.md)

---

## 4. Ringkasan Risiko & Pekerjaan yang Masih Tersisa

### Belum Diperbaiki dari Baseline Pengujian Admin Dinsos
- **CSS Layout (`TC-04`, `TC-05`, `TC-18`, `TC-20`):** `.table-editorial` & `.urgent-flag-stamp` belum dipindah dari `dashboard.blade.php` ke `layouts/dinsos.blade.php`; pagination `.sipandu-pagination-*` juga belum didefinisikan.
- **UX Form & Validasi (`TC-09`):** Radio button `Sidang Putusan` kembali ke `SETUJUI` setelah gagal validasi tolak & pesan validasi berbahasa Inggris.
- **Agregat Statistik (`TC-03`, `TC-18`):** Metrik `REKOMENDASI TERBIT` masih menghitung status `disetujui` yang belum punya surat rekomendasi, memakai `updated_at`, dan memakai kutip ganda SQL (`in ("disetujui", "selesai")`).
- **Dokumen & Tautan (`TC-14`, `TC-19`):** Duplikasi `RT/RW`, double-encoding `%252F` tautan verifikasi publik, hardcoded `di S U M B E R`, inkonsistensi kop laporan (`No. 1 / 321053` vs `No. 16 / 321728`), tahun `2026` statis, kolom `pekerjaan` belum ada di DB, `downloadDocx()` belum escape XML (`ENT_XML1`), dan `preview.blade.php` belum escape nilai input (`e()`).
- **Filter, Timeline & Cakupan Data (`TC-04`, `TC-05`, `TC-20`):** `EKSPOR CSV DATA` tidak membawa filter aktif; `statusHistories` belum dirender di `dinsos/pengajuan/show.blade.php`; entri `draft` ikut tampil di `/dinsos/riwayat`.
- **Keamanan Lanjutan:** Belum ada rate-limiting (`throttle`) pada `/verifikasi-rekomendasi/{nomor}`; status `ditolak` & `draft` belum dikunci di `VerifikasiController::putusan()` maupun `Dinsos\PengajuanController::show()`; `Puskesos\SuratController::preview()` belum menerapkan whitelist `{jenis}` dan escape `e()`; scan basah `path_final` belum memiliki route lihat/unduh.
- **Lokalisasi:** `.env` masih `APP_LOCALE=en`.
- **Pengujian Tertunda:** `TC-10`, `TC-11`, `TC-12` (aksi POST pada DB testing), render visual PDF fisik `TC-07`, pengujian browser penuh Admin Desa (`TC-21` s.d. `TC-35`), dan uji `AllowEncodedSlashes` di Apache/Laragon.
