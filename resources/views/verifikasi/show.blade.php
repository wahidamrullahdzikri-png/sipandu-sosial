<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Surat Resmi — SIPANDU SOSIAL Kab. Cirebon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=JetBrains+Mono:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-canvas: #f1f5f9;
            --card-bg: rgba(255, 255, 255, 0.94);
            --ink: #0f172a;
            --emerald: #059669;
            --emerald-bg: #ecfdf5;
            --sky: #0284c7;
            --border: #0f172a;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #e0f2fe 0%, #f1f5f9 50%, #fef3c7 100%);
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .cert-card {
            width: 100%;
            max-width: 620px;
            background: var(--card-bg);
            border: 2.5px solid var(--border);
            border-radius: 20px;
            box-shadow: 8px 8px 0px var(--border);
            overflow: hidden;
            backdrop-filter: blur(12px);
        }

        .cert-header {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: #ffffff;
            padding: 24px 28px;
            border-bottom: 2.5px solid var(--border);
            text-align: center;
        }

        .cert-header-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.2);
            border: 1.5px solid rgba(255, 255, 255, 0.5);
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .cert-header h1 {
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: -0.3px;
            text-transform: uppercase;
        }

        .cert-header p {
            font-size: 0.78rem;
            opacity: 0.9;
            margin-top: 4px;
        }

        .cert-body {
            padding: 28px;
        }

        .valid-banner {
            background: var(--emerald-bg);
            border: 2px solid var(--emerald);
            border-radius: 14px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
            box-shadow: 3px 3px 0px rgba(5, 150, 105, 0.4);
        }

        .valid-icon {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: var(--emerald);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border: 2px solid var(--border);
        }

        .valid-title {
            font-size: 0.96rem;
            font-weight: 800;
            color: #065f46;
        }

        .valid-sub {
            font-size: 0.78rem;
            color: #047857;
            margin-top: 2px;
            line-height: 1.4;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
            margin-bottom: 20px;
        }

        .info-table tr {
            border-bottom: 1px solid rgba(15, 23, 42, 0.08);
        }

        .info-table td {
            padding: 10px 6px;
            vertical-align: top;
        }

        .info-label {
            font-weight: 700;
            color: #64748b;
            width: 38%;
        }

        .info-value {
            font-weight: 800;
            color: var(--ink);
        }

        .token-box {
            background: #f8fafc;
            border: 1.5px dashed var(--border);
            border-radius: 12px;
            padding: 12px 16px;
            text-align: center;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.78rem;
            color: #475569;
            word-break: break-all;
        }

        .cert-footer {
            padding: 18px 28px;
            background: #f8fafc;
            border-top: 2px solid var(--border);
            text-align: center;
            font-size: 0.74rem;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="cert-card">
        <div class="cert-header">
            <div class="cert-header-badge">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                <span>Sertifikasi TTE Resmi</span>
            </div>
            <h1>Pemerintah Kabupaten Cirebon</h1>
            <p>Sistem Informasi Terpadu Pelayanan Sosial (SIPANDU SOSIAL)</p>
        </div>

        <div class="cert-body">
            <div class="valid-banner">
                <div class="valid-icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                </div>
                <div>
                    <div class="valid-title">DOKUMEN INI TERVERIFIKASI ASLI & SAH</div>
                    <div class="valid-sub">Telah ditandatangani secara elektronik sesuai ketentuan UU ITE No. 11/2008 & PP No. 71/2019.</div>
                </div>
            </div>

            <table class="info-table">
                <tr>
                    <td class="info-label">Jenis Dokumen</td>
                    <td class="info-value">{{ $jenisLabel }}</td>
                </tr>
                <tr>
                    <td class="info-label">Nomor Surat</td>
                    <td class="info-value" style="font-family: 'JetBrains Mono', monospace; color: #0284c7;">{{ $surat->nomor_surat }}</td>
                </tr>
                <tr>
                    <td class="info-label">Tanggal Surat</td>
                    <td class="info-value">{{ $surat->tanggal_surat?->translatedFormat('d F Y') ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="info-label">Instansi Penerbit</td>
                    <td class="info-value">Pemerintah Desa {{ $desa->nama_desa ?? '-' }}, Kec. {{ $desa->kecamatan ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="info-label">Penandatangan</td>
                    <td class="info-value">
                        {{ $surat->penandatangan_nama ?: ($desa->nama_kuwu_lurah ?? 'Kuwu / Kepala Desa') }}
                        <div style="font-size: 0.74rem; font-weight: 600; color: #64748b;">
                            {{ $surat->penandatangan_jabatan ?: 'Kuwu / Kepala Desa' }}
                            @if ($desa && $desa->nip_pejabat) &bull; NIP. {{ $desa->nip_pejabat }} @endif
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="info-label">Waktu Pengesahan</td>
                    <td class="info-value">{{ $surat->ditandatangani_pada ? $surat->ditandatangani_pada->translatedFormat('d F Y H:i:s') . ' WIB' : 'Telah Terverifikasi' }}</td>
                </tr>
                <tr>
                    <td class="info-label">Penerima Manfaat</td>
                    <td class="info-value">
                        {{ $pasien->nama_pasien ?? '-' }}
                        <div style="font-size: 0.74rem; font-weight: 600; color: #64748b;">
                            NIK: {{ $nikSensor }}
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="info-label">Peruntukan</td>
                    <td class="info-value">Permohonan Jaminan Kesehatan Daerah (JAMKESDA) di {{ $pasien->nama_rumah_sakit ?? 'Rumah Sakit Rujukan' }}</td>
                </tr>
            </table>

            <div class="token-box">
                <span style="display: block; font-size: 0.7rem; font-weight: 800; color: #94a3b8; text-transform: uppercase; margin-bottom: 2px;">Kode Sidik Digital (Token SHA)</span>
                {{ $surat->qr_token }}
            </div>
        </div>

        <div class="cert-footer">
            &copy; {{ date('Y') }} Dinas Sosial & Pemerintah Kabupaten Cirebon. Halaman ini adalah bukti sah verifikasi tanda tangan elektronik.
        </div>
    </div>
</body>
</html>
