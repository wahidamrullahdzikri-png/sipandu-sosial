# Hasil Pengujian Modul Admin Desa (Puskesos Desa) — Sprint 2

**Proyek:** `C:\laragon\www\sipandu_sosial_felisya`  
**Tanggal Pengujian:** 22 Desember 2026  
**Database:** `sipandu_sosial_felisya` (MySQL `127.0.0.1:3306`)

---

## 1. Ringkasan Eksekusi Pengujian

| Jenis Pengujian | Total | PASS | FAIL | BLOCKED | NOT TESTED |
|---|---:|---:|---:|---:|---:|
| PHPUnit — Modul Puskesos (`PuskesosModuleTest`, `PuskesosActionsTest`, `PuskesosSecurityAndFeatureTest`) | 20 | 20 | 0 | 0 | 0 |
| PHPUnit — Regresi Modul Masyarakat & Admin Dinsos (`MasyarakatModuleTest`, `DinsosModuleTest`, `DinsosActionsTest`) | 17 | 17 | 0 | 0 | 0 |
| PHPUnit — `EndToEndFlowTest` + `ExampleTest` (Unit & Feature bawaan) | 3 | 2 | 1 | 0 | 0 |
| Verifikasi Browser & Screenshot (Chrome terisolasi port `9222`) | 16 | 16 | 0 | 0 | 0 |
| **Total Keseluruhan (`php artisan test` + Browser)** | **56** | **55** | **1** | **0** | **0** |

---

## 2. Rincian Pengujian Otomatis (PHPUnit)

### 2.1 `tests/Feature/PuskesosModuleTest.php` (7/7 PASS)
| No | Kasus Uji | Hasil Aktual | Status |
|---|---|---|---|
| 1 | `test_puskesos_dashboard_accessible` | `GET /puskesos/dashboard` merespons HTTP `200`, teks `"Wilayah Binaan"` tampil. | **PASS** |
| 2 | `test_puskesos_pengajuan_index_accessible` | `GET /puskesos/pengajuan` merespons HTTP `200`, teks `"Daftar Pengajuan Wilayah"` tampil. | **PASS** |
| 3 | `test_puskesos_pengajuan_show_accessible` | `GET /puskesos/pengajuan/{id}` merespons HTTP `200`, nomor pengajuan tampil. | **PASS** |
| 4 | `test_puskesos_surat_index_accessible` | `GET /puskesos/pengajuan/{id}/surat` merespons HTTP `200`, teks `"Penerbitan 3 Dokumen Surat Desa"` tampil. | **PASS** |
| 5 | `test_puskesos_bantuan_create_accessible` | `GET /puskesos/pendaftaran-bantuan/buat` merespons HTTP `200`, teks `"Bantuan Pendaftaran Warga"` tampil. | **PASS** |
| 6 | `test_puskesos_riwayat_accessible` | `GET /puskesos/riwayat` merespons HTTP `200`, teks `"Riwayat & Audit Trail Wilayah"` tampil. | **PASS** |
| 7 | `test_puskesos_profil_accessible` | `GET /puskesos/profil` merespons HTTP `200`, teks `"Profil Petugas & Wilayah Tugas"` tampil. | **PASS** |

### 2.2 `tests/Feature/PuskesosActionsTest.php` (4/4 PASS)
| No | Kasus Uji | Hasil Aktual | Status |
|---|---|---|---|
| 8 | `test_puskesos_can_approve_verification` | `POST /puskesos/pengajuan/{id}/putusan-verifikasi` (`setujui`) redirect ke `puskesos.surat.index` dan status berubah ke `proses_surat_desa`. | **PASS** |
| 9 | `test_puskesos_can_request_revision` | `POST /puskesos/pengajuan/{id}/putusan-verifikasi` (`minta_perbaikan`) redirect ke `puskesos.pengajuan.show` dan status berubah ke `perbaikan_desa`. | **PASS** |
| 10 | `test_puskesos_can_save_surat_nomor` | `POST /puskesos/pengajuan/{id}/surat/simpan-nomor` menyimpan nomor ke `surat_administrasis` dengan flash `success`. | **PASS** |
| 11 | `test_puskesos_can_register_on_the_spot_bantuan` | `POST /puskesos/pendaftaran-bantuan` menyimpan pemohon, pasien, info sosial, dan 7 dokumen wajib. | **PASS** |

