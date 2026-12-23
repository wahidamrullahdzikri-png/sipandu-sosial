# 02 — Audit Fitur Modul Admin Dinsos (LINJAMSOS)

> **Penanggung Jawab Sesuai Pembagian Tim:** Asyifa Lutfi Maulana (Developer 2)  
> **Tanggal Audit:** 20 Desember 2026  
> **Cakupan Pemeriksaan:** `routes/dinsos.php`, 6 Controller di `app/Http/Controllers/Dinsos/`, `resources/views/layouts/dinsos.blade.php`, 9 view di `resources/views/dinsos/`, model & migrasi terkait.  
> **Catatan Penting:** Status *"Tersedia (Perlu verifikasi)"* berarti kode/route/view ditemukan, namun **belum diuji di browser pada sesi audit ini**.

---

## Ringkasan Daftar Fitur (13 Fitur / Alur)

| No | Nama Fitur | Route Name | Method & URI | Status Kode |
|---|---|---|---|---|
| 1 | Meja Redaksi / Dashboard Linjamsos | `dinsos.dashboard` | `GET /dinsos/dashboard` | Tersedia (Perlu verifikasi) |
| 2 | Daftar & Filter Pemeriksaan Berkas Masuk | `dinsos.pengajuan.index` | `GET /dinsos/pengajuan` | Tersedia — **Ada temuan UI & konsistensi filter** |
| 3 | Lembar Telaah Yuridis & Detail Dokumen | `dinsos.pengajuan.show` | `GET /dinsos/pengajuan/{id}` | Tersedia — **Ada temuan bug 403 akses lampiran & surat desa** |
| 4 | Sidang Putusan Verifikasi (Setuju / Perbaikan / Tolak) | `dinsos.pengajuan.putusan` | `POST /dinsos/pengajuan/{id}/putusan` | Tersedia — **Ada temuan validasi & state guard** |
| 5 | Form Penetapan Register Surat Rekomendasi | `dinsos.rekomendasi.create` | `GET /dinsos/pengajuan/{id}/rekomendasi` | Tersedia — **Ada temuan form pejabat tidak dipakai** |
| 6 | Penerbitan & Penyimpanan Surat Rekomendasi | `dinsos.rekomendasi.store` | `POST /dinsos/pengajuan/{id}/rekomendasi` | Tersedia — **Ada temuan data pejabat & keunikan nomor** |
| 7 | Pratinjau & Cetak Surat Rekomendasi A4 | `dinsos.rekomendasi.preview` | `GET /dinsos/rekomendasi/{id}/preview` | Tersedia — **Ada temuan fallback data & TTE statis** |
| 8 | Unduh Surat Rekomendasi Format Word (`.docx`) | `dinsos.rekomendasi.download-docx` | `GET /dinsos/rekomendasi/{id}/unduh-docx` | Tersedia — **Ada temuan XML escaping** |
| 9 | Verifikasi Publik Surat Rekomendasi (Tanpa Login) | `rekomendasi.verifikasi-publik` | `GET /verifikasi-rekomendasi/{nomor}` | Tersedia — **Ada temuan privasi NIK & status surat** |
| 10 | Rekapitulasi & Laporan Eksekutif | `dinsos.laporan.index` | `GET /dinsos/laporan` | Tersedia — **Ada temuan SQL raw quotes & filter kustom** |
| 11 | Ekspor Laporan Rekapitulasi CSV | `dinsos.laporan.export-csv` | `GET /dinsos/laporan/export-csv` | Tersedia — **Ada temuan CSV formula injection** |
| 12 | Cetak Lembaran Broadsheet Laporan | `dinsos.laporan.cetak` | `GET /dinsos/laporan/cetak` | Tersedia — **Ada temuan kop & tahun hardcoded** |
| 13 | Risalah Sidang & Audit Trail Kabupaten | `dinsos.riwayat.index` | `GET /dinsos/riwayat` | Tersedia — **Ada temuan UI tabel & relasi** |

*(Aksi pendukung di layout: tombol **Keluar** → `POST /logout` dari `routes/auth.php`.)*

---

## Rincian Audit Per Fitur

