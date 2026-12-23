# 04 — Sprint Backlog & Pembagian Tanggung Jawab (Sprint 2)

> **Catatan Kejujuran Dokumen:** Bagian ini memisahkan secara tegas antara **Fakta Hasil Audit Source Code**, **Usulan Perencanaan Sprint 2**, dan **Data yang Masih Perlu Dikonfirmasi Tim**. Estimasi story point, tanggal sprint, dan kapasitas tim **tidak dikarang**.

---

## 1. Pembagian Tanggung Jawab Tim (Sesuai Brief)

| Nama | Peran | Tanggung Jawab | Fokus Audit Sprint 2 |
|---|---|---|---|
| **Felisya** | Scrum Master | Mengelola proses Scrum, koordinasi, Daily Stand-up, dan pemantauan kendala | Dashboard Admin Desa (Puskesos) beserta seluruh fiturnya |
| **Dede Cantika** | Product Owner | Mengelola kebutuhan pengguna, prioritas Product Backlog, dan validasi fitur | Validasi kebutuhan, kriteria penerimaan, dan review hasil uji |
| **Asyifa Lutfi Maulana** | Developer 2 | Pengembangan & pemeliharaan modul Admin Dinsos | Dashboard Admin Dinsos (LINJAMSOS) beserta seluruh fiturnya |
| **Dzikri Wahid** | Developer 1 | Dashboard dan bagian pengembangan sesuai pembagian tim | Perlu konfirmasi cakupan modul spesifik (Masyarakat / Super Admin / Landing / lainnya) |

---

## 2. Usulan Sprint Goal (USULAN)

> **Usulan Sprint Goal — Sprint 2:**  
> *"Memastikan seluruh alur inti verifikasi dan penerbitan surat rekomendasi JAMKESDA pada modul Admin Desa (Puskesos) dan Admin Dinsos (LINJAMSOS) dapat dijalankan secara utuh tanpa blocker 403/bug UI, siap diuji melalui browser secara menyeluruh, serta terdokumentasi dengan bukti pengujian dan manajemen repository Git."*

*(Status: **Usulan** — menunggu persetujuan Product Owner & tim pada Sprint Planning.)*

---

## 3. Usulan Sprint Backlog — Sprint 2

Kolom **Status Implementasi** mengacu pada fakta audit kode; kolom **Prioritas**, **Story Point**, dan **Target** perlu dikonfirmasi Product Owner & tim.

### A. Modul Admin Dinsos — PIC: Asyifa Lutfi Maulana

