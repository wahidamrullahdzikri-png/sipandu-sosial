# 05 — Hasil Verifikasi Database & Autentikasi (`sipandu_sosial_testing`)

> **Tanggal Verifikasi:** 20 Desember 2026  
> **Metode:** Query PDO langsung + dispatch HTTP kernel Laravel (`DB_DATABASE=sipandu_sosial_testing`, `SESSION_DRIVER=array`, `CACHE_STORE=array`).  
> **Catatan:** Ini adalah verifikasi tingkat database & HTTP kernel, **bukan pengganti pengujian visual melalui browser**.

---

## 1. Keutuhan Database Utama (`sipandu_sosial`)

Seluruh jumlah baris utama pada database `sipandu_sosial` terverifikasi **TIDAK BERUBAH** dari hasil audit awal:

| Tabel | Sebelum | Sesudah | Status |
|---|---|---|---|
| `users` | 5 | 5 | Tidak berubah |
| `desa_kelurahans` | 430 | 430 | Tidak berubah |
| `pengajuans` | 26 | 26 | Tidak berubah |
| `dokumen_pengajuans` | 158 | 158 | Tidak berubah |
| `surat_administrasis` | 32 | 32 | Tidak berubah |
| `surat_rekomendasis` | 10 | 10 | Tidak berubah |
| `status_histories` | 89 | 89 | Tidak berubah |
| `aktivitas_logs` | 117 | 117 | Tidak berubah |

---

## 2. Verifikasi Struktur, Idempotensi & Integritas Relasi (`sipandu_sosial_testing`)

| Pemeriksaan | Hasil Aktual | Status |
|---|---|---|
| Koneksi MySQL & Laravel ke `sipandu_sosial_testing` | Terhubung (`Connected DB: sipandu_sosial_testing`) | Lulus |
| Eksekusi 19 migration | 19/19 `Batch [1] Ran`, 24 tabel terbentuk | Lulus |
| Idempotensi `Sprint2TestingSeeder` (dijalankan 2x) | Tetap 6 `users`, 10 `pengajuans`, 71 `dokumen_pengajuans`, 1 `surat_rekomendasis` (0 duplikat) | Lulus |
| Orphan check `pengajuans` tanpa `data_pasiens` | `0` | Lulus |
| Orphan check `pengajuans` tanpa `data_pemohons` | `0` | Lulus |
| Orphan check `pengajuans` tanpa `info_sosials` | `0` | Lulus |
| Orphan check `dokumen_pengajuans` tanpa `pengajuans` | `0` | Lulus |
| Orphan check `surat_rekomendasis` tanpa `pengajuans` | `0` | Lulus |
| Hashing password seluruh 6 akun (`users`) | Semua `$2...` (panjang 60 karakter, bcrypt) | Lulus |

---

## 3. Verifikasi Autentikasi & Hash Password

| Pemeriksaan | Hasil Aktual | Status |
|---|---|---|
| `Hash::check` password `dinsos` (sesuai `UserSeeder.php`) | `PASS` | Lulus |
| `Hash::check` password `puskesos` (sesuai `UserSeeder.php`) | `PASS` | Lulus |
| Status akun `warga_nonaktif` (`is_active=0`) | Terblokir middleware (`HTTP 302` redirect ke login) | Lulus |
| Login UI langsung melalui browser | **Belum diuji** (menunggu eksekusi browser oleh tim) | Belum diuji |

---

## 4. Verifikasi Route Dashboard, RBAC & Isolasi Wilayah (HTTP Kernel)

| Aktor | URL Uji | HTTP Aktual | Keterangan |
|---|---|---|---|
| Guest | `/login` | **200** | Normal |
| Guest | `/dinsos/dashboard` | **302** | Redirect ke login |
| Guest | `/puskesos/dashboard` | **302** | Redirect ke login |
| Guest (Publik) | `/verifikasi-rekomendasi/460+%2F+UJI-001+%2F+LINJAMSOS+%2F+XII+%2F+2026` | **200** | Normal (perlu uji ulang di Apache/Laragon) |
| Guest (Publik) | `/verifikasi-rekomendasi/460+%2F+000+%2F+FIKTIF+%2F+2026` | **200** | Normal |
| `dinsos` | `/dinsos/dashboard` | **200** | Normal |
| `dinsos` | `/dinsos/pengajuan` | **200** | Normal |
| `dinsos` | `/dinsos/pengajuan/5` | **200** | Normal |
| `dinsos` | `/puskesos/dashboard` | **403** | RBAC benar (ditolak) |
| `dinsos` | `/masyarakat/dokumen/29/view` | **403** | **BUG TERKONFIRMASI (`IMP-02`)** |
| `dinsos` | `/puskesos/pengajuan/5/surat/preview/surat_permohonan` | **403** | **BUG TERKONFIRMASI (`IMP-02`)** |
| `dinsos` | `/dinsos/rekomendasi/1/preview` | **200** | Normal |
| `dinsos` | `/dinsos/laporan` | **200** | Normal |
| `dinsos` | `/dinsos/laporan/cetak` | **200** | Normal |
| `dinsos` | `/dinsos/riwayat` | **200** | Normal |
| `puskesos` | `/puskesos/dashboard` | **200** | Normal |
| `puskesos` | `/puskesos/pengajuan` | **200** | Normal |
| `puskesos` | `/puskesos/pengajuan/2` (Desa 1: Arjawinangun) | **200** | Normal |
| `puskesos` | `/puskesos/pengajuan/10` (Desa 2: Bulak) | **404** | Isolasi wilayah benar |
| `puskesos` | `/dinsos/dashboard` | **403** | RBAC benar (ditolak) |
| `puskesos` | `/masyarakat/dokumen/8/view` | **403** | **BUG TERKONFIRMASI (`IMP-02`)** |
| `puskesos` | `/puskesos/pengajuan/2/surat` | **200** | Normal |
| `puskesos` | `/puskesos/pendaftaran-bantuan/buat` | **200** | Normal |
| `puskesos` | `/puskesos/riwayat` | **200** | Normal |
| `puskesos` | `/puskesos/profil` | **200** | Normal |
| `puskesos_desa2` | `/puskesos/pengajuan/10` (Desa 2: Bulak) | **200** | Normal |
| `masyarakat` | `/dinsos/dashboard` | **403** | RBAC benar (ditolak) |
| `masyarakat` | `/puskesos/dashboard` | **403** | RBAC benar (ditolak) |
| `warga_nonaktif` | `/masyarakat/dashboard` | **302** | Ditolak middleware (`is_active=false`) |

> **Ringkasan Penting:** Seluruh 24 tabel, relasi, hashing, RBAC antar dashboard, dan isolasi wilayah desa **berfungsi baik**. **3 route akses lintas modul terkonfirmasi menghasilkan HTTP 403 (`IMP-02`)** sesuai prediksi audit statis sebelumnya.
