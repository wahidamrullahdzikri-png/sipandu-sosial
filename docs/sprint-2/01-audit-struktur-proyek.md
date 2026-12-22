# 01 — Audit Struktur Proyek SIPANDU SOSIAL

> **Tanggal Audit:** 20 Desember 2026  
> **Metode:** Inspeksi statis *source code* (read-only). Tidak ada perubahan kode, database, migrasi, seeder, atau konfigurasi.  
> **Status Pengujian Browser:** Belum diuji (disiapkan pada dokumen `05-rencana-pengujian.md`).

---

## 1. Informasi Umum & Stack Teknologi

Berdasarkan pemeriksaan `composer.json`, `package.json`, `bootstrap/app.php`, dan output `php -v`:

| Komponen | Fakta dari Source Code | Sumber |
|---|---|---|
| Bahasa / Runtime | PHP 8.3.30 (requirement `^8.3`) | `composer.json`, `php -v` |
| Framework Backend | Laravel `^13.17` | `composer.json` |
| Template Engine | Blade (dengan CSS inline pada layout Dinsos & Puskesos) | `resources/views/` |
| Bundler & CSS | Vite `^8.0.0`, Tailwind CSS `^4.0.0`, `@tailwindcss/vite` | `package.json`, `vite.config.js` |
| Status Build Vite | `public/build/manifest.json` **tidak ditemukan** (`False`) | Pemeriksaan file |
| Testing & Tooling | PHPUnit `^12.5.12`, Laravel Pint `^1.27`, Laravel Boost `^2.10`, Pail, Mockery | `composer.json` |
| Database Default | Konfigurasi `phpunit.xml` mengomentari SQLite (`:memory:`), sementara `database/database.sqlite` ada dan migrasi `2026_11_04_000001_add_fields_to_pengajuans_table.php` memakai sintaks khusus MySQL (`ALTER TABLE ... MODIFY COLUMN`). **DB aktif di `.env` perlu verifikasi.** | `phpunit.xml`, migrasi |
| Timezone & Locale | Default `config/app.php`: `timezone = 'UTC'`, `locale = env('APP_LOCALE', 'en')`. **Override di `.env` perlu verifikasi.** | `config/app.php` |
| Repository Git | **Tidak ditemukan folder `.git`** baik di root (`c:\laragon\www\sipandu_sosial`) maupun di subfolder duplikat (`sipandu_sosial/`). `git status` mengembalikan `fatal: not a git repository`. | `git status --short` |

---

## 2. Struktur Folder Utama Aplikasi

```text
sipandu_sosial/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/           (Login, Register, Logout, ForgotPassword[kosong])
│   │   │   ├── Dinsos/         (6 controller — modul Admin Dinsos)
│   │   │   ├── Masyarakat/     (5 controller — modul Warga)
│   │   │   ├── Puskesos/       (7 controller — modul Admin Desa / Puskesos)
│   │   │   ├── SuperAdmin/     (11 file — 4 file kosong)
│   │   │   └── LandingController.php
│   │   ├── Middleware/
│   │   │   └── RoleMiddleware.php
│   │   └── Requests/           (14 file — seluruhnya kosong / 0 byte)
│   ├── Models/                 (16 Eloquent model)
│   ├── Providers/
│   │   └── AppServiceProvider.php
│   └── Support/
│       └── WilayahCirebon.php
├── bootstrap/app.php
├── config/
├── database/
│   ├── database.sqlite
│   ├── factories/UserFactory.php
│   ├── migrations/             (19 file migrasi)
│   └── seeders/                (DatabaseSeeder, DesaKelurahanSeeder, UserSeeder, TemplateSuratSeeder, SamplePengajuanSeeder)
├── public/
│   └── images/surat/           (logo_cirebon.png, tte_bsre.png)
├── resources/views/
│   ├── auth/
│   ├── components/
│   ├── dinsos/                 (9 file Blade)
│   ├── landing/
│   ├── layouts/                (app, dinsos, guest, masyarakat, puskesos, superadmin)
│   ├── masyarakat/
│   ├── puskesos/               (8 file Blade)
│   ├── superadmin/
│   └── vendor/pagination/custom.blade.php
├── routes/                     (web.php, auth.php, masyarakat.php, puskesos.php, dinsos.php, superadmin.php, console.php)
├── templates/
│   └── jamkesda.docx           (template Word resmi Dinas Sosial / Linjamsos)
├── tests/Feature/              (7 file test)
├── sipandu_sosial/             (CATATAN: salinan folder proyek duplikat di dalam root)
├── prd_modul_dinsos.md
├── prd_modul_puskesos.md
└── prd_sipandu_sosial
```

---

## 3. Struktur Routing & Middleware

