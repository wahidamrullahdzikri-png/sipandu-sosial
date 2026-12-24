# Sprint 2 Product Backlog & Acceptance Criteria — SIPANDU SOSIAL (JAMKESDA Kab. Cirebon)

**Peran:** Product Owner (Dede Cantika — Kelompok 5)  
**Periode Sprint 2:** 18 Desember 2026 – 24 Desember 2026  
**Kapasitas Tim:** 50 jam efektif (28 Story Points)

## Sprint 2 Goal
Menyelesaikan integrasi alur verifikasi berjenjang pengajuan JAMKESDA (Portal Masyarakat -> Admin Puskesos Desa -> Admin Dinas Sosial), mengotomatisasi penerbitan 3 surat administrasi desa serta Surat Rekomendasi Resmi JAMKESDA dilengkapi verifikasi publik QR Code, dan memvalidasi kesesuaian seluruh fitur terhadap PRD serta panduan resmi Dinas Sosial Kabupaten Cirebon.

## Daftar Sprint Backlog (Prioritas Must-Have)

| ID | Product Backlog Item (PBI) | Estimasi | Acceptance Criteria (Kriteria Penerimaan PO) |
|---|---|---|---|
| PBI-01 | Formulir pengajuan JAMKESDA multi-tahap & unggah dokumen kategori DTSEN Desil 1–5 dan Desil 6–10 | 5 SP | Pemohon dapat mengisi data pemohon, pasien, RS, status DTSEN, dan unggah 7 dokumen wajib; khusus Desil 6–10 wajib melampirkan SPTM Pribadi bermaterai. |
| PBI-02 | Telaah kelengkapan dokumen per-item oleh Admin Puskesos Desa | 5 SP | Admin Puskesos hanya melihat berkas desanya sendiri, dapat memberi status Valid/Perbaikan per dokumen, dan mengubah status ke `perbaikan_desa` atau `proses_surat_desa`. |
| PBI-03 | Otomatisasi draf & pengelolaan 3 surat desa + penerusan ke Dinsos | 5 SP | Sistem menghasilkan draf Surat Permohonan Kuwu, SKTM, dan SPTJM dengan nomor agenda desa, mendukung unggah scan bertanda tangan, dan meneruskan berkas ke `diteruskan_ke_dinsos`. |
| PBI-04 | Meja pemeriksaan & sidang putusan Admin Dinas Sosial | 5 SP | Admin Dinsos dapat menyaring berkas berdasarkan 40 kecamatan, RS, desil DTSEN, status, dan kategori urgent, lalu memutuskan Setuju / Perbaikan / Tolak beserta catatan resmi. |
| PBI-05 | Otomatisasi Surat Rekomendasi JAMKESDA & verifikasi publik QR Code | 5 SP | Format nomor dinas `460/[No]/LINJAMSOS/[Bulan-Romawi]/[Tahun]`, dapat diunduh DOCX/cetak, memuat data pejabat dari pengaturan dinas, dan QR Code mengarah ke halaman verifikasi publik tanpa login. |
| PBI-06 | Validasi aturan persyaratan, teks publik/FAQ, dan UAT lintas peran | 3 SP | Konten Landing Page & FAQ sesuai Booklet JAMKESDA, menampilkan kontak `@linjamsoscirebon` & `(0231) 321053`, tidak menjanjikan persetujuan otomatis, serta lulus UAT end-to-end. |

## Pembakuan State Machine Status Lintas Modul
1. `menunggu_verifikasi_desa` — Berkas baru dikirim masyarakat.
2. `perbaikan_desa` — Dikembalikan Puskesos untuk revisi dokumen warga.
3. `proses_surat_desa` — Dokumen valid, Puskesos menerbitkan 3 surat administrasi desa.
4. `diteruskan_ke_dinsos` — Berkas lengkap + 3 surat desa diteruskan ke Bidang Linjamsos Dinsos.
5. `perbaikan_dinsos` — Dikembalikan Dinsos ke Puskesos untuk klarifikasi/revisi.
6. `disetujui` / `selesai` — Dinsos menyetujui dan menerbitkan Surat Rekomendasi Resmi JAMKESDA.
7. `ditolak` — Pemohon tidak memenuhi kriteria jaminan disertai alasan tertulis.

## Definition of Done (DoD) Sprint 2
- [x] Seluruh PBI memenuhi Acceptance Criteria PO dan aturan Booklet JAMKESDA.
- [x] Dikerjakan di branch terpisah, commit berstandar konvensi (`feat:`, `fix:`, `docs:`), diajukan via Pull Request, dan direview rekan tim.
- [x] Pengujian PHPUnit (`EndToEndFlowTest`, `MasyarakatModuleTest`, `PuskesosModuleTest`, `DinsosModuleTest`) serta UAT manual lulus tanpa error.
- [x] Tampilan responsif (mobile-first untuk Masyarakat/Puskesos) dan bebas data sensitif asli (memakai data dummy).
- [x] Output 3 surat desa dan Surat Rekomendasi + QR Code verifikasi publik tampil akurat siap cetak/unduh.
