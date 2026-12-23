<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Dokumen: {{ strtoupper($jenis) }} — {{ $pengajuan->nomor_pengajuan }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f1f5f9;
            margin: 0;
            padding: 24px 0;
            font-family: 'Times New Roman', Times, serif;
            color: #000;
        }

        .no-print-bar {
            max-width: 800px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #ffffff;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .paper-sheet {
            max-width: 800px;
            min-height: 1050px;
            margin: 0 auto;
            background: #ffffff;
            padding: 60px 70px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            box-sizing: border-box;
            position: relative;
        }

        .btn-print {
            background: #0284c7;
            color: #ffffff;
            border: none;
            padding: 8px 18px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-print:hover {
            background: #0369a1;
        }

        .btn-back {
            color: #475569;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .no-print-bar {
                display: none !important;
            }
            .paper-sheet {
                box-shadow: none;
                margin: 0;
                padding: 40px 50px;
                max-width: 100%;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="no-print-bar">
        <div>
            <a href="javascript:window.close()" class="btn-back">&larr; Tutup Pratinjau</a>
            <span style="margin: 0 10px; color: #cbd5e1;">|</span>
            <span style="font-size: 0.82rem; color: #475569;">No. Pengajuan: <strong>{{ $pengajuan->nomor_pengajuan }}</strong></span>
        </div>
        <div>
            <button onclick="window.print()" class="btn-print">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                <span>Cetak Lembaran Surat (A4)</span>
            </button>
        </div>
    </div>

    <div class="paper-sheet">
        {!! $renderedHtml !!}
    </div>
</body>
</html>