Pendaftaran route dimuat dari `routes/web.php` (dikonfigurasi di `bootstrap/app.php`) dengan alias middleware `role` → `App\Http\Middleware\RoleMiddleware`.

| File Route | Prefix | Middleware | Keterangan |
|---|---|---|---|
| `routes/web.php` | `/` | `web` | Landing page (`LandingController@index`) & memuat 4 file route modul |
| `routes/auth.php` | `/` | `guest` / `auth` | Login (`username` atau `nik` + password), Register Masyarakat, Logout |
| `routes/masyarakat.php` | `/masyarakat` | `auth`, `role:masyarakat` | Portal Masyarakat + route akses dokumen (`masyarakat.dokumen.show`, `masyarakat.dokumen.download`) |
| `routes/puskesos.php` | `/puskesos` | `auth`, `role:puskesos` | 14 route Portal Admin Desa / Puskesos |
| `routes/dinsos.php` | `/dinsos` + publik | `auth`, `role:dinsos` | 12 route Portal Admin Dinsos + 1 route publik `/verifikasi-rekomendasi/{nomor}` (`->where('nomor', '.*')`) |
| `routes/superadmin.php` | `/superadmin` | `auth`, `role:superadmin` | Portal Super Admin |

### Cara Kerja `RoleMiddleware` (`app/Http/Middleware/RoleMiddleware.php`)
1. Jika belum login → redirect ke route `login` dengan flash error.
2. Jika `!$user->is_active` → logout paksa dan redirect ke `login` dengan flash error.
3. Jika `!in_array($user->role, $roles)` → `abort(403, 'Anda tidak memiliki akses ke halaman ini.')`.

---

## 4. Model & Relasi Database Utama

| Model | Tabel | Relasi Utama |
|---|---|---|
| `User` | `users` | `hasOne(ProfilMasyarakat)`, `hasOne(AdminPuskesos)`, `hasOne(AdminDinsos)`, `hasMany(Pengajuan)` |
| `DesaKelurahan` | `desa_kelurahans` | `hasMany(AdminPuskesos)` |
| `AdminPuskesos` | `admin_puskesos` | `belongsTo(User)`, `belongsTo(DesaKelurahan)` |
| `AdminDinsos` | `admin_dinsos` | `belongsTo(User)` |
| `Pengajuan` | `pengajuans` | `belongsTo(User)`, `belongsTo(DesaKelurahan)`, `hasOne(DataPemohon)`, `hasOne(DataPasien)`, `hasOne(InfoSosial)`, `hasMany(DokumenPengajuan)`, `hasMany(PemeriksaanDokumen)`, `hasMany(StatusHistory)`, `hasMany(SuratAdministrasi)`, `hasOne(SuratRekomendasi)` |
| `DataPemohon` | `data_pemohons` | `belongsTo(Pengajuan)` — unique `pengajuan_id` |
| `DataPasien` | `data_pasiens` | `belongsTo(Pengajuan)` — unique `pengajuan_id` |
| `InfoSosial` | `info_sosials` | `belongsTo(Pengajuan)` — unique `pengajuan_id` |
| `DokumenPengajuan` | `dokumen_pengajuans` | `belongsTo(Pengajuan)`, `belongsTo(User, 'diunggah_oleh')`, `hasMany(PemeriksaanDokumen, 'dokumen_id')` |
| `PemeriksaanDokumen` | `pemeriksaan_dokumens` | `belongsTo(Pengajuan)`, `belongsTo(DokumenPengajuan, 'dokumen_id')`, `belongsTo(User, 'pemeriksa_id')` |
| `SuratAdministrasi` | `surat_administrasis` | `belongsTo(Pengajuan)`, `belongsTo(User, 'dibuat_oleh')` |
| `SuratRekomendasi` | `surat_rekomendasis` | `belongsTo(Pengajuan)` (unique `pengajuan_id`), `belongsTo(User, 'dibuat_oleh')` |
| `StatusHistory` | `status_histories` | `belongsTo(Pengajuan)`, `belongsTo(User, 'changed_by')` (`$timestamps = false`) |
| `TemplateSurat` | `template_surats` | `belongsTo(DesaKelurahan)`, `belongsTo(User, 'dibuat_oleh')` |
| `AktivitasLog` | `aktivitas_logs` | `belongsTo(User)` (`$timestamps = false`), static helper `AktivitasLog::catat()` |
| `ProfilMasyarakat` | `profil_masyarakats` | Profil akun masyarakat |

---

## 5. Integrasi Antarmodul

