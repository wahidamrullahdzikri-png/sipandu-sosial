# 06 — Panduan Akun Pengujian (Tanpa Password)

> **Kebijakan Keamanan:** Dokumen ini **tidak mencantumkan password plaintext** karena berada dalam folder dokumentasi proyek (`docs/`).  
> Kredensial lokal pengujian disimpan terpisah di luar repository proyek pada:  
> **`C:\laragon\backups\akun-testing-lokal-sipandu-sosial.txt`**

---

## 1. Daftar Akun pada Database Pengujian (`sipandu_sosial_testing`)

Login dapat menggunakan **`username`** (atau **`nik`** untuk akun masyarakat yang memiliki NIK) pada halaman `/login`.

| Username | NIK (Opsional Login) | Role | Status | Wilayah / Akses | Sumber Pembuatan |
|---|---|---|---|---|---|
| `dinsos` | — | `dinsos` | Aktif | Portal Admin Dinsos (`/dinsos/dashboard`) | `UserSeeder.php` |
| `puskesos` | — | `puskesos` | Aktif | Portal Admin Desa 1: **Arjawinangun** (`desa_id=1`) | `UserSeeder.php` |
| `puskesos_desa2` | — | `puskesos` | Aktif | Portal Admin Desa 2: **Bulak** (`desa_id=2`) | `Sprint2TestingSeeder.php` |
| `superadmin` | — | `superadmin` | Aktif | Portal Super Admin (`/superadmin/dashboard`) | `UserSeeder.php` |
| `warga_uji` | `3209990101900001` | `masyarakat` | Aktif | Portal Masyarakat (`/masyarakat/dashboard`) | `Sprint2TestingSeeder.php` |
| `warga_nonaktif` | `3209990101900002` | `masyarakat` | **Nonaktif** | Uji blokir login & middleware | `Sprint2TestingSeeder.php` |

---

## 2. Pembagian Akun untuk Pengujian Sprint 2

- **Asyifa Lutfi Maulana (Admin Dinsos):** Gunakan akun `dinsos` untuk menjalankan `TC-01` s.d. `TC-20` (dan `TC-16`/`TC-17` via mode Incognito tanpa login).
- **Felisya (Admin Desa / Puskesos):** Gunakan akun `puskesos` (serta `puskesos_desa2` untuk uji isolasi `TC-24`) guna menjalankan `TC-21` s.d. `TC-35`.
- **Pengujian RBAC & E2E (`TC-02`, `TC-22`, `TC-36`):** Gunakan kombinasi `puskesos`, `dinsos`, dan `warga_uji`.

---

## 3. Cara Mengakses Password Lokal dengan Aman

1. Buka file lokal **`C:\laragon\backups\akun-testing-lokal-sipandu-sosial.txt`** (tidak berada di folder proyek).
2. Untuk akun bawaan (`dinsos`, `puskesos`, `superadmin`), lihat definisi seeder lokal pada `database/seeders/UserSeeder.php`.
3. Jangan pernah membagikan file kredensial lokal atau memasukkannya ke repository Git, screenshot, maupun laporan publik.

---

## 4. Peringatan Penting

- **Jangan** menjalankan `Sprint2TestingSeeder` pada database utama `sipandu_sosial` (sudah dilengkapi *safety guard*).
- **Jangan** memakai akun uji dengan password lemah di lingkungan produksi atau hosting publik.
- Setelah selesai pengujian Sprint 2, hapus atau reset `sipandu_sosial_testing` jika sudah tidak diperlukan, serta jaga file backup `C:\laragon\backups\sipandu_sosial_backup_20261220.sql` di lokasi aman.
