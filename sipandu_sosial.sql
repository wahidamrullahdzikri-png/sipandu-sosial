-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 26, 2026 at 09:11 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sipandu_sosial`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_dinsos`
--

CREATE TABLE `admin_dinsos` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `nama_lengkap` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'Admin Dinas Sosial',
  `nip` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_hp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_dinsos`
--

INSERT INTO `admin_dinsos` (`id`, `user_id`, `nama_lengkap`, `jabatan`, `nip`, `nomor_hp`, `created_at`, `updated_at`) VALUES
(1, 2, 'Admin Dinas Sosial Kab. Cirebon', 'Staf Bidang Perlindungan dan Jaminan Sosial', '197001012000011001', '081234567891', '2026-11-04 07:16:38', '2026-11-04 07:16:38');

-- --------------------------------------------------------

--
-- Table structure for table `admin_puskesos`
--

CREATE TABLE `admin_puskesos` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `desa_kelurahan_id` bigint UNSIGNED NOT NULL,
  `nama_lengkap` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'Admin Puskesos',
  `nomor_hp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_puskesos`
--

INSERT INTO `admin_puskesos` (`id`, `user_id`, `desa_kelurahan_id`, `nama_lengkap`, `jabatan`, `nomor_hp`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Admin Puskesos Suranenggala', 'Admin Puskesos', '081234567890', '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(2, 4, 68, 'Suwandi', 'Admin Puskesos', '083120474470', '2026-11-04 18:26:30', '2026-11-04 18:26:30');

-- --------------------------------------------------------

--
-- Table structure for table `aktivitas_logs`
--

CREATE TABLE `aktivitas_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aksi` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Contoh: login, buat_pengajuan, ubah_status, buat_surat',
  `model_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nama model yang terdampak',
  `model_id` bigint UNSIGNED DEFAULT NULL COMMENT 'ID record yang terdampak',
  `keterangan` text COLLATE utf8mb4_unicode_ci COMMENT 'Deskripsi detail aktivitas',
  `data_lama` json DEFAULT NULL COMMENT 'Data sebelum perubahan',
  `data_baru` json DEFAULT NULL COMMENT 'Data setelah perubahan',
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aktivitas_logs`
--

INSERT INTO `aktivitas_logs` (`id`, `user_id`, `role`, `aksi`, `model_type`, `model_id`, `keterangan`, `data_lama`, `data_baru`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 3, 'superadmin', 'tambah_pengguna', 'App\\Models\\User', 4, 'Super Admin menambahkan pengguna baru: Suwandi (admin_karangwangi) role puskesos.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-04 18:26:30'),
(2, 5, 'masyarakat', 'ajukan_pengajuan', 'App\\Models\\Pengajuan', 5, 'Pengajuan JMK-20261105-0001 berhasil diajukan untuk pasien Dzikri Wahid Amrullah.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-04 18:42:17'),
(3, 4, 'puskesos', 'verifikasi_puskesos', 'App\\Models\\Pengajuan', 5, 'Puskesos menetapkan putusan verifikasi berkas JMK-20261105-0001 ke status proses_surat_desa.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-04 19:54:21'),
(4, 4, 'puskesos', 'verifikasi_puskesos', 'App\\Models\\Pengajuan', 5, 'Puskesos menetapkan putusan verifikasi berkas JMK-20261105-0001 ke status proses_surat_desa.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-04 20:24:31'),
(5, 4, 'puskesos', 'teruskan_ke_dinsos', 'App\\Models\\Pengajuan', 5, 'Puskesos menyerahkan berkas JMK-20261105-0001 ke Dinas Sosial Kab. Cirebon.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-04 23:41:05'),
(6, 2, 'dinsos', 'putusan_sidang_dinsos', 'App\\Models\\Pengajuan', 5, 'Dinas Sosial menetapkan putusan berkas JMK-20261105-0001 menjadi disetujui.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-04 23:46:39'),
(7, 2, 'dinsos', 'terbitkan_rekomendasi_dinsos', 'App\\Models\\SuratRekomendasi', 2, 'Dinas Sosial menerbitkan Surat Rekomendasi JAMKESDA 460 / 002 / LINJAMSOS / XI / 2026 untuk pasien Dzikri Wahid Amrullah.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-04 23:47:27'),
(8, 2, 'dinsos', 'putusan_sidang_dinsos', 'App\\Models\\Pengajuan', 3, 'Dinas Sosial menetapkan putusan berkas JMK-20261104-0003 menjadi ditolak.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-05 00:44:28'),
(9, 5, 'masyarakat', 'ajukan_pengajuan', 'App\\Models\\Pengajuan', 6, 'Pengajuan JMK-20261105-0002 berhasil diajukan untuk pasien Dzikri Wahid Amrullah.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-05 00:54:47'),
(10, 4, 'puskesos', 'verifikasi_puskesos', 'App\\Models\\Pengajuan', 6, 'Puskesos menetapkan putusan verifikasi berkas JMK-20261105-0002 ke status proses_surat_desa.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-05 00:55:36'),
(11, 4, 'puskesos', 'teruskan_ke_dinsos', 'App\\Models\\Pengajuan', 6, 'Puskesos menyerahkan berkas JMK-20261105-0002 ke Dinas Sosial Kab. Cirebon.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-05 00:56:14'),
(12, 4, 'puskesos', 'verifikasi_puskesos', 'App\\Models\\Pengajuan', 6, 'Puskesos menetapkan putusan verifikasi berkas JMK-20261105-0002 ke status proses_surat_desa.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-05 00:56:30'),
(13, 2, 'dinsos', 'putusan_sidang_dinsos', 'App\\Models\\Pengajuan', 6, 'Dinas Sosial menetapkan putusan berkas JMK-20261105-0002 menjadi disetujui.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-05 00:58:44'),
(14, 2, 'dinsos', 'terbitkan_rekomendasi_dinsos', 'App\\Models\\SuratRekomendasi', 3, 'Dinas Sosial menerbitkan Surat Rekomendasi JAMKESDA 460 / 003 / LINJAMSOS / XI / 2026 untuk pasien Dzikri Wahid Amrullah.', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', '2026-11-05 00:58:57');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `data_pasiens`
--

CREATE TABLE `data_pasiens` (
  `id` bigint UNSIGNED NOT NULL,
  `pengajuan_id` bigint UNSIGNED NOT NULL,
  `nik_pasien` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_pasien` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('laki_laki','perempuan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat_pasien` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rt` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rw` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kelurahan_pasien` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kecamatan_pasien` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_telepon_pasien` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_rumah_sakit` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat_rumah_sakit` text COLLATE utf8mb4_unicode_ci,
  `tanggal_rawat_inap` date NOT NULL,
  `ruang_kelas` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Ruang/kelas perawatan jika ada',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `data_pasiens`
--

INSERT INTO `data_pasiens` (`id`, `pengajuan_id`, `nik_pasien`, `nama_pasien`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat_pasien`, `rt`, `rw`, `kelurahan_pasien`, `kecamatan_pasien`, `nomor_telepon_pasien`, `nama_rumah_sakit`, `alamat_rumah_sakit`, `tanggal_rawat_inap`, `ruang_kelas`, `created_at`, `updated_at`) VALUES
(1, 1, '3209015502150002', 'Ananda Rizki Pratama', 'laki_laki', 'Cirebon', '2015-02-15', 'Blok Manis RT 002 / RW 001', '002', '001', 'Suranenggala', 'Suranenggala', '081223344556', 'RSUD Gunung Jati Cirebon', 'Jl. Kesambi No. 56 Cirebon', '2026-11-03', 'ICU / PICU Anak', '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(2, 2, '3209016008780004', 'Ny. Sunesih', 'perempuan', 'Cirebon', '1978-08-20', 'Blok Karang Malang RT 003 / RW 002', '003', '002', 'Suranenggala', 'Suranenggala', '082199887766', 'RSUD Waled Kabupaten Cirebon', 'Jl. Prabu Kiansantang No. 4 Waled', '2026-11-02', 'Kelas III Dahlia', '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(3, 3, '3209010101450006', 'Bpk. Rasim Sanusi', 'laki_laki', 'Cirebon', '1945-01-01', 'Blok Duku RT 001 / RW 003', '001', '003', 'Suranenggala', 'Suranenggala', '085211223344', 'RSUD Arjawinangun Kabupaten Cirebon', 'Jl. By Pass Arjawinangun No. 1', '2026-11-02', 'HCU / Rawat Intensif', '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(4, 4, '3209011111900007', 'Munadi', 'laki_laki', 'Cirebon', '1990-11-11', 'Blok Karang Anyar RT 004 / RW 001', '004', '001', 'Suranenggala', 'Suranenggala', '081399887711', 'RSUD Gunung Jati Cirebon', 'Jl. Kesambi No. 56 Cirebon', '2026-10-31', 'Kelas III Bedah', '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(5, 5, '3173081609051002', 'Dzikri Wahid Amrullah', 'laki_laki', 'Cirebon', '2005-09-16', 'Desa Karang Wangi, RT 01 RW 01, Kecamatan Depok, Kabupaten Cirebon', '001', '001', 'Karangwangi', 'Depok', '083120474479', 'RSUD WALED', NULL, '2026-11-05', 'Kelas 3', '2026-11-04 18:42:16', '2026-11-04 18:42:16'),
(6, 6, '3173081609051002', 'Dzikri Wahid Amrullah', 'laki_laki', 'Cirebon', '2005-09-16', 'Desa Karang Wangi, RT 01 RW 01, Kecamatan Depok, Kabupaten Cirebon', '001', '001', 'Karangwangi', 'Depok', '083120474479', 'RSUD ARJAWINANGUN', NULL, '2005-09-16', 'Kelas 3', '2026-11-05 00:54:47', '2026-11-05 00:54:47');

-- --------------------------------------------------------

--
-- Table structure for table `data_pemohons`
--

CREATE TABLE `data_pemohons` (
  `id` bigint UNSIGNED NOT NULL,
  `pengajuan_id` bigint UNSIGNED NOT NULL,
  `nik_pemohon` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_pemohon` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hubungan_pasien` enum('diri_sendiri','orang_tua','anak','pasangan','saudara','keluarga_lainnya') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diri_sendiri' COMMENT 'Hubungan pemohon dengan pasien',
  `nomor_telepon` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rt` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rw` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kelurahan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kecamatan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `data_pemohons`
--

INSERT INTO `data_pemohons` (`id`, `pengajuan_id`, `nik_pemohon`, `nama_pemohon`, `hubungan_pasien`, `nomor_telepon`, `alamat`, `rt`, `rw`, `kelurahan`, `kecamatan`, `created_at`, `updated_at`) VALUES
(1, 1, '3209011203800001', 'Karyono bin Tarmo', 'orang_tua', '081223344556', 'Blok Manis RT 002 / RW 001', '002', '001', 'Suranenggala', 'Suranenggala', '2026-11-04 07:17:38', '2026-11-04 07:17:38'),
(2, 2, '3209012005750003', 'Sarkowi Subandi', 'pasangan', '082199887766', 'Blok Karang Malang RT 003 / RW 002', '003', '002', 'Suranenggala', 'Suranenggala', '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(3, 3, '3209010404650005', 'Didi Junaedi', 'anak', '085211223344', 'Blok Duku RT 001 / RW 003', '001', '003', 'Suranenggala', 'Suranenggala', '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(4, 4, '3209011111900007', 'Munadi', 'diri_sendiri', '081399887711', 'Blok Karang Anyar RT 004 / RW 001', '004', '001', 'Suranenggala', 'Suranenggala', '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(5, 5, '3173081609051002', 'Dzikri Wahid Amrullah', 'diri_sendiri', '083120474479', 'Desa Karang Wangi, RT 01 RW 01, Kecamatan Depok, Kabupaten Cirebon', '001', '001', 'Karangwangi', 'Depok', '2026-11-04 18:42:16', '2026-11-04 18:42:16'),
(6, 6, '3173081609051002', 'Dzikri Wahid Amrullah', 'diri_sendiri', '083120474479', 'Desa Karang Wangi, RT 01 RW 01, Kecamatan Depok, Kabupaten Cirebon', '001', '001', 'Karangwangi', 'Depok', '2026-11-05 00:54:47', '2026-11-05 00:54:47');

-- --------------------------------------------------------

--
-- Table structure for table `desa_kelurahans`
--

CREATE TABLE `desa_kelurahans` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_desa` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Kode desa resmi BPS jika ada',
  `nama_desa` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kecamatan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kabupaten` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Cirebon',
  `provinsi` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Jawa Barat',
  `alamat_kantor` text COLLATE utf8mb4_unicode_ci,
  `nama_kuwu_lurah` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nama Kuwu atau Lurah saat ini',
  `jabatan_pejabat` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'Kuwu' COMMENT 'Kuwu atau Lurah',
  `nip_pejabat` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon_kantor` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `format_nomor_surat` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Contoh: {NO}/DESA-{KODE}/{BULAN}/{TAHUN}',
  `nomor_surat_terakhir` int UNSIGNED NOT NULL DEFAULT '0' COMMENT 'Counter nomor surat terakhir',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `desa_kelurahans`
--

INSERT INTO `desa_kelurahans` (`id`, `kode_desa`, `nama_desa`, `kecamatan`, `kabupaten`, `provinsi`, `alamat_kantor`, `nama_kuwu_lurah`, `jabatan_pejabat`, `nip_pejabat`, `telepon_kantor`, `format_nomor_surat`, `nomor_surat_terakhir`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '3209010001', 'Arjawinangun', 'Arjawinangun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Arjawinangun, Kec. Arjawinangun', 'Pejabat Kuwu Arjawinangun', 'Kuwu', NULL, '0231-972986', '{NOMOR}/DS-ARJ/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:32', '2026-11-04 07:16:32'),
(2, '3209010002', 'Bulak', 'Arjawinangun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Bulak, Kec. Arjawinangun', 'Pejabat Kuwu Bulak', 'Kuwu', NULL, '0231-264842', '{NOMOR}/DS-BUL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:32', '2026-11-04 07:16:32'),
(3, '3209010003', 'Geyongan', 'Arjawinangun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Geyongan, Kec. Arjawinangun', 'Pejabat Kuwu Geyongan', 'Kuwu', NULL, '0231-235894', '{NOMOR}/DS-GEY/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:32', '2026-11-04 07:16:32'),
(4, '3209010004', 'Jungjang', 'Arjawinangun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Jungjang, Kec. Arjawinangun', 'Pejabat Kuwu Jungjang', 'Kuwu', NULL, '0231-987216', '{NOMOR}/DS-JUN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:32', '2026-11-04 07:16:32'),
(5, '3209010005', 'Jungjang Wetan', 'Arjawinangun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Jungjang Wetan, Kec. Arjawinangun', 'Pejabat Kuwu Jungjang Wetan', 'Kuwu', NULL, '0231-899200', '{NOMOR}/DS-JUN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:32', '2026-11-04 07:16:32'),
(6, '3209010006', 'Karangsambung', 'Arjawinangun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Karangsambung, Kec. Arjawinangun', 'Pejabat Kuwu Karangsambung', 'Kuwu', NULL, '0231-969451', '{NOMOR}/DS-KAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:32', '2026-11-04 07:16:32'),
(7, '3209010007', 'Kebonturi', 'Arjawinangun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kebonturi, Kec. Arjawinangun', 'Pejabat Kuwu Kebonturi', 'Kuwu', NULL, '0231-551046', '{NOMOR}/DS-KEB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:32', '2026-11-04 07:16:32'),
(8, '3209010008', 'Rawagatel', 'Arjawinangun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Rawagatel, Kec. Arjawinangun', 'Pejabat Kuwu Rawagatel', 'Kuwu', NULL, '0231-929236', '{NOMOR}/DS-RAW/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:32', '2026-11-04 07:16:32'),
(9, '3209010009', 'Sende', 'Arjawinangun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sende, Kec. Arjawinangun', 'Pejabat Kuwu Sende', 'Kuwu', NULL, '0231-315547', '{NOMOR}/DS-SEN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:32', '2026-11-04 07:16:32'),
(10, '3209010010', 'Tegalgubug', 'Arjawinangun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Tegalgubug, Kec. Arjawinangun', 'Pejabat Kuwu Tegalgubug', 'Kuwu', NULL, '0231-727143', '{NOMOR}/DS-TEG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:32', '2026-11-04 07:16:32'),
(11, '3209010011', 'Tegalgubug Lor', 'Arjawinangun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Tegalgubug Lor, Kec. Arjawinangun', 'Pejabat Kuwu Tegalgubug Lor', 'Kuwu', NULL, '0231-239113', '{NOMOR}/DS-TEG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:32', '2026-11-04 07:16:32'),
(12, '3209020001', 'Astanajapura', 'Astanajapura', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Astanajapura, Kec. Astanajapura', 'Pejabat Kuwu Astanajapura', 'Kuwu', NULL, '0231-804463', '{NOMOR}/DS-AST/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:32', '2026-11-04 07:16:32'),
(13, '3209020002', 'Buntet', 'Astanajapura', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Buntet, Kec. Astanajapura', 'Pejabat Kuwu Buntet', 'Kuwu', NULL, '0231-436095', '{NOMOR}/DS-BUN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:32', '2026-11-04 07:16:32'),
(14, '3209020003', 'Japura Kidul', 'Astanajapura', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Japura Kidul, Kec. Astanajapura', 'Pejabat Kuwu Japura Kidul', 'Kuwu', NULL, '0231-481633', '{NOMOR}/DS-JAP/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(15, '3209020004', 'Japurabakti', 'Astanajapura', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Japurabakti, Kec. Astanajapura', 'Pejabat Kuwu Japurabakti', 'Kuwu', NULL, '0231-111783', '{NOMOR}/DS-JAP/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(16, '3209020005', 'Kanci', 'Astanajapura', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kanci, Kec. Astanajapura', 'Pejabat Kuwu Kanci', 'Kuwu', NULL, '0231-555148', '{NOMOR}/DS-KAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(17, '3209020006', 'Kanci Kulon', 'Astanajapura', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kanci Kulon, Kec. Astanajapura', 'Pejabat Kuwu Kanci Kulon', 'Kuwu', NULL, '0231-808829', '{NOMOR}/DS-KAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(18, '3209020007', 'Kendal', 'Astanajapura', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kendal, Kec. Astanajapura', 'Pejabat Kuwu Kendal', 'Kuwu', NULL, '0231-371644', '{NOMOR}/DS-KEN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(19, '3209020008', 'Mertapada Kulon', 'Astanajapura', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Mertapada Kulon, Kec. Astanajapura', 'Pejabat Kuwu Mertapada Kulon', 'Kuwu', NULL, '0231-103881', '{NOMOR}/DS-MER/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(20, '3209020009', 'Mertapada Wetan', 'Astanajapura', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Mertapada Wetan, Kec. Astanajapura', 'Pejabat Kuwu Mertapada Wetan', 'Kuwu', NULL, '0231-843171', '{NOMOR}/DS-MER/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(21, '3209020010', 'Munjul', 'Astanajapura', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Munjul, Kec. Astanajapura', 'Pejabat Kuwu Munjul', 'Kuwu', NULL, '0231-879868', '{NOMOR}/DS-MUN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(22, '3209020011', 'Sidamulya', 'Astanajapura', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sidamulya, Kec. Astanajapura', 'Pejabat Kuwu Sidamulya', 'Kuwu', NULL, '0231-664289', '{NOMOR}/DS-SID/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(23, '3209030001', 'Babakan', 'Babakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Babakan, Kec. Babakan', 'Pejabat Kuwu Babakan', 'Kuwu', NULL, '0231-207812', '{NOMOR}/DS-BAB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(24, '3209030002', 'Babakangebang', 'Babakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Babakangebang, Kec. Babakan', 'Pejabat Kuwu Babakangebang', 'Kuwu', NULL, '0231-181828', '{NOMOR}/DS-BAB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(25, '3209030003', 'Bojonggebang', 'Babakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Bojonggebang, Kec. Babakan', 'Pejabat Kuwu Bojonggebang', 'Kuwu', NULL, '0231-415701', '{NOMOR}/DS-BOJ/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(26, '3209030004', 'Cangkuang', 'Babakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cangkuang, Kec. Babakan', 'Pejabat Kuwu Cangkuang', 'Kuwu', NULL, '0231-831731', '{NOMOR}/DS-CAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(27, '3209030005', 'Gembongan', 'Babakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gembongan, Kec. Babakan', 'Pejabat Kuwu Gembongan', 'Kuwu', NULL, '0231-337571', '{NOMOR}/DS-GEM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(28, '3209030006', 'Gembonganmekar', 'Babakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gembonganmekar, Kec. Babakan', 'Pejabat Kuwu Gembonganmekar', 'Kuwu', NULL, '0231-257543', '{NOMOR}/DS-GEM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(29, '3209030007', 'Karangwangun', 'Babakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Karangwangun, Kec. Babakan', 'Pejabat Kuwu Karangwangun', 'Kuwu', NULL, '0231-265513', '{NOMOR}/DS-KAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(30, '3209030008', 'Kudukeras', 'Babakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kudukeras, Kec. Babakan', 'Pejabat Kuwu Kudukeras', 'Kuwu', NULL, '0231-251227', '{NOMOR}/DS-KUD/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(31, '3209030009', 'Kudumulya', 'Babakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kudumulya, Kec. Babakan', 'Pejabat Kuwu Kudumulya', 'Kuwu', NULL, '0231-929820', '{NOMOR}/DS-KUD/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(32, '3209030010', 'Pakusamben', 'Babakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pakusamben, Kec. Babakan', 'Pejabat Kuwu Pakusamben', 'Kuwu', NULL, '0231-466290', '{NOMOR}/DS-PAK/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(33, '3209030011', 'Serang Kulon', 'Babakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Serang Kulon, Kec. Babakan', 'Pejabat Kuwu Serang Kulon', 'Kuwu', NULL, '0231-219147', '{NOMOR}/DS-SER/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(34, '3209030012', 'Serang Wetan', 'Babakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Serang Wetan, Kec. Babakan', 'Pejabat Kuwu Serang Wetan', 'Kuwu', NULL, '0231-411945', '{NOMOR}/DS-SER/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(35, '3209030013', 'Sumber Kidul', 'Babakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sumber Kidul, Kec. Babakan', 'Pejabat Kuwu Sumber Kidul', 'Kuwu', NULL, '0231-572574', '{NOMOR}/DS-SUM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(36, '3209030014', 'Sumber Lor', 'Babakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sumber Lor, Kec. Babakan', 'Pejabat Kuwu Sumber Lor', 'Kuwu', NULL, '0231-559840', '{NOMOR}/DS-SUM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(37, '3209040001', 'Beber', 'Beber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Beber, Kec. Beber', 'Pejabat Kuwu Beber', 'Kuwu', NULL, '0231-235220', '{NOMOR}/DS-BEB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(38, '3209040002', 'Ciawigajah', 'Beber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Ciawigajah, Kec. Beber', 'Pejabat Kuwu Ciawigajah', 'Kuwu', NULL, '0231-558822', '{NOMOR}/DS-CIA/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(39, '3209040003', 'Cikancas', 'Beber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cikancas, Kec. Beber', 'Pejabat Kuwu Cikancas', 'Kuwu', NULL, '0231-591559', '{NOMOR}/DS-CIK/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(40, '3209040004', 'Cipinang', 'Beber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cipinang, Kec. Beber', 'Pejabat Kuwu Cipinang', 'Kuwu', NULL, '0231-653354', '{NOMOR}/DS-CIP/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(41, '3209040005', 'Halimpu', 'Beber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Halimpu, Kec. Beber', 'Pejabat Kuwu Halimpu', 'Kuwu', NULL, '0231-856009', '{NOMOR}/DS-HAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(42, '3209040006', 'Kondangsari', 'Beber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kondangsari, Kec. Beber', 'Pejabat Kuwu Kondangsari', 'Kuwu', NULL, '0231-406785', '{NOMOR}/DS-KON/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(43, '3209040007', 'Patapan', 'Beber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Patapan, Kec. Beber', 'Pejabat Kuwu Patapan', 'Kuwu', NULL, '0231-914078', '{NOMOR}/DS-PAT/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(44, '3209040008', 'Sindanghayu', 'Beber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sindanghayu, Kec. Beber', 'Pejabat Kuwu Sindanghayu', 'Kuwu', NULL, '0231-876412', '{NOMOR}/DS-SIN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(45, '3209040009', 'Sindangkasih', 'Beber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sindangkasih, Kec. Beber', 'Pejabat Kuwu Sindangkasih', 'Kuwu', NULL, '0231-236964', '{NOMOR}/DS-SIN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(46, '3209040010', 'Wanayasa', 'Beber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Wanayasa, Kec. Beber', 'Pejabat Kuwu Wanayasa', 'Kuwu', NULL, '0231-708491', '{NOMOR}/DS-WAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(47, '3209050001', 'Bojongnegara', 'Ciledug', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Bojongnegara, Kec. Ciledug', 'Pejabat Kuwu Bojongnegara', 'Kuwu', NULL, '0231-810158', '{NOMOR}/DS-BOJ/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(48, '3209050002', 'Ciledug Kulon', 'Ciledug', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Ciledug Kulon, Kec. Ciledug', 'Pejabat Kuwu Ciledug Kulon', 'Kuwu', NULL, '0231-611800', '{NOMOR}/DS-CIL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(49, '3209050003', 'Ciledug Lor', 'Ciledug', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Ciledug Lor, Kec. Ciledug', 'Pejabat Kuwu Ciledug Lor', 'Kuwu', NULL, '0231-508461', '{NOMOR}/DS-CIL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(50, '3209050004', 'Ciledug Tengah', 'Ciledug', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Ciledug Tengah, Kec. Ciledug', 'Pejabat Kuwu Ciledug Tengah', 'Kuwu', NULL, '0231-602592', '{NOMOR}/DS-CIL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(51, '3209050005', 'Ciledug Wetan', 'Ciledug', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Ciledug Wetan, Kec. Ciledug', 'Pejabat Kuwu Ciledug Wetan', 'Kuwu', NULL, '0231-266953', '{NOMOR}/DS-CIL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(52, '3209050006', 'Damarguna', 'Ciledug', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Damarguna, Kec. Ciledug', 'Pejabat Kuwu Damarguna', 'Kuwu', NULL, '0231-881611', '{NOMOR}/DS-DAM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(53, '3209050007', 'Jatiseeng', 'Ciledug', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Jatiseeng, Kec. Ciledug', 'Pejabat Kuwu Jatiseeng', 'Kuwu', NULL, '0231-996833', '{NOMOR}/DS-JAT/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(54, '3209050008', 'Jatiseeng Kidul', 'Ciledug', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Jatiseeng Kidul, Kec. Ciledug', 'Pejabat Kuwu Jatiseeng Kidul', 'Kuwu', NULL, '0231-187994', '{NOMOR}/DS-JAT/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(55, '3209050009', 'Leuweunggajah', 'Ciledug', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Leuweunggajah, Kec. Ciledug', 'Pejabat Kuwu Leuweunggajah', 'Kuwu', NULL, '0231-238199', '{NOMOR}/DS-LEU/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(56, '3209050010', 'Tenjomaya', 'Ciledug', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Tenjomaya, Kec. Ciledug', 'Pejabat Kuwu Tenjomaya', 'Kuwu', NULL, '0231-392296', '{NOMOR}/DS-TEN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(57, '3209060001', 'Babakan', 'Ciwaringin', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Babakan, Kec. Ciwaringin', 'Pejabat Kuwu Babakan', 'Kuwu', NULL, '0231-826952', '{NOMOR}/DS-BAB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(58, '3209060002', 'Bringin', 'Ciwaringin', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Bringin, Kec. Ciwaringin', 'Pejabat Kuwu Bringin', 'Kuwu', NULL, '0231-883806', '{NOMOR}/DS-BRI/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(59, '3209060003', 'Budur', 'Ciwaringin', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Budur, Kec. Ciwaringin', 'Pejabat Kuwu Budur', 'Kuwu', NULL, '0231-641315', '{NOMOR}/DS-BUD/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(60, '3209060004', 'Ciwaringin', 'Ciwaringin', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Ciwaringin, Kec. Ciwaringin', 'Pejabat Kuwu Ciwaringin', 'Kuwu', NULL, '0231-246430', '{NOMOR}/DS-CIW/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(61, '3209060005', 'Galagamba', 'Ciwaringin', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Galagamba, Kec. Ciwaringin', 'Pejabat Kuwu Galagamba', 'Kuwu', NULL, '0231-173478', '{NOMOR}/DS-GAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(62, '3209060006', 'Gintung Kidul', 'Ciwaringin', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gintung Kidul, Kec. Ciwaringin', 'Pejabat Kuwu Gintung Kidul', 'Kuwu', NULL, '0231-719814', '{NOMOR}/DS-GIN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(63, '3209060007', 'Gintung Tengah', 'Ciwaringin', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gintung Tengah, Kec. Ciwaringin', 'Pejabat Kuwu Gintung Tengah', 'Kuwu', NULL, '0231-292912', '{NOMOR}/DS-GIN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(64, '3209060008', 'Gintungranjeng', 'Ciwaringin', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gintungranjeng, Kec. Ciwaringin', 'Pejabat Kuwu Gintungranjeng', 'Kuwu', NULL, '0231-338011', '{NOMOR}/DS-GIN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(65, '3209070001', 'Cikeduk', 'Depok', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cikeduk, Kec. Depok', 'Pejabat Kuwu Cikeduk', 'Kuwu', NULL, '0231-831278', '{NOMOR}/DS-CIK/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(66, '3209070002', 'Depok', 'Depok', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Depok, Kec. Depok', 'Pejabat Kuwu Depok', 'Kuwu', NULL, '0231-390670', '{NOMOR}/DS-DEP/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(67, '3209070003', 'Getasan', 'Depok', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Getasan, Kec. Depok', 'Pejabat Kuwu Getasan', 'Kuwu', NULL, '0231-133347', '{NOMOR}/DS-GET/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(68, '3209070004', 'Karangwangi', 'Depok', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Karangwangi, Kec. Depok', 'Pejabat Kuwu Karangwangi', 'Kuwu', NULL, '0231-156491', '{NOMOR}/DS-KAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(69, '3209070005', 'Kasugengan Kidul', 'Depok', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kasugengan Kidul, Kec. Depok', 'Pejabat Kuwu Kasugengan Kidul', 'Kuwu', NULL, '0231-672001', '{NOMOR}/DS-KAS/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(70, '3209070006', 'Kasugengan Lor', 'Depok', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kasugengan Lor, Kec. Depok', 'Pejabat Kuwu Kasugengan Lor', 'Kuwu', NULL, '0231-663629', '{NOMOR}/DS-KAS/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(71, '3209070007', 'Keduanan', 'Depok', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Keduanan, Kec. Depok', 'Pejabat Kuwu Keduanan', 'Kuwu', NULL, '0231-882759', '{NOMOR}/DS-KED/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(72, '3209070008', 'Kejuden', 'Depok', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kejuden, Kec. Depok', 'Pejabat Kuwu Kejuden', 'Kuwu', NULL, '0231-709455', '{NOMOR}/DS-KEJ/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(73, '3209070009', 'Warugede', 'Depok', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Warugede, Kec. Depok', 'Pejabat Kuwu Warugede', 'Kuwu', NULL, '0231-183846', '{NOMOR}/DS-WAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(74, '3209070010', 'Warujaya', 'Depok', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Warujaya, Kec. Depok', 'Pejabat Kuwu Warujaya', 'Kuwu', NULL, '0231-909012', '{NOMOR}/DS-WAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(75, '3209070011', 'Warukawung', 'Depok', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Warukawung, Kec. Depok', 'Pejabat Kuwu Warukawung', 'Kuwu', NULL, '0231-145810', '{NOMOR}/DS-WAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(76, '3209070012', 'Waruroyom', 'Depok', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Waruroyom, Kec. Depok', 'Pejabat Kuwu Waruroyom', 'Kuwu', NULL, '0231-292603', '{NOMOR}/DS-WAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(77, '3209080001', 'Balad', 'Dukupuntang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Balad, Kec. Dukupuntang', 'Pejabat Kuwu Balad', 'Kuwu', NULL, '0231-525255', '{NOMOR}/DS-BAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(78, '3209080002', 'Bobos', 'Dukupuntang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Bobos, Kec. Dukupuntang', 'Pejabat Kuwu Bobos', 'Kuwu', NULL, '0231-744974', '{NOMOR}/DS-BOB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(79, '3209080003', 'Cangkoak', 'Dukupuntang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cangkoak, Kec. Dukupuntang', 'Pejabat Kuwu Cangkoak', 'Kuwu', NULL, '0231-786684', '{NOMOR}/DS-CAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(80, '3209080004', 'Cikalahang', 'Dukupuntang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cikalahang, Kec. Dukupuntang', 'Pejabat Kuwu Cikalahang', 'Kuwu', NULL, '0231-640286', '{NOMOR}/DS-CIK/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(81, '3209080005', 'Cipanas', 'Dukupuntang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cipanas, Kec. Dukupuntang', 'Pejabat Kuwu Cipanas', 'Kuwu', NULL, '0231-888658', '{NOMOR}/DS-CIP/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(82, '3209080006', 'Cisaat', 'Dukupuntang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cisaat, Kec. Dukupuntang', 'Pejabat Kuwu Cisaat', 'Kuwu', NULL, '0231-557365', '{NOMOR}/DS-CIS/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(83, '3209080007', 'Dukupuntang', 'Dukupuntang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Dukupuntang, Kec. Dukupuntang', 'Pejabat Kuwu Dukupuntang', 'Kuwu', NULL, '0231-388731', '{NOMOR}/DS-DUK/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(84, '3209080008', 'Girinata', 'Dukupuntang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Girinata, Kec. Dukupuntang', 'Pejabat Kuwu Girinata', 'Kuwu', NULL, '0231-501937', '{NOMOR}/DS-GIR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(85, '3209080009', 'Kedongdong Kidul', 'Dukupuntang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kedongdong Kidul, Kec. Dukupuntang', 'Pejabat Kuwu Kedongdong Kidul', 'Kuwu', NULL, '0231-482346', '{NOMOR}/DS-KED/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(86, '3209080010', 'Kepunduan', 'Dukupuntang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kepunduan, Kec. Dukupuntang', 'Pejabat Kuwu Kepunduan', 'Kuwu', NULL, '0231-827189', '{NOMOR}/DS-KEP/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(87, '3209080011', 'Mandala', 'Dukupuntang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Mandala, Kec. Dukupuntang', 'Pejabat Kuwu Mandala', 'Kuwu', NULL, '0231-948803', '{NOMOR}/DS-MAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(88, '3209080012', 'Sindangjawa', 'Dukupuntang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sindangjawa, Kec. Dukupuntang', 'Pejabat Kuwu Sindangjawa', 'Kuwu', NULL, '0231-450824', '{NOMOR}/DS-SIN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(89, '3209080013', 'Sindangmekar', 'Dukupuntang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sindangmekar, Kec. Dukupuntang', 'Pejabat Kuwu Sindangmekar', 'Kuwu', NULL, '0231-947835', '{NOMOR}/DS-SIN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(90, '3209090001', 'Dompyong Kulon', 'Gebang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Dompyong Kulon, Kec. Gebang', 'Pejabat Kuwu Dompyong Kulon', 'Kuwu', NULL, '0231-409347', '{NOMOR}/DS-DOM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(91, '3209090002', 'Dompyong Wetan', 'Gebang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Dompyong Wetan, Kec. Gebang', 'Pejabat Kuwu Dompyong Wetan', 'Kuwu', NULL, '0231-427281', '{NOMOR}/DS-DOM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(92, '3209090003', 'Gagasari', 'Gebang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gagasari, Kec. Gebang', 'Pejabat Kuwu Gagasari', 'Kuwu', NULL, '0231-674268', '{NOMOR}/DS-GAG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(93, '3209090004', 'Gebang', 'Gebang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gebang, Kec. Gebang', 'Pejabat Kuwu Gebang', 'Kuwu', NULL, '0231-584171', '{NOMOR}/DS-GEB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(94, '3209090005', 'Gebangilir', 'Gebang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gebangilir, Kec. Gebang', 'Pejabat Kuwu Gebangilir', 'Kuwu', NULL, '0231-506209', '{NOMOR}/DS-GEB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(95, '3209090006', 'Gebangkulon', 'Gebang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gebangkulon, Kec. Gebang', 'Pejabat Kuwu Gebangkulon', 'Kuwu', NULL, '0231-889430', '{NOMOR}/DS-GEB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(96, '3209090007', 'Gebangmekar', 'Gebang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gebangmekar, Kec. Gebang', 'Pejabat Kuwu Gebangmekar', 'Kuwu', NULL, '0231-200768', '{NOMOR}/DS-GEB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(97, '3209090008', 'Gebangudik', 'Gebang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gebangudik, Kec. Gebang', 'Pejabat Kuwu Gebangudik', 'Kuwu', NULL, '0231-473533', '{NOMOR}/DS-GEB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(98, '3209090009', 'Kalimaro', 'Gebang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kalimaro, Kec. Gebang', 'Pejabat Kuwu Kalimaro', 'Kuwu', NULL, '0231-195238', '{NOMOR}/DS-KAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(99, '3209090010', 'Kalimekar', 'Gebang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kalimekar, Kec. Gebang', 'Pejabat Kuwu Kalimekar', 'Kuwu', NULL, '0231-246323', '{NOMOR}/DS-KAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(100, '3209090011', 'Kalipasung', 'Gebang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kalipasung, Kec. Gebang', 'Pejabat Kuwu Kalipasung', 'Kuwu', NULL, '0231-362934', '{NOMOR}/DS-KAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(101, '3209090012', 'Melakasari', 'Gebang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Melakasari, Kec. Gebang', 'Pejabat Kuwu Melakasari', 'Kuwu', NULL, '0231-863354', '{NOMOR}/DS-MEL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(102, '3209090013', 'Pelayangan', 'Gebang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pelayangan, Kec. Gebang', 'Pejabat Kuwu Pelayangan', 'Kuwu', NULL, '0231-322900', '{NOMOR}/DS-PEL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(103, '3209100001', 'Bayalangu Kidul', 'Gegesik', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Bayalangu Kidul, Kec. Gegesik', 'Pejabat Kuwu Bayalangu Kidul', 'Kuwu', NULL, '0231-151561', '{NOMOR}/DS-BAY/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(104, '3209100002', 'Bayalangu Lor', 'Gegesik', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Bayalangu Lor, Kec. Gegesik', 'Pejabat Kuwu Bayalangu Lor', 'Kuwu', NULL, '0231-843151', '{NOMOR}/DS-BAY/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(105, '3209100003', 'Gegesik Kidul', 'Gegesik', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gegesik Kidul, Kec. Gegesik', 'Pejabat Kuwu Gegesik Kidul', 'Kuwu', NULL, '0231-819082', '{NOMOR}/DS-GEG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(106, '3209100004', 'Gegesik Kulon', 'Gegesik', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gegesik Kulon, Kec. Gegesik', 'Pejabat Kuwu Gegesik Kulon', 'Kuwu', NULL, '0231-813358', '{NOMOR}/DS-GEG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(107, '3209100005', 'Gegesik Lor', 'Gegesik', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gegesik Lor, Kec. Gegesik', 'Pejabat Kuwu Gegesik Lor', 'Kuwu', NULL, '0231-688470', '{NOMOR}/DS-GEG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(108, '3209100006', 'Gegesik Wetan', 'Gegesik', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gegesik Wetan, Kec. Gegesik', 'Pejabat Kuwu Gegesik Wetan', 'Kuwu', NULL, '0231-652379', '{NOMOR}/DS-GEG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(109, '3209100007', 'Jagapura Kidul', 'Gegesik', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Jagapura Kidul, Kec. Gegesik', 'Pejabat Kuwu Jagapura Kidul', 'Kuwu', NULL, '0231-185375', '{NOMOR}/DS-JAG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(110, '3209100008', 'Jagapura Kulon', 'Gegesik', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Jagapura Kulon, Kec. Gegesik', 'Pejabat Kuwu Jagapura Kulon', 'Kuwu', NULL, '0231-182599', '{NOMOR}/DS-JAG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(111, '3209100009', 'Jagapura Lor', 'Gegesik', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Jagapura Lor, Kec. Gegesik', 'Pejabat Kuwu Jagapura Lor', 'Kuwu', NULL, '0231-587036', '{NOMOR}/DS-JAG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(112, '3209100010', 'Jagapura Wetan', 'Gegesik', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Jagapura Wetan, Kec. Gegesik', 'Pejabat Kuwu Jagapura Wetan', 'Kuwu', NULL, '0231-694434', '{NOMOR}/DS-JAG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(113, '3209100011', 'Kedungdalem', 'Gegesik', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kedungdalem, Kec. Gegesik', 'Pejabat Kuwu Kedungdalem', 'Kuwu', NULL, '0231-556465', '{NOMOR}/DS-KED/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:33', '2026-11-04 07:16:33'),
(114, '3209100012', 'Panunggul', 'Gegesik', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Panunggul, Kec. Gegesik', 'Pejabat Kuwu Panunggul', 'Kuwu', NULL, '0231-755229', '{NOMOR}/DS-PAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(115, '3209100013', 'Sibubut', 'Gegesik', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sibubut, Kec. Gegesik', 'Pejabat Kuwu Sibubut', 'Kuwu', NULL, '0231-765478', '{NOMOR}/DS-SIB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(116, '3209100014', 'Slendra', 'Gegesik', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Slendra, Kec. Gegesik', 'Pejabat Kuwu Slendra', 'Kuwu', NULL, '0231-962759', '{NOMOR}/DS-SLE/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(117, '3209110001', 'Cikeusal', 'Gempol', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cikeusal, Kec. Gempol', 'Pejabat Kuwu Cikeusal', 'Kuwu', NULL, '0231-335703', '{NOMOR}/DS-CIK/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(118, '3209110002', 'Cupang', 'Gempol', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cupang, Kec. Gempol', 'Pejabat Kuwu Cupang', 'Kuwu', NULL, '0231-857730', '{NOMOR}/DS-CUP/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(119, '3209110003', 'Gempol', 'Gempol', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gempol, Kec. Gempol', 'Pejabat Kuwu Gempol', 'Kuwu', NULL, '0231-677198', '{NOMOR}/DS-GEM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(120, '3209110004', 'Kedungbunder', 'Gempol', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kedungbunder, Kec. Gempol', 'Pejabat Kuwu Kedungbunder', 'Kuwu', NULL, '0231-440790', '{NOMOR}/DS-KED/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(121, '3209110005', 'Kempek', 'Gempol', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kempek, Kec. Gempol', 'Pejabat Kuwu Kempek', 'Kuwu', NULL, '0231-276418', '{NOMOR}/DS-KEM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(122, '3209110006', 'Palimanan Barat', 'Gempol', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Palimanan Barat, Kec. Gempol', 'Pejabat Kuwu Palimanan Barat', 'Kuwu', NULL, '0231-864011', '{NOMOR}/DS-PAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(123, '3209110007', 'Walahar', 'Gempol', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Walahar, Kec. Gempol', 'Pejabat Kuwu Walahar', 'Kuwu', NULL, '0231-799728', '{NOMOR}/DS-WAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(124, '3209110008', 'Winong', 'Gempol', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Winong, Kec. Gempol', 'Pejabat Kuwu Winong', 'Kuwu', NULL, '0231-315489', '{NOMOR}/DS-WIN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(125, '3209120001', 'Durajaya', 'Greged', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Durajaya, Kec. Greged', 'Pejabat Kuwu Durajaya', 'Kuwu', NULL, '0231-183141', '{NOMOR}/DS-DUR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(126, '3209120002', 'Greged', 'Greged', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Greged, Kec. Greged', 'Pejabat Kuwu Greged', 'Kuwu', NULL, '0231-305143', '{NOMOR}/DS-GRE/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(127, '3209120003', 'Gumulunglebak', 'Greged', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gumulunglebak, Kec. Greged', 'Pejabat Kuwu Gumulunglebak', 'Kuwu', NULL, '0231-434334', '{NOMOR}/DS-GUM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(128, '3209120004', 'Gumulungtonggoh', 'Greged', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gumulungtonggoh, Kec. Greged', 'Pejabat Kuwu Gumulungtonggoh', 'Kuwu', NULL, '0231-854646', '{NOMOR}/DS-GUM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(129, '3209120005', 'Jatipancur', 'Greged', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Jatipancur, Kec. Greged', 'Pejabat Kuwu Jatipancur', 'Kuwu', NULL, '0231-394436', '{NOMOR}/DS-JAT/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(130, '3209120006', 'Kamarang', 'Greged', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kamarang, Kec. Greged', 'Pejabat Kuwu Kamarang', 'Kuwu', NULL, '0231-319068', '{NOMOR}/DS-KAM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(131, '3209120007', 'Kamarang Lebak', 'Greged', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kamarang Lebak, Kec. Greged', 'Pejabat Kuwu Kamarang Lebak', 'Kuwu', NULL, '0231-738147', '{NOMOR}/DS-KAM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(132, '3209120008', 'Lebakmekar', 'Greged', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Lebakmekar, Kec. Greged', 'Pejabat Kuwu Lebakmekar', 'Kuwu', NULL, '0231-150772', '{NOMOR}/DS-LEB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(133, '3209120009', 'Nanggela', 'Greged', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Nanggela, Kec. Greged', 'Pejabat Kuwu Nanggela', 'Kuwu', NULL, '0231-940077', '{NOMOR}/DS-NAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(134, '3209120010', 'Sindangkempeng', 'Greged', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sindangkempeng, Kec. Greged', 'Pejabat Kuwu Sindangkempeng', 'Kuwu', NULL, '0231-405986', '{NOMOR}/DS-SIN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(135, '3209130001', 'Adidharma', 'Gunungjati', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Adidharma, Kec. Gunungjati', 'Pejabat Kuwu Adidharma', 'Kuwu', NULL, '0231-188520', '{NOMOR}/DS-ADI/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(136, '3209130002', 'Astana', 'Gunungjati', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Astana, Kec. Gunungjati', 'Pejabat Kuwu Astana', 'Kuwu', NULL, '0231-704582', '{NOMOR}/DS-AST/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(137, '3209130003', 'Babadan', 'Gunungjati', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Babadan, Kec. Gunungjati', 'Pejabat Kuwu Babadan', 'Kuwu', NULL, '0231-294392', '{NOMOR}/DS-BAB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(138, '3209130004', 'Buyut', 'Gunungjati', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Buyut, Kec. Gunungjati', 'Pejabat Kuwu Buyut', 'Kuwu', NULL, '0231-815410', '{NOMOR}/DS-BUY/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(139, '3209130005', 'Grogol', 'Gunungjati', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Grogol, Kec. Gunungjati', 'Pejabat Kuwu Grogol', 'Kuwu', NULL, '0231-107778', '{NOMOR}/DS-GRO/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(140, '3209130006', 'Jadimulya', 'Gunungjati', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Jadimulya, Kec. Gunungjati', 'Pejabat Kuwu Jadimulya', 'Kuwu', NULL, '0231-116797', '{NOMOR}/DS-JAD/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(141, '3209130007', 'Jatimerta', 'Gunungjati', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Jatimerta, Kec. Gunungjati', 'Pejabat Kuwu Jatimerta', 'Kuwu', NULL, '0231-649293', '{NOMOR}/DS-JAT/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(142, '3209130008', 'Kalisapu', 'Gunungjati', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kalisapu, Kec. Gunungjati', 'Pejabat Kuwu Kalisapu', 'Kuwu', NULL, '0231-409365', '{NOMOR}/DS-KAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(143, '3209130009', 'Klayan', 'Gunungjati', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Klayan, Kec. Gunungjati', 'Pejabat Kuwu Klayan', 'Kuwu', NULL, '0231-231487', '{NOMOR}/DS-KLA/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(144, '3209130010', 'Mayung', 'Gunungjati', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Mayung, Kec. Gunungjati', 'Pejabat Kuwu Mayung', 'Kuwu', NULL, '0231-660385', '{NOMOR}/DS-MAY/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(145, '3209130011', 'Mertasinga', 'Gunungjati', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Mertasinga, Kec. Gunungjati', 'Pejabat Kuwu Mertasinga', 'Kuwu', NULL, '0231-571871', '{NOMOR}/DS-MER/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(146, '3209130012', 'Pasindangan', 'Gunungjati', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pasindangan, Kec. Gunungjati', 'Pejabat Kuwu Pasindangan', 'Kuwu', NULL, '0231-619291', '{NOMOR}/DS-PAS/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(147, '3209130013', 'Sambeng', 'Gunungjati', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sambeng, Kec. Gunungjati', 'Pejabat Kuwu Sambeng', 'Kuwu', NULL, '0231-534389', '{NOMOR}/DS-SAM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(148, '3209130014', 'Sirnabaya', 'Gunungjati', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sirnabaya, Kec. Gunungjati', 'Pejabat Kuwu Sirnabaya', 'Kuwu', NULL, '0231-327629', '{NOMOR}/DS-SIR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(149, '3209130015', 'Wanakaya', 'Gunungjati', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Wanakaya, Kec. Gunungjati', 'Pejabat Kuwu Wanakaya', 'Kuwu', NULL, '0231-496132', '{NOMOR}/DS-WAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(150, '3209140001', 'Bakung Kidul', 'Jamblang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Bakung Kidul, Kec. Jamblang', 'Pejabat Kuwu Bakung Kidul', 'Kuwu', NULL, '0231-576256', '{NOMOR}/DS-BAK/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(151, '3209140002', 'Bakung Lor', 'Jamblang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Bakung Lor, Kec. Jamblang', 'Pejabat Kuwu Bakung Lor', 'Kuwu', NULL, '0231-620651', '{NOMOR}/DS-BAK/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(152, '3209140003', 'Bojong Lor', 'Jamblang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Bojong Lor, Kec. Jamblang', 'Pejabat Kuwu Bojong Lor', 'Kuwu', NULL, '0231-496547', '{NOMOR}/DS-BOJ/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(153, '3209140004', 'Bojong Wetan', 'Jamblang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Bojong Wetan, Kec. Jamblang', 'Pejabat Kuwu Bojong Wetan', 'Kuwu', NULL, '0231-920160', '{NOMOR}/DS-BOJ/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(154, '3209140005', 'Jamblang', 'Jamblang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Jamblang, Kec. Jamblang', 'Pejabat Kuwu Jamblang', 'Kuwu', NULL, '0231-565583', '{NOMOR}/DS-JAM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(155, '3209140006', 'Orimalang', 'Jamblang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Orimalang, Kec. Jamblang', 'Pejabat Kuwu Orimalang', 'Kuwu', NULL, '0231-106681', '{NOMOR}/DS-ORI/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(156, '3209140007', 'Sitiwinangun', 'Jamblang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sitiwinangun, Kec. Jamblang', 'Pejabat Kuwu Sitiwinangun', 'Kuwu', NULL, '0231-620016', '{NOMOR}/DS-SIT/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(157, '3209140008', 'Wangunharja', 'Jamblang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Wangunharja, Kec. Jamblang', 'Pejabat Kuwu Wangunharja', 'Kuwu', NULL, '0231-584938', '{NOMOR}/DS-WAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(158, '3209150001', 'Guwa Kidul', 'Kaliwedi', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Guwa Kidul, Kec. Kaliwedi', 'Pejabat Kuwu Guwa Kidul', 'Kuwu', NULL, '0231-164961', '{NOMOR}/DS-GUW/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(159, '3209150002', 'Guwa Lor', 'Kaliwedi', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Guwa Lor, Kec. Kaliwedi', 'Pejabat Kuwu Guwa Lor', 'Kuwu', NULL, '0231-234470', '{NOMOR}/DS-GUW/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(160, '3209150003', 'Kalideres', 'Kaliwedi', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kalideres, Kec. Kaliwedi', 'Pejabat Kuwu Kalideres', 'Kuwu', NULL, '0231-258489', '{NOMOR}/DS-KAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(161, '3209150004', 'Kaliwedi Kidul', 'Kaliwedi', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kaliwedi Kidul, Kec. Kaliwedi', 'Pejabat Kuwu Kaliwedi Kidul', 'Kuwu', NULL, '0231-890055', '{NOMOR}/DS-KAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(162, '3209150005', 'Kaliwedi Lor', 'Kaliwedi', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kaliwedi Lor, Kec. Kaliwedi', 'Pejabat Kuwu Kaliwedi Lor', 'Kuwu', NULL, '0231-108356', '{NOMOR}/DS-KAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(163, '3209150006', 'Prajawinangun Kulon', 'Kaliwedi', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Prajawinangun Kulon, Kec. Kaliwedi', 'Pejabat Kuwu Prajawinangun Kulon', 'Kuwu', NULL, '0231-388614', '{NOMOR}/DS-PRA/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(164, '3209150007', 'Prajawinangun Wetan', 'Kaliwedi', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Prajawinangun Wetan, Kec. Kaliwedi', 'Pejabat Kuwu Prajawinangun Wetan', 'Kuwu', NULL, '0231-896295', '{NOMOR}/DS-PRA/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(165, '3209150008', 'Ujungsemi', 'Kaliwedi', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Ujungsemi, Kec. Kaliwedi', 'Pejabat Kuwu Ujungsemi', 'Kuwu', NULL, '0231-862459', '{NOMOR}/DS-UJU/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(166, '3209150009', 'Wargabinangun', 'Kaliwedi', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Wargabinangun, Kec. Kaliwedi', 'Pejabat Kuwu Wargabinangun', 'Kuwu', NULL, '0231-194963', '{NOMOR}/DS-WAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(167, '3209160001', 'Bungko', 'Kapetakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Bungko, Kec. Kapetakan', 'Pejabat Kuwu Bungko', 'Kuwu', NULL, '0231-793155', '{NOMOR}/DS-BUN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(168, '3209160002', 'Bungko Lor', 'Kapetakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Bungko Lor, Kec. Kapetakan', 'Pejabat Kuwu Bungko Lor', 'Kuwu', NULL, '0231-348190', '{NOMOR}/DS-BUN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(169, '3209160003', 'Dukuh', 'Kapetakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Dukuh, Kec. Kapetakan', 'Pejabat Kuwu Dukuh', 'Kuwu', NULL, '0231-652405', '{NOMOR}/DS-DUK/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(170, '3209160004', 'Grogol', 'Kapetakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Grogol, Kec. Kapetakan', 'Pejabat Kuwu Grogol', 'Kuwu', NULL, '0231-841029', '{NOMOR}/DS-GRO/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(171, '3209160005', 'Kapetakan', 'Kapetakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kapetakan, Kec. Kapetakan', 'Pejabat Kuwu Kapetakan', 'Kuwu', NULL, '0231-868600', '{NOMOR}/DS-KAP/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(172, '3209160006', 'Karangkendal', 'Kapetakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Karangkendal, Kec. Kapetakan', 'Pejabat Kuwu Karangkendal', 'Kuwu', NULL, '0231-356967', '{NOMOR}/DS-KAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(173, '3209160007', 'Kertasura', 'Kapetakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kertasura, Kec. Kapetakan', 'Pejabat Kuwu Kertasura', 'Kuwu', NULL, '0231-983653', '{NOMOR}/DS-KER/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(174, '3209160008', 'Pegagan Kidul', 'Kapetakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pegagan Kidul, Kec. Kapetakan', 'Pejabat Kuwu Pegagan Kidul', 'Kuwu', NULL, '0231-150321', '{NOMOR}/DS-PEG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(175, '3209160009', 'Pegagan Lor', 'Kapetakan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pegagan Lor, Kec. Kapetakan', 'Pejabat Kuwu Pegagan Lor', 'Kuwu', NULL, '0231-337825', '{NOMOR}/DS-PEG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(176, '3209170001', 'Kalimeang', 'Karangsembung', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kalimeang, Kec. Karangsembung', 'Pejabat Kuwu Kalimeang', 'Kuwu', NULL, '0231-602781', '{NOMOR}/DS-KAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(177, '3209170002', 'Karangmalang', 'Karangsembung', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Karangmalang, Kec. Karangsembung', 'Pejabat Kuwu Karangmalang', 'Kuwu', NULL, '0231-388804', '{NOMOR}/DS-KAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(178, '3209170003', 'Karangmekar', 'Karangsembung', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Karangmekar, Kec. Karangsembung', 'Pejabat Kuwu Karangmekar', 'Kuwu', NULL, '0231-857243', '{NOMOR}/DS-KAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(179, '3209170004', 'Karangsembung', 'Karangsembung', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Karangsembung, Kec. Karangsembung', 'Pejabat Kuwu Karangsembung', 'Kuwu', NULL, '0231-599090', '{NOMOR}/DS-KAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(180, '3209170005', 'Karangsuwung', 'Karangsembung', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Karangsuwung, Kec. Karangsembung', 'Pejabat Kuwu Karangsuwung', 'Kuwu', NULL, '0231-254079', '{NOMOR}/DS-KAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(181, '3209170006', 'Karangtengah', 'Karangsembung', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Karangtengah, Kec. Karangsembung', 'Pejabat Kuwu Karangtengah', 'Kuwu', NULL, '0231-990240', '{NOMOR}/DS-KAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(182, '3209170007', 'Kubangkarang', 'Karangsembung', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kubangkarang, Kec. Karangsembung', 'Pejabat Kuwu Kubangkarang', 'Kuwu', NULL, '0231-563331', '{NOMOR}/DS-KUB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(183, '3209170008', 'Tambelang', 'Karangsembung', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Tambelang, Kec. Karangsembung', 'Pejabat Kuwu Tambelang', 'Kuwu', NULL, '0231-580210', '{NOMOR}/DS-TAM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(184, '3209180001', 'Blender', 'Karangwareng', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Blender, Kec. Karangwareng', 'Pejabat Kuwu Blender', 'Kuwu', NULL, '0231-245470', '{NOMOR}/DS-BLE/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(185, '3209180002', 'Jatipiring', 'Karangwareng', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Jatipiring, Kec. Karangwareng', 'Pejabat Kuwu Jatipiring', 'Kuwu', NULL, '0231-654481', '{NOMOR}/DS-JAT/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(186, '3209180003', 'Karanganyar', 'Karangwareng', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Karanganyar, Kec. Karangwareng', 'Pejabat Kuwu Karanganyar', 'Kuwu', NULL, '0231-390229', '{NOMOR}/DS-KAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(187, '3209180004', 'Karangasem', 'Karangwareng', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Karangasem, Kec. Karangwareng', 'Pejabat Kuwu Karangasem', 'Kuwu', NULL, '0231-360753', '{NOMOR}/DS-KAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(188, '3209180005', 'Karangwangi', 'Karangwareng', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Karangwangi, Kec. Karangwareng', 'Pejabat Kuwu Karangwangi', 'Kuwu', NULL, '0231-875704', '{NOMOR}/DS-KAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(189, '3209180006', 'Karangwareng', 'Karangwareng', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Karangwareng, Kec. Karangwareng', 'Pejabat Kuwu Karangwareng', 'Kuwu', NULL, '0231-309195', '{NOMOR}/DS-KAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34');
INSERT INTO `desa_kelurahans` (`id`, `kode_desa`, `nama_desa`, `kecamatan`, `kabupaten`, `provinsi`, `alamat_kantor`, `nama_kuwu_lurah`, `jabatan_pejabat`, `nip_pejabat`, `telepon_kantor`, `format_nomor_surat`, `nomor_surat_terakhir`, `is_active`, `created_at`, `updated_at`) VALUES
(190, '3209180007', 'Kubangdeleg', 'Karangwareng', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kubangdeleg, Kec. Karangwareng', 'Pejabat Kuwu Kubangdeleg', 'Kuwu', NULL, '0231-859769', '{NOMOR}/DS-KUB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(191, '3209180008', 'Seuseupan', 'Karangwareng', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Seuseupan, Kec. Karangwareng', 'Pejabat Kuwu Seuseupan', 'Kuwu', NULL, '0231-256962', '{NOMOR}/DS-SEU/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(192, '3209180009', 'Sumurkondang', 'Karangwareng', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sumurkondang, Kec. Karangwareng', 'Pejabat Kuwu Sumurkondang', 'Kuwu', NULL, '0231-610852', '{NOMOR}/DS-SUM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(193, '3209190001', 'Kalikoa', 'Kedawung', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kalikoa, Kec. Kedawung', 'Pejabat Kuwu Kalikoa', 'Kuwu', NULL, '0231-162399', '{NOMOR}/DS-KAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(194, '3209190002', 'Kedawung', 'Kedawung', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kedawung, Kec. Kedawung', 'Pejabat Kuwu Kedawung', 'Kuwu', NULL, '0231-684137', '{NOMOR}/DS-KED/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(195, '3209190003', 'Kedungdawa', 'Kedawung', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kedungdawa, Kec. Kedawung', 'Pejabat Kuwu Kedungdawa', 'Kuwu', NULL, '0231-818239', '{NOMOR}/DS-KED/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(196, '3209190004', 'Kedungjaya', 'Kedawung', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kedungjaya, Kec. Kedawung', 'Pejabat Kuwu Kedungjaya', 'Kuwu', NULL, '0231-179732', '{NOMOR}/DS-KED/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(197, '3209190005', 'Kertawinangun', 'Kedawung', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kertawinangun, Kec. Kedawung', 'Pejabat Kuwu Kertawinangun', 'Kuwu', NULL, '0231-925877', '{NOMOR}/DS-KER/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(198, '3209190006', 'Pilangsari', 'Kedawung', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pilangsari, Kec. Kedawung', 'Pejabat Kuwu Pilangsari', 'Kuwu', NULL, '0231-959802', '{NOMOR}/DS-PIL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(199, '3209190007', 'Sutawinangun', 'Kedawung', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sutawinangun, Kec. Kedawung', 'Pejabat Kuwu Sutawinangun', 'Kuwu', NULL, '0231-323594', '{NOMOR}/DS-SUT/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(200, '3209190008', 'Tuk', 'Kedawung', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Tuk, Kec. Kedawung', 'Pejabat Kuwu Tuk', 'Kuwu', NULL, '0231-520305', '{NOMOR}/DS-TUK/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(201, '3209200001', 'Bangodua', 'Klangenan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Bangodua, Kec. Klangenan', 'Pejabat Kuwu Bangodua', 'Kuwu', NULL, '0231-140312', '{NOMOR}/DS-BAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(202, '3209200002', 'Danawinangun', 'Klangenan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Danawinangun, Kec. Klangenan', 'Pejabat Kuwu Danawinangun', 'Kuwu', NULL, '0231-861413', '{NOMOR}/DS-DAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(203, '3209200003', 'Jemaras Kidul', 'Klangenan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Jemaras Kidul, Kec. Klangenan', 'Pejabat Kuwu Jemaras Kidul', 'Kuwu', NULL, '0231-484215', '{NOMOR}/DS-JEM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(204, '3209200004', 'Jemaras Lor', 'Klangenan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Jemaras Lor, Kec. Klangenan', 'Pejabat Kuwu Jemaras Lor', 'Kuwu', NULL, '0231-810021', '{NOMOR}/DS-JEM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(205, '3209200005', 'Klangenan', 'Klangenan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Klangenan, Kec. Klangenan', 'Pejabat Kuwu Klangenan', 'Kuwu', NULL, '0231-512506', '{NOMOR}/DS-KLA/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(206, '3209200006', 'Kreyo', 'Klangenan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kreyo, Kec. Klangenan', 'Pejabat Kuwu Kreyo', 'Kuwu', NULL, '0231-479458', '{NOMOR}/DS-KRE/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(207, '3209200007', 'Pekantingan', 'Klangenan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pekantingan, Kec. Klangenan', 'Pejabat Kuwu Pekantingan', 'Kuwu', NULL, '0231-702398', '{NOMOR}/DS-PEK/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(208, '3209200008', 'Serang', 'Klangenan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Serang, Kec. Klangenan', 'Pejabat Kuwu Serang', 'Kuwu', NULL, '0231-673418', '{NOMOR}/DS-SER/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(209, '3209200009', 'Slangit', 'Klangenan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Slangit, Kec. Klangenan', 'Pejabat Kuwu Slangit', 'Kuwu', NULL, '0231-955707', '{NOMOR}/DS-SLA/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(210, '3209210001', 'Asem', 'Lemahabang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Asem, Kec. Lemahabang', 'Pejabat Kuwu Asem', 'Kuwu', NULL, '0231-296881', '{NOMOR}/DS-ASE/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(211, '3209210002', 'Belawa', 'Lemahabang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Belawa, Kec. Lemahabang', 'Pejabat Kuwu Belawa', 'Kuwu', NULL, '0231-111630', '{NOMOR}/DS-BEL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(212, '3209210003', 'Cipeujeuh Kulon', 'Lemahabang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cipeujeuh Kulon, Kec. Lemahabang', 'Pejabat Kuwu Cipeujeuh Kulon', 'Kuwu', NULL, '0231-849714', '{NOMOR}/DS-CIP/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:34', '2026-11-04 07:16:34'),
(213, '3209210004', 'Cipeujeuh Wetan', 'Lemahabang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cipeujeuh Wetan, Kec. Lemahabang', 'Pejabat Kuwu Cipeujeuh Wetan', 'Kuwu', NULL, '0231-221840', '{NOMOR}/DS-CIP/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(214, '3209210005', 'Lemahabang', 'Lemahabang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Lemahabang, Kec. Lemahabang', 'Pejabat Kuwu Lemahabang', 'Kuwu', NULL, '0231-420728', '{NOMOR}/DS-LEM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(215, '3209210006', 'Lemahabang Kulon', 'Lemahabang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Lemahabang Kulon, Kec. Lemahabang', 'Pejabat Kuwu Lemahabang Kulon', 'Kuwu', NULL, '0231-847826', '{NOMOR}/DS-LEM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(216, '3209210007', 'Leuwidingding', 'Lemahabang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Leuwidingding, Kec. Lemahabang', 'Pejabat Kuwu Leuwidingding', 'Kuwu', NULL, '0231-357873', '{NOMOR}/DS-LEU/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(217, '3209210008', 'Picungpugur', 'Lemahabang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Picungpugur, Kec. Lemahabang', 'Pejabat Kuwu Picungpugur', 'Kuwu', NULL, '0231-529823', '{NOMOR}/DS-PIC/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(218, '3209210009', 'Sarajaya', 'Lemahabang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sarajaya, Kec. Lemahabang', 'Pejabat Kuwu Sarajaya', 'Kuwu', NULL, '0231-681414', '{NOMOR}/DS-SAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(219, '3209210010', 'Sigong', 'Lemahabang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sigong, Kec. Lemahabang', 'Pejabat Kuwu Sigong', 'Kuwu', NULL, '0231-596381', '{NOMOR}/DS-SIG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(220, '3209210011', 'Sindanglaut', 'Lemahabang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sindanglaut, Kec. Lemahabang', 'Pejabat Kuwu Sindanglaut', 'Kuwu', NULL, '0231-627264', '{NOMOR}/DS-SIN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(221, '3209210012', 'Tuk Karangsuwung', 'Lemahabang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Tuk Karangsuwung, Kec. Lemahabang', 'Pejabat Kuwu Tuk Karangsuwung', 'Kuwu', NULL, '0231-689350', '{NOMOR}/DS-TUK/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(222, '3209210013', 'Wangkelang', 'Lemahabang', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Wangkelang, Kec. Lemahabang', 'Pejabat Kuwu Wangkelang', 'Kuwu', NULL, '0231-624529', '{NOMOR}/DS-WAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(223, '3209220001', 'Ambulu', 'Losari', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Ambulu, Kec. Losari', 'Pejabat Kuwu Ambulu', 'Kuwu', NULL, '0231-616288', '{NOMOR}/DS-AMB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(224, '3209220002', 'Astanalanggar', 'Losari', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Astanalanggar, Kec. Losari', 'Pejabat Kuwu Astanalanggar', 'Kuwu', NULL, '0231-456581', '{NOMOR}/DS-AST/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(225, '3209220003', 'Barisan', 'Losari', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Barisan, Kec. Losari', 'Pejabat Kuwu Barisan', 'Kuwu', NULL, '0231-922736', '{NOMOR}/DS-BAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(226, '3209220004', 'Kalirahayu', 'Losari', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kalirahayu, Kec. Losari', 'Pejabat Kuwu Kalirahayu', 'Kuwu', NULL, '0231-193202', '{NOMOR}/DS-KAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(227, '3209220005', 'Kalisari', 'Losari', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kalisari, Kec. Losari', 'Pejabat Kuwu Kalisari', 'Kuwu', NULL, '0231-297422', '{NOMOR}/DS-KAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(228, '3209220006', 'Losari Kidul', 'Losari', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Losari Kidul, Kec. Losari', 'Pejabat Kuwu Losari Kidul', 'Kuwu', NULL, '0231-764424', '{NOMOR}/DS-LOS/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(229, '3209220007', 'Losari Lor', 'Losari', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Losari Lor, Kec. Losari', 'Pejabat Kuwu Losari Lor', 'Kuwu', NULL, '0231-624830', '{NOMOR}/DS-LOS/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(230, '3209220008', 'Mulyasari', 'Losari', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Mulyasari, Kec. Losari', 'Pejabat Kuwu Mulyasari', 'Kuwu', NULL, '0231-554588', '{NOMOR}/DS-MUL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(231, '3209220009', 'Panggangsari', 'Losari', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Panggangsari, Kec. Losari', 'Pejabat Kuwu Panggangsari', 'Kuwu', NULL, '0231-131566', '{NOMOR}/DS-PAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(232, '3209220010', 'Tawangsari', 'Losari', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Tawangsari, Kec. Losari', 'Pejabat Kuwu Tawangsari', 'Kuwu', NULL, '0231-988286', '{NOMOR}/DS-TAW/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(233, '3209230001', 'Bandengan', 'Mundu', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Bandengan, Kec. Mundu', 'Pejabat Kuwu Bandengan', 'Kuwu', NULL, '0231-595947', '{NOMOR}/DS-BAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(234, '3209230002', 'Banjarwangunan', 'Mundu', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Banjarwangunan, Kec. Mundu', 'Pejabat Kuwu Banjarwangunan', 'Kuwu', NULL, '0231-558659', '{NOMOR}/DS-BAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(235, '3209230003', 'Citemu', 'Mundu', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Citemu, Kec. Mundu', 'Pejabat Kuwu Citemu', 'Kuwu', NULL, '0231-760804', '{NOMOR}/DS-CIT/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(236, '3209230004', 'Luwung', 'Mundu', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Luwung, Kec. Mundu', 'Pejabat Kuwu Luwung', 'Kuwu', NULL, '0231-600814', '{NOMOR}/DS-LUW/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(237, '3209230005', 'Mundumesigit', 'Mundu', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Mundumesigit, Kec. Mundu', 'Pejabat Kuwu Mundumesigit', 'Kuwu', NULL, '0231-919888', '{NOMOR}/DS-MUN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(238, '3209230006', 'Mundupesisir', 'Mundu', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Mundupesisir, Kec. Mundu', 'Pejabat Kuwu Mundupesisir', 'Kuwu', NULL, '0231-612915', '{NOMOR}/DS-MUN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(239, '3209230007', 'Pamengkang', 'Mundu', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pamengkang, Kec. Mundu', 'Pejabat Kuwu Pamengkang', 'Kuwu', NULL, '0231-211650', '{NOMOR}/DS-PAM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(240, '3209230008', 'Penpen', 'Mundu', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Penpen, Kec. Mundu', 'Pejabat Kuwu Penpen', 'Kuwu', NULL, '0231-554150', '{NOMOR}/DS-PEN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(241, '3209230009', 'Setupatok', 'Mundu', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Setupatok, Kec. Mundu', 'Pejabat Kuwu Setupatok', 'Kuwu', NULL, '0231-969256', '{NOMOR}/DS-SET/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(242, '3209230010', 'Sinarancang', 'Mundu', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sinarancang, Kec. Mundu', 'Pejabat Kuwu Sinarancang', 'Kuwu', NULL, '0231-109401', '{NOMOR}/DS-SIN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(243, '3209230011', 'Suci', 'Mundu', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Suci, Kec. Mundu', 'Pejabat Kuwu Suci', 'Kuwu', NULL, '0231-368632', '{NOMOR}/DS-SUC/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(244, '3209230012', 'Waruduwur', 'Mundu', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Waruduwur, Kec. Mundu', 'Pejabat Kuwu Waruduwur', 'Kuwu', NULL, '0231-896551', '{NOMOR}/DS-WAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(245, '3209240001', 'Babakan Losari', 'Pabedilan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Babakan Losari, Kec. Pabedilan', 'Pejabat Kuwu Babakan Losari', 'Kuwu', NULL, '0231-824042', '{NOMOR}/DS-BAB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(246, '3209240002', 'Babakan Losari Lor', 'Pabedilan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Babakan Losari Lor, Kec. Pabedilan', 'Pejabat Kuwu Babakan Losari Lor', 'Kuwu', NULL, '0231-813668', '{NOMOR}/DS-BAB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(247, '3209240003', 'Dukuhwidara', 'Pabedilan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Dukuhwidara, Kec. Pabedilan', 'Pejabat Kuwu Dukuhwidara', 'Kuwu', NULL, '0231-980031', '{NOMOR}/DS-DUK/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(248, '3209240004', 'Kalibuntu', 'Pabedilan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kalibuntu, Kec. Pabedilan', 'Pejabat Kuwu Kalibuntu', 'Kuwu', NULL, '0231-303850', '{NOMOR}/DS-KAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(249, '3209240005', 'Kalimukti', 'Pabedilan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kalimukti, Kec. Pabedilan', 'Pejabat Kuwu Kalimukti', 'Kuwu', NULL, '0231-402435', '{NOMOR}/DS-KAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(250, '3209240006', 'Pabedilan Kaler', 'Pabedilan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pabedilan Kaler, Kec. Pabedilan', 'Pejabat Kuwu Pabedilan Kaler', 'Kuwu', NULL, '0231-496836', '{NOMOR}/DS-PAB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(251, '3209240007', 'Pabedilan Kidul', 'Pabedilan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pabedilan Kidul, Kec. Pabedilan', 'Pejabat Kuwu Pabedilan Kidul', 'Kuwu', NULL, '0231-967150', '{NOMOR}/DS-PAB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(252, '3209240008', 'Pabedilan Kulon', 'Pabedilan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pabedilan Kulon, Kec. Pabedilan', 'Pejabat Kuwu Pabedilan Kulon', 'Kuwu', NULL, '0231-101231', '{NOMOR}/DS-PAB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(253, '3209240009', 'Pabedilan Wetan', 'Pabedilan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pabedilan Wetan, Kec. Pabedilan', 'Pejabat Kuwu Pabedilan Wetan', 'Kuwu', NULL, '0231-149630', '{NOMOR}/DS-PAB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(254, '3209240010', 'Pasuruan', 'Pabedilan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pasuruan, Kec. Pabedilan', 'Pejabat Kuwu Pasuruan', 'Kuwu', NULL, '0231-733483', '{NOMOR}/DS-PAS/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(255, '3209240011', 'Sidaresmi', 'Pabedilan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sidaresmi, Kec. Pabedilan', 'Pejabat Kuwu Sidaresmi', 'Kuwu', NULL, '0231-656688', '{NOMOR}/DS-SID/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(256, '3209240012', 'Silihasih', 'Pabedilan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Silihasih, Kec. Pabedilan', 'Pejabat Kuwu Silihasih', 'Kuwu', NULL, '0231-227075', '{NOMOR}/DS-SIL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(257, '3209240013', 'Tersana', 'Pabedilan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Tersana, Kec. Pabedilan', 'Pejabat Kuwu Tersana', 'Kuwu', NULL, '0231-792317', '{NOMOR}/DS-TER/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(258, '3209250001', 'Hulubanteng', 'Pabuaran', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Hulubanteng, Kec. Pabuaran', 'Pejabat Kuwu Hulubanteng', 'Kuwu', NULL, '0231-995728', '{NOMOR}/DS-HUL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(259, '3209250002', 'Hulubanteng Lor', 'Pabuaran', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Hulubanteng Lor, Kec. Pabuaran', 'Pejabat Kuwu Hulubanteng Lor', 'Kuwu', NULL, '0231-503223', '{NOMOR}/DS-HUL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(260, '3209250003', 'Jatirenggang', 'Pabuaran', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Jatirenggang, Kec. Pabuaran', 'Pejabat Kuwu Jatirenggang', 'Kuwu', NULL, '0231-370056', '{NOMOR}/DS-JAT/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(261, '3209250004', 'Pabuaran Kidul', 'Pabuaran', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pabuaran Kidul, Kec. Pabuaran', 'Pejabat Kuwu Pabuaran Kidul', 'Kuwu', NULL, '0231-272986', '{NOMOR}/DS-PAB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(262, '3209250005', 'Pabuaran Lor', 'Pabuaran', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pabuaran Lor, Kec. Pabuaran', 'Pejabat Kuwu Pabuaran Lor', 'Kuwu', NULL, '0231-318206', '{NOMOR}/DS-PAB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(263, '3209250006', 'Pabuaran Wetan', 'Pabuaran', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pabuaran Wetan, Kec. Pabuaran', 'Pejabat Kuwu Pabuaran Wetan', 'Kuwu', NULL, '0231-198661', '{NOMOR}/DS-PAB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(264, '3209250007', 'Sukadana', 'Pabuaran', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sukadana, Kec. Pabuaran', 'Pejabat Kuwu Sukadana', 'Kuwu', NULL, '0231-113481', '{NOMOR}/DS-SUK/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(265, '3209260001', 'Balerante', 'Palimanan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Balerante, Kec. Palimanan', 'Pejabat Kuwu Balerante', 'Kuwu', NULL, '0231-694431', '{NOMOR}/DS-BAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(266, '3209260002', 'Beberan', 'Palimanan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Beberan, Kec. Palimanan', 'Pejabat Kuwu Beberan', 'Kuwu', NULL, '0231-635148', '{NOMOR}/DS-BEB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(267, '3209260003', 'Cengkuang', 'Palimanan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cengkuang, Kec. Palimanan', 'Pejabat Kuwu Cengkuang', 'Kuwu', NULL, '0231-435018', '{NOMOR}/DS-CEN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(268, '3209260004', 'Ciawi', 'Palimanan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Ciawi, Kec. Palimanan', 'Pejabat Kuwu Ciawi', 'Kuwu', NULL, '0231-767238', '{NOMOR}/DS-CIA/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(269, '3209260005', 'Cilukrak', 'Palimanan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cilukrak, Kec. Palimanan', 'Pejabat Kuwu Cilukrak', 'Kuwu', NULL, '0231-635081', '{NOMOR}/DS-CIL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(270, '3209260006', 'Kepuh', 'Palimanan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kepuh, Kec. Palimanan', 'Pejabat Kuwu Kepuh', 'Kuwu', NULL, '0231-249670', '{NOMOR}/DS-KEP/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(271, '3209260007', 'Lungbenda', 'Palimanan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Lungbenda, Kec. Palimanan', 'Pejabat Kuwu Lungbenda', 'Kuwu', NULL, '0231-723632', '{NOMOR}/DS-LUN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(272, '3209260008', 'Palimanan Timur', 'Palimanan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Palimanan Timur, Kec. Palimanan', 'Pejabat Kuwu Palimanan Timur', 'Kuwu', NULL, '0231-528804', '{NOMOR}/DS-PAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(273, '3209260009', 'Panongan', 'Palimanan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Panongan, Kec. Palimanan', 'Pejabat Kuwu Panongan', 'Kuwu', NULL, '0231-395922', '{NOMOR}/DS-PAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(274, '3209260010', 'Pegagan', 'Palimanan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pegagan, Kec. Palimanan', 'Pejabat Kuwu Pegagan', 'Kuwu', NULL, '0231-109134', '{NOMOR}/DS-PEG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(275, '3209260011', 'Semplo', 'Palimanan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Semplo, Kec. Palimanan', 'Pejabat Kuwu Semplo', 'Kuwu', NULL, '0231-118509', '{NOMOR}/DS-SEM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(276, '3209260012', 'Tegalkarang', 'Palimanan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Tegalkarang, Kec. Palimanan', 'Pejabat Kuwu Tegalkarang', 'Kuwu', NULL, '0231-413114', '{NOMOR}/DS-TEG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(277, '3209270001', 'Astanamukti', 'Pangenan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Astanamukti, Kec. Pangenan', 'Pejabat Kuwu Astanamukti', 'Kuwu', NULL, '0231-586195', '{NOMOR}/DS-AST/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(278, '3209270002', 'Bendungan', 'Pangenan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Bendungan, Kec. Pangenan', 'Pejabat Kuwu Bendungan', 'Kuwu', NULL, '0231-963015', '{NOMOR}/DS-BEN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(279, '3209270003', 'Beringin', 'Pangenan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Beringin, Kec. Pangenan', 'Pejabat Kuwu Beringin', 'Kuwu', NULL, '0231-980888', '{NOMOR}/DS-BER/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(280, '3209270004', 'Ender', 'Pangenan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Ender, Kec. Pangenan', 'Pejabat Kuwu Ender', 'Kuwu', NULL, '0231-727540', '{NOMOR}/DS-END/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(281, '3209270005', 'Getrakmoyan', 'Pangenan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Getrakmoyan, Kec. Pangenan', 'Pejabat Kuwu Getrakmoyan', 'Kuwu', NULL, '0231-683698', '{NOMOR}/DS-GET/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(282, '3209270006', 'Japura Lor', 'Pangenan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Japura Lor, Kec. Pangenan', 'Pejabat Kuwu Japura Lor', 'Kuwu', NULL, '0231-774583', '{NOMOR}/DS-JAP/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(283, '3209270007', 'Pangarengan', 'Pangenan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pangarengan, Kec. Pangenan', 'Pejabat Kuwu Pangarengan', 'Kuwu', NULL, '0231-535455', '{NOMOR}/DS-PAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(284, '3209270008', 'Pangenan', 'Pangenan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pangenan, Kec. Pangenan', 'Pejabat Kuwu Pangenan', 'Kuwu', NULL, '0231-407217', '{NOMOR}/DS-PAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(285, '3209270009', 'Rawaurip', 'Pangenan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Rawaurip, Kec. Pangenan', 'Pejabat Kuwu Rawaurip', 'Kuwu', NULL, '0231-430312', '{NOMOR}/DS-RAW/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(286, '3209280001', 'Gujeg', 'Panguragan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gujeg, Kec. Panguragan', 'Pejabat Kuwu Gujeg', 'Kuwu', NULL, '0231-406504', '{NOMOR}/DS-GUJ/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(287, '3209280002', 'Kalianyar', 'Panguragan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kalianyar, Kec. Panguragan', 'Pejabat Kuwu Kalianyar', 'Kuwu', NULL, '0231-141705', '{NOMOR}/DS-KAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(288, '3209280003', 'Karanganyar', 'Panguragan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Karanganyar, Kec. Panguragan', 'Pejabat Kuwu Karanganyar', 'Kuwu', NULL, '0231-393961', '{NOMOR}/DS-KAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(289, '3209280004', 'Kroya', 'Panguragan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kroya, Kec. Panguragan', 'Pejabat Kuwu Kroya', 'Kuwu', NULL, '0231-832740', '{NOMOR}/DS-KRO/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(290, '3209280005', 'Lemahtamba', 'Panguragan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Lemahtamba, Kec. Panguragan', 'Pejabat Kuwu Lemahtamba', 'Kuwu', NULL, '0231-450747', '{NOMOR}/DS-LEM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(291, '3209280006', 'Panguragan', 'Panguragan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Panguragan, Kec. Panguragan', 'Pejabat Kuwu Panguragan', 'Kuwu', NULL, '0231-502399', '{NOMOR}/DS-PAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(292, '3209280007', 'Panguragan Kulon', 'Panguragan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Panguragan Kulon, Kec. Panguragan', 'Pejabat Kuwu Panguragan Kulon', 'Kuwu', NULL, '0231-928644', '{NOMOR}/DS-PAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(293, '3209280008', 'Panguragan Lor', 'Panguragan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Panguragan Lor, Kec. Panguragan', 'Pejabat Kuwu Panguragan Lor', 'Kuwu', NULL, '0231-923484', '{NOMOR}/DS-PAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(294, '3209280009', 'Panguragan Wetan', 'Panguragan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Panguragan Wetan, Kec. Panguragan', 'Pejabat Kuwu Panguragan Wetan', 'Kuwu', NULL, '0231-356108', '{NOMOR}/DS-PAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(295, '3209290001', 'Cigobang', 'Pasaleman', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cigobang, Kec. Pasaleman', 'Pejabat Kuwu Cigobang', 'Kuwu', NULL, '0231-625195', '{NOMOR}/DS-CIG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(296, '3209290002', 'Cigobangwangi', 'Pasaleman', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cigobangwangi, Kec. Pasaleman', 'Pejabat Kuwu Cigobangwangi', 'Kuwu', NULL, '0231-905778', '{NOMOR}/DS-CIG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(297, '3209290003', 'Cilengkrang', 'Pasaleman', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cilengkrang, Kec. Pasaleman', 'Pejabat Kuwu Cilengkrang', 'Kuwu', NULL, '0231-168593', '{NOMOR}/DS-CIL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(298, '3209290004', 'Cilengkranggirang', 'Pasaleman', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cilengkranggirang, Kec. Pasaleman', 'Pejabat Kuwu Cilengkranggirang', 'Kuwu', NULL, '0231-852643', '{NOMOR}/DS-CIL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(299, '3209290005', 'Pasaleman', 'Pasaleman', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pasaleman, Kec. Pasaleman', 'Pejabat Kuwu Pasaleman', 'Kuwu', NULL, '0231-483756', '{NOMOR}/DS-PAS/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(300, '3209290006', 'Tanjunganom', 'Pasaleman', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Tanjunganom, Kec. Pasaleman', 'Pejabat Kuwu Tanjunganom', 'Kuwu', NULL, '0231-949390', '{NOMOR}/DS-TAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(301, '3209290007', 'Tonjong', 'Pasaleman', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Tonjong, Kec. Pasaleman', 'Pejabat Kuwu Tonjong', 'Kuwu', NULL, '0231-409540', '{NOMOR}/DS-TON/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(302, '3209300001', 'Cangkring', 'Plered', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cangkring, Kec. Plered', 'Pejabat Kuwu Cangkring', 'Kuwu', NULL, '0231-924570', '{NOMOR}/DS-CAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(303, '3209300002', 'Gamel', 'Plered', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gamel, Kec. Plered', 'Pejabat Kuwu Gamel', 'Kuwu', NULL, '0231-502452', '{NOMOR}/DS-GAM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(304, '3209300003', 'Kaliwulu', 'Plered', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kaliwulu, Kec. Plered', 'Pejabat Kuwu Kaliwulu', 'Kuwu', NULL, '0231-261335', '{NOMOR}/DS-KAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(305, '3209300004', 'Panembahan', 'Plered', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Panembahan, Kec. Plered', 'Pejabat Kuwu Panembahan', 'Kuwu', NULL, '0231-349043', '{NOMOR}/DS-PAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(306, '3209300005', 'Pangkalan', 'Plered', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pangkalan, Kec. Plered', 'Pejabat Kuwu Pangkalan', 'Kuwu', NULL, '0231-805289', '{NOMOR}/DS-PAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(307, '3209300006', 'Sarabau', 'Plered', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sarabau, Kec. Plered', 'Pejabat Kuwu Sarabau', 'Kuwu', NULL, '0231-916214', '{NOMOR}/DS-SAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:35', '2026-11-04 07:16:35'),
(308, '3209300007', 'Tegalsari', 'Plered', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Tegalsari, Kec. Plered', 'Pejabat Kuwu Tegalsari', 'Kuwu', NULL, '0231-982624', '{NOMOR}/DS-TEG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(309, '3209300008', 'Trusmi Kulon', 'Plered', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Trusmi Kulon, Kec. Plered', 'Pejabat Kuwu Trusmi Kulon', 'Kuwu', NULL, '0231-424570', '{NOMOR}/DS-TRU/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(310, '3209300009', 'Trusmi Wetan', 'Plered', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Trusmi Wetan, Kec. Plered', 'Pejabat Kuwu Trusmi Wetan', 'Kuwu', NULL, '0231-456401', '{NOMOR}/DS-TRU/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(311, '3209300010', 'Wotgali', 'Plered', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Wotgali, Kec. Plered', 'Pejabat Kuwu Wotgali', 'Kuwu', NULL, '0231-125839', '{NOMOR}/DS-WOT/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(312, '3209310001', 'Bodelor', 'Plumbon', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Bodelor, Kec. Plumbon', 'Pejabat Kuwu Bodelor', 'Kuwu', NULL, '0231-245263', '{NOMOR}/DS-BOD/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(313, '3209310002', 'Bodesari', 'Plumbon', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Bodesari, Kec. Plumbon', 'Pejabat Kuwu Bodesari', 'Kuwu', NULL, '0231-591621', '{NOMOR}/DS-BOD/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(314, '3209310003', 'Cempaka', 'Plumbon', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cempaka, Kec. Plumbon', 'Pejabat Kuwu Cempaka', 'Kuwu', NULL, '0231-934743', '{NOMOR}/DS-CEM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(315, '3209310004', 'Danamulya', 'Plumbon', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Danamulya, Kec. Plumbon', 'Pejabat Kuwu Danamulya', 'Kuwu', NULL, '0231-527991', '{NOMOR}/DS-DAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(316, '3209310005', 'Gombang', 'Plumbon', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gombang, Kec. Plumbon', 'Pejabat Kuwu Gombang', 'Kuwu', NULL, '0231-658532', '{NOMOR}/DS-GOM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(317, '3209310006', 'Karangasem', 'Plumbon', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Karangasem, Kec. Plumbon', 'Pejabat Kuwu Karangasem', 'Kuwu', NULL, '0231-281302', '{NOMOR}/DS-KAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(318, '3209310007', 'Karangmulya', 'Plumbon', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Karangmulya, Kec. Plumbon', 'Pejabat Kuwu Karangmulya', 'Kuwu', NULL, '0231-623687', '{NOMOR}/DS-KAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(319, '3209310008', 'Kebarepan', 'Plumbon', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kebarepan, Kec. Plumbon', 'Pejabat Kuwu Kebarepan', 'Kuwu', NULL, '0231-284417', '{NOMOR}/DS-KEB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(320, '3209310009', 'Kedungsana', 'Plumbon', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kedungsana, Kec. Plumbon', 'Pejabat Kuwu Kedungsana', 'Kuwu', NULL, '0231-238145', '{NOMOR}/DS-KED/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(321, '3209310010', 'Lurah', 'Plumbon', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Lurah, Kec. Plumbon', 'Pejabat Kuwu Lurah', 'Kuwu', NULL, '0231-358518', '{NOMOR}/DS-LUR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(322, '3209310011', 'Marikangen', 'Plumbon', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Marikangen, Kec. Plumbon', 'Pejabat Kuwu Marikangen', 'Kuwu', NULL, '0231-340488', '{NOMOR}/DS-MAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(323, '3209310012', 'Pamijahan', 'Plumbon', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pamijahan, Kec. Plumbon', 'Pejabat Kuwu Pamijahan', 'Kuwu', NULL, '0231-121354', '{NOMOR}/DS-PAM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(324, '3209310013', 'Pasanggrahan', 'Plumbon', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pasanggrahan, Kec. Plumbon', 'Pejabat Kuwu Pasanggrahan', 'Kuwu', NULL, '0231-914385', '{NOMOR}/DS-PAS/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(325, '3209310014', 'Plumbon', 'Plumbon', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Plumbon, Kec. Plumbon', 'Pejabat Kuwu Plumbon', 'Kuwu', NULL, '0231-806515', '{NOMOR}/DS-PLU/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(326, '3209310015', 'Purbawinangun', 'Plumbon', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Purbawinangun, Kec. Plumbon', 'Pejabat Kuwu Purbawinangun', 'Kuwu', NULL, '0231-732405', '{NOMOR}/DS-PUR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(327, '3209320001', 'Karangwuni', 'Sedong', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Karangwuni, Kec. Sedong', 'Pejabat Kuwu Karangwuni', 'Kuwu', NULL, '0231-776186', '{NOMOR}/DS-KAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(328, '3209320002', 'Kertawangun', 'Sedong', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kertawangun, Kec. Sedong', 'Pejabat Kuwu Kertawangun', 'Kuwu', NULL, '0231-295903', '{NOMOR}/DS-KER/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(329, '3209320003', 'Panambangan', 'Sedong', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Panambangan, Kec. Sedong', 'Pejabat Kuwu Panambangan', 'Kuwu', NULL, '0231-727889', '{NOMOR}/DS-PAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(330, '3209320004', 'Panongan', 'Sedong', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Panongan, Kec. Sedong', 'Pejabat Kuwu Panongan', 'Kuwu', NULL, '0231-572287', '{NOMOR}/DS-PAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(331, '3209320005', 'Panongan Lor', 'Sedong', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Panongan Lor, Kec. Sedong', 'Pejabat Kuwu Panongan Lor', 'Kuwu', NULL, '0231-851966', '{NOMOR}/DS-PAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(332, '3209320006', 'Putat', 'Sedong', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Putat, Kec. Sedong', 'Pejabat Kuwu Putat', 'Kuwu', NULL, '0231-770097', '{NOMOR}/DS-PUT/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(333, '3209320007', 'Sedong Kidul', 'Sedong', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sedong Kidul, Kec. Sedong', 'Pejabat Kuwu Sedong Kidul', 'Kuwu', NULL, '0231-875286', '{NOMOR}/DS-SED/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(334, '3209320008', 'Sedong Lor', 'Sedong', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sedong Lor, Kec. Sedong', 'Pejabat Kuwu Sedong Lor', 'Kuwu', NULL, '0231-474728', '{NOMOR}/DS-SED/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(335, '3209320009', 'Winduhaji', 'Sedong', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Winduhaji, Kec. Sedong', 'Pejabat Kuwu Winduhaji', 'Kuwu', NULL, '0231-753836', '{NOMOR}/DS-WIN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(336, '3209320010', 'Windujaya', 'Sedong', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Windujaya, Kec. Sedong', 'Pejabat Kuwu Windujaya', 'Kuwu', NULL, '0231-548908', '{NOMOR}/DS-WIN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(337, '3209330001', 'Matangaji', 'Sumber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Matangaji, Kec. Sumber', 'Pejabat Kuwu Matangaji', 'Kuwu', NULL, '0231-760985', '{NOMOR}/DS-MAT/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(338, '3209330002', 'Sidawangi', 'Sumber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sidawangi, Kec. Sumber', 'Pejabat Kuwu Sidawangi', 'Kuwu', NULL, '0231-853397', '{NOMOR}/DS-SID/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(339, '3209330003', 'Babakan', 'Sumber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Babakan, Kec. Sumber', 'Pejabat Kuwu Babakan', 'Kuwu', NULL, '0231-206784', '{NOMOR}/DS-BAB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(340, '3209330004', 'Gegunung', 'Sumber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Kelurahan Gegunung, Kec. Sumber', 'Pejabat Lurah Gegunung', 'Lurah', NULL, '0231-248887', '{NOMOR}/DS-GEG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(341, '3209330005', 'Kaliwadas', 'Sumber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Kelurahan Kaliwadas, Kec. Sumber', 'Pejabat Lurah Kaliwadas', 'Lurah', NULL, '0231-159614', '{NOMOR}/DS-KAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(342, '3209330006', 'Kemantren', 'Sumber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Kelurahan Kemantren, Kec. Sumber', 'Pejabat Lurah Kemantren', 'Lurah', NULL, '0231-348719', '{NOMOR}/DS-KEM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(343, '3209330007', 'Kenanga', 'Sumber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Kelurahan Kenanga, Kec. Sumber', 'Pejabat Lurah Kenanga', 'Lurah', NULL, '0231-881479', '{NOMOR}/DS-KEN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(344, '3209330008', 'Pasalakan', 'Sumber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Kelurahan Pasalakan, Kec. Sumber', 'Pejabat Lurah Pasalakan', 'Lurah', NULL, '0231-331169', '{NOMOR}/DS-PAS/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(345, '3209330009', 'Pejambon', 'Sumber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pejambon, Kec. Sumber', 'Pejabat Kuwu Pejambon', 'Kuwu', NULL, '0231-778196', '{NOMOR}/DS-PEJ/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(346, '3209330010', 'Perbutulan', 'Sumber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Kelurahan Perbutulan, Kec. Sumber', 'Pejabat Lurah Perbutulan', 'Lurah', NULL, '0231-980176', '{NOMOR}/DS-PER/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(347, '3209330011', 'Sendang', 'Sumber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sendang, Kec. Sumber', 'Pejabat Kuwu Sendang', 'Kuwu', NULL, '0231-935677', '{NOMOR}/DS-SEN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(348, '3209330012', 'Sumber', 'Sumber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Kelurahan Sumber, Kec. Sumber', 'Pejabat Lurah Sumber', 'Lurah', NULL, '0231-671625', '{NOMOR}/DS-SUM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(349, '3209330013', 'Tukmudal', 'Sumber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Kelurahan Tukmudal, Kec. Sumber', 'Pejabat Lurah Tukmudal', 'Lurah', NULL, '0231-389835', '{NOMOR}/DS-TUK/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(350, '3209330014', 'Watubelah', 'Sumber', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Watubelah, Kec. Sumber', 'Pejabat Kuwu Watubelah', 'Kuwu', NULL, '0231-792747', '{NOMOR}/DS-WAT/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(351, '3209340001', 'Karangreja', 'Suranenggala', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Karangreja, Kec. Suranenggala', 'Pejabat Kuwu Karangreja', 'Kuwu', NULL, '0231-366734', '{NOMOR}/DS-KAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(352, '3209340002', 'Keraton', 'Suranenggala', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Keraton, Kec. Suranenggala', 'Pejabat Kuwu Keraton', 'Kuwu', NULL, '0231-116287', '{NOMOR}/DS-KER/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(353, '3209340003', 'Muara', 'Suranenggala', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Muara, Kec. Suranenggala', 'Pejabat Kuwu Muara', 'Kuwu', NULL, '0231-956962', '{NOMOR}/DS-MUA/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(354, '3209340004', 'Purwawinangun', 'Suranenggala', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Purwawinangun, Kec. Suranenggala', 'Pejabat Kuwu Purwawinangun', 'Kuwu', NULL, '0231-260520', '{NOMOR}/DS-PUR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(355, '3209340005', 'Surakarta', 'Suranenggala', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Surakarta, Kec. Suranenggala', 'Pejabat Kuwu Surakarta', 'Kuwu', NULL, '0231-900190', '{NOMOR}/DS-SUR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(356, '3209340006', 'Suranenggala', 'Suranenggala', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Suranenggala, Kec. Suranenggala', 'Pejabat Kuwu Suranenggala', 'Kuwu', NULL, '0231-251150', '{NOMOR}/DS-SUR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(357, '3209340007', 'Suranenggala Kidul', 'Suranenggala', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Suranenggala Kidul, Kec. Suranenggala', 'Pejabat Kuwu Suranenggala Kidul', 'Kuwu', NULL, '0231-166450', '{NOMOR}/DS-SUR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(358, '3209340008', 'Suranenggala Kulon', 'Suranenggala', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Suranenggala Kulon, Kec. Suranenggala', 'Pejabat Kuwu Suranenggala Kulon', 'Kuwu', NULL, '0231-395201', '{NOMOR}/DS-SUR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(359, '3209340009', 'Suranenggala Lor', 'Suranenggala', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Suranenggala Lor, Kec. Suranenggala', 'Pejabat Kuwu Suranenggala Lor', 'Kuwu', NULL, '0231-198220', '{NOMOR}/DS-SUR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(360, '3209350001', 'Bojong Kulon', 'Susukan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Bojong Kulon, Kec. Susukan', 'Pejabat Kuwu Bojong Kulon', 'Kuwu', NULL, '0231-703168', '{NOMOR}/DS-BOJ/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(361, '3209350002', 'Bunder', 'Susukan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Bunder, Kec. Susukan', 'Pejabat Kuwu Bunder', 'Kuwu', NULL, '0231-449791', '{NOMOR}/DS-BUN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(362, '3209350003', 'Gintung Lor', 'Susukan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gintung Lor, Kec. Susukan', 'Pejabat Kuwu Gintung Lor', 'Kuwu', NULL, '0231-910691', '{NOMOR}/DS-GIN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(363, '3209350004', 'Jatianom', 'Susukan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Jatianom, Kec. Susukan', 'Pejabat Kuwu Jatianom', 'Kuwu', NULL, '0231-512730', '{NOMOR}/DS-JAT/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(364, '3209350005', 'Jatipura', 'Susukan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Jatipura, Kec. Susukan', 'Pejabat Kuwu Jatipura', 'Kuwu', NULL, '0231-879439', '{NOMOR}/DS-JAT/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(365, '3209350006', 'Kedongdong', 'Susukan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kedongdong, Kec. Susukan', 'Pejabat Kuwu Kedongdong', 'Kuwu', NULL, '0231-546791', '{NOMOR}/DS-KED/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(366, '3209350007', 'Kejiwan', 'Susukan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kejiwan, Kec. Susukan', 'Pejabat Kuwu Kejiwan', 'Kuwu', NULL, '0231-559157', '{NOMOR}/DS-KEJ/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(367, '3209350008', 'Luwungkencana', 'Susukan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Luwungkencana, Kec. Susukan', 'Pejabat Kuwu Luwungkencana', 'Kuwu', NULL, '0231-503031', '{NOMOR}/DS-LUW/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(368, '3209350009', 'Susukan', 'Susukan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Susukan, Kec. Susukan', 'Pejabat Kuwu Susukan', 'Kuwu', NULL, '0231-920759', '{NOMOR}/DS-SUS/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(369, '3209350010', 'Tangkil', 'Susukan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Tangkil, Kec. Susukan', 'Pejabat Kuwu Tangkil', 'Kuwu', NULL, '0231-147617', '{NOMOR}/DS-TAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(370, '3209350011', 'Ujunggebang', 'Susukan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Ujunggebang, Kec. Susukan', 'Pejabat Kuwu Ujunggebang', 'Kuwu', NULL, '0231-192449', '{NOMOR}/DS-UJU/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(371, '3209350012', 'Wiyong', 'Susukan', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Wiyong, Kec. Susukan', 'Pejabat Kuwu Wiyong', 'Kuwu', NULL, '0231-681749', '{NOMOR}/DS-WIY/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(372, '3209360001', 'Ciawiasih', 'Susukanlebak', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Ciawiasih, Kec. Susukanlebak', 'Pejabat Kuwu Ciawiasih', 'Kuwu', NULL, '0231-154067', '{NOMOR}/DS-CIA/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(373, '3209360002', 'Ciawijapura', 'Susukanlebak', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Ciawijapura, Kec. Susukanlebak', 'Pejabat Kuwu Ciawijapura', 'Kuwu', NULL, '0231-516609', '{NOMOR}/DS-CIA/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(374, '3209360003', 'Curug', 'Susukanlebak', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Curug, Kec. Susukanlebak', 'Pejabat Kuwu Curug', 'Kuwu', NULL, '0231-797296', '{NOMOR}/DS-CUR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(375, '3209360004', 'Curug Wetan', 'Susukanlebak', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Curug Wetan, Kec. Susukanlebak', 'Pejabat Kuwu Curug Wetan', 'Kuwu', NULL, '0231-950232', '{NOMOR}/DS-CUR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(376, '3209360005', 'Kaligawe', 'Susukanlebak', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kaligawe, Kec. Susukanlebak', 'Pejabat Kuwu Kaligawe', 'Kuwu', NULL, '0231-239380', '{NOMOR}/DS-KAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(377, '3209360006', 'Kaligawe Wetan', 'Susukanlebak', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kaligawe Wetan, Kec. Susukanlebak', 'Pejabat Kuwu Kaligawe Wetan', 'Kuwu', NULL, '0231-608091', '{NOMOR}/DS-KAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(378, '3209360007', 'Karangmanggu', 'Susukanlebak', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Karangmanggu, Kec. Susukanlebak', 'Pejabat Kuwu Karangmanggu', 'Kuwu', NULL, '0231-498816', '{NOMOR}/DS-KAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36');
INSERT INTO `desa_kelurahans` (`id`, `kode_desa`, `nama_desa`, `kecamatan`, `kabupaten`, `provinsi`, `alamat_kantor`, `nama_kuwu_lurah`, `jabatan_pejabat`, `nip_pejabat`, `telepon_kantor`, `format_nomor_surat`, `nomor_surat_terakhir`, `is_active`, `created_at`, `updated_at`) VALUES
(379, '3209360008', 'Pasawahan', 'Susukanlebak', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Pasawahan, Kec. Susukanlebak', 'Pejabat Kuwu Pasawahan', 'Kuwu', NULL, '0231-483055', '{NOMOR}/DS-PAS/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(380, '3209360009', 'Sampih', 'Susukanlebak', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sampih, Kec. Susukanlebak', 'Pejabat Kuwu Sampih', 'Kuwu', NULL, '0231-994157', '{NOMOR}/DS-SAM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(381, '3209360010', 'Susukanagung', 'Susukanlebak', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Susukanagung, Kec. Susukanlebak', 'Pejabat Kuwu Susukanagung', 'Kuwu', NULL, '0231-993085', '{NOMOR}/DS-SUS/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(382, '3209360011', 'Susukanlebak', 'Susukanlebak', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Susukanlebak, Kec. Susukanlebak', 'Pejabat Kuwu Susukanlebak', 'Kuwu', NULL, '0231-388848', '{NOMOR}/DS-SUS/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(383, '3209360012', 'Susukantonggoh', 'Susukanlebak', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Susukantonggoh, Kec. Susukanlebak', 'Pejabat Kuwu Susukantonggoh', 'Kuwu', NULL, '0231-806194', '{NOMOR}/DS-SUS/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(384, '3209360013', 'Wilulang', 'Susukanlebak', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Wilulang, Kec. Susukanlebak', 'Pejabat Kuwu Wilulang', 'Kuwu', NULL, '0231-772775', '{NOMOR}/DS-WIL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(385, '3209370001', 'Cempaka', 'Talun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cempaka, Kec. Talun', 'Pejabat Kuwu Cempaka', 'Kuwu', NULL, '0231-646802', '{NOMOR}/DS-CEM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(386, '3209370002', 'Ciperna', 'Talun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Ciperna, Kec. Talun', 'Pejabat Kuwu Ciperna', 'Kuwu', NULL, '0231-944163', '{NOMOR}/DS-CIP/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(387, '3209370003', 'Cirebon Girang', 'Talun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cirebon Girang, Kec. Talun', 'Pejabat Kuwu Cirebon Girang', 'Kuwu', NULL, '0231-191797', '{NOMOR}/DS-CIR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(388, '3209370004', 'Kecomberan', 'Talun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kecomberan, Kec. Talun', 'Pejabat Kuwu Kecomberan', 'Kuwu', NULL, '0231-522590', '{NOMOR}/DS-KEC/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(389, '3209370005', 'Kepongpongan', 'Talun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kepongpongan, Kec. Talun', 'Pejabat Kuwu Kepongpongan', 'Kuwu', NULL, '0231-984052', '{NOMOR}/DS-KEP/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(390, '3209370006', 'Kerandon', 'Talun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kerandon, Kec. Talun', 'Pejabat Kuwu Kerandon', 'Kuwu', NULL, '0231-900084', '{NOMOR}/DS-KER/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(391, '3209370007', 'Kubang', 'Talun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kubang, Kec. Talun', 'Pejabat Kuwu Kubang', 'Kuwu', NULL, '0231-301872', '{NOMOR}/DS-KUB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(392, '3209370008', 'Sampiran', 'Talun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sampiran, Kec. Talun', 'Pejabat Kuwu Sampiran', 'Kuwu', NULL, '0231-340273', '{NOMOR}/DS-SAM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(393, '3209370009', 'Sarwadadi', 'Talun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Sarwadadi, Kec. Talun', 'Pejabat Kuwu Sarwadadi', 'Kuwu', NULL, '0231-899927', '{NOMOR}/DS-SAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(394, '3209370010', 'Wanasaba Kidul', 'Talun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Wanasaba Kidul, Kec. Talun', 'Pejabat Kuwu Wanasaba Kidul', 'Kuwu', NULL, '0231-314986', '{NOMOR}/DS-WAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(395, '3209370011', 'Wanasaba Lor', 'Talun', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Wanasaba Lor, Kec. Talun', 'Pejabat Kuwu Wanasaba Lor', 'Kuwu', NULL, '0231-661967', '{NOMOR}/DS-WAN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(396, '3209380001', 'Astapada', 'Tengahtani', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Astapada, Kec. Tengahtani', 'Pejabat Kuwu Astapada', 'Kuwu', NULL, '0231-504376', '{NOMOR}/DS-AST/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(397, '3209380002', 'Battembat', 'Tengahtani', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Battembat, Kec. Tengahtani', 'Pejabat Kuwu Battembat', 'Kuwu', NULL, '0231-342860', '{NOMOR}/DS-BAT/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(398, '3209380003', 'Dawuan', 'Tengahtani', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Dawuan, Kec. Tengahtani', 'Pejabat Kuwu Dawuan', 'Kuwu', NULL, '0231-412816', '{NOMOR}/DS-DAW/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(399, '3209380004', 'Gesik', 'Tengahtani', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gesik, Kec. Tengahtani', 'Pejabat Kuwu Gesik', 'Kuwu', NULL, '0231-635115', '{NOMOR}/DS-GES/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(400, '3209380005', 'Kalibaru', 'Tengahtani', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kalibaru, Kec. Tengahtani', 'Pejabat Kuwu Kalibaru', 'Kuwu', NULL, '0231-826341', '{NOMOR}/DS-KAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(401, '3209380006', 'Kalitengah', 'Tengahtani', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kalitengah, Kec. Tengahtani', 'Pejabat Kuwu Kalitengah', 'Kuwu', NULL, '0231-213945', '{NOMOR}/DS-KAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(402, '3209380007', 'Kemlakagede', 'Tengahtani', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kemlakagede, Kec. Tengahtani', 'Pejabat Kuwu Kemlakagede', 'Kuwu', NULL, '0231-247392', '{NOMOR}/DS-KEM/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:36', '2026-11-04 07:16:36'),
(403, '3209380008', 'Palir', 'Tengahtani', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Palir, Kec. Tengahtani', 'Pejabat Kuwu Palir', 'Kuwu', NULL, '0231-739291', '{NOMOR}/DS-PAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(404, '3209390001', 'Ambit', 'Waled', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Ambit, Kec. Waled', 'Pejabat Kuwu Ambit', 'Kuwu', NULL, '0231-597636', '{NOMOR}/DS-AMB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(405, '3209390002', 'Cibogo', 'Waled', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cibogo, Kec. Waled', 'Pejabat Kuwu Cibogo', 'Kuwu', NULL, '0231-453947', '{NOMOR}/DS-CIB/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(406, '3209390003', 'Cikulak', 'Waled', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cikulak, Kec. Waled', 'Pejabat Kuwu Cikulak', 'Kuwu', NULL, '0231-953440', '{NOMOR}/DS-CIK/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(407, '3209390004', 'Cikulak Kidul', 'Waled', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cikulak Kidul, Kec. Waled', 'Pejabat Kuwu Cikulak Kidul', 'Kuwu', NULL, '0231-306707', '{NOMOR}/DS-CIK/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(408, '3209390005', 'Cisaat', 'Waled', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Cisaat, Kec. Waled', 'Pejabat Kuwu Cisaat', 'Kuwu', NULL, '0231-722914', '{NOMOR}/DS-CIS/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(409, '3209390006', 'Ciuyah', 'Waled', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Ciuyah, Kec. Waled', 'Pejabat Kuwu Ciuyah', 'Kuwu', NULL, '0231-353080', '{NOMOR}/DS-CIU/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(410, '3209390007', 'Gunungsari', 'Waled', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Gunungsari, Kec. Waled', 'Pejabat Kuwu Gunungsari', 'Kuwu', NULL, '0231-669540', '{NOMOR}/DS-GUN/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(411, '3209390008', 'Karangsari', 'Waled', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Karangsari, Kec. Waled', 'Pejabat Kuwu Karangsari', 'Kuwu', NULL, '0231-774496', '{NOMOR}/DS-KAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(412, '3209390009', 'Mekarsari', 'Waled', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Mekarsari, Kec. Waled', 'Pejabat Kuwu Mekarsari', 'Kuwu', NULL, '0231-874447', '{NOMOR}/DS-MEK/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(413, '3209390010', 'Waledasem', 'Waled', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Waledasem, Kec. Waled', 'Pejabat Kuwu Waledasem', 'Kuwu', NULL, '0231-270480', '{NOMOR}/DS-WAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(414, '3209390011', 'Waleddesa', 'Waled', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Waleddesa, Kec. Waled', 'Pejabat Kuwu Waleddesa', 'Kuwu', NULL, '0231-231933', '{NOMOR}/DS-WAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(415, '3209390012', 'Waledkota', 'Waled', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Waledkota, Kec. Waled', 'Pejabat Kuwu Waledkota', 'Kuwu', NULL, '0231-163893', '{NOMOR}/DS-WAL/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(416, '3209400001', 'Karangsari', 'Weru', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Karangsari, Kec. Weru', 'Pejabat Kuwu Karangsari', 'Kuwu', NULL, '0231-835617', '{NOMOR}/DS-KAR/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(417, '3209400002', 'Kertasari', 'Weru', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Kertasari, Kec. Weru', 'Pejabat Kuwu Kertasari', 'Kuwu', NULL, '0231-844335', '{NOMOR}/DS-KER/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(418, '3209400003', 'Megu Cilik', 'Weru', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Megu Cilik, Kec. Weru', 'Pejabat Kuwu Megu Cilik', 'Kuwu', NULL, '0231-173212', '{NOMOR}/DS-MEG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(419, '3209400004', 'Megu Gede', 'Weru', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Megu Gede, Kec. Weru', 'Pejabat Kuwu Megu Gede', 'Kuwu', NULL, '0231-636918', '{NOMOR}/DS-MEG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(420, '3209400005', 'Setu Kulon', 'Weru', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Setu Kulon, Kec. Weru', 'Pejabat Kuwu Setu Kulon', 'Kuwu', NULL, '0231-116414', '{NOMOR}/DS-SET/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(421, '3209400006', 'Setu Wetan', 'Weru', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Setu Wetan, Kec. Weru', 'Pejabat Kuwu Setu Wetan', 'Kuwu', NULL, '0231-766519', '{NOMOR}/DS-SET/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(422, '3209400007', 'Tegalwangi', 'Weru', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Tegalwangi, Kec. Weru', 'Pejabat Kuwu Tegalwangi', 'Kuwu', NULL, '0231-509724', '{NOMOR}/DS-TEG/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(423, '3209400008', 'Weru Kidul', 'Weru', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Weru Kidul, Kec. Weru', 'Pejabat Kuwu Weru Kidul', 'Kuwu', NULL, '0231-903901', '{NOMOR}/DS-WER/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(424, '3209400009', 'Weru Lor', 'Weru', 'Cirebon', 'Jawa Barat', 'Jl. Raya Desa Weru Lor, Kec. Weru', 'Pejabat Kuwu Weru Lor', 'Kuwu', NULL, '0231-851859', '{NOMOR}/DS-WER/{BULAN_ROMAWI}/{TAHUN}', 0, 1, '2026-11-04 07:16:37', '2026-11-04 07:16:37');

-- --------------------------------------------------------

--
-- Table structure for table `dokumen_pengajuans`
--

CREATE TABLE `dokumen_pengajuans` (
  `id` bigint UNSIGNED NOT NULL,
  `pengajuan_id` bigint UNSIGNED NOT NULL,
  `jenis_dokumen` enum('ktp_pasien','kartu_keluarga','surat_rawat_inap','foto_kondisi_pasien','foto_rumah_pasien','bukti_dtsen','bukti_bukan_bpjs','sptm_pribadi','surat_permohonan_desa','sktm','sptjm') COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Jenis dokumen yang diunggah',
  `nama_file_asli` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nama file saat diupload pengguna',
  `nama_file` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nama file tersimpan di server',
  `path_file` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Path relatif di storage',
  `ukuran_file` int UNSIGNED NOT NULL COMMENT 'Ukuran dalam bytes',
  `mime_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_dokumen` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `catatan_dokumen` text COLLATE utf8mb4_unicode_ci COMMENT 'Catatan admin tentang dokumen ini',
  `diunggah_oleh` bigint UNSIGNED NOT NULL,
  `versi` tinyint UNSIGNED NOT NULL DEFAULT '1' COMMENT 'Versi upload jika dokumen diganti',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dokumen_pengajuans`
--

INSERT INTO `dokumen_pengajuans` (`id`, `pengajuan_id`, `jenis_dokumen`, `nama_file_asli`, `nama_file`, `path_file`, `ukuran_file`, `mime_type`, `status_dokumen`, `catatan_dokumen`, `diunggah_oleh`, `versi`, `created_at`, `updated_at`) VALUES
(1, 1, 'ktp_pasien', 'ktp_pasien_scan_contoh.pdf', 'ktp_pasien_1793801859.pdf', 'dokumen_pengajuan/1/ktp_pasien.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(2, 1, 'kartu_keluarga', 'kartu_keluarga_scan_contoh.pdf', 'kartu_keluarga_1793801859.pdf', 'dokumen_pengajuan/1/kartu_keluarga.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(3, 1, 'surat_rawat_inap', 'surat_rawat_inap_scan_contoh.pdf', 'surat_rawat_inap_1793801859.pdf', 'dokumen_pengajuan/1/surat_rawat_inap.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(4, 1, 'foto_kondisi_pasien', 'foto_kondisi_pasien_scan_contoh.pdf', 'foto_kondisi_pasien_1793801859.pdf', 'dokumen_pengajuan/1/foto_kondisi_pasien.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(5, 1, 'foto_rumah_pasien', 'foto_rumah_pasien_scan_contoh.pdf', 'foto_rumah_pasien_1793801859.pdf', 'dokumen_pengajuan/1/foto_rumah_pasien.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(6, 1, 'bukti_dtsen', 'bukti_dtsen_scan_contoh.pdf', 'bukti_dtsen_1793801859.pdf', 'dokumen_pengajuan/1/bukti_dtsen.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(7, 1, 'bukti_bukan_bpjs', 'bukti_bukan_bpjs_scan_contoh.pdf', 'bukti_bukan_bpjs_1793801859.pdf', 'dokumen_pengajuan/1/bukti_bukan_bpjs.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(8, 1, 'sptm_pribadi', 'sptm_pribadi_scan_contoh.pdf', 'sptm_pribadi_1793801859.pdf', 'dokumen_pengajuan/1/sptm_pribadi.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(9, 2, 'ktp_pasien', 'ktp_pasien_scan_contoh.pdf', 'ktp_pasien_1793801859.pdf', 'dokumen_pengajuan/2/ktp_pasien.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(10, 2, 'kartu_keluarga', 'kartu_keluarga_scan_contoh.pdf', 'kartu_keluarga_1793801859.pdf', 'dokumen_pengajuan/2/kartu_keluarga.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(11, 2, 'surat_rawat_inap', 'surat_rawat_inap_scan_contoh.pdf', 'surat_rawat_inap_1793801859.pdf', 'dokumen_pengajuan/2/surat_rawat_inap.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(12, 2, 'foto_kondisi_pasien', 'foto_kondisi_pasien_scan_contoh.pdf', 'foto_kondisi_pasien_1793801859.pdf', 'dokumen_pengajuan/2/foto_kondisi_pasien.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(13, 2, 'foto_rumah_pasien', 'foto_rumah_pasien_scan_contoh.pdf', 'foto_rumah_pasien_1793801859.pdf', 'dokumen_pengajuan/2/foto_rumah_pasien.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(14, 2, 'bukti_dtsen', 'bukti_dtsen_scan_contoh.pdf', 'bukti_dtsen_1793801859.pdf', 'dokumen_pengajuan/2/bukti_dtsen.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(15, 2, 'bukti_bukan_bpjs', 'bukti_bukan_bpjs_scan_contoh.pdf', 'bukti_bukan_bpjs_1793801859.pdf', 'dokumen_pengajuan/2/bukti_bukan_bpjs.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(16, 2, 'sptm_pribadi', 'sptm_pribadi_scan_contoh.pdf', 'sptm_pribadi_1793801859.pdf', 'dokumen_pengajuan/2/sptm_pribadi.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(17, 3, 'ktp_pasien', 'ktp_pasien_scan_contoh.pdf', 'ktp_pasien_1793801859.pdf', 'dokumen_pengajuan/3/ktp_pasien.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(18, 3, 'kartu_keluarga', 'kartu_keluarga_scan_contoh.pdf', 'kartu_keluarga_1793801859.pdf', 'dokumen_pengajuan/3/kartu_keluarga.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(19, 3, 'surat_rawat_inap', 'surat_rawat_inap_scan_contoh.pdf', 'surat_rawat_inap_1793801859.pdf', 'dokumen_pengajuan/3/surat_rawat_inap.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(20, 3, 'foto_kondisi_pasien', 'foto_kondisi_pasien_scan_contoh.pdf', 'foto_kondisi_pasien_1793801859.pdf', 'dokumen_pengajuan/3/foto_kondisi_pasien.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(21, 3, 'foto_rumah_pasien', 'foto_rumah_pasien_scan_contoh.pdf', 'foto_rumah_pasien_1793801859.pdf', 'dokumen_pengajuan/3/foto_rumah_pasien.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(22, 3, 'bukti_dtsen', 'bukti_dtsen_scan_contoh.pdf', 'bukti_dtsen_1793801859.pdf', 'dokumen_pengajuan/3/bukti_dtsen.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(23, 3, 'bukti_bukan_bpjs', 'bukti_bukan_bpjs_scan_contoh.pdf', 'bukti_bukan_bpjs_1793801859.pdf', 'dokumen_pengajuan/3/bukti_bukan_bpjs.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(24, 3, 'sptm_pribadi', 'sptm_pribadi_scan_contoh.pdf', 'sptm_pribadi_1793801859.pdf', 'dokumen_pengajuan/3/sptm_pribadi.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(25, 4, 'ktp_pasien', 'ktp_pasien_scan_contoh.pdf', 'ktp_pasien_1793801859.pdf', 'dokumen_pengajuan/4/ktp_pasien.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(26, 4, 'kartu_keluarga', 'kartu_keluarga_scan_contoh.pdf', 'kartu_keluarga_1793801859.pdf', 'dokumen_pengajuan/4/kartu_keluarga.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(27, 4, 'surat_rawat_inap', 'surat_rawat_inap_scan_contoh.pdf', 'surat_rawat_inap_1793801859.pdf', 'dokumen_pengajuan/4/surat_rawat_inap.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(28, 4, 'foto_kondisi_pasien', 'foto_kondisi_pasien_scan_contoh.pdf', 'foto_kondisi_pasien_1793801859.pdf', 'dokumen_pengajuan/4/foto_kondisi_pasien.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(29, 4, 'foto_rumah_pasien', 'foto_rumah_pasien_scan_contoh.pdf', 'foto_rumah_pasien_1793801859.pdf', 'dokumen_pengajuan/4/foto_rumah_pasien.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(30, 4, 'bukti_dtsen', 'bukti_dtsen_scan_contoh.pdf', 'bukti_dtsen_1793801859.pdf', 'dokumen_pengajuan/4/bukti_dtsen.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(31, 4, 'bukti_bukan_bpjs', 'bukti_bukan_bpjs_scan_contoh.pdf', 'bukti_bukan_bpjs_1793801859.pdf', 'dokumen_pengajuan/4/bukti_bukan_bpjs.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(32, 4, 'sptm_pribadi', 'sptm_pribadi_scan_contoh.pdf', 'sptm_pribadi_1793801859.pdf', 'dokumen_pengajuan/4/sptm_pribadi.pdf', 245000, 'application/pdf', 'menunggu_pemeriksaan', NULL, 1, 1, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(33, 5, 'ktp_pasien', 'images (2).jpg', 'ktp_pasien_1793842936_xx7w0Q8G.jpg', 'dokumen_pengajuan/5/ktp_pasien_1793842936_xx7w0Q8G.jpg', 33416, 'image/jpeg', 'sesuai', NULL, 5, 1, '2026-11-04 18:42:17', '2026-11-04 19:54:21'),
(34, 5, 'kartu_keluarga', 'images (3).jpg', 'kartu_keluarga_1793842937_UxvxGo9c.jpg', 'dokumen_pengajuan/5/kartu_keluarga_1793842937_UxvxGo9c.jpg', 33068, 'image/jpeg', 'sesuai', NULL, 5, 1, '2026-11-04 18:42:17', '2026-11-04 19:54:21'),
(35, 5, 'surat_rawat_inap', 'images (4).jpg', 'surat_rawat_inap_1793842937_qPFTI4X7.jpg', 'dokumen_pengajuan/5/surat_rawat_inap_1793842937_qPFTI4X7.jpg', 17669, 'image/jpeg', 'sesuai', NULL, 5, 1, '2026-11-04 18:42:17', '2026-11-04 19:54:21'),
(36, 5, 'foto_kondisi_pasien', 'images (5).jpg', 'foto_kondisi_pasien_1793842937_ngtTz69m.jpg', 'dokumen_pengajuan/5/foto_kondisi_pasien_1793842937_ngtTz69m.jpg', 38696, 'image/jpeg', 'sesuai', NULL, 5, 1, '2026-11-04 18:42:17', '2026-11-04 19:54:21'),
(37, 5, 'foto_rumah_pasien', 'images (6).jpg', 'foto_rumah_pasien_1793842937_wyRJrRhC.jpg', 'dokumen_pengajuan/5/foto_rumah_pasien_1793842937_wyRJrRhC.jpg', 68466, 'image/jpeg', 'sesuai', NULL, 5, 1, '2026-11-04 18:42:17', '2026-11-04 19:54:21'),
(38, 5, 'bukti_dtsen', 'images (4).jpg', 'bukti_dtsen_1793842937_NKsnYEWo.jpg', 'dokumen_pengajuan/5/bukti_dtsen_1793842937_NKsnYEWo.jpg', 17669, 'image/jpeg', 'sesuai', NULL, 5, 1, '2026-11-04 18:42:17', '2026-11-04 19:54:21'),
(39, 5, 'bukti_bukan_bpjs', 'images (7).jpg', 'bukti_bukan_bpjs_1793842937_aZSbLsaI.jpg', 'dokumen_pengajuan/5/bukti_bukan_bpjs_1793842937_aZSbLsaI.jpg', 8432, 'image/jpeg', 'sesuai', NULL, 5, 1, '2026-11-04 18:42:17', '2026-11-04 19:54:21'),
(40, 6, 'ktp_pasien', 'images (2).jpg', 'ktp_pasien_1793865287_K5dkHwGw.jpg', 'dokumen_pengajuan/6/ktp_pasien_1793865287_K5dkHwGw.jpg', 33416, 'image/jpeg', 'sesuai', NULL, 5, 1, '2026-11-05 00:54:47', '2026-11-05 00:55:36'),
(41, 6, 'kartu_keluarga', 'images (3).jpg', 'kartu_keluarga_1793865287_E4h54cxU.jpg', 'dokumen_pengajuan/6/kartu_keluarga_1793865287_E4h54cxU.jpg', 33068, 'image/jpeg', 'sesuai', NULL, 5, 1, '2026-11-05 00:54:47', '2026-11-05 00:55:36'),
(42, 6, 'surat_rawat_inap', 'images (4).jpg', 'surat_rawat_inap_1793865287_6qVyLO52.jpg', 'dokumen_pengajuan/6/surat_rawat_inap_1793865287_6qVyLO52.jpg', 17669, 'image/jpeg', 'sesuai', NULL, 5, 1, '2026-11-05 00:54:47', '2026-11-05 00:55:36'),
(43, 6, 'foto_kondisi_pasien', 'images (5).jpg', 'foto_kondisi_pasien_1793865287_qLchPPhS.jpg', 'dokumen_pengajuan/6/foto_kondisi_pasien_1793865287_qLchPPhS.jpg', 38696, 'image/jpeg', 'sesuai', NULL, 5, 1, '2026-11-05 00:54:47', '2026-11-05 00:55:36'),
(44, 6, 'foto_rumah_pasien', 'images (6).jpg', 'foto_rumah_pasien_1793865287_XfeRYa81.jpg', 'dokumen_pengajuan/6/foto_rumah_pasien_1793865287_XfeRYa81.jpg', 68466, 'image/jpeg', 'sesuai', NULL, 5, 1, '2026-11-05 00:54:47', '2026-11-05 00:55:36'),
(45, 6, 'bukti_dtsen', 'diagram_alur_agile_polos.png', 'bukti_dtsen_1793865287_rcAkjB8k.png', 'dokumen_pengajuan/6/bukti_dtsen_1793865287_rcAkjB8k.png', 242851, 'image/png', 'sesuai', NULL, 5, 1, '2026-11-05 00:54:47', '2026-11-05 00:55:36'),
(46, 6, 'bukti_bukan_bpjs', 'images (7).jpg', 'bukti_bukan_bpjs_1793865287_RYz91lc3.jpg', 'dokumen_pengajuan/6/bukti_bukan_bpjs_1793865287_RYz91lc3.jpg', 8432, 'image/jpeg', 'sesuai', NULL, 5, 1, '2026-11-05 00:54:47', '2026-11-05 00:55:36');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `info_sosials`
--

CREATE TABLE `info_sosials` (
  `id` bigint UNSIGNED NOT NULL,
  `pengajuan_id` bigint UNSIGNED NOT NULL,
  `status_dtsen` enum('desil_1','desil_2','desil_3','desil_4','desil_5','desil_6','desil_7','desil_8','desil_9','desil_10','belum_tahu') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_tahu' COMMENT 'Status DTSEN pemohon',
  `keterangan_ekonomi` text COLLATE utf8mb4_unicode_ci COMMENT 'Penjelasan kondisi ekonomi - wajib untuk Desil 6-10',
  `keterangan_tambahan` text COLLATE utf8mb4_unicode_ci COMMENT 'Keterangan tambahan dari pemohon',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `info_sosials`
--

INSERT INTO `info_sosials` (`id`, `pengajuan_id`, `status_dtsen`, `keterangan_ekonomi`, `keterangan_tambahan`, `created_at`, `updated_at`) VALUES
(1, 1, 'desil_1', 'Keluarga nelayan buruh harian lepas, tidak memiliki penghasilan tetap.', 'Pasien masuk ICU anak akibat demam berdarah dengue dengan syok.', '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(2, 2, 'desil_2', 'Pekerjaan buruh tani musiman, rumah berdinding bata belum diplester.', 'Rawat inap pasca operasi kista.', '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(3, 3, 'desil_1', 'Lansia sebatang kara, penerima bantuan lansia desa.', 'Serangan stroke akut membutuhkan penanganan segera.', '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(4, 4, 'desil_2', 'Buruh kuli bangunan.', 'Patah tulang tertutup pasca kecelakaan kerja.', '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(5, 5, 'desil_3', 'hidup sebatang kara, membiayai semuanya sendiri dengan kerja serabutan', NULL, '2026-11-04 18:42:16', '2026-11-04 18:42:16'),
(6, 6, 'desil_3', 'miskin bos', NULL, '2026-11-05 00:54:47', '2026-11-05 00:54:47');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_01_000020_create_desa_kelurahans_table', 1),
(5, '2026_01_01_000030_create_profil_masyarakats_table', 1),
(6, '2026_01_01_000040_create_admin_puskesos_table', 1),
(7, '2026_01_01_000050_create_admin_dinsos_table', 1),
(8, '2026_01_01_000060_create_pengajuans_table', 1),
(9, '2026_01_01_000070_create_data_pemohons_table', 1),
(10, '2026_01_01_000080_create_data_pasiens_table', 1),
(11, '2026_01_01_000090_create_info_sosials_table', 1),
(12, '2026_01_01_000100_create_dokumen_pengajuans_table', 1),
(13, '2026_01_01_000110_create_pemeriksaan_dokumens_table', 1),
(14, '2026_01_01_000120_create_surat_administrasis_table', 1),
(15, '2026_01_01_000130_create_surat_rekomendasis_table', 1),
(16, '2026_01_01_000140_create_status_histories_table', 1),
(17, '2026_01_01_000150_create_template_surats_table', 1),
(18, '2026_01_01_000160_create_aktivitas_logs_table', 1),
(19, '2026_11_04_000001_add_fields_to_pengajuans_table', 1),
(20, '2026_01_01_000121_add_digital_signature_to_surat_administrasis_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pemeriksaan_dokumens`
--

CREATE TABLE `pemeriksaan_dokumens` (
  `id` bigint UNSIGNED NOT NULL,
  `pengajuan_id` bigint UNSIGNED NOT NULL,
  `dokumen_id` bigint UNSIGNED NOT NULL,
  `pemeriksa_id` bigint UNSIGNED NOT NULL,
  `role_pemeriksa` enum('puskesos','dinsos') COLLATE utf8mb4_unicode_ci NOT NULL,
  `hasil` enum('sesuai','tidak_sesuai','tidak_terbaca','belum_tersedia','perlu_diperbaiki') COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pemeriksaan_dokumens`
--

INSERT INTO `pemeriksaan_dokumens` (`id`, `pengajuan_id`, `dokumen_id`, `pemeriksa_id`, `role_pemeriksa`, `hasil`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 5, 33, 4, 'puskesos', 'sesuai', NULL, '2026-11-04 19:54:21', '2026-11-04 19:54:21'),
(2, 5, 34, 4, 'puskesos', 'sesuai', NULL, '2026-11-04 19:54:21', '2026-11-04 19:54:21'),
(3, 5, 35, 4, 'puskesos', 'sesuai', NULL, '2026-11-04 19:54:21', '2026-11-04 19:54:21'),
(4, 5, 36, 4, 'puskesos', 'sesuai', NULL, '2026-11-04 19:54:21', '2026-11-04 19:54:21'),
(5, 5, 37, 4, 'puskesos', 'sesuai', NULL, '2026-11-04 19:54:21', '2026-11-04 19:54:21'),
(6, 5, 38, 4, 'puskesos', 'sesuai', NULL, '2026-11-04 19:54:21', '2026-11-04 19:54:21'),
(7, 5, 39, 4, 'puskesos', 'sesuai', NULL, '2026-11-04 19:54:21', '2026-11-04 19:54:21'),
(8, 5, 33, 4, 'puskesos', 'sesuai', NULL, '2026-11-04 20:24:31', '2026-11-04 20:24:31'),
(9, 5, 34, 4, 'puskesos', 'sesuai', NULL, '2026-11-04 20:24:31', '2026-11-04 20:24:31'),
(10, 5, 35, 4, 'puskesos', 'sesuai', NULL, '2026-11-04 20:24:31', '2026-11-04 20:24:31'),
(11, 5, 36, 4, 'puskesos', 'sesuai', NULL, '2026-11-04 20:24:31', '2026-11-04 20:24:31'),
(12, 5, 37, 4, 'puskesos', 'sesuai', NULL, '2026-11-04 20:24:31', '2026-11-04 20:24:31'),
(13, 5, 38, 4, 'puskesos', 'sesuai', NULL, '2026-11-04 20:24:31', '2026-11-04 20:24:31'),
(14, 5, 39, 4, 'puskesos', 'sesuai', NULL, '2026-11-04 20:24:31', '2026-11-04 20:24:31'),
(15, 6, 40, 4, 'puskesos', 'sesuai', NULL, '2026-11-05 00:55:36', '2026-11-05 00:55:36'),
(16, 6, 41, 4, 'puskesos', 'sesuai', NULL, '2026-11-05 00:55:36', '2026-11-05 00:55:36'),
(17, 6, 42, 4, 'puskesos', 'sesuai', NULL, '2026-11-05 00:55:36', '2026-11-05 00:55:36'),
(18, 6, 43, 4, 'puskesos', 'sesuai', NULL, '2026-11-05 00:55:36', '2026-11-05 00:55:36'),
(19, 6, 44, 4, 'puskesos', 'sesuai', NULL, '2026-11-05 00:55:36', '2026-11-05 00:55:36'),
(20, 6, 45, 4, 'puskesos', 'sesuai', NULL, '2026-11-05 00:55:36', '2026-11-05 00:55:36'),
(21, 6, 46, 4, 'puskesos', 'sesuai', NULL, '2026-11-05 00:55:36', '2026-11-05 00:55:36'),
(22, 6, 40, 4, 'puskesos', 'sesuai', NULL, '2026-11-05 00:56:30', '2026-11-05 00:56:30'),
(23, 6, 41, 4, 'puskesos', 'sesuai', NULL, '2026-11-05 00:56:30', '2026-11-05 00:56:30'),
(24, 6, 42, 4, 'puskesos', 'sesuai', NULL, '2026-11-05 00:56:30', '2026-11-05 00:56:30'),
(25, 6, 43, 4, 'puskesos', 'sesuai', NULL, '2026-11-05 00:56:30', '2026-11-05 00:56:30'),
(26, 6, 44, 4, 'puskesos', 'sesuai', NULL, '2026-11-05 00:56:30', '2026-11-05 00:56:30'),
(27, 6, 45, 4, 'puskesos', 'sesuai', NULL, '2026-11-05 00:56:30', '2026-11-05 00:56:30'),
(28, 6, 46, 4, 'puskesos', 'sesuai', NULL, '2026-11-05 00:56:30', '2026-11-05 00:56:30');

-- --------------------------------------------------------

--
-- Table structure for table `pengajuans`
--

CREATE TABLE `pengajuans` (
  `id` bigint UNSIGNED NOT NULL,
  `nomor_pengajuan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Format: PSS-TAHUN-BULAN-XXXXX',
  `user_id` bigint UNSIGNED NOT NULL,
  `desa_kelurahan_id` bigint UNSIGNED NOT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu_verifikasi_desa',
  `is_urgent` tinyint(1) NOT NULL DEFAULT '0',
  `catatan_puskesos` text COLLATE utf8mb4_unicode_ci COMMENT 'Catatan pemeriksaan Admin Puskesos',
  `catatan_desa` text COLLATE utf8mb4_unicode_ci,
  `catatan_dinsos` text COLLATE utf8mb4_unicode_ci COMMENT 'Catatan verifikasi Admin Dinas Sosial',
  `alasan_penolakan` text COLLATE utf8mb4_unicode_ci COMMENT 'Wajib diisi jika status ditolak_dinsos',
  `puskesos_id` bigint UNSIGNED DEFAULT NULL COMMENT 'ID admin_puskesos yang menangani',
  `dinsos_id` bigint UNSIGNED DEFAULT NULL COMMENT 'ID admin_dinsos yang menangani',
  `submitted_at` timestamp NULL DEFAULT NULL COMMENT 'Waktu masyarakat mengirim pengajuan',
  `diteruskan_at` timestamp NULL DEFAULT NULL COMMENT 'Waktu Puskesos meneruskan ke Dinsos',
  `diputuskan_at` timestamp NULL DEFAULT NULL COMMENT 'Waktu Dinsos memberi keputusan',
  `tanggal_pengajuan` timestamp NULL DEFAULT NULL,
  `tanggal_selesai` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengajuans`
--

INSERT INTO `pengajuans` (`id`, `nomor_pengajuan`, `user_id`, `desa_kelurahan_id`, `status`, `is_urgent`, `catatan_puskesos`, `catatan_desa`, `catatan_dinsos`, `alasan_penolakan`, `puskesos_id`, `dinsos_id`, `submitted_at`, `diteruskan_at`, `diputuskan_at`, `tanggal_pengajuan`, `tanggal_selesai`, `created_at`, `updated_at`) VALUES
(1, 'JMK-20261104-0001', 1, 356, 'menunggu_verifikasi_desa', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-04 04:17:38', NULL, '2026-11-04 07:17:38', '2026-11-04 07:17:38'),
(2, 'JMK-20261104-0002', 1, 356, 'proses_surat_desa', 0, NULL, 'Seluruh dokumen persyaratan warga valid. Sedang proses register surat kuwu.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-03 21:17:39', NULL, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(3, 'JMK-20261104-0003', 1, 356, 'ditolak', 1, NULL, 'Tiga surat desa lengkap dicap basah Kuwu. Pasien kritis di HCU.', NULL, 'gx valid', NULL, NULL, NULL, NULL, NULL, '2026-11-03 07:17:39', NULL, '2026-11-04 07:17:39', '2026-11-05 00:44:28'),
(4, 'JMK-20261101-0001', 1, 356, 'selesai', 0, NULL, 'Selesai diverifikasi desa.', 'Disetujui. Surat rekomendasi terbit.', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-01 07:17:39', '2026-11-03 07:17:39', '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(5, 'JMK-20261105-0001', 5, 68, 'selesai', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-04 18:42:16', '2026-11-04 23:47:27', '2026-11-04 18:42:16', '2026-11-04 23:47:27'),
(6, 'JMK-20261105-0002', 5, 68, 'selesai', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-05 00:54:47', '2026-11-05 00:58:57', '2026-11-05 00:54:47', '2026-11-05 00:58:57');

-- --------------------------------------------------------

--
-- Table structure for table `profil_masyarakats`
--

CREATE TABLE `profil_masyarakats` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'NIK pemilik akun (bukan selalu pasien)',
  `nama_lengkap` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `rt` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rw` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kelurahan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kecamatan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `profil_masyarakats`
--

INSERT INTO `profil_masyarakats` (`id`, `user_id`, `nik`, `nama_lengkap`, `nomor_telepon`, `email`, `alamat`, `rt`, `rw`, `kelurahan`, `kecamatan`, `created_at`, `updated_at`) VALUES
(1, 5, '3173081609051002', 'Dzikri Wahid Amrullah', '083120474479', 'wahidamrullahdzikri@gmail.com', 'Desa Karang Wangi, RT 01 RW 01, Kecamatan Depok, Kabupaten Cirebon', NULL, NULL, NULL, NULL, '2026-11-04 18:31:01', '2026-11-04 18:31:01');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('D5e8D9D1njNfOWSe15SxcHkB6WVDYYHGVhdXKQO1', NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36', 'eyJfdG9rZW4iOiJ5OGx1eXh6V1o0amk1UWEwYm1CS2R4QUZ1bFR2T0JOcWlaSlNnUlc2IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJsYW5kaW5nIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1795592509),
('qv3plzBRQ2gclSNbg2ZFLLWg9D8bJ10qeGJaPsYJ', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI4R21PV0Z2MndxTWM5MkxaeEM5d2JqT1U4YU9JWGdiRkU4WDJIeXNFIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAiLCJyb3V0ZSI6ImxhbmRpbmcifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjIsInBhc3N3b3JkX2hhc2hfd2ViIjoiYTU1MjIwMTJiOGQ3NWQ5YWQ4ZDU3NDIyMWY1YTU2YjM0OTcxMzlkYjNlN2UwM2I5NWM3NTllNjI0OTIwODlmOSJ9', 1795594237);

-- --------------------------------------------------------

--
-- Table structure for table `status_histories`
--

CREATE TABLE `status_histories` (
  `id` bigint UNSIGNED NOT NULL,
  `pengajuan_id` bigint UNSIGNED NOT NULL,
  `status_lama` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'NULL jika ini adalah status pertama',
  `status_baru` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci COMMENT 'Alasan perubahan atau catatan admin',
  `changed_by` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `status_histories`
--

INSERT INTO `status_histories` (`id`, `pengajuan_id`, `status_lama`, `status_baru`, `catatan`, `changed_by`, `created_at`) VALUES
(1, 1, 'draft', 'menunggu_verifikasi_desa', 'Permohonan diajukan oleh keluarga pasien.', 1, '2026-11-04 04:17:39'),
(2, 3, 'proses_surat_desa', 'diteruskan_ke_dinsos', 'Berkas lengkap dan 3 dokumen administrasi desa resmi diserahkan ke Dinas Sosial Kabupaten Cirebon.', 1, '2026-11-04 05:17:39'),
(3, 4, 'disetujui', 'selesai', 'Surat Rekomendasi Resmi JAMKESDA diterbitkan dengan Nomor: 460 / 014 / LINJAMSOS / XI / 2026.', 2, '2026-11-03 07:17:39'),
(4, 5, NULL, 'menunggu_verifikasi_desa', 'Pengajuan baru diajukan oleh masyarakat ke Puskesos Desa.', 5, '2026-11-04 18:42:17'),
(5, 5, 'menunggu_verifikasi_desa', 'proses_surat_desa', 'Dokumen persyaratan dinyatakan valid oleh Admin Puskesos.', 4, '2026-11-04 19:54:21'),
(6, 5, 'proses_surat_desa', 'proses_surat_desa', 'Dokumen persyaratan dinyatakan valid oleh Admin Puskesos.', 4, '2026-11-04 20:24:31'),
(7, 5, 'proses_surat_desa', 'diteruskan_ke_dinsos', 'Berkas lengkap dan 3 dokumen administrasi desa resmi diserahkan ke Dinas Sosial Kabupaten Cirebon.', 4, '2026-11-04 23:41:05'),
(8, 5, 'diteruskan_ke_dinsos', 'disetujui', 'Berkas disetujui kelaikan jaminannya oleh Dinas Sosial. Lanjut ke proses penomoran Surat Rekomendasi.', 2, '2026-11-04 23:46:39'),
(9, 5, 'disetujui', 'selesai', 'Surat Rekomendasi Resmi JAMKESDA diterbitkan dengan Nomor: 460 / 002 / LINJAMSOS / XI / 2026.', 2, '2026-11-04 23:47:27'),
(10, 3, 'diteruskan_ke_dinsos', 'ditolak', 'Permohonan ditolak oleh Dinas Sosial dengan dasar pertimbangan: gx valid', 2, '2026-11-05 00:44:28'),
(11, 6, NULL, 'menunggu_verifikasi_desa', 'Pengajuan baru diajukan oleh masyarakat ke Puskesos Desa.', 5, '2026-11-05 00:54:47'),
(12, 6, 'menunggu_verifikasi_desa', 'proses_surat_desa', 'Dokumen persyaratan dinyatakan valid oleh Admin Puskesos.', 4, '2026-11-05 00:55:36'),
(13, 6, 'proses_surat_desa', 'diteruskan_ke_dinsos', 'Berkas lengkap dan 3 dokumen administrasi desa resmi diserahkan ke Dinas Sosial Kabupaten Cirebon.', 4, '2026-11-05 00:56:14'),
(14, 6, 'diteruskan_ke_dinsos', 'proses_surat_desa', 'Dokumen persyaratan dinyatakan valid oleh Admin Puskesos.', 4, '2026-11-05 00:56:30'),
(15, 6, 'proses_surat_desa', 'disetujui', 'Berkas disetujui kelaikan jaminannya oleh Dinas Sosial. Lanjut ke proses penomoran Surat Rekomendasi.', 2, '2026-11-05 00:58:44'),
(16, 6, 'disetujui', 'selesai', 'Surat Rekomendasi Resmi JAMKESDA diterbitkan dengan Nomor: 460 / 003 / LINJAMSOS / XI / 2026.', 2, '2026-11-05 00:58:57');

-- --------------------------------------------------------

--
-- Table structure for table `surat_administrasis`
--

CREATE TABLE `surat_administrasis` (
  `id` bigint UNSIGNED NOT NULL,
  `pengajuan_id` bigint UNSIGNED NOT NULL,
  `jenis_surat` enum('surat_permohonan','sktm','sptjm') COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Jenis surat yang dibuat Puskesos',
  `nomor_surat` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nomor surat yang tertera di dokumen',
  `tanggal_surat` date DEFAULT NULL,
  `konten_surat` longtext COLLATE utf8mb4_unicode_ci COMMENT 'Isi redaksi surat final / hasil editan Puskesos',
  `path_draft` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Path file draft sebelum tanda tangan',
  `path_final` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Path file final setelah TTD dan materai',
  `status` enum('draft','menunggu_ttd','final') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `qr_token` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Token unik verifikasi TTD digital Kuwu',
  `ditandatangani_pada` timestamp NULL DEFAULT NULL COMMENT 'Waktu pengesahan TTD digital Kuwu',
  `penandatangan_nama` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nama Kuwu/Lurah penandatangan',
  `penandatangan_jabatan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Jabatan penandatangan',
  `dibuat_oleh` bigint UNSIGNED NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `surat_administrasis`
--

INSERT INTO `surat_administrasis` (`id`, `pengajuan_id`, `jenis_surat`, `nomor_surat`, `tanggal_surat`, `konten_surat`, `path_draft`, `path_final`, `status`, `qr_token`, `ditandatangani_pada`, `penandatangan_nama`, `penandatangan_jabatan`, `dibuat_oleh`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 2, 'surat_permohonan', '440/045/DS-SRG/XI/2026', '2026-11-04', NULL, NULL, NULL, 'draft', NULL, NULL, NULL, NULL, 1, NULL, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(2, 3, 'surat_permohonan', '440/18/SURAT_PERMOHONAN-SRG/XI/2026', '2026-11-04', NULL, NULL, NULL, 'final', NULL, NULL, NULL, NULL, 1, NULL, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(3, 3, 'sktm', '440/25/SKTM-SRG/XI/2026', '2026-11-04', NULL, NULL, NULL, 'final', NULL, NULL, NULL, NULL, 1, NULL, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(4, 3, 'sptjm', '440/25/SPTJM-SRG/XI/2026', '2026-11-04', NULL, NULL, NULL, 'final', NULL, NULL, NULL, NULL, 1, NULL, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(5, 4, 'surat_permohonan', '440/90/SURAT_PERMOHONAN-SRG/XI/2026', '2026-11-02', NULL, NULL, NULL, 'final', NULL, NULL, NULL, NULL, 1, NULL, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(6, 4, 'sktm', '440/67/SKTM-SRG/XI/2026', '2026-11-02', NULL, NULL, NULL, 'final', NULL, NULL, NULL, NULL, 1, NULL, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(7, 4, 'sptjm', '440/98/SPTJM-SRG/XI/2026', '2026-11-02', NULL, NULL, NULL, 'final', NULL, NULL, NULL, NULL, 1, NULL, '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(8, 5, 'surat_permohonan', '440/64/PERMOHONAN-KAR/XI/2026', '2026-11-05', NULL, NULL, NULL, 'final', 'DS-RTMPDE-261105-4364', '2026-11-04 21:37:57', 'Pejabat Kuwu Karangwangi', 'Kuwu', 4, NULL, '2026-11-04 21:37:57', '2026-11-04 23:39:08'),
(9, 5, 'sktm', '440/79/SKTM-KAR/XI/2026', '2026-11-05', NULL, NULL, NULL, 'final', 'DS-4PV7GH-261105-5017', '2026-11-04 21:37:57', 'Pejabat Kuwu Karangwangi', 'Kuwu', 4, NULL, '2026-11-04 21:37:57', '2026-11-04 23:39:08'),
(10, 5, 'sptjm', '440/19/SPTJM-KAR/XI/2026', '2026-11-05', NULL, NULL, NULL, 'final', 'DS-ER3ES5-261105-2614', '2026-11-04 21:37:57', 'Pejabat Kuwu Karangwangi', 'Kuwu', 4, NULL, '2026-11-04 21:37:57', '2026-11-04 23:39:08'),
(11, 6, 'surat_permohonan', '440/17/PERMOHONAN-KAR/XI/2026', '2026-11-05', '<div style=\"font-family: \'Times New Roman\', serif; line-height: 1.5; color: #000;\">\n<div style=\"border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 20px;\">\n    <table style=\"width: 100%; border-collapse: collapse; border: none;\">\n        <tr>\n            <td style=\"width: 80px; vertical-align: middle; text-align: center; padding: 0;\">\n                <img src=\"/images/surat/logo_cirebon.png\" alt=\"Logo Pemkab Cirebon\" style=\"width: 72px; height: auto;\" />\n            </td>\n            <td style=\"text-align: center; vertical-align: middle; padding: 0 10px;\">\n                <h3 style=\"margin: 0; font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;\">PEMERINTAH KABUPATEN CIREBON</h3>\n                <h4 style=\"margin: 2px 0; font-size: 12pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;\">KECAMATAN Depok</h4>\n                <h2 style=\"margin: 3px 0; font-size: 15pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;\">KANTOR KUWU / KELURAHAN Karangwangi</h2>\n                <p style=\"margin: 2px 0 0; font-size: 9.5pt; font-style: normal; color: #111;\">Jl. Raya Desa Karangwangi, Kec. Depok | Telp: 0231-156491</p>\n            </td>\n            <td style=\"width: 80px; padding: 0;\"></td>\n        </tr>\n    </table>\n</div>\n\n<table style=\"width: 100%; margin-bottom: 15px; font-size: 14px;\">\n    <tr>\n        <td style=\"width: 10%;\">Nomor</td>\n        <td style=\"width: 50%;\">: 440/17/PERMOHONAN-KAR/XI/2026</td>\n        <td style=\"width: 40%; text-align: right;\">Karangwangi, 05 November 2026</td>\n    </tr>\n    <tr>\n        <td>Sifat</td>\n        <td>: Penting / Segera</td>\n        <td>Kepada Yth.</td>\n    </tr>\n    <tr>\n        <td>Lampiran</td>\n        <td>: 1 (satu) Berkas</td>\n        <td><strong>Kepala Dinas Sosial Kab. Cirebon</strong></td>\n    </tr>\n    <tr>\n        <td>Perihal</td>\n        <td>: <u>Permohonan Rekomendasi JAMKESDA</u></td>\n        <td>di - <br>&nbsp;&nbsp;&nbsp;&nbsp;<strong>SUMBER</strong></td>\n    </tr>\n</table>\n\n<p style=\"text-indent: 30px; text-align: justify; font-size: 14px;\">\n    Dengan hormat, bersama ini Kuwu / Lurah Karangwangi Kecamatan Depok Kabupaten Cirebon, menerangkan bahwa warga kami yang tersebut di bawah ini:\n</p>\n\n<table style=\"width: 90%; margin: 10px auto; font-size: 14px;\">\n    <tr><td style=\"width: 30%;\">Nama Pasien</td><td>: <strong>Dzikri Wahid Amrullah</strong></td></tr>\n    <tr><td>NIK Pasien</td><td>: 3173081609051002</td></tr>\n    <tr><td>Tempat / Tgl Lahir</td><td>: Cirebon, 16 September 2005</td></tr>\n    <tr><td>Jenis Kelamin</td><td>: Laki-laki</td></tr>\n    <tr><td>Alamat</td><td>: Desa Karang Wangi, RT 01 RW 01, Kecamatan Depok, Kabupaten Cirebon</td></tr>\n    <tr><td>Sedang Dirawat di</td><td>: <strong>RSUD ARJAWINANGUN</strong> (Tgl Masuk: 16/09/2005)</td></tr>\n    <tr><td>Status DTSEN</td><td>: Desil 3 (Prioritas DTSEN 1-5)</td></tr>\n</table>\n\n<p style=\"text-indent: 30px; text-align: justify; font-size: 14px;\">\n    Bahwa yang bersangkutan benar-benar tergolong keluarga tidak mampu (ekonomi lemah) dan saat ini sedang memerlukan bantuan pembiayaan jaminan kesehatan rawat inap di rumah sakit tersebut melalui program JAMKESDA Kabupaten Cirebon.\n</p>\n\n<p style=\"text-indent: 30px; text-align: justify; font-size: 14px;\">\n    Demikian permohonan ini kami sampaikan, atas bantuan dan perkenan Bapak Kepala Dinas Sosial kami ucapkan terima kasih.\n</p>\n\n\n        <div style=\"margin-top: 24px; margin-left: 55%; width: 45%; text-align: center; font-family: \'Times New Roman\', serif; font-size: 11pt; color: #000;\">\n            <div style=\"font-weight: bold; text-transform: uppercase; line-height: 1.25;\">\n                Kuwu Karangwangi\n            </div>\n            <div style=\"font-weight: bold; text-transform: uppercase; line-height: 1.25; margin-bottom: 8px;\">\n                KABUPATEN CIREBON\n            </div>\n            \n            <div style=\"margin: 8px auto; width: 85px; height: 85px; display: flex; align-items: center; justify-content: center;\">\n                <svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 37 37\' width=\'82\' height=\'82\' shape-rendering=\'crispEdges\'><path d=\'M2,2h1v1h-1z M3,2h1v1h-1z M4,2h1v1h-1z M5,2h1v1h-1z M6,2h1v1h-1z M7,2h1v1h-1z M8,2h1v1h-1z M12,2h1v1h-1z M17,2h1v1h-1z M18,2h1v1h-1z M19,2h1v1h-1z M21,2h1v1h-1z M22,2h1v1h-1z M23,2h1v1h-1z M24,2h1v1h-1z M25,2h1v1h-1z M28,2h1v1h-1z M29,2h1v1h-1z M30,2h1v1h-1z M31,2h1v1h-1z M32,2h1v1h-1z M33,2h1v1h-1z M34,2h1v1h-1z M2,3h1v1h-1z M8,3h1v1h-1z M11,3h1v1h-1z M17,3h1v1h-1z M18,3h1v1h-1z M19,3h1v1h-1z M21,3h1v1h-1z M23,3h1v1h-1z M25,3h1v1h-1z M28,3h1v1h-1z M34,3h1v1h-1z M2,4h1v1h-1z M4,4h1v1h-1z M5,4h1v1h-1z M6,4h1v1h-1z M8,4h1v1h-1z M10,4h1v1h-1z M13,4h1v1h-1z M18,4h1v1h-1z M25,4h1v1h-1z M28,4h1v1h-1z M30,4h1v1h-1z M31,4h1v1h-1z M32,4h1v1h-1z M34,4h1v1h-1z M2,5h1v1h-1z M4,5h1v1h-1z M5,5h1v1h-1z M6,5h1v1h-1z M8,5h1v1h-1z M11,5h1v1h-1z M14,5h1v1h-1z M15,5h1v1h-1z M18,5h1v1h-1z M19,5h1v1h-1z M20,5h1v1h-1z M21,5h1v1h-1z M22,5h1v1h-1z M24,5h1v1h-1z M25,5h1v1h-1z M28,5h1v1h-1z M30,5h1v1h-1z M31,5h1v1h-1z M32,5h1v1h-1z M34,5h1v1h-1z M2,6h1v1h-1z M4,6h1v1h-1z M5,6h1v1h-1z M6,6h1v1h-1z M8,6h1v1h-1z M11,6h1v1h-1z M14,6h1v1h-1z M15,6h1v1h-1z M16,6h1v1h-1z M17,6h1v1h-1z M18,6h1v1h-1z M19,6h1v1h-1z M20,6h1v1h-1z M23,6h1v1h-1z M24,6h1v1h-1z M25,6h1v1h-1z M28,6h1v1h-1z M30,6h1v1h-1z M31,6h1v1h-1z M32,6h1v1h-1z M34,6h1v1h-1z M2,7h1v1h-1z M8,7h1v1h-1z M12,7h1v1h-1z M13,7h1v1h-1z M14,7h1v1h-1z M16,7h1v1h-1z M17,7h1v1h-1z M19,7h1v1h-1z M21,7h1v1h-1z M22,7h1v1h-1z M25,7h1v1h-1z M26,7h1v1h-1z M28,7h1v1h-1z M34,7h1v1h-1z M2,8h1v1h-1z M3,8h1v1h-1z M4,8h1v1h-1z M5,8h1v1h-1z M6,8h1v1h-1z M7,8h1v1h-1z M8,8h1v1h-1z M10,8h1v1h-1z M12,8h1v1h-1z M14,8h1v1h-1z M16,8h1v1h-1z M18,8h1v1h-1z M20,8h1v1h-1z M22,8h1v1h-1z M24,8h1v1h-1z M26,8h1v1h-1z M28,8h1v1h-1z M29,8h1v1h-1z M30,8h1v1h-1z M31,8h1v1h-1z M32,8h1v1h-1z M33,8h1v1h-1z M34,8h1v1h-1z M10,9h1v1h-1z M13,9h1v1h-1z M19,9h1v1h-1z M21,9h1v1h-1z M22,9h1v1h-1z M23,9h1v1h-1z M24,9h1v1h-1z M25,9h1v1h-1z M2,10h1v1h-1z M3,10h1v1h-1z M4,10h1v1h-1z M6,10h1v1h-1z M7,10h1v1h-1z M8,10h1v1h-1z M9,10h1v1h-1z M10,10h1v1h-1z M14,10h1v1h-1z M21,10h1v1h-1z M22,10h1v1h-1z M23,10h1v1h-1z M25,10h1v1h-1z M26,10h1v1h-1z M27,10h1v1h-1z M28,10h1v1h-1z M32,10h1v1h-1z M7,11h1v1h-1z M9,11h1v1h-1z M11,11h1v1h-1z M13,11h1v1h-1z M14,11h1v1h-1z M15,11h1v1h-1z M19,11h1v1h-1z M20,11h1v1h-1z M23,11h1v1h-1z M26,11h1v1h-1z M28,11h1v1h-1z M29,11h1v1h-1z M31,11h1v1h-1z M32,11h1v1h-1z M34,11h1v1h-1z M2,12h1v1h-1z M3,12h1v1h-1z M6,12h1v1h-1z M7,12h1v1h-1z M8,12h1v1h-1z M9,12h1v1h-1z M10,12h1v1h-1z M12,12h1v1h-1z M13,12h1v1h-1z M14,12h1v1h-1z M16,12h1v1h-1z M18,12h1v1h-1z M24,12h1v1h-1z M26,12h1v1h-1z M28,12h1v1h-1z M34,12h1v1h-1z M5,13h1v1h-1z M6,13h1v1h-1z M9,13h1v1h-1z M11,13h1v1h-1z M12,13h1v1h-1z M14,13h1v1h-1z M15,13h1v1h-1z M16,13h1v1h-1z M17,13h1v1h-1z M18,13h1v1h-1z M19,13h1v1h-1z M20,13h1v1h-1z M23,13h1v1h-1z M24,13h1v1h-1z M30,13h1v1h-1z M31,13h1v1h-1z M33,13h1v1h-1z M3,14h1v1h-1z M4,14h1v1h-1z M5,14h1v1h-1z M7,14h1v1h-1z M8,14h1v1h-1z M12,14h1v1h-1z M13,14h1v1h-1z M16,14h1v1h-1z M23,14h1v1h-1z M28,14h1v1h-1z M34,14h1v1h-1z M2,15h1v1h-1z M5,15h1v1h-1z M9,15h1v1h-1z M10,15h1v1h-1z M11,15h1v1h-1z M12,15h1v1h-1z M13,15h1v1h-1z M16,15h1v1h-1z M21,15h1v1h-1z M22,15h1v1h-1z M23,15h1v1h-1z M24,15h1v1h-1z M26,15h1v1h-1z M28,15h1v1h-1z M29,15h1v1h-1z M32,15h1v1h-1z M34,15h1v1h-1z M4,16h1v1h-1z M6,16h1v1h-1z M8,16h1v1h-1z M11,16h1v1h-1z M15,16h1v1h-1z M19,16h1v1h-1z M20,16h1v1h-1z M22,16h1v1h-1z M23,16h1v1h-1z M24,16h1v1h-1z M30,16h1v1h-1z M31,16h1v1h-1z M33,16h1v1h-1z M34,16h1v1h-1z M2,17h1v1h-1z M4,17h1v1h-1z M6,17h1v1h-1z M7,17h1v1h-1z M10,17h1v1h-1z M13,17h1v1h-1z M17,17h1v1h-1z M18,17h1v1h-1z M19,17h1v1h-1z M21,17h1v1h-1z M22,17h1v1h-1z M23,17h1v1h-1z M24,17h1v1h-1z M25,17h1v1h-1z M26,17h1v1h-1z M27,17h1v1h-1z M28,17h1v1h-1z M29,17h1v1h-1z M31,17h1v1h-1z M33,17h1v1h-1z M5,18h1v1h-1z M8,18h1v1h-1z M10,18h1v1h-1z M11,18h1v1h-1z M14,18h1v1h-1z M17,18h1v1h-1z M18,18h1v1h-1z M22,18h1v1h-1z M23,18h1v1h-1z M26,18h1v1h-1z M28,18h1v1h-1z M29,18h1v1h-1z M33,18h1v1h-1z M34,18h1v1h-1z M2,19h1v1h-1z M3,19h1v1h-1z M6,19h1v1h-1z M11,19h1v1h-1z M12,19h1v1h-1z M13,19h1v1h-1z M14,19h1v1h-1z M15,19h1v1h-1z M19,19h1v1h-1z M21,19h1v1h-1z M22,19h1v1h-1z M26,19h1v1h-1z M28,19h1v1h-1z M29,19h1v1h-1z M32,19h1v1h-1z M34,19h1v1h-1z M2,20h1v1h-1z M3,20h1v1h-1z M4,20h1v1h-1z M8,20h1v1h-1z M9,20h1v1h-1z M13,20h1v1h-1z M14,20h1v1h-1z M16,20h1v1h-1z M24,20h1v1h-1z M26,20h1v1h-1z M31,20h1v1h-1z M33,20h1v1h-1z M34,20h1v1h-1z M2,21h1v1h-1z M4,21h1v1h-1z M5,21h1v1h-1z M12,21h1v1h-1z M14,21h1v1h-1z M15,21h1v1h-1z M16,21h1v1h-1z M17,21h1v1h-1z M18,21h1v1h-1z M19,21h1v1h-1z M22,21h1v1h-1z M23,21h1v1h-1z M24,21h1v1h-1z M26,21h1v1h-1z M27,21h1v1h-1z M30,21h1v1h-1z M31,21h1v1h-1z M33,21h1v1h-1z M3,22h1v1h-1z M5,22h1v1h-1z M6,22h1v1h-1z M7,22h1v1h-1z M8,22h1v1h-1z M13,22h1v1h-1z M16,22h1v1h-1z M19,22h1v1h-1z M20,22h1v1h-1z M21,22h1v1h-1z M22,22h1v1h-1z M23,22h1v1h-1z M24,22h1v1h-1z M28,22h1v1h-1z M31,22h1v1h-1z M33,22h1v1h-1z M34,22h1v1h-1z M3,23h1v1h-1z M7,23h1v1h-1z M9,23h1v1h-1z M11,23h1v1h-1z M13,23h1v1h-1z M16,23h1v1h-1z M26,23h1v1h-1z M28,23h1v1h-1z M29,23h1v1h-1z M31,23h1v1h-1z M34,23h1v1h-1z M2,24h1v1h-1z M8,24h1v1h-1z M10,24h1v1h-1z M11,24h1v1h-1z M15,24h1v1h-1z M18,24h1v1h-1z M22,24h1v1h-1z M23,24h1v1h-1z M28,24h1v1h-1z M30,24h1v1h-1z M31,24h1v1h-1z M32,24h1v1h-1z M33,24h1v1h-1z M34,24h1v1h-1z M3,25h1v1h-1z M6,25h1v1h-1z M7,25h1v1h-1z M11,25h1v1h-1z M12,25h1v1h-1z M13,25h1v1h-1z M17,25h1v1h-1z M19,25h1v1h-1z M20,25h1v1h-1z M21,25h1v1h-1z M22,25h1v1h-1z M23,25h1v1h-1z M24,25h1v1h-1z M26,25h1v1h-1z M27,25h1v1h-1z M29,25h1v1h-1z M31,25h1v1h-1z M33,25h1v1h-1z M2,26h1v1h-1z M4,26h1v1h-1z M5,26h1v1h-1z M6,26h1v1h-1z M8,26h1v1h-1z M9,26h1v1h-1z M14,26h1v1h-1z M19,26h1v1h-1z M20,26h1v1h-1z M23,26h1v1h-1z M25,26h1v1h-1z M26,26h1v1h-1z M27,26h1v1h-1z M28,26h1v1h-1z M29,26h1v1h-1z M30,26h1v1h-1z M31,26h1v1h-1z M10,27h1v1h-1z M11,27h1v1h-1z M12,27h1v1h-1z M13,27h1v1h-1z M14,27h1v1h-1z M15,27h1v1h-1z M19,27h1v1h-1z M20,27h1v1h-1z M22,27h1v1h-1z M23,27h1v1h-1z M24,27h1v1h-1z M25,27h1v1h-1z M26,27h1v1h-1z M30,27h1v1h-1z M31,27h1v1h-1z M33,27h1v1h-1z M34,27h1v1h-1z M2,28h1v1h-1z M3,28h1v1h-1z M4,28h1v1h-1z M5,28h1v1h-1z M6,28h1v1h-1z M7,28h1v1h-1z M8,28h1v1h-1z M10,28h1v1h-1z M12,28h1v1h-1z M13,28h1v1h-1z M14,28h1v1h-1z M16,28h1v1h-1z M19,28h1v1h-1z M20,28h1v1h-1z M23,28h1v1h-1z M24,28h1v1h-1z M25,28h1v1h-1z M26,28h1v1h-1z M28,28h1v1h-1z M30,28h1v1h-1z M33,28h1v1h-1z M34,28h1v1h-1z M2,29h1v1h-1z M8,29h1v1h-1z M10,29h1v1h-1z M11,29h1v1h-1z M14,29h1v1h-1z M15,29h1v1h-1z M16,29h1v1h-1z M17,29h1v1h-1z M19,29h1v1h-1z M21,29h1v1h-1z M23,29h1v1h-1z M24,29h1v1h-1z M25,29h1v1h-1z M26,29h1v1h-1z M30,29h1v1h-1z M31,29h1v1h-1z M33,29h1v1h-1z M2,30h1v1h-1z M4,30h1v1h-1z M5,30h1v1h-1z M6,30h1v1h-1z M8,30h1v1h-1z M10,30h1v1h-1z M12,30h1v1h-1z M13,30h1v1h-1z M16,30h1v1h-1z M19,30h1v1h-1z M20,30h1v1h-1z M22,30h1v1h-1z M23,30h1v1h-1z M26,30h1v1h-1z M27,30h1v1h-1z M28,30h1v1h-1z M29,30h1v1h-1z M30,30h1v1h-1z M31,30h1v1h-1z M33,30h1v1h-1z M2,31h1v1h-1z M4,31h1v1h-1z M5,31h1v1h-1z M6,31h1v1h-1z M8,31h1v1h-1z M12,31h1v1h-1z M13,31h1v1h-1z M16,31h1v1h-1z M19,31h1v1h-1z M20,31h1v1h-1z M22,31h1v1h-1z M23,31h1v1h-1z M24,31h1v1h-1z M25,31h1v1h-1z M27,31h1v1h-1z M30,31h1v1h-1z M34,31h1v1h-1z M2,32h1v1h-1z M4,32h1v1h-1z M5,32h1v1h-1z M6,32h1v1h-1z M8,32h1v1h-1z M10,32h1v1h-1z M12,32h1v1h-1z M15,32h1v1h-1z M19,32h1v1h-1z M22,32h1v1h-1z M26,32h1v1h-1z M27,32h1v1h-1z M30,32h1v1h-1z M31,32h1v1h-1z M34,32h1v1h-1z M2,33h1v1h-1z M8,33h1v1h-1z M10,33h1v1h-1z M11,33h1v1h-1z M12,33h1v1h-1z M13,33h1v1h-1z M17,33h1v1h-1z M19,33h1v1h-1z M23,33h1v1h-1z M24,33h1v1h-1z M26,33h1v1h-1z M27,33h1v1h-1z M29,33h1v1h-1z M30,33h1v1h-1z M31,33h1v1h-1z M33,33h1v1h-1z M2,34h1v1h-1z M3,34h1v1h-1z M4,34h1v1h-1z M5,34h1v1h-1z M6,34h1v1h-1z M7,34h1v1h-1z M8,34h1v1h-1z M10,34h1v1h-1z M11,34h1v1h-1z M12,34h1v1h-1z M14,34h1v1h-1z M19,34h1v1h-1z M20,34h1v1h-1z M23,34h1v1h-1z M26,34h1v1h-1z M28,34h1v1h-1z M29,34h1v1h-1z M33,34h1v1h-1z M34,34h1v1h-1z \' fill=\'#000000\'/></svg>\n            </div>\n\n            <div style=\"font-weight: bold; text-decoration: underline; line-height: 1.25; margin-top: 8px; text-transform: uppercase;\">\n                Pejabat Kuwu Karangwangi\n            </div>\n            \n        </div>\n        <div style=\"clear: both;\"></div>\n\n        <div style=\"margin-top: 45px; font-size: 9pt; text-align: left; color: #334155; font-style: italic; border-top: 1px solid #cbd5e1; padding-top: 6px; font-family: \'Times New Roman\', serif;\">\n            Dokumen ini telah ditandatangani secara elektronik melalui Sistem Informasi Terpadu Kesejahteraan Sosial (SIPANDU SOSIAL) Pemerintah Kabupaten Cirebon.\n        </div>\n</div>', NULL, NULL, 'final', 'DS-T9HUJD-261105-4293', '2026-11-05 00:55:36', 'Pejabat Kuwu Karangwangi', 'Kuwu', 4, NULL, '2026-11-05 00:55:36', '2026-11-05 00:55:36'),
(12, 6, 'sktm', '440/71/SKTM-KAR/XI/2026', '2026-11-05', '<div style=\"font-family: \'Times New Roman\', serif; line-height: 1.5; color: #000;\">\n<div style=\"border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 20px;\">\n    <table style=\"width: 100%; border-collapse: collapse; border: none;\">\n        <tr>\n            <td style=\"width: 80px; vertical-align: middle; text-align: center; padding: 0;\">\n                <img src=\"/images/surat/logo_cirebon.png\" alt=\"Logo Pemkab Cirebon\" style=\"width: 72px; height: auto;\" />\n            </td>\n            <td style=\"text-align: center; vertical-align: middle; padding: 0 10px;\">\n                <h3 style=\"margin: 0; font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;\">PEMERINTAH KABUPATEN CIREBON</h3>\n                <h4 style=\"margin: 2px 0; font-size: 12pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;\">KECAMATAN Depok</h4>\n                <h2 style=\"margin: 3px 0; font-size: 15pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;\">KANTOR KUWU / KELURAHAN Karangwangi</h2>\n                <p style=\"margin: 2px 0 0; font-size: 9.5pt; font-style: normal; color: #111;\">Jl. Raya Desa Karangwangi, Kec. Depok | Telp: 0231-156491</p>\n            </td>\n            <td style=\"width: 80px; padding: 0;\"></td>\n        </tr>\n    </table>\n</div>\n\n<div style=\"text-align: center; margin-bottom: 20px;\">\n    <h3 style=\"margin:0; text-decoration: underline; text-transform:uppercase;\">SURAT KETERANGAN TIDAK MAMPU</h3>\n    <p style=\"margin:4px 0 0; font-size: 13px;\">Nomor: 440/71/SKTM-KAR/XI/2026</p>\n</div>\n\n<p style=\"text-indent: 30px; text-align: justify; font-size: 14px;\">\n    Yang bertanda tangan di bawah ini, Kuwu / Lurah Karangwangi Kecamatan Depok Kabupaten Cirebon, dengan ini menerangkan dengan sebenarnya bahwa:\n</p>\n\n<table style=\"width: 90%; margin: 10px auto; font-size: 14px;\">\n    <tr><td style=\"width: 30%;\">Nama Lengkap</td><td>: <strong>Dzikri Wahid Amrullah</strong></td></tr>\n    <tr><td>NIK</td><td>: 3173081609051002</td></tr>\n    <tr><td>Tempat / Tgl Lahir</td><td>: Cirebon, 16 September 2005</td></tr>\n    <tr><td>Jenis Kelamin</td><td>: Laki-laki</td></tr>\n    <tr><td>Alamat</td><td>: Desa Karang Wangi, RT 01 RW 01, Kecamatan Depok, Kabupaten Cirebon</td></tr>\n    <tr><td>Pekerjaan</td><td>: Tidak Bekerja / Buruh Harian Lepas</td></tr>\n</table>\n\n<p style=\"text-indent: 30px; text-align: justify; font-size: 14px;\">\n    Adalah benar-benar penduduk Desa Karangwangi Kecamatan Depok Kabupaten Cirebon, yang berdasarkan data dan pengamatan di lapangan tergolong dalam <strong>KELUARGA TIDAK MAMPU (MISKIN / RENTAN MISKIN)</strong>.\n</p>\n\n<p style=\"text-indent: 30px; text-align: justify; font-size: 14px;\">\n    Surat keterangan ini dibuat dan diberikan kepada yang bersangkutan khusus untuk kelengkapan administrasi <strong>Permohonan Jaminan Kesehatan Daerah (JAMKESDA) Kabupaten Cirebon</strong> di Rumah Sakit RSUD ARJAWINANGUN.\n</p>\n\n<p style=\"text-indent: 30px; text-align: justify; font-size: 14px;\">\n    Demikian surat keterangan ini kami buat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.\n</p>\n\n\n        <div style=\"margin-top: 24px; margin-left: 55%; width: 45%; text-align: center; font-family: \'Times New Roman\', serif; font-size: 11pt; color: #000;\">\n            <div style=\"font-weight: bold; text-transform: uppercase; line-height: 1.25;\">\n                Kuwu Karangwangi\n            </div>\n            <div style=\"font-weight: bold; text-transform: uppercase; line-height: 1.25; margin-bottom: 8px;\">\n                KABUPATEN CIREBON\n            </div>\n            \n            <div style=\"margin: 8px auto; width: 85px; height: 85px; display: flex; align-items: center; justify-content: center;\">\n                <svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 37 37\' width=\'82\' height=\'82\' shape-rendering=\'crispEdges\'><path d=\'M2,2h1v1h-1z M3,2h1v1h-1z M4,2h1v1h-1z M5,2h1v1h-1z M6,2h1v1h-1z M7,2h1v1h-1z M8,2h1v1h-1z M12,2h1v1h-1z M17,2h1v1h-1z M18,2h1v1h-1z M23,2h1v1h-1z M24,2h1v1h-1z M25,2h1v1h-1z M28,2h1v1h-1z M29,2h1v1h-1z M30,2h1v1h-1z M31,2h1v1h-1z M32,2h1v1h-1z M33,2h1v1h-1z M34,2h1v1h-1z M2,3h1v1h-1z M8,3h1v1h-1z M11,3h1v1h-1z M16,3h1v1h-1z M17,3h1v1h-1z M19,3h1v1h-1z M20,3h1v1h-1z M21,3h1v1h-1z M23,3h1v1h-1z M25,3h1v1h-1z M28,3h1v1h-1z M34,3h1v1h-1z M2,4h1v1h-1z M4,4h1v1h-1z M5,4h1v1h-1z M6,4h1v1h-1z M8,4h1v1h-1z M10,4h1v1h-1z M13,4h1v1h-1z M16,4h1v1h-1z M18,4h1v1h-1z M21,4h1v1h-1z M22,4h1v1h-1z M25,4h1v1h-1z M28,4h1v1h-1z M30,4h1v1h-1z M31,4h1v1h-1z M32,4h1v1h-1z M34,4h1v1h-1z M2,5h1v1h-1z M4,5h1v1h-1z M5,5h1v1h-1z M6,5h1v1h-1z M8,5h1v1h-1z M11,5h1v1h-1z M14,5h1v1h-1z M15,5h1v1h-1z M18,5h1v1h-1z M19,5h1v1h-1z M20,5h1v1h-1z M21,5h1v1h-1z M24,5h1v1h-1z M25,5h1v1h-1z M28,5h1v1h-1z M30,5h1v1h-1z M31,5h1v1h-1z M32,5h1v1h-1z M34,5h1v1h-1z M2,6h1v1h-1z M4,6h1v1h-1z M5,6h1v1h-1z M6,6h1v1h-1z M8,6h1v1h-1z M11,6h1v1h-1z M14,6h1v1h-1z M15,6h1v1h-1z M16,6h1v1h-1z M17,6h1v1h-1z M18,6h1v1h-1z M19,6h1v1h-1z M20,6h1v1h-1z M23,6h1v1h-1z M24,6h1v1h-1z M25,6h1v1h-1z M28,6h1v1h-1z M30,6h1v1h-1z M31,6h1v1h-1z M32,6h1v1h-1z M34,6h1v1h-1z M2,7h1v1h-1z M8,7h1v1h-1z M12,7h1v1h-1z M13,7h1v1h-1z M14,7h1v1h-1z M16,7h1v1h-1z M17,7h1v1h-1z M19,7h1v1h-1z M21,7h1v1h-1z M22,7h1v1h-1z M25,7h1v1h-1z M26,7h1v1h-1z M28,7h1v1h-1z M34,7h1v1h-1z M2,8h1v1h-1z M3,8h1v1h-1z M4,8h1v1h-1z M5,8h1v1h-1z M6,8h1v1h-1z M7,8h1v1h-1z M8,8h1v1h-1z M10,8h1v1h-1z M12,8h1v1h-1z M14,8h1v1h-1z M16,8h1v1h-1z M18,8h1v1h-1z M20,8h1v1h-1z M22,8h1v1h-1z M24,8h1v1h-1z M26,8h1v1h-1z M28,8h1v1h-1z M29,8h1v1h-1z M30,8h1v1h-1z M31,8h1v1h-1z M32,8h1v1h-1z M33,8h1v1h-1z M34,8h1v1h-1z M10,9h1v1h-1z M13,9h1v1h-1z M18,9h1v1h-1z M19,9h1v1h-1z M20,9h1v1h-1z M21,9h1v1h-1z M22,9h1v1h-1z M23,9h1v1h-1z M24,9h1v1h-1z M25,9h1v1h-1z M2,10h1v1h-1z M3,10h1v1h-1z M4,10h1v1h-1z M6,10h1v1h-1z M7,10h1v1h-1z M8,10h1v1h-1z M9,10h1v1h-1z M10,10h1v1h-1z M14,10h1v1h-1z M21,10h1v1h-1z M22,10h1v1h-1z M23,10h1v1h-1z M25,10h1v1h-1z M26,10h1v1h-1z M27,10h1v1h-1z M28,10h1v1h-1z M32,10h1v1h-1z M3,11h1v1h-1z M4,11h1v1h-1z M6,11h1v1h-1z M7,11h1v1h-1z M9,11h1v1h-1z M11,11h1v1h-1z M13,11h1v1h-1z M14,11h1v1h-1z M15,11h1v1h-1z M23,11h1v1h-1z M26,11h1v1h-1z M28,11h1v1h-1z M29,11h1v1h-1z M31,11h1v1h-1z M32,11h1v1h-1z M34,11h1v1h-1z M3,12h1v1h-1z M5,12h1v1h-1z M7,12h1v1h-1z M8,12h1v1h-1z M12,12h1v1h-1z M13,12h1v1h-1z M14,12h1v1h-1z M16,12h1v1h-1z M18,12h1v1h-1z M19,12h1v1h-1z M24,12h1v1h-1z M26,12h1v1h-1z M28,12h1v1h-1z M34,12h1v1h-1z M3,13h1v1h-1z M5,13h1v1h-1z M7,13h1v1h-1z M9,13h1v1h-1z M11,13h1v1h-1z M12,13h1v1h-1z M14,13h1v1h-1z M15,13h1v1h-1z M16,13h1v1h-1z M18,13h1v1h-1z M19,13h1v1h-1z M20,13h1v1h-1z M23,13h1v1h-1z M24,13h1v1h-1z M30,13h1v1h-1z M31,13h1v1h-1z M33,13h1v1h-1z M2,14h1v1h-1z M3,14h1v1h-1z M6,14h1v1h-1z M7,14h1v1h-1z M8,14h1v1h-1z M10,14h1v1h-1z M12,14h1v1h-1z M13,14h1v1h-1z M16,14h1v1h-1z M23,14h1v1h-1z M28,14h1v1h-1z M34,14h1v1h-1z M2,15h1v1h-1z M3,15h1v1h-1z M7,15h1v1h-1z M12,15h1v1h-1z M13,15h1v1h-1z M16,15h1v1h-1z M20,15h1v1h-1z M21,15h1v1h-1z M22,15h1v1h-1z M23,15h1v1h-1z M24,15h1v1h-1z M26,15h1v1h-1z M28,15h1v1h-1z M29,15h1v1h-1z M32,15h1v1h-1z M34,15h1v1h-1z M3,16h1v1h-1z M4,16h1v1h-1z M6,16h1v1h-1z M7,16h1v1h-1z M8,16h1v1h-1z M9,16h1v1h-1z M10,16h1v1h-1z M11,16h1v1h-1z M12,16h1v1h-1z M15,16h1v1h-1z M19,16h1v1h-1z M20,16h1v1h-1z M22,16h1v1h-1z M23,16h1v1h-1z M24,16h1v1h-1z M30,16h1v1h-1z M31,16h1v1h-1z M33,16h1v1h-1z M34,16h1v1h-1z M2,17h1v1h-1z M6,17h1v1h-1z M11,17h1v1h-1z M12,17h1v1h-1z M13,17h1v1h-1z M17,17h1v1h-1z M18,17h1v1h-1z M19,17h1v1h-1z M21,17h1v1h-1z M22,17h1v1h-1z M23,17h1v1h-1z M24,17h1v1h-1z M25,17h1v1h-1z M26,17h1v1h-1z M27,17h1v1h-1z M28,17h1v1h-1z M29,17h1v1h-1z M31,17h1v1h-1z M33,17h1v1h-1z M3,18h1v1h-1z M5,18h1v1h-1z M8,18h1v1h-1z M9,18h1v1h-1z M11,18h1v1h-1z M14,18h1v1h-1z M17,18h1v1h-1z M18,18h1v1h-1z M19,18h1v1h-1z M20,18h1v1h-1z M22,18h1v1h-1z M23,18h1v1h-1z M26,18h1v1h-1z M28,18h1v1h-1z M29,18h1v1h-1z M33,18h1v1h-1z M34,18h1v1h-1z M3,19h1v1h-1z M4,19h1v1h-1z M5,19h1v1h-1z M6,19h1v1h-1z M10,19h1v1h-1z M12,19h1v1h-1z M13,19h1v1h-1z M14,19h1v1h-1z M15,19h1v1h-1z M19,19h1v1h-1z M20,19h1v1h-1z M21,19h1v1h-1z M22,19h1v1h-1z M26,19h1v1h-1z M28,19h1v1h-1z M29,19h1v1h-1z M32,19h1v1h-1z M34,19h1v1h-1z M4,20h1v1h-1z M5,20h1v1h-1z M7,20h1v1h-1z M8,20h1v1h-1z M11,20h1v1h-1z M12,20h1v1h-1z M13,20h1v1h-1z M14,20h1v1h-1z M16,20h1v1h-1z M20,20h1v1h-1z M24,20h1v1h-1z M26,20h1v1h-1z M31,20h1v1h-1z M33,20h1v1h-1z M34,20h1v1h-1z M2,21h1v1h-1z M3,21h1v1h-1z M9,21h1v1h-1z M10,21h1v1h-1z M11,21h1v1h-1z M14,21h1v1h-1z M15,21h1v1h-1z M16,21h1v1h-1z M17,21h1v1h-1z M18,21h1v1h-1z M19,21h1v1h-1z M22,21h1v1h-1z M23,21h1v1h-1z M24,21h1v1h-1z M26,21h1v1h-1z M27,21h1v1h-1z M30,21h1v1h-1z M31,21h1v1h-1z M33,21h1v1h-1z M3,22h1v1h-1z M8,22h1v1h-1z M9,22h1v1h-1z M11,22h1v1h-1z M13,22h1v1h-1z M16,22h1v1h-1z M19,22h1v1h-1z M20,22h1v1h-1z M21,22h1v1h-1z M22,22h1v1h-1z M23,22h1v1h-1z M24,22h1v1h-1z M28,22h1v1h-1z M31,22h1v1h-1z M33,22h1v1h-1z M34,22h1v1h-1z M5,23h1v1h-1z M7,23h1v1h-1z M13,23h1v1h-1z M16,23h1v1h-1z M26,23h1v1h-1z M28,23h1v1h-1z M29,23h1v1h-1z M31,23h1v1h-1z M34,23h1v1h-1z M2,24h1v1h-1z M5,24h1v1h-1z M7,24h1v1h-1z M8,24h1v1h-1z M11,24h1v1h-1z M12,24h1v1h-1z M15,24h1v1h-1z M18,24h1v1h-1z M22,24h1v1h-1z M23,24h1v1h-1z M28,24h1v1h-1z M30,24h1v1h-1z M31,24h1v1h-1z M32,24h1v1h-1z M33,24h1v1h-1z M34,24h1v1h-1z M3,25h1v1h-1z M5,25h1v1h-1z M11,25h1v1h-1z M12,25h1v1h-1z M13,25h1v1h-1z M17,25h1v1h-1z M19,25h1v1h-1z M20,25h1v1h-1z M21,25h1v1h-1z M22,25h1v1h-1z M23,25h1v1h-1z M24,25h1v1h-1z M26,25h1v1h-1z M27,25h1v1h-1z M29,25h1v1h-1z M31,25h1v1h-1z M33,25h1v1h-1z M2,26h1v1h-1z M4,26h1v1h-1z M5,26h1v1h-1z M6,26h1v1h-1z M7,26h1v1h-1z M8,26h1v1h-1z M9,26h1v1h-1z M12,26h1v1h-1z M14,26h1v1h-1z M19,26h1v1h-1z M20,26h1v1h-1z M23,26h1v1h-1z M25,26h1v1h-1z M26,26h1v1h-1z M27,26h1v1h-1z M28,26h1v1h-1z M29,26h1v1h-1z M30,26h1v1h-1z M31,26h1v1h-1z M10,27h1v1h-1z M13,27h1v1h-1z M14,27h1v1h-1z M15,27h1v1h-1z M19,27h1v1h-1z M20,27h1v1h-1z M22,27h1v1h-1z M23,27h1v1h-1z M24,27h1v1h-1z M25,27h1v1h-1z M26,27h1v1h-1z M30,27h1v1h-1z M31,27h1v1h-1z M33,27h1v1h-1z M34,27h1v1h-1z M2,28h1v1h-1z M3,28h1v1h-1z M4,28h1v1h-1z M5,28h1v1h-1z M6,28h1v1h-1z M7,28h1v1h-1z M8,28h1v1h-1z M10,28h1v1h-1z M13,28h1v1h-1z M14,28h1v1h-1z M16,28h1v1h-1z M19,28h1v1h-1z M20,28h1v1h-1z M23,28h1v1h-1z M24,28h1v1h-1z M25,28h1v1h-1z M26,28h1v1h-1z M28,28h1v1h-1z M30,28h1v1h-1z M33,28h1v1h-1z M34,28h1v1h-1z M2,29h1v1h-1z M8,29h1v1h-1z M10,29h1v1h-1z M11,29h1v1h-1z M12,29h1v1h-1z M14,29h1v1h-1z M15,29h1v1h-1z M16,29h1v1h-1z M17,29h1v1h-1z M19,29h1v1h-1z M21,29h1v1h-1z M23,29h1v1h-1z M24,29h1v1h-1z M25,29h1v1h-1z M26,29h1v1h-1z M30,29h1v1h-1z M31,29h1v1h-1z M33,29h1v1h-1z M2,30h1v1h-1z M4,30h1v1h-1z M5,30h1v1h-1z M6,30h1v1h-1z M8,30h1v1h-1z M10,30h1v1h-1z M11,30h1v1h-1z M13,30h1v1h-1z M16,30h1v1h-1z M19,30h1v1h-1z M20,30h1v1h-1z M22,30h1v1h-1z M23,30h1v1h-1z M26,30h1v1h-1z M27,30h1v1h-1z M28,30h1v1h-1z M29,30h1v1h-1z M30,30h1v1h-1z M31,30h1v1h-1z M33,30h1v1h-1z M2,31h1v1h-1z M4,31h1v1h-1z M5,31h1v1h-1z M6,31h1v1h-1z M8,31h1v1h-1z M11,31h1v1h-1z M13,31h1v1h-1z M16,31h1v1h-1z M19,31h1v1h-1z M20,31h1v1h-1z M22,31h1v1h-1z M23,31h1v1h-1z M24,31h1v1h-1z M25,31h1v1h-1z M27,31h1v1h-1z M30,31h1v1h-1z M34,31h1v1h-1z M2,32h1v1h-1z M4,32h1v1h-1z M5,32h1v1h-1z M6,32h1v1h-1z M8,32h1v1h-1z M10,32h1v1h-1z M12,32h1v1h-1z M15,32h1v1h-1z M19,32h1v1h-1z M22,32h1v1h-1z M26,32h1v1h-1z M27,32h1v1h-1z M30,32h1v1h-1z M31,32h1v1h-1z M34,32h1v1h-1z M2,33h1v1h-1z M8,33h1v1h-1z M10,33h1v1h-1z M13,33h1v1h-1z M17,33h1v1h-1z M19,33h1v1h-1z M23,33h1v1h-1z M24,33h1v1h-1z M26,33h1v1h-1z M27,33h1v1h-1z M29,33h1v1h-1z M30,33h1v1h-1z M31,33h1v1h-1z M33,33h1v1h-1z M2,34h1v1h-1z M3,34h1v1h-1z M4,34h1v1h-1z M5,34h1v1h-1z M6,34h1v1h-1z M7,34h1v1h-1z M8,34h1v1h-1z M10,34h1v1h-1z M12,34h1v1h-1z M14,34h1v1h-1z M19,34h1v1h-1z M20,34h1v1h-1z M23,34h1v1h-1z M26,34h1v1h-1z M28,34h1v1h-1z M29,34h1v1h-1z M33,34h1v1h-1z M34,34h1v1h-1z \' fill=\'#000000\'/></svg>\n            </div>\n\n            <div style=\"font-weight: bold; text-decoration: underline; line-height: 1.25; margin-top: 8px; text-transform: uppercase;\">\n                Pejabat Kuwu Karangwangi\n            </div>\n            \n        </div>\n        <div style=\"clear: both;\"></div>\n\n        <div style=\"margin-top: 45px; font-size: 9pt; text-align: left; color: #334155; font-style: italic; border-top: 1px solid #cbd5e1; padding-top: 6px; font-family: \'Times New Roman\', serif;\">\n            Dokumen ini telah ditandatangani secara elektronik melalui Sistem Informasi Terpadu Kesejahteraan Sosial (SIPANDU SOSIAL) Pemerintah Kabupaten Cirebon.\n        </div>\n</div>', NULL, NULL, 'final', 'DS-BUIOZ0-261105-6686', '2026-11-05 00:55:36', 'Pejabat Kuwu Karangwangi', 'Kuwu', 4, NULL, '2026-11-05 00:55:36', '2026-11-05 00:55:36'),
(13, 6, 'sptjm', '440/70/SPTJM-KAR/XI/2026', '2026-11-05', '<div style=\"font-family: \'Times New Roman\', serif; line-height: 1.5; color: #000;\">\n<div style=\"border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 20px;\">\n    <table style=\"width: 100%; border-collapse: collapse; border: none;\">\n        <tr>\n            <td style=\"width: 80px; vertical-align: middle; text-align: center; padding: 0;\">\n                <img src=\"/images/surat/logo_cirebon.png\" alt=\"Logo Pemkab Cirebon\" style=\"width: 72px; height: auto;\" />\n            </td>\n            <td style=\"text-align: center; vertical-align: middle; padding: 0 10px;\">\n                <h3 style=\"margin: 0; font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;\">PEMERINTAH KABUPATEN CIREBON</h3>\n                <h4 style=\"margin: 2px 0; font-size: 12pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;\">KECAMATAN Depok</h4>\n                <h2 style=\"margin: 3px 0; font-size: 15pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;\">KANTOR KUWU / KELURAHAN Karangwangi</h2>\n                <p style=\"margin: 2px 0 0; font-size: 9.5pt; font-style: normal; color: #111;\">Jl. Raya Desa Karangwangi, Kec. Depok | Telp: 0231-156491</p>\n            </td>\n            <td style=\"width: 80px; padding: 0;\"></td>\n        </tr>\n    </table>\n</div>\n\n<div style=\"text-align: center; margin-bottom: 20px;\">\n    <h3 style=\"margin:0; text-decoration: underline; text-transform:uppercase;\">SURAT PERNYATAAN TANGGUNG JAWAB MUTLAK (SPTJM)</h3>\n    <p style=\"margin:4px 0 0; font-size: 13px;\">Nomor: 440/70/SPTJM-KAR/XI/2026</p>\n</div>\n\n<p style=\"font-size: 14px;\">Yang bertanda tangan di bawah ini:</p>\n<table style=\"width: 90%; margin: 5px auto 15px; font-size: 14px;\">\n    <tr><td style=\"width: 25%;\">Nama</td><td>: <strong>Pejabat Kuwu Karangwangi</strong></td></tr>\n    <tr><td>Jabatan</td><td>: Kuwu Karangwangi Kec. Depok</td></tr>\n    <tr><td>Alamat Kantor</td><td>: Jl. Raya Desa Karangwangi, Kec. Depok</td></tr>\n</table>\n\n<p style=\"text-align: justify; font-size: 14px;\">Dengan ini menyatakan dengan sadar dan sebenar-benarnya serta bertanggung jawab penuh bahwa:</p>\n<table style=\"width: 90%; margin: 5px auto 15px; font-size: 14px;\">\n    <tr><td style=\"width: 25%;\">Nama Pasien</td><td>: <strong>Dzikri Wahid Amrullah</strong></td></tr>\n    <tr><td>NIK Pasien</td><td>: 3173081609051002</td></tr>\n    <tr><td>Alamat</td><td>: Desa Karang Wangi, RT 01 RW 01, Kecamatan Depok, Kabupaten Cirebon</td></tr>\n    <tr><td>Status Pasien</td><td>: Pasien Rawat Inap di RSUD ARJAWINANGUN</td></tr>\n</table>\n\n<p style=\"text-indent: 30px; text-align: justify; font-size: 14px;\">\n    Adalah benar warga kami yang bertempat tinggal di Desa Karangwangi dan tergolong keluarga tidak mampu (miskin), serta seluruh berkas administrasi dan data yang diajukan untuk memperoleh bantuan JAMKESDA Kabupaten Cirebon adalah benar dan sah.\n</p>\n\n<p style=\"text-indent: 30px; text-align: justify; font-size: 14px;\">\n    Apabila di kemudian hari terbukti pernyataan ini tidak benar atau dipalsukan, maka saya bersedia menerima sanksi sesuai dengan peraturan perundang-undangan yang berlaku.\n</p>\n\n<p style=\"text-indent: 30px; text-align: justify; font-size: 14px;\">\n    Demikian Surat Pernyataan Tanggung Jawab Mutlak (SPTJM) ini dibuat dengan penuh tanggung jawab.\n</p>\n\n\n        <div style=\"margin-top: 24px; margin-left: 55%; width: 45%; text-align: center; font-family: \'Times New Roman\', serif; font-size: 11pt; color: #000;\">\n            <div style=\"font-weight: bold; text-transform: uppercase; line-height: 1.25;\">\n                Kuwu Karangwangi\n            </div>\n            <div style=\"font-weight: bold; text-transform: uppercase; line-height: 1.25; margin-bottom: 8px;\">\n                KABUPATEN CIREBON\n            </div>\n            \n            <div style=\"margin: 8px auto; width: 85px; height: 85px; display: flex; align-items: center; justify-content: center;\">\n                <svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 37 37\' width=\'82\' height=\'82\' shape-rendering=\'crispEdges\'><path d=\'M2,2h1v1h-1z M3,2h1v1h-1z M4,2h1v1h-1z M5,2h1v1h-1z M6,2h1v1h-1z M7,2h1v1h-1z M8,2h1v1h-1z M12,2h1v1h-1z M17,2h1v1h-1z M18,2h1v1h-1z M19,2h1v1h-1z M21,2h1v1h-1z M22,2h1v1h-1z M23,2h1v1h-1z M24,2h1v1h-1z M25,2h1v1h-1z M28,2h1v1h-1z M29,2h1v1h-1z M30,2h1v1h-1z M31,2h1v1h-1z M32,2h1v1h-1z M33,2h1v1h-1z M34,2h1v1h-1z M2,3h1v1h-1z M8,3h1v1h-1z M11,3h1v1h-1z M15,3h1v1h-1z M16,3h1v1h-1z M17,3h1v1h-1z M18,3h1v1h-1z M19,3h1v1h-1z M21,3h1v1h-1z M22,3h1v1h-1z M23,3h1v1h-1z M25,3h1v1h-1z M28,3h1v1h-1z M34,3h1v1h-1z M2,4h1v1h-1z M4,4h1v1h-1z M5,4h1v1h-1z M6,4h1v1h-1z M8,4h1v1h-1z M10,4h1v1h-1z M13,4h1v1h-1z M18,4h1v1h-1z M25,4h1v1h-1z M28,4h1v1h-1z M30,4h1v1h-1z M31,4h1v1h-1z M32,4h1v1h-1z M34,4h1v1h-1z M2,5h1v1h-1z M4,5h1v1h-1z M5,5h1v1h-1z M6,5h1v1h-1z M8,5h1v1h-1z M11,5h1v1h-1z M14,5h1v1h-1z M15,5h1v1h-1z M17,5h1v1h-1z M18,5h1v1h-1z M19,5h1v1h-1z M20,5h1v1h-1z M21,5h1v1h-1z M24,5h1v1h-1z M25,5h1v1h-1z M28,5h1v1h-1z M30,5h1v1h-1z M31,5h1v1h-1z M32,5h1v1h-1z M34,5h1v1h-1z M2,6h1v1h-1z M4,6h1v1h-1z M5,6h1v1h-1z M6,6h1v1h-1z M8,6h1v1h-1z M11,6h1v1h-1z M14,6h1v1h-1z M15,6h1v1h-1z M16,6h1v1h-1z M17,6h1v1h-1z M18,6h1v1h-1z M19,6h1v1h-1z M23,6h1v1h-1z M24,6h1v1h-1z M25,6h1v1h-1z M28,6h1v1h-1z M30,6h1v1h-1z M31,6h1v1h-1z M32,6h1v1h-1z M34,6h1v1h-1z M2,7h1v1h-1z M8,7h1v1h-1z M12,7h1v1h-1z M13,7h1v1h-1z M14,7h1v1h-1z M16,7h1v1h-1z M17,7h1v1h-1z M18,7h1v1h-1z M19,7h1v1h-1z M21,7h1v1h-1z M22,7h1v1h-1z M25,7h1v1h-1z M26,7h1v1h-1z M28,7h1v1h-1z M34,7h1v1h-1z M2,8h1v1h-1z M3,8h1v1h-1z M4,8h1v1h-1z M5,8h1v1h-1z M6,8h1v1h-1z M7,8h1v1h-1z M8,8h1v1h-1z M10,8h1v1h-1z M12,8h1v1h-1z M14,8h1v1h-1z M16,8h1v1h-1z M18,8h1v1h-1z M20,8h1v1h-1z M22,8h1v1h-1z M24,8h1v1h-1z M26,8h1v1h-1z M28,8h1v1h-1z M29,8h1v1h-1z M30,8h1v1h-1z M31,8h1v1h-1z M32,8h1v1h-1z M33,8h1v1h-1z M34,8h1v1h-1z M10,9h1v1h-1z M13,9h1v1h-1z M17,9h1v1h-1z M19,9h1v1h-1z M21,9h1v1h-1z M22,9h1v1h-1z M23,9h1v1h-1z M24,9h1v1h-1z M25,9h1v1h-1z M2,10h1v1h-1z M3,10h1v1h-1z M4,10h1v1h-1z M6,10h1v1h-1z M7,10h1v1h-1z M8,10h1v1h-1z M9,10h1v1h-1z M10,10h1v1h-1z M14,10h1v1h-1z M17,10h1v1h-1z M21,10h1v1h-1z M22,10h1v1h-1z M23,10h1v1h-1z M25,10h1v1h-1z M26,10h1v1h-1z M27,10h1v1h-1z M28,10h1v1h-1z M32,10h1v1h-1z M3,11h1v1h-1z M5,11h1v1h-1z M11,11h1v1h-1z M13,11h1v1h-1z M14,11h1v1h-1z M15,11h1v1h-1z M20,11h1v1h-1z M23,11h1v1h-1z M26,11h1v1h-1z M28,11h1v1h-1z M29,11h1v1h-1z M31,11h1v1h-1z M32,11h1v1h-1z M34,11h1v1h-1z M2,12h1v1h-1z M3,12h1v1h-1z M6,12h1v1h-1z M8,12h1v1h-1z M12,12h1v1h-1z M13,12h1v1h-1z M14,12h1v1h-1z M16,12h1v1h-1z M18,12h1v1h-1z M20,12h1v1h-1z M24,12h1v1h-1z M26,12h1v1h-1z M28,12h1v1h-1z M34,12h1v1h-1z M6,13h1v1h-1z M10,13h1v1h-1z M11,13h1v1h-1z M12,13h1v1h-1z M14,13h1v1h-1z M15,13h1v1h-1z M16,13h1v1h-1z M17,13h1v1h-1z M19,13h1v1h-1z M23,13h1v1h-1z M24,13h1v1h-1z M30,13h1v1h-1z M31,13h1v1h-1z M33,13h1v1h-1z M5,14h1v1h-1z M8,14h1v1h-1z M10,14h1v1h-1z M12,14h1v1h-1z M13,14h1v1h-1z M16,14h1v1h-1z M17,14h1v1h-1z M23,14h1v1h-1z M28,14h1v1h-1z M34,14h1v1h-1z M3,15h1v1h-1z M7,15h1v1h-1z M9,15h1v1h-1z M10,15h1v1h-1z M12,15h1v1h-1z M13,15h1v1h-1z M16,15h1v1h-1z M21,15h1v1h-1z M22,15h1v1h-1z M23,15h1v1h-1z M24,15h1v1h-1z M26,15h1v1h-1z M28,15h1v1h-1z M29,15h1v1h-1z M32,15h1v1h-1z M34,15h1v1h-1z M3,16h1v1h-1z M4,16h1v1h-1z M8,16h1v1h-1z M9,16h1v1h-1z M15,16h1v1h-1z M22,16h1v1h-1z M23,16h1v1h-1z M24,16h1v1h-1z M30,16h1v1h-1z M31,16h1v1h-1z M33,16h1v1h-1z M34,16h1v1h-1z M2,17h1v1h-1z M3,17h1v1h-1z M4,17h1v1h-1z M5,17h1v1h-1z M7,17h1v1h-1z M9,17h1v1h-1z M10,17h1v1h-1z M11,17h1v1h-1z M13,17h1v1h-1z M17,17h1v1h-1z M18,17h1v1h-1z M19,17h1v1h-1z M20,17h1v1h-1z M21,17h1v1h-1z M22,17h1v1h-1z M23,17h1v1h-1z M24,17h1v1h-1z M25,17h1v1h-1z M26,17h1v1h-1z M27,17h1v1h-1z M28,17h1v1h-1z M29,17h1v1h-1z M31,17h1v1h-1z M33,17h1v1h-1z M2,18h1v1h-1z M3,18h1v1h-1z M6,18h1v1h-1z M7,18h1v1h-1z M8,18h1v1h-1z M9,18h1v1h-1z M11,18h1v1h-1z M14,18h1v1h-1z M17,18h1v1h-1z M18,18h1v1h-1z M22,18h1v1h-1z M23,18h1v1h-1z M26,18h1v1h-1z M28,18h1v1h-1z M29,18h1v1h-1z M33,18h1v1h-1z M34,18h1v1h-1z M2,19h1v1h-1z M4,19h1v1h-1z M5,19h1v1h-1z M6,19h1v1h-1z M11,19h1v1h-1z M13,19h1v1h-1z M14,19h1v1h-1z M15,19h1v1h-1z M19,19h1v1h-1z M20,19h1v1h-1z M21,19h1v1h-1z M22,19h1v1h-1z M26,19h1v1h-1z M28,19h1v1h-1z M29,19h1v1h-1z M32,19h1v1h-1z M34,19h1v1h-1z M2,20h1v1h-1z M3,20h1v1h-1z M4,20h1v1h-1z M5,20h1v1h-1z M7,20h1v1h-1z M8,20h1v1h-1z M11,20h1v1h-1z M13,20h1v1h-1z M14,20h1v1h-1z M16,20h1v1h-1z M19,20h1v1h-1z M20,20h1v1h-1z M24,20h1v1h-1z M26,20h1v1h-1z M31,20h1v1h-1z M33,20h1v1h-1z M34,20h1v1h-1z M4,21h1v1h-1z M5,21h1v1h-1z M6,21h1v1h-1z M7,21h1v1h-1z M9,21h1v1h-1z M10,21h1v1h-1z M14,21h1v1h-1z M15,21h1v1h-1z M16,21h1v1h-1z M17,21h1v1h-1z M18,21h1v1h-1z M19,21h1v1h-1z M20,21h1v1h-1z M22,21h1v1h-1z M23,21h1v1h-1z M24,21h1v1h-1z M26,21h1v1h-1z M27,21h1v1h-1z M30,21h1v1h-1z M31,21h1v1h-1z M33,21h1v1h-1z M2,22h1v1h-1z M3,22h1v1h-1z M4,22h1v1h-1z M8,22h1v1h-1z M11,22h1v1h-1z M13,22h1v1h-1z M16,22h1v1h-1z M19,22h1v1h-1z M20,22h1v1h-1z M21,22h1v1h-1z M22,22h1v1h-1z M23,22h1v1h-1z M24,22h1v1h-1z M28,22h1v1h-1z M31,22h1v1h-1z M33,22h1v1h-1z M34,22h1v1h-1z M3,23h1v1h-1z M5,23h1v1h-1z M9,23h1v1h-1z M13,23h1v1h-1z M16,23h1v1h-1z M26,23h1v1h-1z M28,23h1v1h-1z M29,23h1v1h-1z M31,23h1v1h-1z M34,23h1v1h-1z M2,24h1v1h-1z M4,24h1v1h-1z M7,24h1v1h-1z M8,24h1v1h-1z M11,24h1v1h-1z M15,24h1v1h-1z M18,24h1v1h-1z M22,24h1v1h-1z M23,24h1v1h-1z M28,24h1v1h-1z M30,24h1v1h-1z M31,24h1v1h-1z M32,24h1v1h-1z M33,24h1v1h-1z M34,24h1v1h-1z M3,25h1v1h-1z M6,25h1v1h-1z M10,25h1v1h-1z M13,25h1v1h-1z M17,25h1v1h-1z M19,25h1v1h-1z M20,25h1v1h-1z M21,25h1v1h-1z M22,25h1v1h-1z M23,25h1v1h-1z M24,25h1v1h-1z M26,25h1v1h-1z M27,25h1v1h-1z M29,25h1v1h-1z M31,25h1v1h-1z M33,25h1v1h-1z M2,26h1v1h-1z M5,26h1v1h-1z M6,26h1v1h-1z M8,26h1v1h-1z M11,26h1v1h-1z M12,26h1v1h-1z M14,26h1v1h-1z M19,26h1v1h-1z M20,26h1v1h-1z M23,26h1v1h-1z M25,26h1v1h-1z M26,26h1v1h-1z M27,26h1v1h-1z M28,26h1v1h-1z M29,26h1v1h-1z M30,26h1v1h-1z M31,26h1v1h-1z M10,27h1v1h-1z M11,27h1v1h-1z M13,27h1v1h-1z M14,27h1v1h-1z M15,27h1v1h-1z M19,27h1v1h-1z M20,27h1v1h-1z M22,27h1v1h-1z M23,27h1v1h-1z M24,27h1v1h-1z M25,27h1v1h-1z M26,27h1v1h-1z M30,27h1v1h-1z M31,27h1v1h-1z M33,27h1v1h-1z M34,27h1v1h-1z M2,28h1v1h-1z M3,28h1v1h-1z M4,28h1v1h-1z M5,28h1v1h-1z M6,28h1v1h-1z M7,28h1v1h-1z M8,28h1v1h-1z M10,28h1v1h-1z M11,28h1v1h-1z M13,28h1v1h-1z M14,28h1v1h-1z M16,28h1v1h-1z M19,28h1v1h-1z M20,28h1v1h-1z M23,28h1v1h-1z M24,28h1v1h-1z M25,28h1v1h-1z M26,28h1v1h-1z M28,28h1v1h-1z M30,28h1v1h-1z M33,28h1v1h-1z M34,28h1v1h-1z M2,29h1v1h-1z M8,29h1v1h-1z M10,29h1v1h-1z M11,29h1v1h-1z M12,29h1v1h-1z M14,29h1v1h-1z M15,29h1v1h-1z M16,29h1v1h-1z M17,29h1v1h-1z M19,29h1v1h-1z M21,29h1v1h-1z M23,29h1v1h-1z M24,29h1v1h-1z M25,29h1v1h-1z M26,29h1v1h-1z M30,29h1v1h-1z M31,29h1v1h-1z M33,29h1v1h-1z M2,30h1v1h-1z M4,30h1v1h-1z M5,30h1v1h-1z M6,30h1v1h-1z M8,30h1v1h-1z M10,30h1v1h-1z M11,30h1v1h-1z M12,30h1v1h-1z M13,30h1v1h-1z M16,30h1v1h-1z M19,30h1v1h-1z M20,30h1v1h-1z M22,30h1v1h-1z M23,30h1v1h-1z M26,30h1v1h-1z M27,30h1v1h-1z M28,30h1v1h-1z M29,30h1v1h-1z M30,30h1v1h-1z M31,30h1v1h-1z M33,30h1v1h-1z M2,31h1v1h-1z M4,31h1v1h-1z M5,31h1v1h-1z M6,31h1v1h-1z M8,31h1v1h-1z M13,31h1v1h-1z M16,31h1v1h-1z M19,31h1v1h-1z M20,31h1v1h-1z M22,31h1v1h-1z M23,31h1v1h-1z M24,31h1v1h-1z M25,31h1v1h-1z M27,31h1v1h-1z M30,31h1v1h-1z M34,31h1v1h-1z M2,32h1v1h-1z M4,32h1v1h-1z M5,32h1v1h-1z M6,32h1v1h-1z M8,32h1v1h-1z M10,32h1v1h-1z M11,32h1v1h-1z M15,32h1v1h-1z M19,32h1v1h-1z M22,32h1v1h-1z M26,32h1v1h-1z M27,32h1v1h-1z M30,32h1v1h-1z M31,32h1v1h-1z M34,32h1v1h-1z M2,33h1v1h-1z M8,33h1v1h-1z M10,33h1v1h-1z M12,33h1v1h-1z M13,33h1v1h-1z M17,33h1v1h-1z M19,33h1v1h-1z M23,33h1v1h-1z M24,33h1v1h-1z M26,33h1v1h-1z M27,33h1v1h-1z M29,33h1v1h-1z M30,33h1v1h-1z M31,33h1v1h-1z M33,33h1v1h-1z M2,34h1v1h-1z M3,34h1v1h-1z M4,34h1v1h-1z M5,34h1v1h-1z M6,34h1v1h-1z M7,34h1v1h-1z M8,34h1v1h-1z M10,34h1v1h-1z M12,34h1v1h-1z M14,34h1v1h-1z M19,34h1v1h-1z M20,34h1v1h-1z M23,34h1v1h-1z M26,34h1v1h-1z M28,34h1v1h-1z M29,34h1v1h-1z M33,34h1v1h-1z M34,34h1v1h-1z \' fill=\'#000000\'/></svg>\n            </div>\n\n            <div style=\"font-weight: bold; text-decoration: underline; line-height: 1.25; margin-top: 8px; text-transform: uppercase;\">\n                Pejabat Kuwu Karangwangi\n            </div>\n            \n        </div>\n        <div style=\"clear: both;\"></div>\n\n        <div style=\"margin-top: 45px; font-size: 9pt; text-align: left; color: #334155; font-style: italic; border-top: 1px solid #cbd5e1; padding-top: 6px; font-family: \'Times New Roman\', serif;\">\n            Dokumen ini telah ditandatangani secara elektronik melalui Sistem Informasi Terpadu Kesejahteraan Sosial (SIPANDU SOSIAL) Pemerintah Kabupaten Cirebon.\n        </div>\n</div>', NULL, NULL, 'final', 'DS-E9XXMS-261105-8915', '2026-11-05 00:55:36', 'Pejabat Kuwu Karangwangi', 'Kuwu', 4, NULL, '2026-11-05 00:55:36', '2026-11-05 00:55:36');

-- --------------------------------------------------------

--
-- Table structure for table `surat_rekomendasis`
--

CREATE TABLE `surat_rekomendasis` (
  `id` bigint UNSIGNED NOT NULL,
  `pengajuan_id` bigint UNSIGNED NOT NULL,
  `nomor_surat` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nomor surat rekomendasi resmi Dinsos',
  `tanggal_surat` date NOT NULL,
  `path_dokumen` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Path file surat rekomendasi',
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `dibuat_oleh` bigint UNSIGNED NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `surat_rekomendasis`
--

INSERT INTO `surat_rekomendasis` (`id`, `pengajuan_id`, `nomor_surat`, `tanggal_surat`, `path_dokumen`, `status`, `dibuat_oleh`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 4, '460 / 014 / LINJAMSOS / XI / 2026', '2026-11-03', NULL, 'terbit', 2, 'Rekomendasi diterbitkan sesuai kuota JAMKESDA APBD 2026.', '2026-11-04 07:17:39', '2026-11-04 07:17:39'),
(2, 5, '460 / 002 / LINJAMSOS / XI / 2026', '2026-11-05', NULL, 'terbit', 2, NULL, '2026-11-04 23:47:27', '2026-11-04 23:47:27'),
(3, 6, '460 / 003 / LINJAMSOS / XI / 2026', '2026-11-05', NULL, 'terbit', 2, NULL, '2026-11-05 00:58:57', '2026-11-05 00:58:57');

-- --------------------------------------------------------

--
-- Table structure for table `template_surats`
--

CREATE TABLE `template_surats` (
  `id` bigint UNSIGNED NOT NULL,
  `jenis_surat` enum('surat_permohonan','sktm','sptjm','surat_rekomendasi') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_template` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `desa_kelurahan_id` bigint UNSIGNED DEFAULT NULL,
  `konten_template` longtext COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Konten HTML dengan placeholder seperti {{nama_pasien}}',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `dibuat_oleh` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `template_surats`
--

INSERT INTO `template_surats` (`id`, `jenis_surat`, `nama_template`, `desa_kelurahan_id`, `konten_template`, `keterangan`, `is_active`, `dibuat_oleh`, `created_at`, `updated_at`) VALUES
(1, 'surat_permohonan', 'Format Standar Surat Permohonan Desa / Kuwu', NULL, '<div style=\"font-family: \'Times New Roman\', serif; line-height: 1.5; color: #000;\">\n<div style=\"border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 20px;\">\n    <table style=\"width: 100%; border-collapse: collapse; border: none;\">\n        <tr>\n            <td style=\"width: 80px; vertical-align: middle; text-align: center; padding: 0;\">\n                <img src=\"/images/surat/logo_cirebon.png\" alt=\"Logo Pemkab Cirebon\" style=\"width: 72px; height: auto;\" />\n            </td>\n            <td style=\"text-align: center; vertical-align: middle; padding: 0 10px;\">\n                <h3 style=\"margin: 0; font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;\">PEMERINTAH KABUPATEN CIREBON</h3>\n                <h4 style=\"margin: 2px 0; font-size: 12pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;\">KECAMATAN {{kecamatan}}</h4>\n                <h2 style=\"margin: 3px 0; font-size: 15pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;\">KANTOR KUWU / KELURAHAN {{desa}}</h2>\n                <p style=\"margin: 2px 0 0; font-size: 9.5pt; font-style: normal; color: #111;\">{{alamat_kantor}} | Telp: {{telepon_kantor}}</p>\n            </td>\n            <td style=\"width: 80px; padding: 0;\"></td>\n        </tr>\n    </table>\n</div>\n\n<table style=\"width: 100%; margin-bottom: 15px; font-size: 14px;\">\n    <tr>\n        <td style=\"width: 10%;\">Nomor</td>\n        <td style=\"width: 50%;\">: {{nomor_surat}}</td>\n        <td style=\"width: 40%; text-align: right;\">{{desa}}, {{tanggal_surat}}</td>\n    </tr>\n    <tr>\n        <td>Sifat</td>\n        <td>: Penting / Segera</td>\n        <td>Kepada Yth.</td>\n    </tr>\n    <tr>\n        <td>Lampiran</td>\n        <td>: 1 (satu) Berkas</td>\n        <td><strong>Kepala Dinas Sosial Kab. Cirebon</strong></td>\n    </tr>\n    <tr>\n        <td>Perihal</td>\n        <td>: <u>Permohonan Rekomendasi JAMKESDA</u></td>\n        <td>di - <br>&nbsp;&nbsp;&nbsp;&nbsp;<strong>SUMBER</strong></td>\n    </tr>\n</table>\n\n<p style=\"text-indent: 30px; text-align: justify; font-size: 14px;\">\n    Dengan hormat, bersama ini Kuwu / Lurah {{desa}} Kecamatan {{kecamatan}} Kabupaten Cirebon, menerangkan bahwa warga kami yang tersebut di bawah ini:\n</p>\n\n<table style=\"width: 90%; margin: 10px auto; font-size: 14px;\">\n    <tr><td style=\"width: 30%;\">Nama Pasien</td><td>: <strong>{{nama_pasien}}</strong></td></tr>\n    <tr><td>NIK Pasien</td><td>: {{nik_pasien}}</td></tr>\n    <tr><td>Tempat / Tgl Lahir</td><td>: {{tempat_lahir}}, {{tanggal_lahir}}</td></tr>\n    <tr><td>Jenis Kelamin</td><td>: {{jenis_kelamin}}</td></tr>\n    <tr><td>Alamat</td><td>: {{alamat_lengkap_pasien}}</td></tr>\n    <tr><td>Sedang Dirawat di</td><td>: <strong>{{nama_rumah_sakit}}</strong> (Tgl Masuk: {{tanggal_rawat_inap}})</td></tr>\n    <tr><td>Status DTSEN</td><td>: {{status_dtsen}}</td></tr>\n</table>\n\n<p style=\"text-indent: 30px; text-align: justify; font-size: 14px;\">\n    Bahwa yang bersangkutan benar-benar tergolong keluarga tidak mampu (ekonomi lemah) dan saat ini sedang memerlukan bantuan pembiayaan jaminan kesehatan rawat inap di rumah sakit tersebut melalui program JAMKESDA Kabupaten Cirebon.\n</p>\n\n<p style=\"text-indent: 30px; text-align: justify; font-size: 14px;\">\n    Demikian permohonan ini kami sampaikan, atas bantuan dan perkenan Bapak Kepala Dinas Sosial kami ucapkan terima kasih.\n</p>\n\n{{ttd_digital_kuwu}}\n</div>', 'Template resmi permohonan rekomendasi JAMKESDA dari Pemerintah Desa ke Kepala Dinas Sosial Kab. Cirebon.', 1, 3, '2026-11-04 07:16:38', '2026-11-04 23:39:08'),
(2, 'sktm', 'Format Standar Surat Keterangan Tidak Mampu (SKTM)', NULL, '<div style=\"font-family: \'Times New Roman\', serif; line-height: 1.5; color: #000;\">\n<div style=\"border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 20px;\">\n    <table style=\"width: 100%; border-collapse: collapse; border: none;\">\n        <tr>\n            <td style=\"width: 80px; vertical-align: middle; text-align: center; padding: 0;\">\n                <img src=\"/images/surat/logo_cirebon.png\" alt=\"Logo Pemkab Cirebon\" style=\"width: 72px; height: auto;\" />\n            </td>\n            <td style=\"text-align: center; vertical-align: middle; padding: 0 10px;\">\n                <h3 style=\"margin: 0; font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;\">PEMERINTAH KABUPATEN CIREBON</h3>\n                <h4 style=\"margin: 2px 0; font-size: 12pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;\">KECAMATAN {{kecamatan}}</h4>\n                <h2 style=\"margin: 3px 0; font-size: 15pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;\">KANTOR KUWU / KELURAHAN {{desa}}</h2>\n                <p style=\"margin: 2px 0 0; font-size: 9.5pt; font-style: normal; color: #111;\">{{alamat_kantor}} | Telp: {{telepon_kantor}}</p>\n            </td>\n            <td style=\"width: 80px; padding: 0;\"></td>\n        </tr>\n    </table>\n</div>\n\n<div style=\"text-align: center; margin-bottom: 20px;\">\n    <h3 style=\"margin:0; text-decoration: underline; text-transform:uppercase;\">SURAT KETERANGAN TIDAK MAMPU</h3>\n    <p style=\"margin:4px 0 0; font-size: 13px;\">Nomor: {{nomor_surat}}</p>\n</div>\n\n<p style=\"text-indent: 30px; text-align: justify; font-size: 14px;\">\n    Yang bertanda tangan di bawah ini, Kuwu / Lurah {{desa}} Kecamatan {{kecamatan}} Kabupaten Cirebon, dengan ini menerangkan dengan sebenarnya bahwa:\n</p>\n\n<table style=\"width: 90%; margin: 10px auto; font-size: 14px;\">\n    <tr><td style=\"width: 30%;\">Nama Lengkap</td><td>: <strong>{{nama_pasien}}</strong></td></tr>\n    <tr><td>NIK</td><td>: {{nik_pasien}}</td></tr>\n    <tr><td>Tempat / Tgl Lahir</td><td>: {{tempat_lahir}}, {{tanggal_lahir}}</td></tr>\n    <tr><td>Jenis Kelamin</td><td>: {{jenis_kelamin}}</td></tr>\n    <tr><td>Alamat</td><td>: {{alamat_lengkap_pasien}}</td></tr>\n    <tr><td>Pekerjaan</td><td>: Tidak Bekerja / Buruh Harian Lepas</td></tr>\n</table>\n\n<p style=\"text-indent: 30px; text-align: justify; font-size: 14px;\">\n    Adalah benar-benar penduduk Desa {{desa}} Kecamatan {{kecamatan}} Kabupaten Cirebon, yang berdasarkan data dan pengamatan di lapangan tergolong dalam <strong>KELUARGA TIDAK MAMPU (MISKIN / RENTAN MISKIN)</strong>.\n</p>\n\n<p style=\"text-indent: 30px; text-align: justify; font-size: 14px;\">\n    Surat keterangan ini dibuat dan diberikan kepada yang bersangkutan khusus untuk kelengkapan administrasi <strong>Permohonan Jaminan Kesehatan Daerah (JAMKESDA) Kabupaten Cirebon</strong> di Rumah Sakit {{nama_rumah_sakit}}.\n</p>\n\n<p style=\"text-indent: 30px; text-align: justify; font-size: 14px;\">\n    Demikian surat keterangan ini kami buat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.\n</p>\n\n{{ttd_digital_kuwu}}\n</div>', 'Template resmi SKTM dari Pemerintah Desa/Kelurahan untuk keperluan JAMKESDA.', 1, 3, '2026-11-04 07:16:38', '2026-11-04 23:39:08'),
(3, 'sptjm', 'Format Standar SPTJM Kuwu / Lurah', NULL, '<div style=\"font-family: \'Times New Roman\', serif; line-height: 1.5; color: #000;\">\n<div style=\"border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 20px;\">\n    <table style=\"width: 100%; border-collapse: collapse; border: none;\">\n        <tr>\n            <td style=\"width: 80px; vertical-align: middle; text-align: center; padding: 0;\">\n                <img src=\"/images/surat/logo_cirebon.png\" alt=\"Logo Pemkab Cirebon\" style=\"width: 72px; height: auto;\" />\n            </td>\n            <td style=\"text-align: center; vertical-align: middle; padding: 0 10px;\">\n                <h3 style=\"margin: 0; font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;\">PEMERINTAH KABUPATEN CIREBON</h3>\n                <h4 style=\"margin: 2px 0; font-size: 12pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;\">KECAMATAN {{kecamatan}}</h4>\n                <h2 style=\"margin: 3px 0; font-size: 15pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;\">KANTOR KUWU / KELURAHAN {{desa}}</h2>\n                <p style=\"margin: 2px 0 0; font-size: 9.5pt; font-style: normal; color: #111;\">{{alamat_kantor}} | Telp: {{telepon_kantor}}</p>\n            </td>\n            <td style=\"width: 80px; padding: 0;\"></td>\n        </tr>\n    </table>\n</div>\n\n<div style=\"text-align: center; margin-bottom: 20px;\">\n    <h3 style=\"margin:0; text-decoration: underline; text-transform:uppercase;\">SURAT PERNYATAAN TANGGUNG JAWAB MUTLAK (SPTJM)</h3>\n    <p style=\"margin:4px 0 0; font-size: 13px;\">Nomor: {{nomor_surat}}</p>\n</div>\n\n<p style=\"font-size: 14px;\">Yang bertanda tangan di bawah ini:</p>\n<table style=\"width: 90%; margin: 5px auto 15px; font-size: 14px;\">\n    <tr><td style=\"width: 25%;\">Nama</td><td>: <strong>{{nama_kuwu}}</strong></td></tr>\n    <tr><td>Jabatan</td><td>: {{jabatan_pejabat}} {{desa}} Kec. {{kecamatan}}</td></tr>\n    <tr><td>Alamat Kantor</td><td>: {{alamat_kantor}}</td></tr>\n</table>\n\n<p style=\"text-align: justify; font-size: 14px;\">Dengan ini menyatakan dengan sadar dan sebenar-benarnya serta bertanggung jawab penuh bahwa:</p>\n<table style=\"width: 90%; margin: 5px auto 15px; font-size: 14px;\">\n    <tr><td style=\"width: 25%;\">Nama Pasien</td><td>: <strong>{{nama_pasien}}</strong></td></tr>\n    <tr><td>NIK Pasien</td><td>: {{nik_pasien}}</td></tr>\n    <tr><td>Alamat</td><td>: {{alamat_lengkap_pasien}}</td></tr>\n    <tr><td>Status Pasien</td><td>: Pasien Rawat Inap di {{nama_rumah_sakit}}</td></tr>\n</table>\n\n<p style=\"text-indent: 30px; text-align: justify; font-size: 14px;\">\n    Adalah benar warga kami yang bertempat tinggal di Desa {{desa}} dan tergolong keluarga tidak mampu (miskin), serta seluruh berkas administrasi dan data yang diajukan untuk memperoleh bantuan JAMKESDA Kabupaten Cirebon adalah benar dan sah.\n</p>\n\n<p style=\"text-indent: 30px; text-align: justify; font-size: 14px;\">\n    Apabila di kemudian hari terbukti pernyataan ini tidak benar atau dipalsukan, maka saya bersedia menerima sanksi sesuai dengan peraturan perundang-undangan yang berlaku.\n</p>\n\n<p style=\"text-indent: 30px; text-align: justify; font-size: 14px;\">\n    Demikian Surat Pernyataan Tanggung Jawab Mutlak (SPTJM) ini dibuat dengan penuh tanggung jawab.\n</p>\n\n{{ttd_digital_kuwu}}\n</div>', 'Surat Pernyataan Tanggung Jawab Mutlak Kuwu/Lurah atas kebenaran data warga tidak mampu.', 1, 3, '2026-11-04 07:16:38', '2026-11-04 23:39:08'),
(4, 'surat_rekomendasi', 'Format Standar Surat Rekomendasi JAMKESDA Dinas Sosial ke Dinas Kesehatan', NULL, '<div class=\"surat-jamkesda\" style=\"font-family: Arial, Helvetica, sans-serif; font-size: 11pt; line-height: 1.35; color: #000;\">\n    <!-- KOP SURAT RESMI DINAS SOSIAL KABUPATEN CIREBON -->\n    <table style=\"width: 100%; border-collapse: collapse; border: none; margin-bottom: 0;\">\n        <tr>\n            <td style=\"width: 95px; vertical-align: middle; text-align: left; padding: 0 0 4px 0;\">\n                <img src=\"/images/surat/logo_cirebon.png\" alt=\"Logo Pemkab Cirebon\" style=\"width: 86px; height: auto; display: block;\" />\n            </td>\n            <td style=\"text-align: center; vertical-align: middle; padding: 0 10px 4px 0;\">\n                <div style=\"font-family: Arial, Helvetica, sans-serif; font-size: 14pt; font-weight: bold; letter-spacing: 0.5px; margin: 0; line-height: 1.15; color: #000;\">\n                    PEMERINTAH KABUPATEN CIREBON\n                </div>\n                <div style=\"font-family: Arial, Helvetica, sans-serif; font-size: 21pt; font-weight: bold; letter-spacing: 3.5px; margin: 3px 0 1px 0; line-height: 1.15; color: #000;\">\n                    D I N A S &nbsp; S O S I A L\n                </div>\n                <div style=\"font-family: Arial, Helvetica, sans-serif; font-size: 9.5pt; line-height: 1.25; color: #000; margin-top: 3px;\">\n                    Jln. Sunan Drajat No. 16 Telp./Fax. (0231) 321728 SUMBER\n                </div>\n                <div style=\"font-family: Arial, Helvetica, sans-serif; font-size: 9.5pt; line-height: 1.25; color: #000;\">\n                    E-mail <u style=\"color: #0000ee;\">dinsos.kabcirebon@yahoo.co.id</u> &nbsp;Kode pos 45611\n                </div>\n            </td>\n        </tr>\n    </table>\n\n    <!-- GARIS PEMISAH KOP SURAT (Solid black line) -->\n    <div style=\"border-top: 2px solid #000; height: 1px; margin: 4px 0 14px 0;\"></div>\n\n    <!-- TANGGAL, NOMOR, LAMPIRAN, HAL & ALAMAT TUJUAN -->\n    <table style=\"width: 100%; border-collapse: collapse; font-family: Arial, Helvetica, sans-serif; font-size: 10.5pt; margin-bottom: 12px; line-height: 1.3;\">\n        <tr>\n            <td style=\"width: 13%; vertical-align: top; padding: 1px 0;\">Nomor</td>\n            <td style=\"width: 42%; vertical-align: top; padding: 1px 0;\">: {{NOMOR}}</td>\n            <td style=\"width: 45%; vertical-align: top; text-align: right; padding: 1px 15px 1px 0;\">Cirebon, {{TANGGAL_SURAT}}</td>\n        </tr>\n        <tr>\n            <td style=\"vertical-align: top; padding: 1px 0;\">Lampiran</td>\n            <td style=\"vertical-align: top; padding: 1px 0;\">: {{LAMPIRAN}}</td>\n            <td style=\"vertical-align: top; padding: 1px 0 1px 40px;\">Kepada</td>\n        </tr>\n        <tr>\n            <td style=\"vertical-align: top; padding: 1px 0;\">Hal</td>\n            <td style=\"vertical-align: top; padding: 1px 0;\">: {{HAL}}</td>\n            <td style=\"vertical-align: top; padding: 1px 0 1px 40px;\">Yth. Kepala Dinas Kesehatan</td>\n        </tr>\n        <tr>\n            <td colspan=\"2\" style=\"padding: 0;\"></td>\n            <td style=\"vertical-align: top; padding: 1px 0 1px 55px;\">di</td>\n        </tr>\n        <tr>\n            <td colspan=\"2\" style=\"padding: 0;\"></td>\n            <td style=\"vertical-align: top; padding: 1px 0 1px 75px; letter-spacing: 2px;\"><strong>S U M B E R</strong></td>\n        </tr>\n    </table>\n\n    <!-- PARAGRAF PEMBUKA -->\n    <p style=\"font-family: Arial, Helvetica, sans-serif; font-size: 10.5pt; text-align: justify; text-indent: 2.5em; margin: 14px 0 10px 0; line-height: 1.35; color: #000;\">\n        Berdasarkan Surat Keterangan dari Desa {{ASAL_NAMA}} Kecamatan {{ASAL_KECAMATAN}} Kabupaten Cirebon Nomor: {{ASAL_NOMOR}} Tanggal {{ASAL_TANGGAL}} tentang Permohonan Keringanan Pembiayaan Rumah Sakit, dengan mempertimbangkan kondisi pasien atas nama :\n    </p>\n\n    <!-- TABEL DATA PASIEN & KEPALA KELUARGA -->\n    <table style=\"width: 100%; border-collapse: collapse; font-family: Arial, Helvetica, sans-serif; font-size: 10.5pt; margin: 6px 0 10px 0; line-height: 1.35; color: #000;\">\n        <tr>\n            <td style=\"width: 25%; vertical-align: top; padding: 1.5px 0 1.5px 2.5em;\">Nama</td>\n            <td style=\"width: 2%; vertical-align: top; padding: 1.5px 0;\">:</td>\n            <td style=\"width: 73%; vertical-align: top; padding: 1.5px 0;\">{{PASIEN_NAMA}}</td>\n        </tr>\n        <tr>\n            <td style=\"vertical-align: top; padding: 1.5px 0 1.5px 2.5em;\">NIK</td>\n            <td style=\"vertical-align: top; padding: 1.5px 0;\">:</td>\n            <td style=\"width: 73%; vertical-align: top; padding: 1.5px 0;\">{{PASIEN_NIK}}</td>\n        </tr>\n        <tr>\n            <td style=\"vertical-align: top; padding: 1.5px 0 1.5px 2.5em;\">Tempat Tanggal Lahir</td>\n            <td style=\"vertical-align: top; padding: 1.5px 0;\">:</td>\n            <td style=\"width: 73%; vertical-align: top; padding: 1.5px 0;\">{{PASIEN_TTL}}</td>\n        </tr>\n        <tr>\n            <td style=\"vertical-align: top; padding: 1.5px 0 1.5px 2.5em;\">Jenis Kelamin</td>\n            <td style=\"vertical-align: top; padding: 1.5px 0;\">:</td>\n            <td style=\"width: 73%; vertical-align: top; padding: 1.5px 0;\">{{PASIEN_JK}}</td>\n        </tr>\n        <tr>\n            <td style=\"vertical-align: top; padding: 1.5px 0 1.5px 2.5em;\">Pekerjaan</td>\n            <td style=\"vertical-align: top; padding: 1.5px 0;\">:</td>\n            <td style=\"width: 73%; vertical-align: top; padding: 1.5px 0;\">{{PASIEN_PEKERJAAN}}</td>\n        </tr>\n        <tr>\n            <td style=\"vertical-align: top; padding: 1.5px 0 1.5px 2.5em;\">Alamat</td>\n            <td style=\"vertical-align: top; padding: 1.5px 0;\">:</td>\n            <td style=\"width: 73%; vertical-align: top; padding: 1.5px 0;\">{{PASIEN_ALAMAT}}</td>\n        </tr>\n        <tr>\n            <td colspan=\"3\" style=\"height: 8px;\"></td>\n        </tr>\n        <tr>\n            <td style=\"vertical-align: top; padding: 1.5px 0 1.5px 2.5em;\">Nama Kepala Keluarga</td>\n            <td style=\"vertical-align: top; padding: 1.5px 0;\">:</td>\n            <td style=\"width: 73%; vertical-align: top; padding: 1.5px 0;\">{{KK_NAMA}}</td>\n        </tr>\n        <tr>\n            <td style=\"vertical-align: top; padding: 1.5px 0 1.5px 2.5em;\">NIK</td>\n            <td style=\"vertical-align: top; padding: 1.5px 0;\">:</td>\n            <td style=\"width: 73%; vertical-align: top; padding: 1.5px 0;\">{{KK_NIK}}</td>\n        </tr>\n        <tr>\n            <td style=\"vertical-align: top; padding: 1.5px 0 1.5px 2.5em;\">Pekerjaan</td>\n            <td style=\"vertical-align: top; padding: 1.5px 0;\">:</td>\n            <td style=\"width: 73%; vertical-align: top; padding: 1.5px 0;\">{{KK_PEKERJAAN}}</td>\n        </tr>\n        <tr>\n            <td style=\"vertical-align: top; padding: 1.5px 0 1.5px 2.5em;\">Rumah Sakit</td>\n            <td style=\"vertical-align: top; padding: 1.5px 0;\">:</td>\n            <td style=\"width: 73%; vertical-align: top; padding: 1.5px 0;\">{{RUMAH_SAKIT}}</td>\n        </tr>\n    </table>\n\n    <!-- PARAGRAF DESIL / KETERANGAN KELUARGA TIDAK MAMPU -->\n    <p style=\"font-family: Arial, Helvetica, sans-serif; font-size: 10.5pt; text-align: justify; text-indent: 2.5em; margin: 12px 0 10px 0; line-height: 1.35; color: #000;\">\n        Orang tersebut merupakan keluarga tidak mampu, terdaftar pada {{STATUS_DESIL}} saat ini sedang membutuhkan bantuan biaya perawatan rumah sakit, atas dasar itu kami meminta bantuan kepada Dinas Kesehatan Kabupaten Cirebon untuk dapat membayarkan tagihan tersebut.\n    </p>\n\n    <!-- PARAGRAF PENUTUP -->\n    <p style=\"font-family: Arial, Helvetica, sans-serif; font-size: 10.5pt; text-align: justify; text-indent: 2.5em; margin: 10px 0 18px 0; line-height: 1.35; color: #000;\">\n        Demikian agar menjadi maklum, atas bantuan dan kerjasamanya kami ucapkan terima kasih.\n    </p>\n\n    <!-- TANDA TANGAN KEPALA DINAS SOSIAL DENGAN QR CODE RESMI -->\n    <div style=\"margin-left: 52%; width: 48%; text-align: center; margin-top: 14px;\">\n        <div style=\"font-family: Arial, Helvetica, sans-serif; font-size: 10.5pt; line-height: 1.25; color: #000;\">\n            KEPALA DINAS SOSIAL<br>\n            KABUPATEN CIREBON\n        </div>\n        <div style=\"margin: 8px auto; width: 85px; height: 85px; display: flex; align-items: center; justify-content: center;\">\n            {{QR_CODE_SVG}}\n        </div>\n        <div style=\"font-family: Arial, Helvetica, sans-serif; font-size: 10.5pt; font-weight: bold; text-decoration: underline; line-height: 1.2; color: #000;\">\n            {{PEJABAT_NAMA}}\n        </div>\n        <div style=\"font-family: Arial, Helvetica, sans-serif; font-size: 10pt; line-height: 1.2; margin-top: 2px; color: #000;\">\n            {{PEJABAT_PANGKAT}}\n        </div>\n        <div style=\"font-family: Arial, Helvetica, sans-serif; font-size: 10pt; line-height: 1.2; margin-top: 2px; color: #000;\">\n            NIP. {{PEJABAT_NIP}}\n        </div>\n    </div>\n\n    <!-- FOOTER CATATAN HUKUM BSrE BSSN -->\n    <div style=\"margin-top: 35px; font-family: Arial, Helvetica, sans-serif; font-size: 8.5pt; text-align: left; color: #222; font-style: normal; line-height: 1.2;\">\n        Dokumen ini telah ditandatangani secara elektronik yang diterbitkan oleh Balai Sertifikasi Elektronik (BSrE), BSSN\n    </div>\n</div>', 'Surat rekomendasi resmi Dinas Sosial Kabupaten Cirebon ke Kepala Dinas Kesehatan Kabupaten Cirebon untuk permohonan pembiayaan rumah sakit.', 1, 3, '2026-11-04 07:16:38', '2026-11-05 00:45:01');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'NIK KTP - wajib untuk masyarakat',
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Username unik untuk login semua role',
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nama lengkap pengguna',
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('masyarakat','puskesos','dinsos','superadmin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'masyarakat' COMMENT 'Role pengguna dalam sistem',
  `is_active` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Status aktif akun',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nik`, `username`, `name`, `email`, `email_verified_at`, `password`, `nomor_telepon`, `role`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, NULL, 'puskesos', 'Admin Puskesos Suranenggala', 'puskesos@sipandu.test', NULL, '$2y$12$fWEejmTZ29N0pYlcA3W6J.tywQ7bbtrxHac5doo/CiINi/4lbvZTe', '081234567890', 'puskesos', 1, NULL, '2026-11-04 07:16:37', '2026-11-04 07:16:37'),
(2, NULL, 'dinsos', 'Admin Dinas Sosial', 'dinsos@sipandu.test', NULL, '$2y$12$zC3b.lANjCph9cigJN209uvL.1yPJNyXsfuJFdx//XdjeONATOeiG', '081234567891', 'dinsos', 1, NULL, '2026-11-04 07:16:38', '2026-11-04 07:16:38'),
(3, NULL, 'superadmin', 'Super Admin', 'superadmin@sipandu.test', NULL, '$2y$12$F9mmS2GKLNDz5TbMBZMrLe0iFvlJcca5vN0N15zDhuTr.B8y7vE7K', '081234567892', 'superadmin', 1, NULL, '2026-11-04 07:16:38', '2026-11-04 07:16:38'),
(4, NULL, 'admin_karangwangi', 'Suwandi', NULL, NULL, '$2y$12$qsXsYIL/n6T5iQHsCVNAKOvgDDhH3HDaMDFS79lMK.RUCpizPK1tG', '083120474470', 'puskesos', 1, NULL, '2026-11-04 18:26:30', '2026-11-04 18:26:30'),
(5, '3173081609051002', 'dzikri', 'Dzikri Wahid Amrullah', 'wahidamrullahdzikri@gmail.com', NULL, '$2y$12$wSnVmBPxBFNMh49tPn.BzeETZxo7KBINBdwU5Y44JS1yoyWL9gDCy', '083120474479', 'masyarakat', 1, NULL, '2026-11-04 18:31:01', '2026-11-04 18:31:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_dinsos`
--
ALTER TABLE `admin_dinsos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_admin_dinsos_user` (`user_id`);

--
-- Indexes for table `admin_puskesos`
--
ALTER TABLE `admin_puskesos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_admin_puskesos_user` (`user_id`),
  ADD KEY `idx_admin_puskesos_desa` (`desa_kelurahan_id`);

--
-- Indexes for table `aktivitas_logs`
--
ALTER TABLE `aktivitas_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_log_user` (`user_id`),
  ADD KEY `idx_log_model` (`model_type`,`model_id`),
  ADD KEY `idx_log_created` (`created_at`),
  ADD KEY `idx_log_aksi` (`aksi`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `data_pasiens`
--
ALTER TABLE `data_pasiens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_pasien_pengajuan` (`pengajuan_id`);

--
-- Indexes for table `data_pemohons`
--
ALTER TABLE `data_pemohons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_pemohon_pengajuan` (`pengajuan_id`);

--
-- Indexes for table `desa_kelurahans`
--
ALTER TABLE `desa_kelurahans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `desa_kelurahans_kode_desa_unique` (`kode_desa`),
  ADD KEY `idx_desa_kecamatan` (`kecamatan`);

--
-- Indexes for table `dokumen_pengajuans`
--
ALTER TABLE `dokumen_pengajuans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dokumen_pengajuans_diunggah_oleh_foreign` (`diunggah_oleh`),
  ADD KEY `idx_dokumen_pengajuan` (`pengajuan_id`),
  ADD KEY `idx_dokumen_jenis` (`jenis_dokumen`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `info_sosials`
--
ALTER TABLE `info_sosials`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_infososial_pengajuan` (`pengajuan_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pemeriksaan_dokumens`
--
ALTER TABLE `pemeriksaan_dokumens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pemeriksaan_dokumens_pemeriksa_id_foreign` (`pemeriksa_id`),
  ADD KEY `idx_periksa_pengajuan` (`pengajuan_id`),
  ADD KEY `idx_periksa_dokumen` (`dokumen_id`);

--
-- Indexes for table `pengajuans`
--
ALTER TABLE `pengajuans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pengajuans_nomor_pengajuan_unique` (`nomor_pengajuan`),
  ADD KEY `pengajuans_user_id_foreign` (`user_id`),
  ADD KEY `idx_pengajuan_status` (`status`),
  ADD KEY `idx_pengajuan_desa` (`desa_kelurahan_id`),
  ADD KEY `idx_pengajuan_puskesos` (`puskesos_id`),
  ADD KEY `idx_pengajuan_dinsos` (`dinsos_id`);

--
-- Indexes for table `profil_masyarakats`
--
ALTER TABLE `profil_masyarakats`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_profil_user` (`user_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `status_histories`
--
ALTER TABLE `status_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_history_pengajuan` (`pengajuan_id`),
  ADD KEY `idx_history_changed_by` (`changed_by`),
  ADD KEY `idx_history_created` (`created_at`);

--
-- Indexes for table `surat_administrasis`
--
ALTER TABLE `surat_administrasis`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `surat_administrasis_qr_token_unique` (`qr_token`),
  ADD KEY `surat_administrasis_dibuat_oleh_foreign` (`dibuat_oleh`),
  ADD KEY `idx_surat_pengajuan` (`pengajuan_id`),
  ADD KEY `idx_surat_jenis` (`jenis_surat`);

--
-- Indexes for table `surat_rekomendasis`
--
ALTER TABLE `surat_rekomendasis`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_rekomendasi_pengajuan` (`pengajuan_id`),
  ADD KEY `surat_rekomendasis_dibuat_oleh_foreign` (`dibuat_oleh`);

--
-- Indexes for table `template_surats`
--
ALTER TABLE `template_surats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `template_surats_dibuat_oleh_foreign` (`dibuat_oleh`),
  ADD KEY `idx_template_jenis` (`jenis_surat`),
  ADD KEY `idx_template_desa` (`desa_kelurahan_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_nik_unique` (`nik`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `idx_users_role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_dinsos`
--
ALTER TABLE `admin_dinsos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_puskesos`
--
ALTER TABLE `admin_puskesos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `aktivitas_logs`
--
ALTER TABLE `aktivitas_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `data_pasiens`
--
ALTER TABLE `data_pasiens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `data_pemohons`
--
ALTER TABLE `data_pemohons`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `desa_kelurahans`
--
ALTER TABLE `desa_kelurahans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=425;

--
-- AUTO_INCREMENT for table `dokumen_pengajuans`
--
ALTER TABLE `dokumen_pengajuans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `info_sosials`
--
ALTER TABLE `info_sosials`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `pemeriksaan_dokumens`
--
ALTER TABLE `pemeriksaan_dokumens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `pengajuans`
--
ALTER TABLE `pengajuans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `profil_masyarakats`
--
ALTER TABLE `profil_masyarakats`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `status_histories`
--
ALTER TABLE `status_histories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `surat_administrasis`
--
ALTER TABLE `surat_administrasis`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `surat_rekomendasis`
--
ALTER TABLE `surat_rekomendasis`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `template_surats`
--
ALTER TABLE `template_surats`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_dinsos`
--
ALTER TABLE `admin_dinsos`
  ADD CONSTRAINT `admin_dinsos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `admin_puskesos`
--
ALTER TABLE `admin_puskesos`
  ADD CONSTRAINT `admin_puskesos_desa_kelurahan_id_foreign` FOREIGN KEY (`desa_kelurahan_id`) REFERENCES `desa_kelurahans` (`id`),
  ADD CONSTRAINT `admin_puskesos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `aktivitas_logs`
--
ALTER TABLE `aktivitas_logs`
  ADD CONSTRAINT `aktivitas_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `data_pasiens`
--
ALTER TABLE `data_pasiens`
  ADD CONSTRAINT `data_pasiens_pengajuan_id_foreign` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `data_pemohons`
--
ALTER TABLE `data_pemohons`
  ADD CONSTRAINT `data_pemohons_pengajuan_id_foreign` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `dokumen_pengajuans`
--
ALTER TABLE `dokumen_pengajuans`
  ADD CONSTRAINT `dokumen_pengajuans_diunggah_oleh_foreign` FOREIGN KEY (`diunggah_oleh`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `dokumen_pengajuans_pengajuan_id_foreign` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `info_sosials`
--
ALTER TABLE `info_sosials`
  ADD CONSTRAINT `info_sosials_pengajuan_id_foreign` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pemeriksaan_dokumens`
--
ALTER TABLE `pemeriksaan_dokumens`
  ADD CONSTRAINT `pemeriksaan_dokumens_dokumen_id_foreign` FOREIGN KEY (`dokumen_id`) REFERENCES `dokumen_pengajuans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pemeriksaan_dokumens_pemeriksa_id_foreign` FOREIGN KEY (`pemeriksa_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `pemeriksaan_dokumens_pengajuan_id_foreign` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pengajuans`
--
ALTER TABLE `pengajuans`
  ADD CONSTRAINT `pengajuans_desa_kelurahan_id_foreign` FOREIGN KEY (`desa_kelurahan_id`) REFERENCES `desa_kelurahans` (`id`),
  ADD CONSTRAINT `pengajuans_dinsos_id_foreign` FOREIGN KEY (`dinsos_id`) REFERENCES `admin_dinsos` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pengajuans_puskesos_id_foreign` FOREIGN KEY (`puskesos_id`) REFERENCES `admin_puskesos` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pengajuans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `profil_masyarakats`
--
ALTER TABLE `profil_masyarakats`
  ADD CONSTRAINT `profil_masyarakats_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `status_histories`
--
ALTER TABLE `status_histories`
  ADD CONSTRAINT `status_histories_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `status_histories_pengajuan_id_foreign` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `surat_administrasis`
--
ALTER TABLE `surat_administrasis`
  ADD CONSTRAINT `surat_administrasis_dibuat_oleh_foreign` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `surat_administrasis_pengajuan_id_foreign` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `surat_rekomendasis`
--
ALTER TABLE `surat_rekomendasis`
  ADD CONSTRAINT `surat_rekomendasis_dibuat_oleh_foreign` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `surat_rekomendasis_pengajuan_id_foreign` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `template_surats`
--
ALTER TABLE `template_surats`
  ADD CONSTRAINT `template_surats_desa_kelurahan_id_foreign` FOREIGN KEY (`desa_kelurahan_id`) REFERENCES `desa_kelurahans` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `template_surats_dibuat_oleh_foreign` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
