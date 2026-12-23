<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Rekapitulasi Berkas JAMKESDA — {{ strtoupper(str_replace('_', ' ', $periode)) }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,400;6..72,700&family=Plus+Jakarta+Sans:wght@500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f1eee4;
            margin: 0;
            padding: 24px 0;
            font-family: 'Times New Roman', Times, serif;
            color: #121316;
        }

        .no-print-bar {
            max-width: 960px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #ffffff;
            padding: 12px 24px;
            border: 1.5px solid #121316;
            box-shadow: 3px 3px 0 #121316;
        }

        .sheet-broadsheet {
            max-width: 960px;
            min-height: 1200px;
            margin: 0 auto;
            background: #ffffff;
            padding: 50px 60px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            box-sizing: border-box;
        }

        .broadsheet-header {
            text-align: center;
            border-bottom: 3px double #121316;
            padding-bottom: 14px;
            margin-bottom: 20px;
        }

        .table-print {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            margin-top: 14px;
        }

        .table-print th {
            border: 1px solid #121316;
            padding: 6px 8px;
            background: #f4f3ec;
            text-align: left;
        }

        .table-print td {
            border: 1px solid #121316;
            padding: 5px 8px;
        }

        .btn-print {
            background: #182a46;
            color: #ffffff;
            border: 1.5px solid #121316;
            padding: 8px 18px;
            font-family: 'Space Mono', monospace;
            font-weight: 700;
            font-size: 0.8rem;
            cursor: pointer;
        }

        @media print {
            body { background: #ffffff; padding: 0; }
            .no-print-bar { display: none !important; }
            .sheet-broadsheet { box-shadow: none; padding: 20px 30px; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="no-print-bar">
        <div>
            <a href="javascript:window.close()" style="color: #121316; text-decoration: none; font-size: 0.85rem; font-weight: 700;">&larr; Tutup Laporan</a>
            <span style="margin: 0 10px; color: #ccc;">|</span>
            <span style="font-size: 0.82rem; font-family: 'Space Mono', monospace;">Periode: {{ strtoupper(str_replace('_', ' ', $periode)) }}</span>
        </div>
        <div>
            <button onclick="window.print()" class="btn-print">
                <span>Cetak Lembaran Broadsheet (A4/Folio)</span>
            </button>
        </div>
    </div>

    <div class="sheet-broadsheet">
        <div class="broadsheet-header">
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 8px;">
                <tr>
                    <td style="width: 78px; vertical-align: middle; text-align: left;">
                        <img src="{{ asset('images/surat/logo_cirebon.png') }}" alt="Logo Kab. Cirebon" style="width: 68px; height: auto;">
                    </td>
                    <td style="text-align: center; vertical-align: middle;">
                        <h3 style="margin: 0; text-transform: uppercase; font-size: 16px; letter-spacing: 1px;">PEMERINTAH KABUPATEN CIREBON</h3>
                        <h2 style="margin: 3px 0; text-transform: uppercase; font-size: 21px; letter-spacing: 3px;">DINAS SOSIAL</h2>
                        <div style="font-size: 11px; font-weight: bold; margin-bottom: 2px;">BIDANG PERLINDUNGAN DAN JAMINAN SOSIAL (LINJAMSOS)</div>
                        <p style="margin: 0; font-size: 11.5px;">Jln. Sunan Drajat No. 16 Telp./Fax. (0231) 321728 SUMBER</p>
                        <p style="margin: 0; font-size: 11px;">E-mail: dinsos.kabcirebon@yahoo.co.id &bull; Kode Pos 45611</p>
                    </td>
                    <td style="width: 78px;"></td>
                </tr>
            </table>
            <div style="margin-top: 8px; border-top: 1px solid #121316; padding-top: 8px; font-weight: bold; text-transform: uppercase; font-size: 14px;">
                LEMBARAN REKAPITULASI PELAYANAN JAMKESDA TAHUN {{ $dateRange['start']->format('Y') }}
            </div>
            <div style="font-size: 11px; margin-top: 2px;">
                Periode: {{ $dateRange['start']->format('d/m/Y') }} s.d. {{ $dateRange['end']->format('d/m/Y') }}
            </div>
        </div>

        <table class="table-print">
            <thead>
                <tr>
                    <th style="width: 30px;">No</th>
                    <th>No. Registrasi</th>
                    <th>Nama Pasien</th>
                    <th>Desa / Kecamatan</th>
                    <th>Rumah Sakit</th>
                    <th>Tgl Rawat</th>
                    <th>Status Berkas</th>
                    <th>No. Rekomendasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengajuans as $i => $p)
                    <tr>
                        <td style="text-align: center;">{{ $i + 1 }}</td>
                        <td style="font-family: 'Space Mono', monospace;">{{ $p->nomor_pengajuan }}</td>
                        <td><strong>{{ $p->dataPasien->nama_pasien ?? '-' }}</strong></td>
                        <td>{{ $p->desaKelurahan->nama_desa ?? '-' }}, Kec. {{ $p->desaKelurahan->kecamatan ?? '-' }}</td>
                        <td>{{ $p->dataPasien->nama_rumah_sakit ?? '-' }}</td>
                        <td>{{ $p->dataPasien->tanggal_rawat_inap?->format('d/m/Y') ?? '-' }}</td>
                        <td>{{ $p->status_label }}</td>
                        <td>{{ $p->suratRekomendasi?->nomor_surat ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 20px;">Tidak ada data permohonan pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 40px; float: right; width: 40%; text-align: center; font-size: 13px;">
            <p style="margin: 0;">Sumber, {{ date('d F Y') }}</p>
            <p style="margin: 0; font-weight: bold;">KEPALA DINAS SOSIAL KAB. CIREBON</p>
            <br><br><br>
            <p style="margin: 0; font-weight: bold; text-decoration: underline;">Drs. HAFIDZ ISWAHYUDI, M.Si.</p>
            <p style="margin: 0;">Pembina Utama Muda NIP. 19711017 199101 1 003</p>
        </div>
        <div style="clear: both;"></div>
    </div>
</body>
</html>