### 1. Meja Redaksi / Dashboard Linjamsos
- **Tujuan & Fungsi:** Menampilkan ringkasan statistik antrean tingkat kabupaten, 10 berkas prioritas masuk (FIFO dengan `is_urgent` di atas), distribusi pasien per rumah sakit (top 6), dan 6 putusan sidang terakhir.
- **Aktor:** Admin Dinsos (`role:dinsos`).
- **Alur Penggunaan:** Login sebagai Dinsos → otomatis diarahkan ke `/dinsos/dashboard` → melihat 5 kartu angka statistik → klik nomor registrasi / tombol **"Telaah Yuridis"** atau **"Buka Seluruh Berkas Masuk"**.
- **Input:** Tidak ada (parameter `$request` tidak dipakai).
- **Proses Sistem:** Query agregat `Pengajuan` berdasarkan status (`diteruskan_ke_dinsos`, `menunggu_verifikasi_dinsos`, `disetujui`, `selesai`, `perbaikan_dinsos`, `ditolak`), join `data_pasiens` untuk distribusi RS, serta mengambil `$user->adminDinsos`.
- **Output:** View `dinsos/dashboard.blade.php` dengan tema *Editorial Ink & Paper*.
- **File Terkait:** `Dinsos\DashboardController@index`, `routes/dinsos.php:15`, model `Pengajuan`, `AdminDinsos`, tabel `pengajuans`, `data_pasiens`, `data_pemohons`, `desa_kelurahans`, `info_sosials`, `surat_rekomendasis`.
- **Catatan / Risiko:**
  - `$today` (`DashboardController.php:23`) dideklarasikan tapi tidak dipakai; kartu *"KEDARURATAN (URGENT)"* menghitung seluruh berkas urgent yang menunggu verifikasi, **bukan hanya hari ini** (`urgent_hari_ini` menyesatkan secara penamaan).
  - `$stats['total_masuk_kab']` dihitung tapi tidak ditampilkan di view.
  - `rekomendasi_bulan` memakai `updated_at >= $thisMonth` (`DashboardController.php:29`), sehingga perubahan kecil pada record lama di bulan berjalan bisa ikut terhitung.

### 2. Daftar & Filter Pemeriksaan Berkas Masuk
- **Tujuan & Fungsi:** Menampilkan seluruh arsip pengajuan tingkat kabupaten dengan filter pencarian kata kunci, kecamatan, rumah sakit, kategori desil DTSEN, status verifikasi, dan flag *urgent only* (paginasi 15 baris).
- **Aktor:** Admin Dinsos (`role:dinsos`).
- **Alur Penggunaan:** Klik menu **"Pemeriksaan Berkas Masuk"** → atur filter / kata kunci → klik **"Terapkan Saringan"** (dropdown auto-submit) → klik **"Buka Telaah"** atau **"Ekspor CSV Data"** atau **"Reset Filter"**.
- **Input (GET):** `q`, `kecamatan`, `desa_id`, `rumah_sakit`, `desil`, `status`, `urgent_only`, `tanggal_mulai`, `tanggal_akhir`.
- **Proses Sistem:** Eager load relasi `dataPasien`, `dataPemohon`, `desaKelurahan`, `infoSosial`, `suratAdministrasis`; filter `whereNotIn('status', ['draft'])`.
- **Output:** View `dinsos/pengajuan/index.blade.php`.
- **File Terkait:** `Dinsos\PengajuanController@index`, `routes/dinsos.php:18`.
- **Temuan / Potensi Masalah:**
  - **UI Rusak (CSS Missing):** View menggunakan `.table-editorial` (`:129`) dan `.urgent-flag-stamp` (`:149`), namun kedua class CSS tersebut **hanya didefinisikan di `dashboard.blade.php`**, tidak di `layouts/dinsos.blade.php`!
  - **Styling pagination hilang** (`.sipandu-pagination-*` tidak ada di layout Dinsos).
  - **Filter belum tersedia di UI:** Controller menyiapkan `$daftarDesa` (`desa_id`) serta filter `tanggal_mulai` & `tanggal_akhir`, tetapi **tidak ada input UI-nya** di `dinsos/pengajuan/index.blade.php`.
  - **Inkosistensi cakupan status:** Query hanya mengecualikan `draft` (`:21`), sehingga berkas `menunggu_verifikasi_desa`, `perbaikan_desa`, dan `proses_surat_desa` ikut muncul di daftar Dinsos.
  - **Tombol "Ekspor CSV Data"** (`:116`) tidak meneruskan query filter aktif (selalu mengekspor default `bulan_ini`).