### 2.3 `tests/Feature/PuskesosSecurityAndFeatureTest.php` (9/9 PASS)
| No | Kasus Uji | Hasil Aktual | Status |
|---|---|---|---|
| 12 | `test_null_guard_returns_403_when_puskesos_has_no_desa` | Akun `puskesos` tanpa `adminPuskesos` menerima HTTP `403` pada `/puskesos/dashboard`, `/puskesos/pengajuan`, `/puskesos/riwayat`, dan `/puskesos/profil`. | **PASS** |
| 13 | `test_state_guard_blocks_putusan_and_locks_form_when_outside_desa_stage` | Pengajuan berstatus `diteruskan_ke_dinsos` menampilkan `"Form Verifikasi Desa Terkunci"` di `show` dan menolak `POST putusan-verifikasi` (status tetap `diteruskan_ke_dinsos`). | **PASS** |
| 14 | `test_teruskan_requires_three_final_letters_with_valid_scan_files` | `POST teruskan` ditolak saat 3 surat masih `draft`; berhasil setelah 3 scan `surat_permohonan`, `sktm`, `sptjm` diunggah (`final`), status menjadi `diteruskan_ke_dinsos` dan `GET /dinsos/pengajuan/{id}` merespons `200`. | **PASS** |
| 15 | `test_simpan_nomor_does_not_downgrade_final_surat_to_draft` | `simpanNomor` setelah upload mempertahankan `status = final`; `GET .../surat/scan/sktm` dan `.../download/sktm` merespons `200`. | **PASS** |
| 16 | `test_surat_whitelist_and_xss_escaping_in_preview` | `preview/invalid_type` merespons `404`; payload `<script>alert("xss")</script>Budi` di-escape menjadi `&lt;script&gt;...` pada HTML preview. | **PASS** |
| 17 | `test_profil_password_update_requires_old_password` | Mengisi `password_baru` tanpa `password_lama` memicu validation error pada `password_lama` (bukan `500 TypeError`). | **PASS** |
| 18 | `test_draft_excluded_from_pengajuan_index_and_riwayat_filter_works` | Pengajuan `draft` tidak tampil di `/puskesos/pengajuan`; filter `/puskesos/riwayat?status=proses_surat_desa` merespons `200`. | **PASS** |
| 19 | `test_on_the_spot_bantuan_requires_sptm_for_high_desil_and_uses_random_password` | Desil 7 tanpa `sptm_pribadi` & `keterangan_ekonomi` gagal validasi; saat lengkap berhasil dan password user baru bukan `[kredensial pengujian disamarkan]`. | **PASS** |
| 20 | `test_puskesos_cannot_access_dokumen_from_other_desa` | `GET /masyarakat/dokumen/{id}/view` untuk dokumen desa lain merespons HTTP `403`. | **PASS** |

### 2.4 Regresi Lintas Modul & Suite Lengkap (`php artisan test`)
- `MasyarakatModuleTest`, `DinsosModuleTest`, `DinsosActionsTest`: **17/17 PASS** (39 assertions) — teruji berulang tanpa ketergantungan urutan setelah penambahan `DatabaseTransactions`.
- Seluruh suite (`php artisan test`): **39/40 PASS, 1 FAIL** (`Tests\Feature\EndToEndFlowTest::test_complete_jamkesda_lifecycle_end_to_end` pada baris 137 yang mengharapkan redirect ke `/puskesos/pengajuan/{id}`, sedangkan alur terbaru mengarahkan `setujui` ke `/puskesos/pengajuan/{id}/surat`; dan sebelumnya pada baris 211 terkait masking NIK oleh Dinsos). Test tersebut merupakan test lintas modul bawaan repo dan tidak diubah assertion-nya.

---

## 3. Pengujian Browser & Bukti Screenshot (`screenshots-pengujian/admin-desa/`)

Pengujian browser dijalankan pada instance Chrome terpisah (profil sementara, remote debugging port `9222`, tanpa mengganggu profil Chrome utama pengguna) terhadap server Laravel lokal `http://127.0.0.1:18100` menggunakan data uji sementara yang telah dibersihkan kembali pasca-pengujian.