```text
Masyarakat (/masyarakat/*)
  │  Buat pengajuan + unggah 7–8 dokumen persyaratan
  ▼  (status: menunggu_verifikasi_desa)
Admin Desa / Puskesos (/puskesos/*)
  │  Bisa juga mendaftarkan warga langsung (on-the-spot)
  │  Verifikasi dokumen per-item → minta perbaikan (perbaikan_desa) atau setujui (proses_surat_desa)
  │  Register nomor & unggah scan 3 surat desa (surat_permohonan, sktm, sptjm)
  │  Teruskan berkas ke Dinsos
  ▼  (status: diteruskan_ke_dinsos)
Admin Dinsos (/dinsos/*)
  │  Filter, telaah yuridis (Tab Berkas Warga & Tab Legalitas Desa)
  │  Putusan: setuju (disetujui) / perbaikan (perbaikan_dinsos) / tolak (ditolak)
  │  Terbitkan Surat Rekomendasi (status pengajuan: selesai, surat_rekomendasis.status: terbit)
  │  Preview A4, Unduh .docx (templates/jamkesda.docx)
  ▼
Verifikasi Publik (/verifikasi-rekomendasi/{nomor})
     Pihak RS / publik memvalidasi nomor surat tanpa login
```

---

## 6. Temuan Arsitektur & Kebersihan Proyek (Lintas Modul)

1. **Tidak ada repository Git (`.git`)** — menjadi kendala langsung untuk pembuktian Git Sprint 2.
2. **Duplikasi folder proyek** — `c:\laragon\www\sipandu_sosial\sipandu_sosial\` berisi salinan penuh proyek Laravel (potensi kebingungan saat pengembangan/pengujian/commit).
3. **File kosong (0 byte)** — 5 controller (`ForgotPasswordController`, `SuperAdmin/AdminDinsosController`, `AdminPuskesosController`, `MasyarakatController`, `PejabatController`) dan seluruh 14 file FormRequest di `app/Http/Requests/` masih kosong; validasi berjalan inline di controller.
4. **Konflik Otorisasi Route Lintas Peran (KRITIS)**:
   - `masyarakat.dokumen.show` & `masyarakat.dokumen.download` berada di dalam middleware `role:masyarakat` (`routes/masyarakat.php:10,24-25`), padahal `Masyarakat\DokumenController` (`:23,51`) dirancang mengizinkan `['puskesos', 'dinsos', 'superadmin']`, dan kedua view Puskesos & Dinsos menautkan langsung ke route tersebut.
   - `puskesos.surat.preview` berada di dalam middleware `role:puskesos` (`routes/puskesos.php:12,27`), padahal `dinsos/pengajuan/show.blade.php:237` menautkan langsung ke route tersebut.
5. **Ketidakkonsistenan skema `pengajuans`** — terdapat kolom lama yang tidak dipakai controller (`catatan_puskesos`, `puskesos_id`, `dinsos_id`, `submitted_at`, `diteruskan_at`, `diputuskan_at`) dan kolom baru hasil migrasi `2026_11_04_000001` (`is_urgent`, `catatan_desa`, `tanggal_pengajuan`, `tanggal_selesai`).
6. **Migrasi tidak portabel ke SQLite** — `2026_11_04_000001_add_fields_to_pengajuans_table.php:13-15` memakai `ALTER TABLE ... MODIFY COLUMN ...` (sintaks MySQL).
7. **Styling pagination global belum dimuat di layout Dinsos & Puskesos** — `AppServiceProvider:23` memakai `vendor.pagination.custom` (`.sipandu-pagination-*`), namun class CSS tersebut tidak didefinisikan di `layouts/dinsos.blade.php` maupun `layouts/puskesos.blade.php`.
8. **Bukti asset Vite** — `public/build/manifest.json` tidak ada; modul Dinsos & Puskesos tidak memakai `@vite` (memakai `<style>` inline + Google Fonts CDN), sehingga **tidak bergantung** pada Vite build. Modul lain yang mungkin memakai `@vite` perlu verifikasi terpisah.
9. **Isolasi database pengujian otomatis** — `phpunit.xml` mengomentari `DB_CONNECTION=sqlite` dan `DB_DATABASE=:memory:`. Artinya eksekusi `php artisan test` menggunakan database `.env`. **Perlu konfirmasi tim** agar pengujian tidak mengotori data demo/pengembangan.
10. **Catatan test otomatis terdahulu** — Di `tests/Feature/` terdapat 7 file test (`DinsosModuleTest`, `DinsosActionsTest`, `PuskesosModuleTest`, `PuskesosActionsTest`, `MasyarakatModuleTest`, `EndToEndFlowTest`, dan `ExampleTest`). Pengujian otomatis tersebut **tidak dijalankan ulang** pada sesi audit ini dan **bukan pengganti pengujian browser**.
