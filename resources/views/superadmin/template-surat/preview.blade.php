<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview: {{ $template->nama_template }} — SIPANDU SOSIAL</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f1f5f9;
            background-image: 
                radial-gradient(ellipse 70% 50% at 50% -10%, rgba(15, 38, 71, 0.08), transparent 70%),
                linear-gradient(180deg, #f8fafc 0%, #eef2f6 100%);
            background-attachment: fixed;
            margin: 0;
            padding: 24px 10px 40px;
            font-family: 'Plus Jakarta Sans', Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #334155;
        }

        /* Liquid Glass Toolbar */
        .glass-toolbar {
            width: 210mm;
            max-width: 95%;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 14px 20px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1.5px solid rgba(226, 232, 240, 0.9);
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(15, 38, 71, 0.06), inset 0 1.5px 2px #ffffff;
        }

        .toolbar-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.05rem;
            font-weight: 800;
            color: #0f2647;
        }

        .btn-glass-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 9999px;
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
            border: 1.5px solid rgba(203, 213, 225, 0.8);
            background: #ffffff;
            color: #0f2647;
            box-shadow: 0 2px 6px rgba(15, 38, 71, 0.04);
        }

        .btn-glass-action:hover {
            background: #f8fafc;
            border-color: #0f2647;
            transform: translateY(-1px);
        }

        .btn-glass-print {
            background: #0f2647;
            border-color: #0f2647;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(15, 38, 71, 0.2);
        }

        .btn-glass-print:hover {
            background: #1e3a8a;
            color: #ffffff;
        }

        /* Simulasi Kertas A4 Fisik */
        .paper-a4 {
            width: 210mm;
            min-height: 297mm;
            padding: 25mm 20mm;
            background: #ffffff;
            box-shadow: 0 16px 48px rgba(0, 0, 0, 0.6);
            box-sizing: border-box;
            color: #0f172a;
            border-radius: 2px;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .glass-toolbar { display: none; }
            .paper-a4 { width: 100%; min-height: auto; padding: 0; box-shadow: none; border-radius: 0; }
        }
    </style>
</head>
<body>

    <div class="glass-toolbar">
        <div>
            <div class="toolbar-title">{{ $template->nama_template }}</div>
            <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 2px;">
                Simulasi pratinjau format cetak dokumen resmi (Kertas A4)
            </div>
        </div>

        <div style="display: flex; gap: 8px;">
            <button onclick="window.print()" class="btn-glass-action btn-glass-print">
                <span>🖨️ Cetak / Print A4</span>
            </button>
            <button onclick="window.close()" class="btn-glass-action">
                <span>Tutup Tab</span>
            </button>
        </div>
    </div>

    <!-- Halaman Dokumen A4 -->
    <div class="paper-a4">
        {!! $previewHtml ?? $renderedHtml !!}
    </div>

</body>
</html>