| ID | Skenario Pengujian Browser | Hasil Aktual | Status | Bukti Screenshot |
|---|---|---|---|---|
| `TC-BR-01` | Login Admin Desa & Redirect Dashboard | Login form `/login` dengan akun `puskesos` mengarahkan ke `/puskesos/dashboard` (`200`). | **PASS** | `TC-BR-01-dashboard-login.png` |
| `TC-BR-02` | Tampilan Dashboard Puskesos | Banner wilayah Desa Suranenggala Kidul, kartu metrik, dan panduan alur tampil rapi. | **PASS** | `TC-BR-01-dashboard-login.png` |
| `TC-BR-03` | Daftar Pengajuan & CSS Glass Table | Tabel `.glass-table` ter-style (`text-transform: uppercase`), tidak ada data `draft`. | **PASS** | `TC-BR-03-daftar-pengajuan.png` |
| `TC-BR-04` | Filter Tab & Pencarian Pengajuan | Tab `menunggu_verifikasi_desa` dan kata kunci `JMK-BR-TEST-001` menemukan berkas uji. | **PASS** | `TC-BR-04-filter-pencarian.png` |
| `TC-BR-05` | Detail Pengajuan & Radio Belum Terpilih Otomatis | `checkedRadios=0` untuk dokumen `menunggu_pemeriksaan`; `GET /masyarakat/dokumen/{id}/view` merespons `200`. | **PASS** | `TC-BR-05-detail-telaah-unchecked.png` |
| `TC-BR-06` | Putusan Verifikasi Setujui -> Halaman 3 Surat | Memilih `Sesuai / Valid` dan klik Setujui mengarahkan ke `/puskesos/pengajuan/{id}/surat`. | **PASS** | `TC-BR-06-putusan-verifikasi-surat.png` |
| `TC-BR-07` | Negatif: Teruskan Tanpa 3 Surat Final | Klik `Teruskan` sebelum 3 scan final diunggah menampilkan pesan error penolakan. | **PASS** | `TC-BR-07-negatif-teruskan-belum-final.png` |
| `TC-BR-08` | Preview Cetak Draft Surat SKTM | Halaman preview `/puskesos/pengajuan/{id}/surat/preview/sktm` merender kop & isi SKTM dengan benar. | **PASS** | `TC-BR-08-preview-surat-sktm.png` |
| `TC-BR-09` | Upload Scan 3 Surat Final | Unggah scan untuk `surat_permohonan`, `sktm`, dan `sptjm` menampilkan badge `"3 Surat Desa Siap Diteruskan"` dan tombol `"Lihat Scan"`. | **PASS** | `TC-BR-09-upload-3-surat-final.png` |
| `TC-BR-10` | Lihat & Unduh Scan Surat Final | `GET .../surat/scan/sktm` (`200`) dan `GET .../surat/download/sktm` (`200`) berhasil. | **PASS** | `TC-BR-09-upload-3-surat-final.png` |
| `TC-BR-11` | Penerusan ke Dinsos & Form Verifikasi Terkunci | Penerusan berhasil dan halaman detail menampilkan `"Form Verifikasi Desa Terkunci (Mode Baca)"`. | **PASS** | `TC-BR-11-teruskan-dan-terkunci.png` |
| `TC-BR-12` | Negatif: Akses Dokumen Desa Lain (403) | `GET /masyarakat/dokumen/{otherDoc}/view` ditolak dengan HTTP `403`. | **PASS** | `TC-BR-12-negatif-dokumen-desa-lain-403.png` |
| `TC-BR-13` | Bantuan Pendaftaran Langsung (Desil 1–10 & SPTM Pribadi) | Opsi `desil_10` tersedia, memilih `desil_7` mengaktifkan `required` pada `sptm_pribadi`, dan submit berhasil menyimpan berkas. | **PASS** | `TC-BR-13-bantuan-langsung-form.png` |
| `TC-BR-14` | Riwayat & Filter Status | `/puskesos/riwayat?status=diteruskan_ke_dinsos` menampilkan filter dan tabel `.glass-table`. | **PASS** | `TC-BR-14-riwayat-filter.png` |
| `TC-BR-15` | Profil & Validasi Password Lama | Submit `password_baru` tanpa `password_lama` menampilkan pesan validasi `"Kata sandi lama wajib diisi..."` (tanpa error 500). | **PASS** | `TC-BR-15-profil-validasi-password.png` |
| `TC-BR-16` | Tampilan Responsif Mobile (`375x812`) | `scrollWidth=375`, `clientWidth=375`, `ribbonBottom=29`, `topbarTop=29`, `titleTop=39`, `noOverlap=true` (tidak ada overlap & overflow). | **PASS** | `TC-BR-16-mobile-responsive-dashboard.png` |

---

## 4. Kendala & Status Akhir

- **Kendala Teknis Awal:** `chrome_devtools` MCP bawaan mencari `DevToolsActivePort` pada profil Chrome utama pengguna. Kendala ini diatasi dengan menjalankan instance Chrome khusus pengujian (profil terpisah pada port `9222`).
- **Status Akhir:** **55/56 PASS, 1 FAIL** (20/20 PHPUnit Puskesos PASS, 17/17 Regresi Lintas Modul PASS, 2/2 ExampleTest PASS, 16/16 Browser Testing PASS; 1 FAIL pada `EndToEndFlowTest` bawaan repo).