### 3. Lembar Telaah Yuridis & Detail Dokumen
- **Tujuan & Fungsi:** Menampilkan detail berkas pasien, pemohon, status DTSEN, pejabat Kuwu, catatan Puskesos, tab berkas warga pemohon, dan tab 3 surat legalitas desa.
- **Aktor:** Admin Dinsos (`role:dinsos`).
- **Alur Penggunaan:** Klik **"Buka Telaah"** → berpindah antara **Tab 1: Berkas Warga Pemohon** dan **Tab 2: Berkas Legalitas Desa** → klik **"Buka Lampiran"** / **"Lihat Lembaran"** → tinjau tabel audit silang → arahkan ke panel putusan atau tombol lanjutkan/lihat surat rekomendasi.
- **Input:** Parameter URL `{id}` (`pengajuans.id`).
- **Proses Sistem:** `Pengajuan::with([...])->findOrFail($id)` (mengembalikan 404 jika tidak ditemukan).
- **Output:** View `dinsos/pengajuan/show.blade.php`.
- **File Terkait:** `Dinsos\PengajuanController@show`, `routes/dinsos.php:19`.
- **Temuan / Potensi Masalah (KRITIS):**
  - **Bug 403 Forbidden — Buka Lampiran Warga:** Line 200 menautkan ke `route('masyarakat.dokumen.show', $doc->id)` yang dilindungi middleware `role:masyarakat` (`routes/masyarakat.php:10,24`). Akibatnya Admin Dinsos **ditolak 403** sebelum masuk ke `DokumenController`.
  - **Bug 403 Forbidden — Lihat Lembaran Surat Desa:** Line 237 menautkan ke `route('puskesos.surat.preview', ...)` yang dilindungi middleware `role:puskesos` (`routes/puskesos.php:12,27`). Akibatnya Admin Dinsos **ditolak 403**.
  - **Scan final surat desa (`path_final`) tidak punya link lihat/unduh** bagi Dinsos.
  - **Class `.urgent-flag-stamp` tidak didefinisikan di layout** (hanya di `dashboard.blade.php`).
  - **Data eager-load tidak ditampilkan:** `dokumenPengajuans.pemeriksaans` dan `statusHistories.user` di-load controller tetapi **tidak dirender** di view ini.

### 4. Sidang Putusan Verifikasi Kabupaten
- **Tujuan & Fungsi:** Menetapkan keputusan akhir Dinsos atas berkas (`setuju`, `perbaikan`, atau `tolak`), mencatat `status_histories`, dan menulis `aktivitas_logs`.
- **Aktor:** Admin Dinsos (`role:dinsos`).
- **Alur Penggunaan:** Di `dinsos/pengajuan/{id}`, pilih radio **Pilihan 1 (Setuju)**, **Pilihan 2 (Perbaikan)**, atau **Pilihan 3 (Tolak)** → isi alasan penolakan (jika tolak) & catatan → klik **"Tetapkan Putusan Sidang Verifikasi"**.
- **Input (POST):** `putusan` (`required|in:setuju,perbaikan,tolak`), `catatan_dinsos` (`nullable|string`), `alasan_penolakan` (`required_if:putusan,tolak|nullable|string|max:500`).
- **Proses Sistem:** `DB::beginTransaction()`, update `pengajuans` (`status`, `catatan_dinsos`, `alasan_penolakan`), insert `status_histories`, catat `aktivitas_logs`. Jika `setuju`, redirect ke `dinsos.rekomendasi.create`.
- **Output:** Redirect + flash message (`success` atau `warning`).
- **File Terkait:** `Dinsos\VerifikasiController@putusan`, `routes/dinsos.php:22`, model `Pengajuan`, `StatusHistory`, `AktivitasLog`.
- **Temuan / Potensi Masalah:**
  - **Tidak ada penjaga transisi status (state guard):** Panel putusan tetap aktif bahkan ketika status berkas sudah `selesai` (rekomendasi terbit) atau `ditolak`, maupun ketika masih `menunggu_verifikasi_desa` / `draft`.
  - **Form tidak memulihkan `old()` input** setelah gagal validasi (misal radio `tolak` kembali ter-reset ke `setuju` dan textarea `fieldAlasanPenolakan` tersembunyi lagi).
  - Kolom `dinsos_id` dan `diputuskan_at` di tabel `pengajuans` **tidak diisi**.

