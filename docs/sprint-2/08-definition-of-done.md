# 08 — Definition of Done (DoD) — Sprint 2

> **Status:** Usulan Definition of Done untuk disepakati bersama oleh Product Owner (Dede Cantika), Scrum Master (Felisya), dan Tim Developer (Asyifa Lutfi Maulana & Dzikri Wahid).

---

## 1. Kriteria Selesai per Item Backlog (Fitur / Bug Fix)

Sebuah item Sprint Backlog dinyatakan **DONE** apabila **seluruh** kriteria berikut terpenuhi:

### A. Fungsional & Validasi
- [ ] Seluruh kebutuhan fungsional sesuai Product Backlog & PRD terpenuhi.
- [ ] Validasi input berjalan di sisi server (menangani skenario kosong, format salah, ukuran/ekstensi file tidak sesuai, dan nilai di luar daftar yang diizinkan).
- [ ] Perubahan data (create/update) tersimpan di database dan tampil kembali secara konsisten setelah halaman di-refresh.
- [ ] Transisi status alur pengajuan memiliki *state guard* yang benar (tidak dapat menimpa berkas yang sudah final/ditolak).
- [ ] Respon kesalahan yang tepat ditampilkan untuk ID tidak ditemukan (`404`) dan akses tidak sah (`403`).

### B. Hak Akses & Keamanan Dasar
- [ ] Middleware autentikasi dan peran (`role:dinsos`, `role:puskesos`, dll.) bekerja sesuai matriks hak akses, termasuk rute lintas modul (lihat dokumen & preview surat).
- [ ] Isolasi wilayah desa diterapkan pada seluruh endpoint Admin Desa (Puskesos).
- [ ] Tidak ada password default lemah/hardcoded baru, XSS pada render HTML dinamis, atau paparan data pribadi sensitif (PII) tanpa persetujuan PO.
- [ ] Form `POST`/`PUT` terlindungi CSRF token.

### C. Antarmuka (UI/UX)
- [ ] Tampilan mengikuti tema masing-masing modul (**Frosted Glassmorphism** untuk Admin Desa/Puskesos, **Editorial Ink & Paper** untuk Admin Dinsos).
- [ ] Seluruh komponen tabel, badge status, badge urgent, dan pagination tampil rapi dengan styling yang sesuai (tidak ada class CSS hilang).
- [ ] Responsif pada layar desktop dan dapat digunakan pada layar tablet/mobile tanpa elemen terpotong.

### D. Pengujian & Bukti
- [ ] Test case relevan pada `05-rencana-pengujian.md` telah **dijalankan langsung di browser** menggunakan data dummy aman.
- [ ] Kolom **Hasil Aktual** dan **Status** diisi berdasarkan hasil nyata (bukan asumsi).
- [ ] Screenshot bukti pengujian tersimpan di `docs/sprint-2/screenshots-pengujian/` sesuai ID test case (`TC-XX.png`).
- [ ] Tidak ada error di console browser maupun error 500 di `storage/logs/laravel.log` selama pengujian.
- [ ] Jika menjalankan pengujian otomatis (`php artisan test`), dipastikan menggunakan database pengujian terisolasi (tidak merusak data demo).

### E. Kolaborasi & Bukti Git
- [ ] Perubahan kode dikerjakan di branch fitur terkait (bukan langsung di `main`).
- [ ] Pesan commit jelas dan mencantumkan ID backlog (contoh: `fix(DINS-03): izinkan dinsos membuka lampiran warga`).
- [ ] Pull Request telah ditinjau minimal oleh 1 anggota tim sebelum di-merge.
- [ ] Dokumentasi sprint (`04-sprint-backlog.md`, `06-daily-standup-template.md`, `07-impediment-log.md`) diperbarui sesuai progres aktual.

---

## 2. Kriteria Selesai Tingkat Sprint (Sprint 2)

- [ ] Seluruh item kritis (`IMP-02` blocker 403) telah diselesaikan dan lolos uji ulang di browser.
- [ ] Alur end-to-end Admin Desa → Admin Dinsos → Penerbitan Surat Rekomendasi → Unduh `.docx` → Verifikasi Publik berjalan utuh di browser menggunakan data dummy.
- [ ] Daily Stand-up minimal 3 hari terdokumentasi dengan tanggal dan catatan aktual.
- [ ] Impediment Log diperbarui sesuai status akhir tiap kendala.
- [ ] Bukti Git (repo, branch, commit log, PR) tersedia dan tervalidasi.
- [ ] Hasil Sprint 2 telah didemokan dan divalidasi oleh Product Owner (**Dede Cantika**) pada Sprint Review.
