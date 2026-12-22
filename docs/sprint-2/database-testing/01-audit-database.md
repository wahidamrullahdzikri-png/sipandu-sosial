# 01 — Audit Database Awal SIPANDU SOSIAL

> **Tanggal Audit:** 20 Desember 2026  
> **Metode:** Pemeriksaan langsung (read-only) terhadap konfigurasi `.env` (tanpa menampilkan rahasia), `config/database.php`, MySQL Laragon (`127.0.0.1:3306`), `database/database.sqlite`, seluruh migrasi, model, dan seeder.

---

## 1. Kesimpulan Kondisi Awal Database

**Status Database Utama (`sipandu_sosial`):** **SUDAH ADA, SUDAH BERMIGRASI, DAN SUDAH BERISI DATA** (termasuk akun masyarakat bernama asli `dzikri` serta 26 baris pengajuan).  
**Status Database Pengujian (`sipandu_sosial_testing`):** **BELUM ADA** sebelum proses persiapan ini.

> Karena database utama sudah berisi data dan tidak memiliki seluruh variasi status antrean Dinsos (`diteruskan_ke_dinsos`, `perbaikan_dinsos`, `disetujui` bernilai 0), maka disiapkan database pengujian terpisah **`sipandu_sosial_testing`** agar database utama tetap utuh.

---

## 2. Konfigurasi Database Proyek

| Parameter | Nilai (Non-Rahasia) | Sumber |
|---|---|---|
| `APP_ENV` | `local` | `.env` |
| `APP_URL` | `http://sipandu_sosial.test` | `.env` |
| `APP_LOCALE` | `en` *(catatan: bukan `id`; memengaruhi `translatedFormat()`)* | `.env` |
| `DB_CONNECTION` | `mysql` | `.env`, `config/database.php` |
| `DB_HOST` / `DB_PORT` | `127.0.0.1` / `3306` | `.env` |
| `DB_DATABASE` | `sipandu_sosial` | `.env` |
| `DB_USERNAME` | `root` | `.env` |
| `DB_PASSWORD` | `[kosong — tidak ditampilkan]` | `.env` |
| `SESSION_DRIVER` / `CACHE_STORE` | `database` / `database` | `.env` |
| Engine Server | MySQL `8.0.30` (Laragon) | `SELECT VERSION()` |
| Lokasi `mysqldump` | `C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysqldump.exe` | Pemeriksaan sistem |
| File SQLite sisa | `database/database.sqlite` (98.304 byte, hanya 10 tabel kerangka Laravel) | Pemeriksaan SQLite |
| Config Cache | `bootstrap/cache/config.php` tidak ada (`False`) | Pemeriksaan file |

---

## 3. Kondisi Database Utama `sipandu_sosial` (Sebelum & Sesudah)

Jumlah tabel: **24 tabel** (19 migration dijalankan: batch 1 = 18 migration, batch 2 = 1 migration).

| Tabel | Jumlah Baris | Catatan |
|---|---|---|
| `admin_dinsos` | 1 | Profil verifikator Dinsos |
| `admin_puskesos` | 1 | Profil petugas Puskesos |
| `aktivitas_logs` | 117 | Log aktivitas |
| `cache` / `cache_locks` | 1 / 0 | Store cache |
| `data_pasiens` | 26 | Identitas pasien |
| `data_pemohons` | 26 | Identitas pemohon |
| `desa_kelurahans` | 430 | Wilayah Kabupaten Cirebon |
| `dokumen_pengajuans` | 158 | Metadata dokumen warga |
| `failed_jobs` / `jobs` / `job_batches` | 0 / 0 / 0 | Antrean kosong |
| `info_sosials` | 26 | Status DTSEN & ekonomi |
| `migrations` | 19 | Batch 1 (18) + Batch 2 (1) |
| `password_reset_tokens` | 0 | Kosong |
| `pemeriksaan_dokumens` | 16 | Hasil telaah item dokumen |
| `pengajuans` | 26 | `ditolak`=5, `draft`=4, `menunggu_verifikasi_desa`=6, `perbaikan_desa`=1, `proses_surat_desa`=2, `selesai`=8 |
| `profil_masyarakats` | 1 | Profil warga |
| `sessions` | 55 | Sesi login |
| `status_histories` | 89 | Riwayat status |
| `surat_administrasis` | 32 | Surat desa |
| `surat_rekomendasis` | 10 | Rekomendasi Dinsos |
| `template_surats` | 4 | Template surat |
| `users` | 5 | `puskesos`=1, `dinsos`=1, `superadmin`=1, `masyarakat`=2 |

### Temuan Kesiapan Data pada DB Utama
- **Tidak ada** pengajuan berstatus `diteruskan_ke_dinsos`, `menunggu_verifikasi_dinsos`, `perbaikan_dinsos`, atau `disetujui` pada `sipandu_sosial`.
- Terdapat akun masyarakat aktif dengan nama pengguna pribadi (`dzikri`), sehingga **database utama tidak digunakan untuk pengujian destruktif**.

---

## 4. Backup Database Utama

Sebelum melakukan pembuatan database pengujian dan proses apa pun, backup read-only database utama telah dibuat di luar repository proyek:

- **Lokasi Backup:** `C:\laragon\backups\sipandu_sosial_backup_20261220.sql`
- **Ukuran:** `331.673` byte
- **Perintah:** `mysqldump -h 127.0.0.1 -P 3306 -u root --single-transaction --routines --triggers sipandu_sosial --result-file=...`
- **Validasi:** File dump berisi footer `-- Dump completed on 2026-12-20 20:32:25`.
- **Keamanan Git:** Disimpan di luar folder proyek sehingga tidak akan masuk repository Git.

---

## 5. Audit Seeder & Factory

| File | Idempoten? | Catatan |
|---|---|---|
| `database/factories/UserFactory.php` | Ya (factory standar) | Tidak memiliki factory khusus domain pengajuan |
| `database/seeders/DesaKelurahanSeeder.php` | Ya | Mengisi 424 desa/kelurahan dari `WilayahCirebon::getAll()` |
| `database/seeders/UserSeeder.php` | Ya (`firstOrCreate`) | Membuat akun contoh `puskesos`, `dinsos`, `superadmin` |
| `database/seeders/TemplateSuratSeeder.php` | Ya (`updateOrCreate`) | Membuat 4 template surat (`surat_permohonan`, `sktm`, `sptjm`, `surat_rekomendasi`) |
| `database/seeders/SamplePengajuanSeeder.php` | **Tidak** | Memakai `Pengajuan::create()` langsung tanpa cek duplikasi |
| `database/seeders/Sprint2TestingSeeder.php` *(baru)* | **Ya** + *safety guard* | Khusus database pengujian (`*testing*`); menolak berjalan pada `sipandu_sosial` |
