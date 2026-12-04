# SIPANDU SOSIAL — Sistem Pelayanan & Pendataan Sosial Terpadu (JAMKESDA Kabupaten Cirebon)

**SIPANDU SOSIAL** adalah aplikasi web berbasis **Laravel** yang dirancang untuk mendigitalisasi alur pengajuan, verifikasi berjenjang, hingga penerbitan **Surat Rekomendasi Jaminan Kesehatan Daerah (JAMKESDA)** di **Dinas Sosial Kabupaten Cirebon**.

Aplikasi ini menghubungkan masyarakat pemohon, pihak desa/kelurahan (**Puskesos**), dan **Dinas Sosial (Bidang Linjamsos)** dalam satu sistem terpadu—mulai dari pendaftaran pemohon, pengunggahan berkas persyaratan, penerbitan surat pengantar desa bertanda tangan digital QR Code, verifikasi kabupaten, hingga penerbitan Surat Rekomendasi resmi ke Dinas Kesehatan / Rumah Sakit yang dapat diverifikasi keasliannya melalui scan QR Code.

---

## Fitur Utama Berdasarkan Peran (Role)

1. **Masyarakat (Pemohon)**
   - Pendaftaran akun pemohon dengan validasi NIK (16 digit), nama lengkap, dan nomor WhatsApp.
   - Pengajuan permohonan bantuan pembiayaan rumah sakit (JAMKESDA) untuk diri sendiri atau anggota keluarga.
   - Unggah dokumen persyaratan (KTP, KK, SKTM, Surat Keterangan Rawat Inap/Rujukan RS, dll.).
   - Pelacakan status pengajuan secara real-time beserta riwayat verifikasi dan akses lihat/unduh Surat Rekomendasi yang sudah terbit.

2. **Admin Puskesos (Tingkat Desa / Kelurahan)**
   - Verifikasi awal kelengkapan dokumen pengajuan dari warga desa.
   - Pembuatan, penyuntingan (*live-edit*), dan pratinjau cetak surat administrasi desa (Surat Permohonan, SKTM, SPTJM) lengkap dengan **Tanda Tangan Digital QR Code Kuwu/Lurah**.
   - Penerusan berkas yang telah lengkap ke Dinas Sosial Kabupaten Cirebon atau pengembalian berkas ke pemohon untuk perbaikan.

3. **Admin Dinas Sosial (Bidang Linjamsos)**
   - Antrean berkas prioritas yang masuk dari desa/kelurahan.
   - Sidang putusan verifikasi kabupaten (*Setujui & Terbitkan Rekomendasi*, *Kembalikan ke Desa*, atau *Tolak Permohonan* beserta alasan).
   - Penerbitan **Surat Rekomendasi JAMKESDA resmi** berformat Dinas Sosial Kabupaten Cirebon lengkap dengan penomoran surat, QR Code verifikasi publik, serta cetak/unduh dokumen.
   - Halaman verifikasi publik via scan QR Code untuk rumah sakit dan instansi terkait.

4. **Super Admin**
   - Manajemen akun pengguna lintas role dan data desa/pejabat desa (Kuwu/Lurah).
   - Manajemen template surat dinamis berbasis placeholder.
   - Monitoring seluruh pengajuan, log aktivitas sistem (*audit trail*), dan pengaturan sistem.

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.3+, Laravel 13
- **Database:** MySQL / MariaDB (file dump `sipandu_sosial.sql` sudah tersedia di folder proyek)
- **Frontend:** Laravel Blade, CSS Kustom, Tailwind CSS (Vite)

---

## Cara Menjalankan Aplikasi di Lokal (Windows / Laragon)

### Prasyarat
- **PHP** >= 8.3
- **Composer**
- **MySQL / MariaDB** (disarankan menggunakan **Laragon** atau **XAMPP**)

### Langkah-Langkah Instalasi

1. **Clone atau Ekstrak Proyek**
   ```bash
   git clone https://github.com/USERNAME-ANDA/sipandu-sosial.git
   cd sipandu-sosial
   ```

2. **Install Dependensi PHP**
   ```bash
   composer install
   ```

3. **Konfigurasi Environment (`.env`)**
   Salin file `.env.example` menjadi `.env`, lalu buat *application key*:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   Sesuaikan pengaturan database di file `.env` (default Laragon):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sipandu_sosial
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Import Database (`sipandu_sosial.sql`)**
   - Buat database baru di MySQL bernama `sipandu_sosial`.
   - Import file **`sipandu_sosial.sql`** yang sudah tersedia di folder utama proyek ini menggunakan **phpMyAdmin**, **HeidiSQL**, atau perintah terminal:
     ```bash
     mysql -u root sipandu_sosial < sipandu_sosial.sql
     ```
   *(Alternatif jika ingin database kosong + data awal dari seeder: jalankan `php artisan migrate --seed`)*

5. **Buat Symbolic Link Storage**
   ```bash
   php artisan storage:link
   ```

6. **Jalankan Server Aplikasi**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses: **http://127.0.0.1:8000**

   *(Opsional untuk pengujian di HP: jika memiliki `ngrok.exe` di folder proyek, klik dua kali `Jalankan_SIPANDU_Ngrok.bat` untuk langsung mendapatkan link HTTPS publik).*

---

## Akun Demo (Bawaan Seeder / SQL)

| Peran (Role) | Username | Password |
| :--- | :--- | :--- |
| **Admin Puskesos** | `puskesos` | `admin123` |
| **Admin Dinas Sosial** | `dinsos` | `admin123` |
| **Super Admin** | `superadmin` | `admin123` |
| **Masyarakat (Pemohon)** | *Daftar melalui halaman `/register`* | *Sesuai pendaftaran* |

---

## Verifikasi Aplikasi

Pastikan halaman utama, login, dan registrasi dapat diakses dengan normal melalui browser di `http://127.0.0.1:8000`.
