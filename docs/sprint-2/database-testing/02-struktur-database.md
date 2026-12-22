# 02 — Struktur Database & Relasi SIPANDU SOSIAL

> Sumber: 19 file migrasi pada `database/migrations/` dan hasil inspeksi `information_schema.KEY_COLUMN_USAGE` pada MySQL `8.0.30`.

---

## 1. Daftar 19 Migration (Urutan Eksekusi)

| Urutan | Nama Migration | Tabel / Perubahan |
|---|---|---|
| 1 | `0001_01_01_000000_create_users_table` | `users`, `password_reset_tokens`, `sessions` |
| 2 | `0001_01_01_000001_create_cache_table` | `cache`, `cache_locks` |
| 3 | `0001_01_01_000002_create_jobs_table` | `jobs`, `job_batches`, `failed_jobs` |
| 4 | `2026_01_01_000020_create_desa_kelurahans_table` | `desa_kelurahans` |
| 5 | `2026_01_01_000030_create_profil_masyarakats_table` | `profil_masyarakats` |
| 6 | `2026_01_01_000040_create_admin_puskesos_table` | `admin_puskesos` |
| 7 | `2026_01_01_000050_create_admin_dinsos_table` | `admin_dinsos` |
| 8 | `2026_01_01_000060_create_pengajuans_table` | `pengajuans` |
| 9 | `2026_01_01_000070_create_data_pemohons_table` | `data_pemohons` |
| 10 | `2026_01_01_000080_create_data_pasiens_table` | `data_pasiens` |
| 11 | `2026_01_01_000090_create_info_sosials_table` | `info_sosials` |
| 12 | `2026_01_01_000100_create_dokumen_pengajuans_table` | `dokumen_pengajuans` |
| 13 | `2026_01_01_000110_create_pemeriksaan_dokumens_table` | `pemeriksaan_dokumens` |
| 14 | `2026_01_01_000120_create_surat_administrasis_table` | `surat_administrasis` |
| 15 | `2026_01_01_000130_create_surat_rekomendasis_table` | `surat_rekomendasis` |
| 16 | `2026_01_01_000140_create_status_histories_table` | `status_histories` |
| 17 | `2026_01_01_000150_create_template_surats_table` | `template_surats` |
| 18 | `2026_01_01_000160_create_aktivitas_logs_table` | `aktivitas_logs` |
| 19 | `2026_11_04_000001_add_fields_to_pengajuans_table` | Mengubah `status` (`pengajuans`, `surat_rekomendasis`) & `status_dokumen` (`dokumen_pengajuans`) ke `VARCHAR(50)`; menambah kolom `is_urgent`, `catatan_desa`, `tanggal_pengajuan`, `tanggal_selesai` pada `pengajuans` *(sintaks khusus MySQL)* |

---

## 2. Daftar Tabel Domain & Fungsinya (24 Tabel Total)

### A. Autentikasi & Sistem (8 Tabel)
| Tabel | Fungsi |
|---|---|
| `users` | Akun semua peran (`masyarakat`, `puskesos`, `dinsos`, `superadmin`), `nik` (unique, nullable), `username` (unique), `email` (unique, nullable), `is_active` |
| `password_reset_tokens` | Token reset kata sandi |
| `sessions` | Penyimpanan sesi login (`SESSION_DRIVER=database`) |
| `cache`, `cache_locks` | Penyimpanan cache (`CACHE_STORE=database`) |
| `jobs`, `job_batches`, `failed_jobs` | Infrastruktur queue Laravel |

### B. Master Wilayah & Profil Peran (4 Tabel)
| Tabel | Fungsi | Unique / Key |
|---|---|---|
| `desa_kelurahans` | Data desa/kelurahan, kecamatan, nama Kuwu/Lurah, alamat/telepon kantor, format nomor surat | `kode_desa` (unique, nullable), index `kecamatan` |
| `profil_masyarakats` | Profil tambahan akun masyarakat | `user_id` (unique FK → `users.id`) |
| `admin_puskesos` | Penugasan petugas Puskesos pada desa tertentu | `user_id` (unique FK → `users.id`), FK → `desa_kelurahans.id` |
| `admin_dinsos` | Profil & NIP verifikator Dinas Sosial | `user_id` (unique FK → `users.id`) |

