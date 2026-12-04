<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Tidak Ditemukan — SIPANDU SOSIAL</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .box {
            max-width: 480px;
            background: #ffffff;
            border: 2px solid #0f172a;
            box-shadow: 6px 6px 0px #0f172a;
            border-radius: 16px;
            padding: 32px;
            text-align: center;
        }
        .icon {
            width: 56px;
            height: 56px;
            background: #fee2e2;
            color: #dc2626;
            border: 2px solid #0f172a;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }
        h2 { font-size: 1.25rem; font-weight: 800; color: #0f172a; margin-bottom: 8px; }
        p { font-size: 0.88rem; color: #64748b; line-height: 1.6; }
    </style>
</head>
<body>
    <div class="box">
        <div class="icon">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
        </div>
        <h2>Sertifikat Tidak Valid</h2>
        <p>Kode sidik dokumen <strong>{{ $token }}</strong> tidak ditemukan dalam basis data resmi SIPANDU SOSIAL Kabupaten Cirebon.</p>
    </div>
</body>
</html>
