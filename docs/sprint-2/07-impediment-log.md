# 07 — Impediment Log (Sprint 2)

> **Catatan:** Daftar di bawah ini memuat **(A) Temuan Teknis Hasil Audit Source Code** yang berpotensi menghambat pengujian/pengerjaan Sprint 2, dan **(B) Template Kosong** untuk kendala proses/tim yang baru muncul selama Sprint 2. Kolom **PIC Penyelesaian**, **Tanggal Ditemukan**, dan **Target Selesai** yang belum dikonfirmasi tim sengaja tidak dikarang.

---

## A. Temuan Teknis dari Audit Source Code (Fakta)

| ID | Deskripsi Kendala / Risiko | Dampak | Sumber Bukti | Prioritas (Usulan) | PIC | Status | Rencana / Tindak Lanjut |
|---|---|---|---|---|---|---|---|
| IMP-01 | Folder repository `.git` tidak ditemukan di root proyek maupun di subfolder duplikat | Tidak dapat melampirkan bukti commit, branch, atau PR untuk tugas Sprint 2 | `git status --short` → `fatal: not a git repository` | **Tinggi** | `[Perlu konfirmasi tim]` | Terbuka | Konfirmasi lokasi repo Git resmi tim atau inisialisasi repository baru |
| IMP-02 | Akses lampiran warga (`masyarakat.dokumen.show`) dan surat desa (`puskesos.surat.preview`) terblokir `RoleMiddleware` | Admin Dinsos (`TC-07`, `TC-08`) dan Admin Desa (`TC-25`) diperkirakan mendapat HTTP **403 Forbidden** | `routes/masyarakat.php:10,24`, `routes/puskesos.php:12,27`, `dinsos/pengajuan/show.blade.php:200,237`, `puskesos/pengajuan/show.blade.php:325` | **Kritis** | `[Perlu konfirmasi tim]` | Terbuka | Pindahkan route akses dokumen/preview ke grup middleware lintas role (`role:masyarakat,puskesos,dinsos,superadmin`) atau buat endpoint khusus per modul dengan otorisasi desa/kepemilikan |
| IMP-03 | Class CSS tabel/badge/pagination tidak didefinisikan di layout Dinsos & Puskesos | Tabel, badge urgent, dan pagination tampil tanpa styling di halaman daftar, laporan, dan riwayat | `layouts/dinsos.blade.php`, `layouts/puskesos.blade.php`, `dashboard.blade.php`, `vendor/pagination/custom.blade.php` | Tinggi | `[Perlu konfirmasi tim]` | Terbuka | Pindahkan CSS `.table-editorial`, `.urgent-flag-stamp`, `.glass-table`, `.badge-urgent-tag`, `.sipandu-pagination-*` ke layout induk |
| IMP-04 | Konfigurasi `phpunit.xml` mengomentari database SQLite in-memory; migrasi `2026_11_04_000001` memakai sintaks khusus MySQL | Pengujian otomatis menyentuh database `.env`; sulit dijalankan terisolasi pada SQLite | `phpunit.xml:26-27`, `2026_11_04_000001_add_fields_to_pengajuans_table.php:13-15` | Sedang | `[Perlu konfirmasi tim]` | Terbuka | Gunakan database testing terpisah di MySQL atau sesuaikan migrasi agar portabel |
| IMP-05 | Subfolder duplikat `sipandu_sosial/sipandu_sosial/` berisi salinan proyek Laravel lengkap | Risiko mengedit atau menguji folder yang salah serta membengkaknya ukuran repo | Struktur direktori root | Sedang | `[Perlu konfirmasi tim]` | Terbuka | Konfirmasi tim apakah subfolder duplikat dapat diarsipkan/dihapus setelah backup |
| IMP-06 | Form rekomendasi Dinsos tidak menyimpan perubahan pejabat & kolom `pekerjaan` belum ada di DB | Data pejabat pada hasil cetak/DOCX selalu hardcoded; pekerjaan pasien/KK selalu fallback | `SuratRekomendasiController.php:60-68,252,260,262-264`, migrasi `data_pasiens`, `data_pemohons`, `surat_rekomendasis` | Tinggi | `[Perlu konfirmasi tim]` | Terbuka | Konfirmasi kebutuhan Product Owner apakah form pejabat & input pekerjaan perlu ditambahkan ke skema DB |
| IMP-07 | Berkas scan surat desa (`path_final`) tidak bisa dilihat/diunduh ulang; penerusan ke Dinsos hanya cek `count() < 3` | Admin tidak dapat meninjau scan basah; berkas draft tanpa TTD Kuwu bisa diteruskan ke Dinsos | `Puskesos\SuratController.php`, `PenerusanController.php:29-32`, `puskesos/surat/index.blade.php:160-163` | Tinggi | `[Perlu konfirmasi tim]` | Terbuka | Tambah route view/download scan final dan perketat cek 3 jenis unik berstatus `final` |
| IMP-08 | `Puskesos\ProfilController::update` memanggil `Hash::check(null, ...)` bila `password_lama` kosong; `storeBantuan` memakai password default `'warga12345'` | Potensi Error 500 PHP 8.3 saat ubah password & kelemahan keamanan akun warga baru | `ProfilController.php:37,42`, `Puskesos\PengajuanController.php:189` | Tinggi | `[Perlu konfirmasi tim]` | Terbuka | Wajibkan `password_lama` saat `password_baru` diisi (`required_with:password_baru`) dan ganti skema password awal warga |
| IMP-09 | `LaporanController::index` memakai kutip ganda pada literal string SQL `in ("disetujui", "selesai")` | Berpotensi gagal pada MySQL mode `ANSI_QUOTES` / database standar SQL | `LaporanController.php:36,45` | Sedang | `[Perlu konfirmasi tim]` | Terbuka | Ubah ke kutip tunggal `'disetujui', 'selesai'` atau query binding |
| IMP-10 | XML `.docx` tidak di-escape & `{!! $renderedHtml !!}` tidak meng-escape nilai input user; NIK publik tampil penuh di `/verifikasi-rekomendasi/{nomor}` | Risiko file `.docx` rusak jika ada `&`, risiko XSS, dan risiko paparan PII publik | `SuratRekomendasiController.php:158`, `preview.blade.php:145`, `verifikasi-publik.blade.php:141` | Tinggi | `[Perlu konfirmasi tim]` | Terbuka | Tambahkan `ENT_XML1` escaping untuk `.docx`, `e()` untuk nilai HTML, dan masking NIK pada halaman publik |

---

## B. Template Impediment Baru (Diisi Selama Sprint 2)

| ID | Tanggal Ditemukan | Dilaporkan Oleh | Deskripsi Kendala | Dampak | PIC | Status | Target Selesai | Tanggal Selesai | Solusi |
|---|---|---|---|---|---|---|---|---|---|
| IMP-11 | `[DD/MM/YYYY]` | `[Nama]` | `[Diisi jika ada kendala]` | `[Tinggi/Sedang/Rendah]` | `[Nama]` | `[Terbuka/Proses/Selesai]` | `[DD/MM/YYYY]` | `[DD/MM/YYYY]` | `[Diisi saat selesai]` |
| IMP-12 | `[DD/MM/YYYY]` | `[Nama]` | `[Diisi jika ada kendala]` | `[Tinggi/Sedang/Rendah]` | `[Nama]` | `[Terbuka/Proses/Selesai]` | `[DD/MM/YYYY]` | `[DD/MM/YYYY]` | `[Diisi saat selesai]` |