### 5. Formulir Penetapan Register Surat Rekomendasi
- **Tujuan & Fungsi:** Menampilkan form penetapan nomor surat, tanggal, pejabat penandatangan, dan catatan sebelum surat rekomendasi resmi diterbitkan.
- **Aktor:** Admin Dinsos (`role:dinsos`).
- **Input:** `{id}` (`pengajuans.id`).
- **Proses Sistem:** Generate nomor otomatis dengan format `460 / [No.Urut 3 digit] / LINJAMSOS / [Bulan-Romawi] / [Tahun]`.
- **Output:** View `dinsos/surat/buat-rekomendasi.blade.php` (default pejabat: `Drs. HAFIDZ ISWAHYUDI, M.Si.`, NIP `19711017 199101 1 003`, Pangkat `Pembina Utama Muda`).
- **File Terkait:** `Dinsos\SuratRekomendasiController@create`, `routes/dinsos.php:25`.
- **Temuan / Potensi Masalah:**
  - **Variabel `$suratDesa` tidak dipakai di view** meski dikirim dari controller.
  - Tidak ada pengecekan apakah status pengajuan sudah `disetujui` (halaman dapat diakses langsung lewat URL untuk status apapun).
  - `generateNomorRekomendasi()` memakai `count() + 1` per tahun — rentan bentrok nomor jika ada penghapusan data atau request bersamaan.

### 6. Penerbitan & Penyimpanan Surat Rekomendasi Resmi
- **Tujuan & Fungsi:** Menyimpan/memperbarui record `surat_rekomendasis`, mengubah status pengajuan menjadi `selesai` dan mengisi `tanggal_selesai`, serta mencatat `status_histories` dan `aktivitas_logs`.
- **Aktor:** Admin Dinsos (`role:dinsos`).
- **Input (POST):** `nomor_surat` (`required|string|max:100`), `tanggal_surat` (`required|date`), `pejabat_nama` (`required|string|max:150`), `pejabat_nip` (`nullable|string|max:50`), `pejabat_pangkat` (`nullable|string|max:100`), `catatan` (`nullable|string`).
- **Output:** Redirect ke `dinsos.rekomendasi.preview`.
- **File Terkait:** `Dinsos\SuratRekomendasiController@store`, `routes/dinsos.php:26`, model `SuratRekomendasi`, tabel `surat_rekomendasis`.
- **Temuan / Potensi Masalah:**
  - **Data form pejabat tidak tersimpan & tidak dipakai!** Controller memvalidasi `pejabat_nama`, `pejabat_nip`, `pejabat_pangkat`, tetapi tabel `surat_rekomendasis` tidak memiliki kolom tersebut dan `getTemplateReplacements()` (`:262-264`) men-*hardcode* `Drs. HAFIDZ ISWAHYUDI, M.Si.` / `19711017 199101 1 003`.
  - **Tidak ada validasi `unique` pada `nomor_surat`** (maupun indeks unique di tabel `surat_rekomendasis`).
  - **Inkonsistensi enum status lama:** Controller mengisi `status => 'terbit'` (berfungsi karena migrasi `2026_11_04_000001` mengubah kolom menjadi `VARCHAR(50)`).

