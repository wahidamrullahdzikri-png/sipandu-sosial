# 03 — Langkah Persiapan Database Pengujian (`sipandu_sosial_testing`)

> Prinsip utama: **Database utama `sipandu_sosial` dan file `.env` TIDAK diubah.** Seluruh proses migrasi dan seeding pengujian dijalankan menggunakan environment override sementara pada sesi PowerShell.

---

## 1. Pembuatan Backup Database Utama

Database utama dibackup ke luar folder proyek (agar tidak masuk Git):

```powershell
New-Item -ItemType Directory -Force -Path 'C:\laragon\backups' | Out-Null
& 'C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysqldump.exe' `
  -h 127.0.0.1 -P 3306 -u root `
  --single-transaction --routines --triggers `
  sipandu_sosial --result-file='C:\laragon\backups\sipandu_sosial_backup_20261220.sql'
```

- **Hasil:** Berhasil (`331.673` byte, `-- Dump completed on 2026-12-20 20:32:25`).

---

## 2. Pembuatan Database Terpisah `sipandu_sosial_testing`

Database pengujian dibuat dengan karakter set yang identik dengan `config/database.php`:

```sql
CREATE DATABASE IF NOT EXISTS `sipandu_sosial_testing`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

- **Hasil:** Database `sipandu_sosial_testing` berhasil dibuat dan terverifikasi pada `SHOW DATABASES`.

---

## 3. Eksekusi Migration Hanya pada `sipandu_sosial_testing`

Sebelum migrasi, dipastikan tidak ada config cache (`bootstrap/cache/config.php` = `False`), lalu target DB dicek langsung melalui `config('database.connections.mysql.database')`:

```powershell
$env:DB_DATABASE = 'sipandu_sosial_testing'
php artisan migrate --force
php artisan migrate:status
```

- **Hasil:** **19 dari 19 migration** berhasil dijalankan (`Batch [1] Ran`), menghasilkan **24 tabel**.

---

## 4. Pengisian Data Dummy Idempoten

Dibuat seeder khusus **`database/seeders/Sprint2TestingSeeder.php`** yang memiliki pengaman:
- Menolak berjalan apabila nama database aktif tidak mengandung kata `testing`.
- Tidak mengubah `DatabaseSeeder.php` atau kode fitur aplikasi.
- Aman dijalankan berulang kali (memakai `firstOrCreate` dan `updateOrCreate`).

```powershell
$env:DB_DATABASE = 'sipandu_sosial_testing'
$env:SPRINT2_TEST_PASS = '<password-lokal-anda>'
php artisan db:seed --class=Sprint2TestingSeeder --force
```

- **Hasil:** Dijalankan **2 kali berturut-turut** (exit code `0`) tanpa error dan tanpa duplikasi baris.

---

## 5. Cara Mengarahkan Browser / Server Pengujian ke `sipandu_sosial_testing`

Karena file `.env` utama tetap menunjuk ke `sipandu_sosial`, untuk pengujian browser yang terisolasi pada `sipandu_sosial_testing`, gunakan salah satu opsi aman berikut (tanpa merusak `.env` permanen):

### Opsi A (Direkomendasikan): Jalankan server sementara di port terpisah
```powershell
$env:DB_DATABASE = 'sipandu_sosial_testing'
php artisan serve --host=127.0.0.1 --port=8001
```
Lalu akses pengujian browser di **`http://127.0.0.1:8001`**. Saat sesi selesai, cukup hentikan server (`Ctrl + C`) — database utama `http://sipandu_sosial.test` tetap tidak tersentuh.

### Opsi B: Mengarahkan Laragon sementara *(hanya jika tim setuju)*
Jika ingin menguji perilaku Apache/Laragon (khususnya `AllowEncodedSlashes` pada `/verifikasi-rekomendasi/{nomor}`), cadangkan `.env` terlebih dahulu sebelum mengganti `DB_DATABASE=sipandu_sosial_testing`, dan **kembalikan** ke `sipandu_sosial` setelah selesai pengujian.
