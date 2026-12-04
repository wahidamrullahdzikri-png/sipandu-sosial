<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Rekomendasi JAMKESDA — {{ $surat->nomor_surat }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=JetBrains+Mono:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #eef2f6 0%, #f8fafc 100%);
            margin: 0;
            padding: 24px 0 48px;
            font-family: Arial, Helvetica, sans-serif;
            color: #000;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            min-height: 100vh;
        }

        .no-print-bar {
            max-width: 820px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            padding: 14px 22px;
            border-radius: 14px;
            border: 2px solid #0f172a;
            box-shadow: 4px 4px 0px #0f172a;
        }

        .paper-a4 {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #ffffff;
            padding: 16mm 20mm 15mm 22mm;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.1);
            border: 1px solid #cbd5e1;
            box-sizing: border-box;
            position: relative;
            font-family: Arial, Helvetica, sans-serif;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.82rem;
            font-weight: 800;
            text-decoration: none;
            border: 2px solid #0f172a;
            cursor: pointer;
            border-radius: 10px;
            box-shadow: 2.5px 2.5px 0 #0f172a;
            transition: all 0.15s ease;
        }

        .btn-action:hover {
            transform: translate(-1.5px, -1.5px);
            box-shadow: 4px 4px 0 #0f172a;
        }

        .btn-print {
            background: #2563eb;
            color: #ffffff;
        }
        .btn-print:hover {
            background: #1d4ed8;
        }

        .btn-docx {
            background: #ffffff;
            color: #0f172a;
        }
        .btn-docx:hover {
            background: #f8fafc;
        }

        .btn-back {
            background: #ffffff;
            color: #0f172a;
        }
        .btn-back:hover {
            background: #f8fafc;
        }

        .btn-verify {
            background: #059669;
            color: #ffffff;
        }
        .btn-verify:hover {
            background: #047857;
        }

        /* Screen only inspection container */
        .screen-only-info {
            max-width: 820px;
            margin: 20px auto 0;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 2px solid #0f172a;
            border-radius: 14px;
            box-shadow: 4px 4px 0 #0f172a;
            padding: 16px 22px;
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
        @php
            $userRole = auth()->user()?->role;
            $backUrl = match($userRole) {
                'masyarakat' => route('masyarakat.pengajuan.show', $pengajuan->id),
                'puskesos' => route('puskesos.pengajuan.show', $pengajuan->id),
                default => route('dinsos.pengajuan.show', $pengajuan->id),
            };
        @endphp
        <div style="display: flex; align-items: center; gap: 12px;">
            <a href="{{ $backUrl }}" class="btn-action btn-back">&larr; Kembali</a>
            <span style="font-family: 'JetBrains Mono', monospace; font-size: 0.84rem; font-weight: 800; color: #0f172a;">{{ $surat->nomor_surat }}</span>
        </div>
        <div style="display: flex; gap: 10px; align-items: center;">
            @if ($surat->path_dokumen)
                <a href="{{ route('dinsos.rekomendasi.download-berkas', $surat->id) }}" class="btn-action btn-docx" style="background: #ecfdf5; border-color: #059669; color: #065f46;" title="Unduh file scan berkas rekomendasi final">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                    <span>Unduh Scan Final</span>
                </a>
            @endif
            <a href="{{ route('dinsos.rekomendasi.download-docx', $surat->id) }}" class="btn-action btn-docx" title="Unduh template .docx terisi otomatis">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="12" y1="18" x2="12" y2="12"></line><line x1="9" y1="15" x2="15" y2="15"></line></svg>
                <span>Unduh Word (.docx)</span>
            </a>
            <button onclick="window.print()" class="btn-action btn-print">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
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
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
            <div style="font-size: 0.88rem; line-height: 1.45;">
                <div style="font-weight: 800; color: #0f172a;">Otentikasi & Verifikasi Digital Rekomendasi Linjamsos</div>
                <div style="color: #64748b; font-size: 0.82rem; font-weight: 500; margin-top: 2px;">
                    Surat rekomendasi ini sah dan tercatat pada basis data SIPANDU SOSIAL Kabupaten Cirebon.
                </div>
            </div>
            <div>
                <a href="{{ $qrCodeUrl }}" target="_blank" class="btn-action btn-verify">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                    <span>Uji Verifikasi Publik</span>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