| ID | Item Backlog | Status Kode Saat Ini | Temuan Audit Terkait | Prioritas (Usulan) | Est. Poin | Status Sprint |
|---|---|---|---|---|---|---|
| DINS-01 | Audit & verifikasi Dashboard Meja Redaksi (`dinsos.dashboard`) | Sudah diimplementasikan | Label `urgent_hari_ini` tidak sesuai query; `total_masuk_kab` tak tampil | Sedang | `[Perlu konfirmasi]` | Siap Diuji |
| DINS-02 | Perbaikan UI tabel & filter Meja Pemeriksaan Berkas (`dinsos.pengajuan.index`) | Ada temuan CSS & filter | `.table-editorial`, `.urgent-flag-stamp`, pagination hilang di layout; filter desa/tanggal belum ada di UI; tombol ekspor CSV tak bawa filter | Tinggi | `[Perlu konfirmasi]` | Perlu Perbaikan |
| DINS-03 | Perbaikan akses dokumen warga & surat desa pada Telaah Yuridis (`dinsos.pengajuan.show`) | **Blocker 403 ditemukan** | Link ke `masyarakat.dokumen.show` & `puskesos.surat.preview` terblokir `RoleMiddleware`; `statusHistories` belum dirender | **Kritis** | `[Perlu konfirmasi]` | Perlu Perbaikan |
| DINS-04 | Penambahan state guard & pemulihan `old()` pada Sidang Putusan (`dinsos.pengajuan.putusan`) | Ada temuan logika | Putusan bisa menimpa berkas `selesai`/`ditolak`; form tak pulihkan `old()` | Tinggi | `[Perlu konfirmasi]` | Perlu Perbaikan |
| DINS-05 | Sinkronisasi data pejabat, validasi `unique` nomor surat, & XML escaping pada Surat Rekomendasi (`dinsos.rekomendasi.*`) | Ada temuan data & docx | Form pejabat tak tersimpan; `pekerjaan` belum ada di DB; XML `.docx` belum di-escape; risiko XSS di `{!! $renderedHtml !!}` | Tinggi | `[Perlu konfirmasi]` | Perlu Perbaikan |
| DINS-06 | Evaluasi privasi data NIK pada Verifikasi Publik (`rekomendasi.verifikasi-publik`) | Ada risiko PII | Menampilkan NIK penuh tanpa masking; belum cek `status === 'terbit'`; perlu uji URL `/` di Laragon/Apache | Tinggi | `[Perlu konfirmasi]` | Perlu Verifikasi |
| DINS-07 | Perbaikan query & tampilan Rekapitulasi Laporan (`dinsos.laporan.*`) | Ada temuan SQL & UI | Kutip ganda SQL `in ("disetujui", "selesai")`; UI `.table-editorial` hilang; kop/tahun `cetak.blade.php` tidak konsisten; filter `kustom` belum ada di UI | Sedang | `[Perlu konfirmasi]` | Perlu Perbaikan |
| DINS-08 | Perbaikan tampilan tabel & pagination Risalah Sidang (`dinsos.riwayat.index`) | Ada temuan CSS | `.table-editorial` & pagination tak ter-style; riwayat campur status desa | Rendah | `[Perlu konfirmasi]` | Perlu Perbaikan |
| DINS-09 | Eksekusi pengujian manual browser seluruh fitur Admin Dinsos & unggah screenshot bukti | **Belum diuji** | Menunggu perbaikan blocker & akun uji | Tinggi | `[Perlu konfirmasi]` | Belum Dimulai |

### B. Modul Admin Desa (Puskesos) — PIC: Felisya

| ID | Item Backlog | Status Kode Saat Ini | Temuan Audit Terkait | Prioritas (Usulan) | Est. Poin | Status Sprint |
|---|---|---|---|---|---|---|
| DESA-01 | Audit & verifikasi Dashboard Puskesos Desa (`puskesos.dashboard`) | Sudah diimplementasikan | `total_pengajuan` ikut hitung `draft`; label `disetujui` tampil `"Di Dinsos"` | Sedang | `[Perlu konfirmasi]` | Siap Diuji |
| DESA-02 | Perbaikan UI tabel, badge urgent, & filter draft (`puskesos.pengajuan.index`) | Ada temuan CSS & data | `.glass-table`, `.badge-urgent-tag`, pagination hilang di layout; status `draft` warga ikut tampil; tanpa null-guard `$adminPuskesos` | Tinggi | `[Perlu konfirmasi]` | Perlu Perbaikan |
| DESA-03 | Perbaikan akses lihat dokumen warga & badge status (`puskesos.pengajuan.show`) | **Blocker 403 ditemukan** | Link ke `masyarakat.dokumen.show` terblokir `RoleMiddleware`; `status_badge_class` tak cocok CSS glass; form verifikasi tetap aktif pasca-terusan | **Kritis** | `[Perlu konfirmasi]` | Perlu Perbaikan |
| DESA-04 | Penambahan state guard & default radio aman pada Putusan Verifikasi (`puskesos.pengajuan.putusan`) | Ada temuan logika | Bisa menimpa status pasca-Dinsos; radio default memilih `sesuai` | Tinggi | `[Perlu konfirmasi]` | Perlu Perbaikan |
| DESA-05 | Perbaikan alur 3 Surat Desa & akses lihat scan final (`puskesos.surat.*`) | Ada temuan alur | `simpanNomor` menurunkan status `final` → `draft`; tidak ada link lihat `path_final`; nomor draft pakai `rand()`; whitelist `{jenis}` belum ada | Tinggi | `[Perlu konfirmasi]` | Perlu Perbaikan |
| DESA-06 | Penguatan validasi penerusan berkas ke Dinsos (`puskesos.pengajuan.teruskan`) | Ada temuan validasi | Hanya cek `count() < 3`, belum cek 3 jenis unik & `status === 'final'` | Tinggi | `[Perlu konfirmasi]` | Perlu Perbaikan |
| DESA-07 | Audit keamanan & validasi Pendaftaran Bantuan Langsung (`puskesos.bantuan.*`) | Ada temuan keamanan | Password default hardcoded `'warga12345'`; validasi enum & `sptm_pribadi` belum lengkap; desil 7–10 tak ada di dropdown | Tinggi | `[Perlu konfirmasi]` | Perlu Perbaikan |
| DESA-08 | Perbaikan tampilan tabel & fitur pencarian Riwayat (`puskesos.riwayat.index`) | Ada temuan CSS | `.glass-table` & pagination tak ter-style; belum ada fitur pencarian | Rendah | `[Perlu konfirmasi]` | Perlu Perbaikan |
| DESA-09 | Perbaikan validasi `password_lama` pada Profil Petugas (`puskesos.profil.*`) | Ada potensi Error 500 | `Hash::check(null, ...)` jika `password_baru` diisi tanpa `password_lama`; label `"Data Desa"` read-only | Sedang | `[Perlu konfirmasi]` | Perlu Perbaikan |
| DESA-10 | Eksekusi pengujian manual browser seluruh fitur Admin Desa & unggah screenshot bukti | **Belum diuji** | Menunggu perbaikan blocker & akun uji | Tinggi | `[Perlu konfirmasi]` | Belum Dimulai |

