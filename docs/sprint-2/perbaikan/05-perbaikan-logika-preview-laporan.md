# 05 — Perbaikan Tahap 2: Logika `REKOMENDASI TERBIT`, Preview Surat, dan Kop Cetak Laporan

> **Tanggal Perbaikan:** 21 Desember 2026  
> **Acuan:** [`docs/sprint-2/hasil-regression-admin-dinsos.md`](../hasil-regression-admin-dinsos.md) (`TC-14`, `TC-18`, `TC-19`, catatan `TC-03`)  
> **Database Pengujian:** `sipandu_sosial_testing` *(database utama `sipandu_sosial` tidak diubah)*  
> **Backup Sebelum Perubahan:** `C:\laragon\backups\p3-tahap2-20261221\` (4 file asli di luar repository Git)

---

## 1. Audit & Penyebab Masalah

1. **`TC-18` (dan `TC-03`) — Logika `REKOMENDASI TERBIT` Menghitung Status `disetujui`:**
   - `DashboardController::index()` dan `LaporanController::index()` menghitung `whereIn('status', ['disetujui', 'selesai'])`, sehingga pengajuan berstatus `disetujui` (`JMK-UJI2-0007`) ikut terhitung sebagai rekomendasi terbit padahal belum memiliki record `surat_rekomendasis` berstatus `terbit`.
   - Query `rekapKecamatan` dan `rekapRs` pada `LaporanController` memakai kutip ganda SQL (`in ("disetujui", "selesai")`) yang berisiko gagal pada mode ANSI SQL, dan tidak menggunakan `COUNT(DISTINCT ...)`.
2. **`TC-19` — Kop Surat Cetak Laporan Tidak Konsisten:**
   - `resources/views/dinsos/laporan/cetak.blade.php` tidak menampilkan logo resmi, mencantumkan alamat/telepon `Jl. Sunan Drajat No. 1 Sumber • Telp: (0231) 321053` (berbeda dengan template resmi `Jln. Sunan Drajat No. 16 Telp./Fax. (0231) 321728 SUMBER`), dan menulis tahun `2026` secara statis.
3. **`TC-14` — Preview Surat Rekomendasi (`%252F`, Duplikasi RT/RW, `di S U M B E R`, Escaping):**
   - `SuratRekomendasiController::preview()` membungkus nomor surat dengan `urlencode()` sebelum `route('rekomendasi.verifikasi-publik', ...)`, menyebabkan double-encoding `%252F`.
   - `getTemplateReplacements()` selalu menambahkan `RT ... / RW ...` dan `Desa ... Kec. ...` tanpa mengecek apakah `alamat_pasien` sudah memuatnya.
   - Template surat rekomendasi menulis `<strong>S U M B E R</strong>` secara statis meskipun RS tujuan berada di kota/kecamatan lain (mis. `RSUD Gunung Jati Cirebon`).
   - Nilai dinamis pada `preview()` belum di-escape (`e()`) untuk mencegah XSS dan pada `downloadDocx()` belum di-escape (`ENT_XML1`) untuk menjaga validitas XML Word.
   - *(Catatan: whitelist jenis surat dan escaping `e()` pada `Dinsos\PengajuanController::previewSuratDesa()` sudah diterapkan pada Perbaikan P0 dan diverifikasi tetap aktif.)*

---

## 2. File yang Diubah (4 File)

| File | Perubahan |
|---|---|
| `app/Http/Controllers/Dinsos/DashboardController.php` | Menghitung `rekomendasi_bulan` dari `SuratRekomendasi::where('status', 'terbit')->whereDate('tanggal_surat', '>=', $thisMonth->toDateString())->distinct('pengajuan_id')->count('pengajuan_id')`. |
| `app/Http/Controllers/Dinsos/LaporanController.php` | Menghitung `total_rekomendasi` via `whereHas('suratRekomendasi', ... status='terbit')`; memperbarui `rekapKecamatan` & `rekapRs` menggunakan `leftJoin('surat_rekomendasis', ... status='terbit')` + `count(distinct ...)` ANSI-kompatibel (tanpa kutip ganda SQL). |
| `app/Http/Controllers/Dinsos/SuratRekomendasiController.php` | Menghapus `urlencode()` pada `route('rekomendasi.verifikasi-publik', ...)`; mencegah duplikasi `RT/RW` & `Desa/Kec`; menentukan lokasi tujuan surat (`resolveTujuanLokasi()`); menambahkan escaping kontekstual (`e()` untuk HTML preview, `ENT_XML1` untuk `.docx`). |
| `resources/views/dinsos/laporan/cetak.blade.php` | Menyamakan kop surat resmi dengan template Dinas Sosial (`images/surat/logo_cirebon.png`, `Jln. Sunan Drajat No. 16 Telp./Fax. (0231) 321728 SUMBER`, `dinsos.kabcirebon@yahoo.co.id`, `Kode Pos 45611`) serta tahun dinamis `{{ $dateRange['start']->format('Y') }}`. |

*(Seluruh 3 file PHP lolos `vendor\bin\pint` — `passed`. Modul Admin Desa, 3 perbaikan P0/P1 sebelumnya, dan Tahap 1 tidak diubah/dirusak.)*

---

## 3. Hasil Pengujian (`sipandu_sosial_testing`)

### A. Pengujian Otomatis Terarah Tahap 2 (`verify_tahap2.php` — `8 PASS, 0 FAIL`, transaksi di-rollback)

| Skenario | Hasil Aktual | Status |
|---|---|---|
| `TC-18-dash` Dashboard `REKOMENDASI TERBIT` mengecualikan `disetujui` (`0007`) | `rekomendasi_bulan = 1` (hanya `0008` `terbit`) | **PASS** |
| `TC-18-lap-rs` Laporan per RS (`Mitra Plumbon` `disetujui` vs `Gunung Jati` `terbit`) | `Mitra='0 Terbit'`, `GunungJati='1 Terbit'` | **PASS** |
| `TC-18-terbit-inc` Menerbitkan `surat_rekomendasis` (`terbit`) untuk `0007` dalam rollback | `RS Mitra Plumbon` langsung menjadi `1 TERBIT` | **PASS** |
| `TC-19-kop` Kop cetak laporan resmi + logo + email + kode pos + tahun dinamis | Semua elemen sesuai template resmi Dinsos; kop lama `321053` tidak ada | **PASS** |
| `TC-14-prev` URL tanpa `%252F`, tanpa duplikasi RT/RW, tujuan dinamis `C I R E B O N` | `no_252f=1`, `no_dup_rtrw=1`, `dynamic_cirebon=1` | **PASS** |
| `TC-14-xss` Input nama `<script>alert(1)</script>` pada preview HTML | Ter-escape menjadi `&lt;script&gt;alert(1)&lt;/script&gt;` | **PASS** |
| `TC-14-xml` Input `&` dan `<script>` pada `downloadDocx()` | `word/document.xml` valid XML (`DOMDocument::loadXML`) berisi `&amp; &lt;script&gt;` | **PASS** |
| `TC-14-whitelist` Akses jenis surat ilegal pada `previewSuratDesa()` | `HTTP 404` | **PASS** |

### B. Regression Suite Lengkap Admin Dinsos (`run_regression_dinsos.php` — rollback transaksi)

- **Hasil:** **`31 PASS, 0 FAIL`** dari `31` pengecekan otomatis *(naik dari `29 PASS, 2 FAIL` pada Tahap 1)*.
- **Integritas DB pasca-uji:** `pengajuans: 10→10`, `surat_rekomendasis: 1→1`, `status_histories: 10→10`, `aktivitas_logs: 0→0`.

### C. Pengujian Visual Chrome CDP Port `9222` & Perbandingan BEFORE / AFTER (`perbaikan-tahap-2/`)

| Test Case | Kondisi BEFORE | Kondisi AFTER (Terverifikasi di Chrome) | Status | Screenshot BEFORE / AFTER |
|---|---|---|---|---|
| **`TC-03`** Dashboard (`REKOMENDASI TERBIT`) | Kartu `REKOMENDASI TERBIT` menampilkan `2` | Kartu `REKOMENDASI TERBIT` menampilkan **`1`** | **PASS** | [`BEFORE-TC-03-dashboard.png`](../screenshots-pengujian/perbaikan-tahap-2/BEFORE-TC-03-dashboard.png)<br>[`AFTER-TC-03-dashboard.png`](../screenshots-pengujian/perbaikan-tahap-2/AFTER-TC-03-dashboard.png) |
| **`TC-18`** Laporan `REKOMENDASI TERBIT` | `REKOMENDASI TERBIT = 2`, `RS Mitra Plumbon = 1 TERBIT` | `REKOMENDASI TERBIT = 1`, `RS Mitra Plumbon = 0 TERBIT`, `RSUD Gunung Jati = 1 TERBIT` | **PASS** | [`BEFORE-TC-18-laporan.png`](../screenshots-pengujian/perbaikan-tahap-2/BEFORE-TC-18-laporan.png)<br>[`AFTER-TC-18-laporan.png`](../screenshots-pengujian/perbaikan-tahap-2/AFTER-TC-18-laporan.png) |
| **`TC-19`** Kop Cetak Laporan | Tanpa logo, `Jl. Sunan Drajat No. 1 Sumber • Telp: (0231) 321053` | Logo `logo_cirebon.png` termuat (`logoLoaded=true`), kop **`Jln. Sunan Drajat No. 16 Telp./Fax. (0231) 321728 SUMBER`**, email & kode pos tampil, tahun `TAHUN 2026` | **PASS** | [`BEFORE-TC-19-cetak-laporan.png`](../screenshots-pengujian/perbaikan-tahap-2/BEFORE-TC-19-cetak-laporan.png)<br>[`AFTER-TC-19-cetak-laporan.png`](../screenshots-pengujian/perbaikan-tahap-2/AFTER-TC-19-cetak-laporan.png) |
| **`TC-14`** Preview Surat Rekomendasi | Duplikasi `RT 001 / RW 002`, `di S U M B E R`, link `%252F` | Alamat rapi tanpa duplikasi RT/RW, tujuan dinamis `di C I R E B O N`, link verifikasi bebas `%252F` dan saat dibuka menghasilkan **`DOKUMEN RESMI TERDAFTAR & SAH`** + NIK tersamarkan `3209********0008` | **PASS** | [`BEFORE-TC-14-preview-rekomendasi.png`](../screenshots-pengujian/perbaikan-tahap-2/BEFORE-TC-14-preview-rekomendasi.png)<br>[`AFTER-TC-14-preview-rekomendasi.png`](../screenshots-pengujian/perbaikan-tahap-2/AFTER-TC-14-preview-rekomendasi.png) |

---

## 4. Cakupan `BLOCKED` / `NOT TESTED` & Risiko Tersisa

- **Sub-uji masih `BLOCKED` / `NOT TESTED` (di luar perubahan Tahap 2):** render visual PDF fisik `TC-07` (`BLOCKED` karena seeder metadata-only), pembukaan file `.docx` `TC-15` di MS Word/LibreOffice (`NOT TESTED`), uji `AllowEncodedSlashes` Apache/Laragon (`NOT TESTED`), serta modul Admin Desa `TC-21` s.d. `TC-36` (`NOT TESTED`, ditangani anggota tim lain).
- **Catatan tersisa:** `APP_LOCALE` masih `en` (tanggal pada cetak laporan tampil `21 December 2026`), route `/verifikasi-rekomendasi/{nomor}` belum memakai `throttle`, dan kolom `pekerjaan` pasien/KK belum tersedia di skema DB (`fallback` tetap dipakai).
