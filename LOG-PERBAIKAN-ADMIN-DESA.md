# Log Perbaikan Modul Admin Desa (Puskesos Desa) — Sprint 2

**Proyek:** `C:\laragon\www\sipandu_sosial_felisya`  
**Tanggal:** 22 Desember 2026  
**Lokasi Backup:** `storage/app/backups/admin-desa-sprint2/`

---

## 1. Ringkasan Perbaikan per Tahap

### Tahap A — Perbaikan Keamanan & Alur Utama
1. **Null-guard Akun Admin Desa:** Menambahkan trait `App\Http\Controllers\Puskesos\Concerns\ResolvesPuskesosContext` (`resolveAdminPuskesos()`) yang mengembalikan HTTP `403` jika akun `puskesos` belum terikat `desa_kelurahan_id`, dan menerapkannya di seluruh 7 controller Puskesos.
2. **State Guard Putusan & Penerusan:**
   - `PemeriksaanController@putusan` hanya mengizinkan proses pada status `['menunggu_verifikasi_desa', 'perbaikan_desa', 'proses_surat_desa']`.
   - `PenerusanController@teruskan` hanya mengizinkan proses pada status `'proses_surat_desa'`.
3. **Kunci Form Verifikasi:** `resources/views/puskesos/pengajuan/show.blade.php` menampilkan mode baca (`Form Verifikasi Desa Terkunci`) apabila pengajuan sudah keluar dari tahap kewenangan desa.
4. **Validasi 3 Surat Final Sebelum Penerusan:** `PenerusanController@teruskan` dan `SuratController@index` memeriksa keberadaan ketiga jenis surat wajib (`surat_permohonan`, `sktm`, `sptjm`) dengan `status === 'final'`, `path_final` terisi, dan file fisik ada di disk `local`.
5. **Validasi Password Lama:** `ProfilController@update` mewajibkan `password_lama` (`required_with:password_baru`) dan melakukan casting `(string) $request->password_lama` sebelum `Hash::check()` agar tidak memicu `TypeError` di PHP 8.3.

### Tahap B — Perbaikan Manajemen Surat
1. **Preservasi Status Final:** `SuratController@simpanNomor` mempertahankan `status = 'final'` apabila surat sudah memiliki `path_final` dan berstatus `final`, serta mengunci perubahan nomor jika berkas sudah diteruskan ke Dinsos.
2. **Whitelist Jenis Surat:** `SuratController` memvalidasi `{jenis}` terhadap `['surat_permohonan', 'sktm', 'sptjm']` pada `preview`, `upload`, `viewScan`, dan `downloadScan` (mengembalikan `404` jika tidak valid).
3. **Pencegahan XSS pada Preview Surat:** `SuratController@preview` menerapkan `e((string) ...)` pada seluruh 21 placeholder dinamis sebelum disisipkan ke template HTML.
4. **Akses Lihat & Unduh Scan Surat Final:** Menambahkan rute `puskesos.surat.scan` dan `puskesos.surat.download` beserta method `viewScan()` dan `downloadScan()` dengan otorisasi desa tugas dan validasi *path containment*, serta tombol `"Lihat Scan"` dan `"Unduh"` di `resources/views/puskesos/surat/index.blade.php`.
5. **Penomoran Draft Deterministik:** Mengganti `rand(10, 99)` dan `rand(100, 999)` di `SuratController` dengan nomor urut deterministik berbasis `desa_kelurahans.nomor_surat_terakhir`.

### Tahap C — Perbaikan UI/UX
1. **CSS Shared di Layout:** Memindahkan `.glass-table`, `.badge-urgent-tag`, dan styling pagination `.sipandu-pagination-*` ke `resources/views/layouts/puskesos.blade.php`.
2. **Konsistensi Badge Status:** Menyelaraskan class badge status pada `pengajuan/show.blade.php` dan `pengajuan/index.blade.php` dengan palette tema glassmorphism (`badge-cyan`, `badge-amber`, `badge-rose`, `badge-purple`, `badge-green`, `badge-slate`).
3. **Pilihan Radio Eksplisit:** Menghapus auto-select `sesuai` untuk dokumen berstatus `menunggu_pemeriksaan` di `pengajuan/show.blade.php` dan menambahkan atribut `required`.
4. **Perbaikan Label Dashboard:** Membedakan badge status `disetujui` (`Disetujui Dinsos`) dan `selesai` (`Rekomendasi Terbit`) pada `puskesos/dashboard.blade.php`.

