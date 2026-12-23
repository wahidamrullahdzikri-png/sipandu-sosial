<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Rekomendasi JAMKESDA — {{ $surat->nomor_surat }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #d1d5db;
            margin: 0;
            padding: 24px 0 48px;
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .no-print-bar {
            max-width: 820px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #ffffff;
            padding: 12px 20px;
            border: 1.5px solid #121316;
            box-shadow: 3px 3px 0 #121316;
        }

        .paper-a4 {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #ffffff;
            padding: 20mm 22mm 20mm 25mm;
            box-shadow: 0 6px 24px rgba(0,0,0,0.18);
            box-sizing: border-box;
            position: relative;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            font-family: 'Space Mono', monospace;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: none;
            border: 1.5px solid #121316;
            cursor: pointer;
            box-shadow: 2px 2px 0 #121316;
            transition: all 0.15s ease;
        }

        .btn-action:hover {
            transform: translate(-1px, -1px);
            box-shadow: 3px 3px 0 #121316;
        }

        .btn-print {
            background: #182a46;
            color: #ffffff;
        }

        .btn-docx {
            background: #2563eb;
            color: #ffffff;
        }

        .btn-back {
            background: #ffffff;
            color: #121316;
        }

        .btn-verify {
            background: #059669;
            color: #ffffff;
        }

        /* Screen only inspection container */
        .screen-only-info {
            max-width: 820px;
            margin: 20px auto 0;
            background: #ffffff;
            border: 1.5px solid #121316;
            box-shadow: 3px 3px 0 #121316;
            padding: 16px 20px;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        @page {
            size: A4 portrait;
            margin: 15mm 15mm 15mm 15mm;
        }

        @media print {
            body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .no-print-bar,
            .screen-only-info {
                display: none !important;
            }
            .paper-a4 {
                box-shadow: none !important;
                border: none !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                min-height: auto !important;
            }
        }
    </style>
</head>
<body>
    <div class="no-print-bar">
        <div>
            <a href="{{ route('dinsos.pengajuan.show', $pengajuan->id) }}" class="btn-action btn-back">&larr; Berkas</a>
            <span style="margin: 0 8px; color: #999;">|</span>
            <span style="font-family: 'Space Mono', monospace; font-size: 0.82rem; font-weight: 700;">{{ $surat->nomor_surat }}</span>
        </div>
        <div style="display: flex; gap: 8px;">
            <a href="{{ route('dinsos.rekomendasi.download-docx', $surat->id) }}" class="btn-action btn-docx" title="Unduh template .docx terisi otomatis">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="12" y1="18" x2="12" y2="12"></line><line x1="9" y1="15" x2="15" y2="15"></line></svg>
                <span>Unduh Word (.docx)</span>
            </a>
            <button onclick="window.print()" class="btn-action btn-print">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                <span>Cetak A4</span>
            </button>
        </div>
    </div>

    <!-- LEMBARAN RESMI A4 (PERSIS TEMPLATE JAMKESDA.DOCX) -->
    <div class="paper-a4">
        {!! $renderedHtml !!}
    </div>

    <!-- INFORMASI VERIFIKASI DIGITAL (TAMPIL HANYA DI LAYAR) -->
    <div class="screen-only-info">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div style="font-size: 0.85rem; line-height: 1.4;">
                <div style="font-weight: 700; color: #182a46;">Otentikasi & Verifikasi Digital Rekomendasi Linjamsos</div>
                <div style="color: #64748b; font-size: 0.8rem;">
                    Surat rekomendasi ini sah dan tercatat pada basis data SIPANDU SOSIAL Kabupaten Cirebon.
                </div>
            </div>
            <div>
                <a href="{{ $qrCodeUrl }}" target="_blank" class="btn-action btn-verify">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                    <span>Uji Verifikasi Publik</span>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
