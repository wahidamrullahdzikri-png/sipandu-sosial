# 02 — Perbaikan P1: Masking NIK & Filter Status `terbit` pada Verifikasi Publik

> **Tanggal Perbaikan:** 20 Desember 2026  
> **Acuan:** [`docs/sprint-2/hasil-pengujian-admin-dinsos.md`](../hasil-pengujian-admin-dinsos.md) (`TC-16`), [`docs/sprint-2/analisis-root-cause-admin-dinsos.md`](../analisis-root-cause-admin-dinsos.md)  
> **Database Pengujian:** `sipandu_sosial_testing` *(database utama `sipandu_sosial` tidak diubah)*  
> **Backup Sebelum Perubahan:** `C:\laragon\backups\p1-masking-nik-20261220\` (2 file asli di luar repository Git)

---

## 1. Penyebab Masalah

1. `resources/views/dinsos/surat/verifikasi-publik.blade.php:141` menampilkan `{{ $surat->pengajuan->dataPasien->nik_pasien ?? '-' }}` secara penuh (16 digit) pada halaman publik `/verifikasi-rekomendasi/{nomor}` tanpa autentikasi.
2. `app/Http/Controllers/Dinsos/SuratRekomendasiController.php::verifikasiPublik()` tidak memfilter `status = 'terbit'`, sehingga surat berstatus selain `terbit` (mis. `draft`) berpotensi tampil sebagai *"DOKUMEN RESMI TERDAFTAR & SAH"*.
3. Controller juga memuat relasi `dataPemohon` dan `infoSosial` yang sebenarnya tidak diperlukan oleh halaman verifikasi publik.

*(Hasil pemeriksaan nilai `surat_rekomendasis.status` sebelum perbaikan: `sipandu_sosial` = `terbit` (10); `sipandu_sosial_testing` = `terbit` (1). Nilai default migrasi adalah `'draft'` dan nilai terbit dari `store()` adalah `'terbit'` — tidak ada status baru yang dikarang.)*

---

## 2. File yang Diubah

| File | Jenis Perubahan |
|---|---|
| `app/Http/Controllers/Dinsos/SuratRekomendasiController.php` | Tambah filter `->where('status', 'terbit')`, hapus eager-load tak terpakai (`dataPemohon`, `infoSosial`), tambah helper privat `maskNik(?string $nik): string`, kirim `$nikTersamarkan` ke view |
| `resources/views/dinsos/surat/verifikasi-publik.blade.php` | Ganti tampilan `nik_pasien` mentah menjadi `{{ $nikTersamarkan }}` |

*(Format kode lolos `vendor\bin\pint` — `passed`. `routes/dinsos.php` dan struktur database **tidak diubah**.)*

---

## 3. Implementasi Masking NIK

Di `SuratRekomendasiController::maskNik(?string $nik): string`:
- `null` atau string kosong/spasi → `'-'`
- Panjang `<= 4` karakter → seluruhnya diganti `*`
- Panjang `5..7` karakter → 2 karakter awal + `*` + 2 karakter akhir
- Panjang `>= 8` karakter (termasuk NIK 16 digit) → 4 karakter awal + `*` + 4 karakter akhir  
  Contoh: `3209991008880008` → **`3209********0008`**

NIK asli pada tabel `data_pasiens` **tidak diubah**.

---

## 4. Hasil Pengujian (`sipandu_sosial_testing`)

### A. Pengujian Otomatis (`17 PASS, 0 FAIL` — transaksi di-rollback)

| Skenario | Hasil Aktual | Status |
|---|---|---|
| Surat `status = 'terbit'` (`460 / UJI-001 / LINJAMSOS / XII / 2026`) | `HTTP 200`, badge sah tampil, NIK tampil `3209********0008`, NIK penuh **tidak ada** di HTML, nomor surat/nama/RS utuh | PASS |
| Keutuhan NIK asli di database `data_pasiens` | Tetap `3209991008880008` (16 digit utuh) | PASS |
| Surat `status = 'draft'` (record sementara, di-rollback) | `HTTP 200`, badge `NOMOR REKOMENDASI TIDAK DITEMUKAN`, nama & NIK pasien **tidak bocor** | PASS |
| Nomor surat tidak ditemukan (`460 / 000 / FIKTIF / 2026`) | `HTTP 200`, badge `NOMOR REKOMENDASI TIDAK DITEMUKAN` | PASS |
| Edge case `maskNik()` (`null`, `''`, `1234`, `123456`, 16 digit) | Seluruhnya menghasilkan output masking sesuai spesifikasi | PASS |

### B. Pengujian Live di Browser Chrome (`http://127.0.0.1:8001`)

| Skenario | Sebelum Perbaikan | Sesudah Perbaikan | Status |
|---|---|---|---|
| `TC-16` Surat `terbit` valid | `200 OK`, menampilkan NIK penuh **`3209991008880008`** | `200 OK`, menampilkan NIK tersamarkan **`3209********0008`** (NIK penuh tidak muncul pada DOM/screenshot), tanpa error console/network | **PASS** |
| `TC-17` Nomor fiktif / tidak ditemukan | `200 OK`, badge merah tidak ditemukan | `200 OK`, badge merah `✕ NOMOR REKOMENDASI TIDAK DITEMUKAN`, tanpa error | **PASS** |

> **Catatan Kejujuran:** Pengujian skenario surat **`draft`** dilakukan melalui skrip pengujian HTTP kernel (transaksi DB di-rollback) agar tidak mengubah isi `sipandu_sosial_testing`. Skenario `draft` **belum** diuji secara visual di Chrome karena `sipandu_sosial_testing` hanya memiliki 1 baris `surat_rekomendasis` berstatus `terbit`.

---

## 5. Screenshot Bukti (Sebelum & Sesudah)

| Kondisi | File Screenshot |
|---|---|
| **Sebelum perbaikan** (NIK 16 digit terlihat penuh) | [`TC-16-verifikasi-publik-valid.png`](../screenshots-pengujian/admin-dinsos/TC-16-verifikasi-publik-valid.png) |
| **Sesudah perbaikan** (NIK tersamarkan `3209********0008`) | [`FIX-TC-16-nik-masked.png`](../screenshots-pengujian/admin-dinsos/FIX-TC-16-nik-masked.png) |

---

## 6. Risiko & Catatan yang Masih Tersisa

1. **Data publik lain (nama lengkap pasien & domisili):** Halaman verifikasi publik masih menampilkan nama lengkap pasien serta desa/kecamatan untuk keperluan pencocokan loket RS. Perlu konfirmasi Product Owner apakah nama juga perlu di-masking sebagian.
2. **Rate limiting (`throttle`):** Route publik `/verifikasi-rekomendasi/{nomor}` belum memiliki pembatasan request per menit untuk mencegah enumerasi nomor surat.
3. **Double-encoding URL (`%252F`) & `AllowEncodedSlashes`:** Perbaikan tautan `route('rekomendasi.verifikasi-publik', urlencode(...))` serta pengujian langsung di Apache/Laragon belum dilakukan pada task ini (tetap tercatat di RCA `TC-14`).
4. **Lokalisasi bulan:** Tanggal terbit masih tampil `20 December 2026` karena `APP_LOCALE=en`.
