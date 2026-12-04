<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Keaslian Surat Rekomendasi JAMKESDA — Kab. Cirebon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Mono:wght@700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8f6f0;
            color: #121316;
            margin: 0;
            padding: 30px 16px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            box-sizing: border-box;
        }

        .verify-card {
            max-width: 620px;
            width: 100%;
            background: #ffffff;
            border: 2px solid #121316;
            box-shadow: 4px 4px 0 #121316;
            padding: 32px 28px;
        }

        .verify-header {
            text-align: center;
            border-bottom: 3px double #121316;
            padding-bottom: 16px;
            margin-bottom: 24px;
        }

        .gov-sub {
            font-family: 'Space Mono', monospace;
            font-size: 0.72rem;
            font-weight: 700;
            color: #8b1e1b;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .gov-title {
            font-family: 'Newsreader', serif;
            font-size: 1.4rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #121316;
            margin-top: 4px;
        }

        .badge-verified {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f0fdf4;
            color: #166534;
            border: 1.5px solid #166534;
            padding: 8px 18px;
            font-weight: 700;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        .badge-not-found {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fef2f2;
            color: #991b1b;
            border: 1.5px solid #991b1b;
            padding: 8px 18px;
            font-weight: 700;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
            margin-bottom: 20px;
        }

        .info-table th {
            width: 36%;
            padding: 8px 12px;
            background: #f4f3ec;
            border: 1px solid #d4d2c8;
            text-align: left;
            font-family: 'Space Mono', monospace;
            font-size: 0.72rem;
            text-transform: uppercase;
        }

        .info-table td {
            padding: 8px 12px;
            border: 1px solid #d4d2c8;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="verify-card">
        <div class="verify-header">
            <div class="gov-sub">PEMERINTAH KABUPATEN CIREBON &bull; DINAS SOSIAL</div>
            <div class="gov-title">VALIDASI KEASLIAN REKOMENDASI JAMKESDA</div>
            <div style="font-size: 0.75rem; color: #666; margin-top: 2px;">Sistem Pelayanan dan Pendataan Sosial Terpadu (SIPANDU)</div>
        </div>

        @if ($surat)
            <div style="text-align: center;">
                <div class="badge-verified">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    <span>DOKUMEN RESMI TERDAFTAR & SAH</span>
                </div>
            </div>

            <table class="info-table">
                <tr>
                    <th>Nomor Rekomendasi</th>
                    <td style="color: #182a46; font-family: 'Space Mono', monospace;">{{ $surat->nomor_surat }}</td>
                </tr>
                <tr>
                    <th>Tanggal Terbit</th>
                    <td>{{ $surat->tanggal_surat->translatedFormat('d F Y') }}</td>
                </tr>
                <tr>
                    <th>Nama Pasien</th>
                    <td style="font-size: 1rem; color: #121316;">{{ $surat->pengajuan->dataPasien->nama_pasien ?? '-' }}</td>
                </tr>
                <tr>
                    <th>NIK Pasien</th>
                    <td style="font-family: 'Space Mono', monospace;">{{ $surat->pengajuan->dataPasien->nik_pasien ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Domisili Pasien</th>
                    <td>Desa {{ $surat->pengajuan->desaKelurahan->nama_desa ?? '-' }}, Kec. {{ $surat->pengajuan->desaKelurahan->kecamatan ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Rumah Sakit Rujukan</th>
                    <td style="color: #182a46;">{{ $surat->pengajuan->dataPasien->nama_rumah_sakit ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Penjaminan</th>
                    <td>Bantuan Pelayanan Rawat Inap Kelas III (JAMKESDA Kab. Cirebon)</td>
                </tr>
            </table>

            <div style="font-size: 0.75rem; color: #555; text-align: center; border-top: 1px dashed #d4d2c8; padding-top: 12px; line-height: 1.5;">
                Surat ini sah dan diterbitkan secara resmi oleh Bidang Perlindungan dan Jaminan Sosial (Linjamsos) Dinas Sosial Kabupaten Cirebon. Petugas loket RS rujukan berhak menerima penjaminan sesuai ketentuan.
            </div>
        @else
            <div style="text-align: center;">
                <div class="badge-not-found">
                    <span>✕ NOMOR REKOMENDASI TIDAK DITEMUKAN</span>
                </div>
                <p style="font-size: 0.85rem; color: #666; margin-top: 10px;">
                    Nomor surat rekomendasi <code>{{ $nomorDecoded }}</code> tidak terdaftar di pangkalan data resmi SIPANDU SOSIAL Kabupaten Cirebon. Mohon hubungi pihak Dinas Sosial untuk klarifikasi.
                </p>
            </div>
        @endif
    </div>
</body>
</html>