### C. Kesiapan Proses, Infrastruktur & Bukti Git (Lintas Tim)

| ID | Item Backlog | Status Saat Ini | PIC (Usulan) | Catatan |
|---|---|---|---|---|
| INFRA-01 | Inisialisasi / konfirmasi lokasi repository Git & pembuatan branch Sprint 2 | **Belum ada `.git`** | Felisya (Scrum Master) + tim | Wajib agar bukti commit/PR Sprint 2 valid |
| INFRA-02 | Konfirmasi & pembersihan folder duplikat `sipandu_sosial/sipandu_sosial/` | Perlu konfirmasi | Tim Developer | Pastikan tidak ada dua salinan berbeda |
| INFRA-03 | Isolasi database testing pada `phpunit.xml` (agar test tidak menulis ke DB dev/demo) | Perlu konfirmasi | Dzikri / Asyifa | Perhatikan sintaks migrasi MySQL vs SQLite |
| INFRA-04 | Konfirmasi konfigurasi `APP_LOCALE=id` dan `APP_TIMEZONE=Asia/Jakarta` di environment | Perlu verifikasi | Tim | Agar `translatedFormat()` & jam tercatat sesuai WIB |

---

## 4. Daftar Kebutuhan Bukti Git (Belum Tersedia)

Karena folder `.git` **tidak ditemukan** pada `c:\laragon\www\sipandu_sosial`, belum ada bukti Git yang dapat dilampirkan. **Jangan mengarang hash commit, URL repo, atau screenshot Git.**

Daftar bukti Git yang perlu disiapkan tim setelah repository terhubung:
1. Tautan URL repository (GitHub/GitLab) dan daftar kolaborator tim.
2. Screenshot daftar branch (mis. `main`, `develop`, `feature/admin-dinsos`, `feature/admin-desa`).
3. Log riwayat commit Sprint 2 (`git log --oneline --graph --decorate`) yang menunjukkan kontribusi masing-masing anggota sesuai pembagian tugas.
4. Screenshot Pull Request / Merge Request (minimal 1 review oleh anggota lain sebelum merge).
5. Tanda tangan/pesan commit yang merujuk ID backlog (mis. `DINS-03`, `DESA-03`).

---

## 5. Data yang Masih Harus Dikonfirmasi Tim

1. Tanggal mulai dan berakhir Sprint 2, serta jadwal Daily Stand-up.
2. Kapasitas jam kerja / ketersediaan tiap anggota selama Sprint 2.
3. Prioritas final dan estimasi poin backlog oleh **Product Owner (Dede Cantika)**.
4. Cakupan modul spesifik **Dzikri Wahid (Developer 1)**.
5. Lokasi resmi repository Git tim (apakah ada di folder lain di luar workspace ini atau belum diinisialisasi).
6. Apakah database lokal sudah dimigrasi & di-seed dengan data dummy aman untuk pengujian browser.