### 7. Pratinjau & Cetak Surat Rekomendasi Format A4
- **Tujuan & Fungsi:** Merender HTML template `surat_rekomendasi` dari tabel `template_surats` dengan 25 placeholder `{{...}}` sesuai `templates/jamkesda.docx`, dilengkapi tombol **Unduh Word (.docx)**, **Cetak A4**, dan **Uji Verifikasi Publik**.
- **Aktor:** Admin Dinsos (`role:dinsos`).
- **Output:** View `dinsos/surat/preview.blade.php` dengan logo `/images/surat/logo_cirebon.png` dan gambar `/images/surat/tte_bsre.png`.
- **File Terkait:** `Dinsos\SuratRekomendasiController@preview`, `getTemplateReplacements()`, `TemplateSuratSeeder`, `routes/dinsos.php:27`.
- **Temuan / Potensi Masalah:**
  - **Kolom `pekerjaan` tidak ada di database!** `getTemplateReplacements()` memanggil `$pasien?->pekerjaan` (`:252`) dan `$pemohon?->pekerjaan` (`:260`), padahal tabel `data_pasiens` dan `data_pemohons` tidak punya kolom `pekerjaan`. Nilai selalu fallback ke `Belum/Tidak Bekerja` dan `Buruh Harian Lepas`.
  - **Fallback data fiktif/hardcoded** jika null: nama desa fallback `'Suranenggala Kidul'`, kecamatan `'Suranenggala'`, RS `'RSUD Gunung Jati Cirebon'`, tanggal lahir `'15 Februari 1990'`, alamat `'Blok Pon'`, nomor surat desa digenerate acak-format-tahun.
  - **Potensi XSS jika data mengandung HTML:** `preview.blade.php:145` memakai `{!! $renderedHtml !!}` hasil `str_replace` mentah dari input pengguna (nama/alamat/RS) tanpa `e()`.
  - **QR/TTE bersifat statis:** Gambar `tte_bsre.png` adalah gambar statis hasil ekstraksi dari `templates/jamkesda.docx`, bukan QR dinamis yang mengarah ke `$qrCodeUrl`.
  - **Bulan Romawi nomor fallback** (`:237`) memakai `date('n')` saat ini, bukan bulan surat desa.

### 8. Unduh Surat Rekomendasi Word (`.docx`)
- **Tujuan & Fungsi:** Menyalin `templates/jamkesda.docx` ke file sementara, mengganti placeholder `{{...}}` di `word/document.xml`, dan mengirimkannya sebagai unduhan `.docx` lalu menghapus file temp.
- **Aktor:** Admin Dinsos (`role:dinsos`).
- **Output:** Binary `.docx` (`application/vnd.openxmlformats-officedocument.wordprocessingml.document`).
- **File Terkait:** `Dinsos\SuratRekomendasiController@downloadDocx`, `routes/dinsos.php:28`, `templates/jamkesda.docx`.
- **Temuan / Potensi Masalah:**
  - **Tidak ada XML escaping (`htmlspecialchars(..., ENT_XML1)`)** sebelum `str_replace` ke `word/document.xml` (`:158`). Karakter `&`, `<`, atau `>` pada nama RS/alamat/pasien dapat merusak struktur file `.docx`.
  - Jika `$zip->open($tempFile)` gagal, `$tempFile` tidak dihapus (potensi sampah temp file).

### 9. Verifikasi Publik Keaslian Surat Rekomendasi
- **Tujuan & Fungsi:** Halaman publik untuk memeriksa keaslian surat rekomendasi berdasarkan nomor surat (mendukung karakter `/` dengan regex `->where('nomor', '.*')`).
- **Aktor:** Publik / Petugas Rumah Sakit (tanpa login).
- **Input:** `{nomor}` pada URL (di-`urldecode`).
- **Output:** View `dinsos/surat/verifikasi-publik.blade.php` (badge hijau *"DOKUMEN RESMI TERDAFTAR & SAH"* atau merah *"NOMOR REKOMENDASI TIDAK DITEMUKAN"*).
- **File Terkait:** `Dinsos\SuratRekomendasiController@verifikasiPublik`, `routes/dinsos.php:40-42`.
- **Temuan / Potensi Masalah:**
  - **Paparan Data Pribadi (PII):** Menampilkan **NIK lengkap (`nik_pasien`)** dan nama lengkap pasien secara publik tanpa masking/autentikasi.
  - Tidak memfilter `status === 'terbit'`.
  - Encoding URL ganda/khusus (spasi atau `/` dari web server Laragon/Apache) **wajib diuji manual di browser** karena perilaku `AllowEncodedSlashes` di Apache/Laragon berbeda dari test harness PHPUnit!