### C. Inti Pengajuan & Verifikasi (8 Tabel)
| Tabel | Fungsi | Unique / Key |
|---|---|---|
| `pengajuans` | Transaksi utama permohonan JAMKESDA beserta status & flag urgent | `nomor_pengajuan` (unique), FK → `users.id`, `desa_kelurahans.id`, `admin_puskesos.id` (nullable), `admin_dinsos.id` (nullable) |
| `data_pemohons` | Identitas pemohon / keluarga pasien | `pengajuan_id` (unique FK → `pengajuans.id`, cascade delete) |
| `data_pasiens` | Identitas pasien, rawat inap, rumah sakit | `pengajuan_id` (unique FK → `pengajuans.id`, cascade delete) |
| `info_sosials` | Status DTSEN (`desil_1`..`desil_10`, `belum_tahu`) & kondisi ekonomi | `pengajuan_id` (unique FK → `pengajuans.id`, cascade delete) |
| `dokumen_pengajuans` | Metadata file dokumen persyaratan yang diunggah | FK → `pengajuans.id` (cascade), `users.id` (`diunggah_oleh`) |
| `pemeriksaan_dokumens` | Riwayat hasil telaah per dokumen oleh `puskesos`/`dinsos` | FK → `pengajuans.id`, `dokumen_pengajuans.id`, `users.id` (`pemeriksa_id`) |
| `surat_administrasis` | 3 surat desa (`surat_permohonan`, `sktm`, `sptjm`), nomor, tanggal, `path_final` | FK → `pengajuans.id`, `users.id` (`dibuat_oleh`) — **belum ada unique `(pengajuan_id, jenis_surat)`** |
| `surat_rekomendasis` | Surat rekomendasi resmi Dinsos (`nomor_surat`, `tanggal_surat`, `status`) | `pengajuan_id` (unique FK → `pengajuans.id`), `users.id` (`dibuat_oleh`) — **belum ada unique `nomor_surat`** |

### D. Template & Audit (3 Tabel)
| Tabel | Fungsi |
|---|---|
| `template_surats` | Template HTML dinamis (`surat_permohonan`, `sktm`, `sptjm`, `surat_rekomendasi`), global (`desa_kelurahan_id = NULL`) atau khusus desa |
| `status_histories` | Riwayat perubahan status pengajuan (`status_lama`, `status_baru`, `catatan`, `changed_by`) |
| `aktivitas_logs` | Log audit trail aktivitas pengguna (`aksi`, `model_type`, `model_id`, `ip_address`, `user_agent`) |

*(Total keseluruhan termasuk tabel `migrations`: **24 tabel**.)*

---

## 3. Daftar Lengkap Foreign Key (25 Constraint)

```text
admin_dinsos.user_id                 -> users.id
admin_puskesos.desa_kelurahan_id     -> desa_kelurahans.id
admin_puskesos.user_id               -> users.id
aktivitas_logs.user_id               -> users.id
data_pasiens.pengajuan_id            -> pengajuans.id
data_pemohons.pengajuan_id           -> pengajuans.id
dokumen_pengajuans.diunggah_oleh     -> users.id
dokumen_pengajuans.pengajuan_id      -> pengajuans.id
info_sosials.pengajuan_id            -> pengajuans.id
pemeriksaan_dokumens.dokumen_id      -> dokumen_pengajuans.id
pemeriksaan_dokumens.pemeriksa_id    -> users.id
pemeriksaan_dokumens.pengajuan_id    -> pengajuans.id
pengajuans.desa_kelurahan_id         -> desa_kelurahans.id
pengajuans.dinsos_id                 -> admin_dinsos.id
pengajuans.puskesos_id               -> admin_puskesos.id
pengajuans.user_id                   -> users.id
profil_masyarakats.user_id           -> users.id
status_histories.changed_by          -> users.id
status_histories.pengajuan_id        -> pengajuans.id
surat_administrasis.dibuat_oleh      -> users.id
surat_administrasis.pengajuan_id     -> pengajuans.id
surat_rekomendasis.dibuat_oleh       -> users.id
surat_rekomendasis.pengajuan_id      -> pengajuans.id
template_surats.desa_kelurahan_id    -> desa_kelurahans.id
template_surats.dibuat_oleh          -> users.id
```

---

## 4. Catatan Ketidaksesuaian Skema vs Kode

1. `data_pasiens` dan `data_pemohons` tidak memiliki kolom `pekerjaan` (namun dibaca oleh `SuratRekomendasiController::getTemplateReplacements()` sehingga selalu jatuh ke nilai fallback).
2. `surat_rekomendasis` tidak memiliki kolom `pejabat_nama`, `pejabat_nip`, `pejabat_pangkat` (form input tidak tersimpan ke DB).
3. `surat_rekomendasis.nomor_surat` belum memiliki indeks `UNIQUE`.
4. `surat_administrasis` belum memiliki indeks `UNIQUE (pengajuan_id, jenis_surat)`.
5. `pengajuans` memiliki kolom lama (`catatan_puskesos`, `puskesos_id`, `dinsos_id`, `submitted_at`, `diteruskan_at`, `diputuskan_at`) yang belum diisi controller.