### Tahap D — Kelengkapan Fitur
1. **Eksklusi Status `draft`:** `DashboardController@index` dan `PengajuanController@index` mengecualikan status `draft` milik warga dari antrean dan perhitungan total.
2. **Opsi Desil 1–10 & SPTM Pribadi:** Menambahkan `desil_7` s.d. `desil_10` dan field unggah `dokumen[sptm_pribadi]` pada `create-bantuan.blade.php` serta validasi kondisional pada `PengajuanController@storeBantuan`.
3. **Validasi Ketat & Keamanan Password:** Menambahkan validasi enum `in:...` untuk `hubungan_pasien` dan `status_dtsen`, mengganti password statis `[kredensial pengujian disamarkan]` dengan `Hash::make(Str::password(16))`, serta menghapus file terunggah di disk `local` jika transaksi DB gagal (`catch (\Throwable $e)`).
4. **Pencarian & Filter Riwayat:** Menambahkan filter kata kunci (`q`), `status`, `dari_tanggal`, dan `sampai_tanggal` pada `RiwayatController@index` dan `resources/views/puskesos/riwayat/index.blade.php`.

---

## 2. Daftar Seluruh File yang Dibuat / Diubah

### File Baru
- `app/Http/Controllers/Puskesos/Concerns/ResolvesPuskesosContext.php`
- `tests/Feature/PuskesosSecurityAndFeatureTest.php`
- `HASIL-PENGUJIAN-ADMIN-DESA.md`
- `LOG-PERBAIKAN-ADMIN-DESA.md`
- Folder backup: `storage/app/backups/admin-desa-sprint2/`
- Folder screenshot: `screenshots-pengujian/admin-desa/`

### File Diubah
- `routes/puskesos.php`
- `app/Http/Controllers/Puskesos/DashboardController.php`
- `app/Http/Controllers/Puskesos/PengajuanController.php`
- `app/Http/Controllers/Puskesos/PemeriksaanController.php`
- `app/Http/Controllers/Puskesos/SuratController.php`
- `app/Http/Controllers/Puskesos/PenerusanController.php`
- `app/Http/Controllers/Puskesos/RiwayatController.php`
- `app/Http/Controllers/Puskesos/ProfilController.php`
- `resources/views/layouts/puskesos.blade.php`
- `resources/views/puskesos/dashboard.blade.php`
- `resources/views/puskesos/pengajuan/index.blade.php`
- `resources/views/puskesos/pengajuan/show.blade.php`
- `resources/views/puskesos/pengajuan/create-bantuan.blade.php`
- `resources/views/puskesos/surat/index.blade.php`
- `resources/views/puskesos/riwayat/index.blade.php`
- `AUDIT-AWAL-ADMIN-DESA-FELISYA.md`

### Perbaikan Final (Isolasi Test, Kebersihan Repo, & Mobile)
- `tests/Feature/PuskesosActionsTest.php` (penambahan `DatabaseTransactions` & setup state awal dalam transaksi)
- `tests/Feature/DinsosActionsTest.php` (penambahan `DatabaseTransactions` & setup state awal dalam transaksi)
- `tests/Feature/MasyarakatModuleTest.php` (penambahan `DatabaseTransactions`)
- `tests/Feature/EndToEndFlowTest.php` (penambahan `DatabaseTransactions`)
- `resources/views/layouts/puskesos.blade.php` (perbaikan `.gov-top-ribbon` dan `.app-topbar` pada viewport mobile `<= 991px`)
- `.gitignore` (penambahan `/storage/app/backups/` dan `/storage/app/private/`)
- `AUDIT-AWAL-ADMIN-DESA-FELISYA.md` (redaksi password uji & masking NIK uji)
- Pemulihan DB `sipandu_sosial_felisya` (backup di `storage/app/backups/admin-desa-sprint2/db_sipandu_sosial_felisya_backup.sql`, pembersihan 14 baris test, dan pemulihan status `pengajuan/1` ke `menunggu_verifikasi_desa`)