### 10. Rekapitulasi & Laporan Eksekutif
- **Tujuan & Fungsi:** Menampilkan ringkasan 5 metrik periode, tabel rekap per kecamatan, dan tabel rekap per rumah sakit rujukan.
- **Aktor:** Admin Dinsos (`role:dinsos`).
- **Input (GET):** `periode` (`hari_ini`, `minggu_ini`, `bulan_ini`, `tahun_ini`, `kustom`), `start_date`, `end_date`.
- **File Terkait:** `Dinsos\LaporanController@index`, `routes/dinsos.php:31`.
- **Temuan / Potensi Masalah:**
  - **Potensi Error SQL (Portabilitas):** `LaporanController.php:36,45` memakai tanda kutip ganda pada literal string SQL: `in ("disetujui", "selesai")`. Akan gagal pada mode `ANSI_QUOTES` / PostgreSQL (standar SQL wajib kutip tunggal `'disetujui'`).
  - **UI filter tanggal kustom tidak ada:** Controller mendukung `periode=kustom` (`start_date`, `end_date`), tetapi view hanya menampilkan 4 pill (`hari_ini`, `minggu_ini`, `bulan_ini`, `tahun_ini`).
  - **UI Rusak (CSS Missing):** View memakai `.table-editorial` (`:152,196`) yang tidak didefinisikan di `layouts/dinsos.blade.php`.
  - Kartu `total_proses` dihitung di controller (`:32`) tetapi tidak ditampilkan di view.
  - Tautan ekspor CSV & cetak mengirim `['periode' => $periode]` tanpa `start_date`/`end_date`.

### 11. Ekspor Laporan Rekapitulasi CSV
- **Tujuan & Fungsi:** Mengunduh daftar permohonan periode terpilih dalam format CSV UTF-8 BOM (13 kolom).
- **Aktor:** Admin Dinsos (`role:dinsos`).
- **Output:** Streamed CSV download `Laporan_Rekapitulasi_JAMKESDA_YYYYMMDD_HHMMSS.csv`.
- **File Terkait:** `Dinsos\LaporanController@exportCsv`, `routes/dinsos.php:32`.
- **Temuan / Potensi Masalah:**
  - Tidak ada mitigasi *CSV formula injection* untuk nilai teks yang diawali `=`, `+`, `-`, `@`.

### 12. Cetak Lembaran Broadsheet Laporan
- **Tujuan & Fungsi:** Menampilkan halaman cetak tabel rekapitulasi A4/Folio lengkap dengan tanda tangan `Drs. HAFIDZ ISWAHYUDI, M.Si.`.
- **Aktor:** Admin Dinsos (`role:dinsos`).
- **File Terkait:** `Dinsos\LaporanController@cetakLaporan`, `routes/dinsos.php:33`, `resources/views/dinsos/laporan/cetak.blade.php`.
- **Temuan / Potensi Masalah:**
  - **Inkonsistensi kop surat:** Alamat & telepon tertulis `Jl. Sunan Drajat No. 1 Sumber • Telp: (0231) 321053` (`:105`), berbeda dari template `jamkesda.docx` / `TemplateSuratSeeder` (`Jln. Sunan Drajat No. 16 Telp./Fax. (0231) 321728`).
  - **Tahun hardcoded:** Judul tertulis `TAHUN 2026` (`:107`), bukan `{{ date('Y') }}`.

### 13. Risalah Sidang & Audit Trail Kabupaten
- **Tujuan & Fungsi:** Menampilkan riwayat seluruh perubahan status dari `status_histories` dengan pencarian berdasarkan nomor pengajuan, nama/NIK pasien, atau catatan (paginasi 20 baris).
- **Aktor:** Admin Dinsos (`role:dinsos`).
- **File Terkait:** `Dinsos\RiwayatController@index`, `routes/dinsos.php:36`, `resources/views/dinsos/riwayat/index.blade.php`.
- **Temuan / Potensi Masalah:**
  - **UI Rusak (CSS Missing):** View memakai `.table-editorial` (`:28`) dan pagination `.sipandu-pagination-*` yang tidak didefinisikan di `layouts/dinsos.blade.php`.
  - Riwayat menampilkan seluruh `status_histories` termasuk status level desa (`draft`, `menunggu_verifikasi_desa`), bukan hanya putusan tingkat kabupaten.
  - Tidak ada filter tanggal/status/aktor.
