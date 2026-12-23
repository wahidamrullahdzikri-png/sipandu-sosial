# 04 — Data Dummy Pengujian Sprint 2 (`sipandu_sosial_testing`)

> **Seluruh data adalah data fiktif** (prefix `UJI-SPRINT2` / `JMK-UJI2-`). Tidak ada data masyarakat sebenarnya dan tidak ada kredensial password yang dicantumkan di dokumen ini.

---

## 1. Ringkasan Jumlah Data Dummy di `sipandu_sosial_testing`

| Tabel | Jumlah Baris | Sumber |
|---|---|---|
| `desa_kelurahans` | 424 | `DesaKelurahanSeeder` |
| `users` | 6 | `UserSeeder` (3) + `Sprint2TestingSeeder` (3) |
| `admin_dinsos` | 1 | `UserSeeder` |
| `admin_puskesos` | 2 | `UserSeeder` (desa 1) + `Sprint2TestingSeeder` (desa 2) |
| `profil_masyarakats` | 1 | `Sprint2TestingSeeder` (`warga_uji`) |
| `template_surats` | 4 | `TemplateSuratSeeder` |
| `pengajuans` | 10 | `Sprint2TestingSeeder` (prefix `JMK-UJI2-`) |
| `data_pemohons` | 10 | `Sprint2TestingSeeder` |
| `data_pasiens` | 10 | `Sprint2TestingSeeder` |
| `info_sosials` | 10 | `Sprint2TestingSeeder` |
| `dokumen_pengajuans` | 71 | Metadata PDF dummy (7 dokumen wajib + `sptm_pribadi` untuk Desil 6) |
| `pemeriksaan_dokumens` | 1 | Contoh temuan KTP buram pada `JMK-UJI2-0003` |
| `surat_administrasis` | 16 | 1 draft pada `0004`, serta 3 surat lengkap pada `0005`..`0009` |
| `surat_rekomendasis` | 1 | Nomor `460 / UJI-001 / LINJAMSOS / XII / 2026` (`terbit`) |
| `status_histories` | 10 | 1 histori awal per pengajuan dummy |
| `aktivitas_logs` | 0 | Akan terisi otomatis saat pengujian aksi dilakukan |

---

## 2. Akun Pengujian (Tanpa Password)

| Username | Role | Status | Penugasan Wilayah | Tujuan Uji |
|---|---|---|---|---|
| `puskesos` | `puskesos` | Aktif | `desa_id=1` — **Arjawinangun**, Kec. Arjawinangun | Pengujian utama Admin Desa |
| `puskesos_desa2` | `puskesos` | Aktif | `desa_id=2` — **Bulak**, Kec. Arjawinangun | Uji isolasi wilayah antar desa (`TC-24`) |
| `dinsos` | `dinsos` | Aktif | Tingkat Kabupaten | Pengujian utama Admin Dinsos |
| `superadmin` | `superadmin` | Aktif | Sistem | Akun bawaan seeder |
| `warga_uji` | `masyarakat` | Aktif | Desa 1 | Pemilik pengajuan dummy & uji RBAC `403` |
| `warga_nonaktif` | `masyarakat` | Nonaktif (`is_active=0`) | — | Uji blokir login & middleware akun nonaktif |

> **Temuan Teknis Seeder (`kode_desa`):** Karena `DesaKelurahanSeeder` dijalankan sebelum `UserSeeder` pada `Sprint2TestingSeeder`, kode desa `3209010001` sudah dipakai oleh **Arjawinangun** (`desa_id=1`). Akibatnya `UserSeeder` menautkan akun `puskesos` ke **Arjawinangun** (bukan `Suranenggala Kidul`). Data tetap valid dan konsisten di seluruh relasi.

---

## 3. Daftar 10 Pengajuan Dummy (`JMK-UJI2-0001` s.d. `0010`)

| No. Pengajuan | Status | Urgent | Desa | Desil | Rumah Sakit | Surat Desa / Rekomendasi | Kegunaan Test Case |
|---|---|---|---|---|---|---|---|
| `JMK-UJI2-0001` | `draft` | Tidak | Arjawinangun | Desil 2 | RSUD Gunung Jati | — | Cek apakah draft ikut tampil di daftar/counter |
| `JMK-UJI2-0002` | `menunggu_verifikasi_desa` | **Ya** | Arjawinangun | Desil 1 | RSUD Gunung Jati | — | `TC-25`–`TC-28` (telaah & verifikasi desa) |
| `JMK-UJI2-0003` | `perbaikan_desa` | Tidak | Arjawinangun | Desil 2 | RSUD Waled | 1 doc `perlu_diperbaiki` | Cek tab revisi warga & catatan pemeriksaan |
| `JMK-UJI2-0004` | `proses_surat_desa` | Tidak | Arjawinangun | Desil 3 | RSUD Arjawinangun | 1 draft (`surat_permohonan`) | `TC-29`–`TC-31` (uji `< 3` surat → lengkap) |
| `JMK-UJI2-0005` | `diteruskan_ke_dinsos` | **Ya** | Arjawinangun | Desil 1 | RSUD Gunung Jati | 3 surat `final` | `TC-03`–`TC-08`, `TC-12` (antrean urgent Dinsos) |
| `JMK-UJI2-0006` | `diteruskan_ke_dinsos` | Tidak | Arjawinangun | Desil 6 (+SPTM) | RS Ciremai | 3 surat `final` | `TC-09`–`TC-11` (uji perbaikan / tolak Dinsos) |
| `JMK-UJI2-0007` | `disetujui` | Tidak | Arjawinangun | Desil 2 | RS Mitra Plumbon | 3 surat `final` | `TC-12`–`TC-13` (siap form rekomendasi) |
| `JMK-UJI2-0008` | `selesai` | Tidak | Arjawinangun | Desil 1 | RSUD Gunung Jati | 3 surat `final` + `460 / UJI-001 / LINJAMSOS / XII / 2026` | `TC-14`–`TC-17` (preview, DOCX, verifikasi publik) |
| `JMK-UJI2-0009` | `ditolak` | Tidak | Arjawinangun | Desil 4 | RSUD Waled | 3 surat `final` + alasan tolak | Statistik & tampilan status ditolak |
| `JMK-UJI2-0010` | `menunggu_verifikasi_desa` | Tidak | **Bulak** (`desa_id=2`) | Desil 2 | RSUD Arjawinangun | — | `TC-24` (isolasi wilayah antar desa) |

### Catatan File Dokumen
Baris `dokumen_pengajuans` dan `path_final` pada seeder adalah **metadata dummy** (tidak menulis file fisik agar folder `storage/app/private/` tetap bersih). Untuk pengujian unggah/pratinjau file fisik (`TC-30`, `TC-33`), unggah file PDF/JPG dummy kecil secara manual melalui form browser.
