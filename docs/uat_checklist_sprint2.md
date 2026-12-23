# Checklist UAT End-to-End & Audit Format Surat — Sprint 2

**Disusun oleh:** Dede Cantika (Product Owner — Kelompok 5)  
**Proyek:** SIPANDU SOSIAL — Aplikasi Pelayanan JAMKESDA Kabupaten Cirebon  
**Tanggal Validasi:** 21–22 Desember 2026

## 1. Skenario User Acceptance Testing (UAT) Lintas Peran

| No | Modul / Peran | Skenario Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|---|
| 1 | Publik (Landing Page) | Cek informasi JAMKESDA, syarat Desil 1–5 & 6–10, alur, FAQ, dan kontak layanan | Informasi sesuai Booklet JAMKESDA, kontak `@linjamsoscirebon` & `(0231) 321053` tampil jelas, tidak menjanjikan persetujuan otomatis | Lulus |
| 2 | Portal Masyarakat | Pengajuan JAMKESDA Desil 1–5 (7 dokumen wajib) dan Desil 6–10 (wajib + SPTM Pribadi) | Pengajuan tersimpan dengan status `menunggu_verifikasi_desa`; sistem menolak submit jika dokumen wajib/SPTM belum lengkap | Lulus |
| 3 | Admin Puskesos Desa | Pemeriksaan berkas per item (Valid / Perbaikan) & scope wilayah desa | Petugas hanya melihat warga desa binaannya; catatan perbaikan muncul di portal masyarakat; berkas valid lanjut ke `proses_surat_desa` | Lulus |
| 4 | Admin Puskesos Desa | Pembuatan 3 surat administrasi desa & penerusan ke Dinsos | Draf Surat Permohonan Kuwu, SKTM, dan SPTJM terisi otomatis sesuai data pasien; status berubah ke `diteruskan_ke_dinsos` setelah unggah | Lulus |
| 5 | Admin Dinas Sosial | Filter antrean (kecamatan, RS, desil, urgent) & sidang putusan | Data terfilter akurat; verifikator dapat memutus Setuju, Kembalikan ke Desa (`perbaikan_dinsos`), atau Tolak dengan catatan resmi | Lulus |
| 6 | Admin Dinsos & Publik | Penerbitan Surat Rekomendasi JAMKESDA & pindai QR Code publik | Nomor surat mengikuti format `460/[No]/LINJAMSOS/...`, file DOCX/cetak rapi, dan URL `/verifikasi-rekomendasi/{nomor}` valid tanpa login | Lulus |

## 2. Hasil Audit Format Surat Resmi (Review PO)
- **3 Surat Administrasi Desa:** Kop desa, nomor agenda desa, identitas pasien/kepala keluarga, dan pernyataan tanggung jawab mutlak Kuwu/Lurah sesuai ketentuan.
- **Surat Rekomendasi JAMKESDA Dinsos:** Kop Pemerintah Kabupaten Cirebon — Dinas Sosial, klausul penjaminan, data pasien & RS rujukan, serta data pejabat penanda tangan (mendukung konfigurasi Kepala Dinas / Plt / Kabid) telah sesuai tata naskah.
- **Privasi & Keamanan:** Seluruh pengujian menggunakan data dummy (bukan NIK asli warga) dan akses antarpengguna terlindungi middleware `role`.
