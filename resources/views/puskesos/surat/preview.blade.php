<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Surat Resmi: {{ strtoupper($jenis) }} — {{ $pengajuan->nomor_pengajuan }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=JetBrains+Mono:wght@600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #eef2f6 0%, #f8fafc 100%);
            margin: 0;
            padding: 24px 0 48px;
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            min-height: 100vh;
        }

        .no-print-bar {
            max-width: 820px;
            margin: 0 auto 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            padding: 12px 20px;
            border-radius: 14px;
            border: 2px solid #0f172a;
            box-shadow: 4px 4px 0px #0f172a;
            gap: 12px;
            flex-wrap: wrap;
        }

        .edit-notice-bar {
            max-width: 820px;
            margin: 0 auto 16px;
            background: #fef3c7;
            border: 2px solid #b45309;
            border-radius: 12px;
            padding: 10px 18px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.82rem;
            color: #92400e;
            display: none;
            align-items: center;
            justify-content: space-between;
            box-shadow: 3px 3px 0px #b45309;
        }

        .paper-sheet {
            max-width: 820px;
            min-height: 1080px;
            margin: 0 auto;
            background: #ffffff;
            padding: 60px 70px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08), 0 1px 3px rgba(15, 23, 42, 0.05);
            border: 1px solid #cbd5e1;
            box-sizing: border-box;
            position: relative;
            transition: all 0.2s ease;
        }

        .paper-sheet.is-editing {
            outline: 3px dashed #0284c7;
            background: #fffffe;
            box-shadow: 0 0 0 6px rgba(2, 132, 199, 0.15);
        }

        .btn-action {
            font-family: 'Plus Jakarta Sans', sans-serif;
            border: 2px solid #0f172a;
            box-shadow: 2.5px 2.5px 0px #0f172a;
            padding: 8px 16px;
            border-radius: 9px;
            font-weight: 800;
            font-size: 0.82rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .btn-action:hover {
            transform: translate(-1.5px, -1.5px);
            box-shadow: 4px 4px 0px #0f172a;
        }

        .btn-action:active {
            transform: translate(1px, 1px);
            box-shadow: 1.5px 1.5px 0px #0f172a;
        }

        .btn-print {
            background: #0284c7;
            color: #ffffff;
        }
        .btn-print:hover { background: #0369a1; }

        .btn-edit-mode {
            background: #f59e0b;
            color: #0f172a;
        }
        .btn-edit-mode:hover { background: #d97706; color: #ffffff; }

        .btn-save-edit {
            background: #059669;
            color: #ffffff;
            display: none;
        }
        .btn-save-edit:hover { background: #047857; }

        .btn-cancel-edit {
            background: #94a3b8;
            color: #ffffff;
            display: none;
        }

        .btn-reset-default {
            background: #ef4444;
            color: #ffffff;
            font-size: 0.76rem;
            padding: 6px 12px;
        }

        .btn-back {
            color: #0f172a;
            background: #ffffff;
        }

        .toast-notify {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: #065f46;
            color: #ffffff;
            border: 2px solid #0f172a;
            box-shadow: 4px 4px 0px #0f172a;
            padding: 12px 20px;
            border-radius: 10px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.84rem;
            font-weight: 700;
            display: none;
            align-items: center;
            gap: 8px;
            z-index: 99999;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .no-print-bar, .edit-notice-bar, .toast-notify {
                display: none !important;
            }
            .paper-sheet {
                box-shadow: none;
                border: none;
                margin: 0;
                padding: 40px 50px;
                max-width: 100%;
                width: 100%;
                outline: none !important;
            }
        }
    </style>
</head>
<body>
    <!-- Top Action Bar -->
    <div class="no-print-bar">
        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <a href="javascript:window.close()" class="btn-action btn-back">&larr; Tutup</a>
            <span style="font-size: 0.8rem; color: #475569; font-weight: 600;">
                No. Registrasi: <strong style="font-family: 'JetBrains Mono', monospace; color: #0f172a;">{{ $nomorSurat }}</strong>
            </span>
        </div>

        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
            @if ($canEdit)
                <button type="button" id="btnToggleEdit" onclick="toggleEditMode()" class="btn-action btn-edit-mode">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                    <span id="labelEditMode">Edit Redaksi Surat</span>
                </button>

                <button type="button" id="btnSaveEdit" onclick="saveLetterContent()" class="btn-action btn-save-edit">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    <span>Simpan Perubahan</span>
                </button>

                <button type="button" id="btnCancelEdit" onclick="cancelEditMode()" class="btn-action btn-cancel-edit">
                    <span>Batal</span>
                </button>
            @endif

            <button onclick="window.print()" class="btn-action btn-print">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                <span>Cetak Lembaran Surat (A4)</span>
            </button>
        </div>
    </div>

    <!-- Banner Notifikasi Saat Sedang Mode Edit -->
    <div id="editNoticeBar" class="edit-notice-bar">
        <div>
            <strong>Mode Edit Redaksi Aktif:</strong> Anda dapat mengklik dan menyesuaikan teks secara langsung pada kertas surat di bawah.
        </div>
        <form method="POST" action="{{ route('puskesos.surat.reset-konten', ['id' => $pengajuan->id, 'jenis' => $jenis]) }}" onsubmit="return confirm('Apakah Anda yakin ingin mengembalikan redaksi surat ke format template awal? Perubahan manual akan hilang.');" style="margin: 0;">
            @csrf
            <button type="submit" class="btn-action btn-reset-default">
                <span>Reset ke Template Awal</span>
            </button>
        </form>
    </div>

    <!-- Lembaran Kertas Surat A4 -->
    <div class="paper-sheet" id="paperSheet">
        {!! $renderedHtml !!}
    </div>

    <!-- Toast Notifikasi AJAX -->
    <div id="toastNotify" class="toast-notify">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
        <span id="toastMsg">Perubahan berhasil disimpan!</span>
    </div>

    @if ($canEdit)
    <script>
        let isEditing = false;
        let originalContent = '';

        function toggleEditMode() {
            if (!isEditing) {
                enterEditMode();
            } else {
                saveLetterContent();
            }
        }

        function enterEditMode() {
            isEditing = true;
            const sheet = document.getElementById('paperSheet');
            originalContent = sheet.innerHTML;

            sheet.contentEditable = "true";
            sheet.classList.add('is-editing');

            document.getElementById('editNoticeBar').style.display = 'flex';
            document.getElementById('btnSaveEdit').style.display = 'inline-flex';
            document.getElementById('btnCancelEdit').style.display = 'inline-flex';
            document.getElementById('labelEditMode').innerText = 'Simpan & Selesai Edit';
            document.getElementById('btnToggleEdit').style.display = 'none';

            showToast('Mode edit aktif. Klik bagian mana saja pada surat untuk mengubah.');
        }

        function cancelEditMode() {
            if (confirm('Batalkan perubahan yang belum disimpan?')) {
                const sheet = document.getElementById('paperSheet');
                sheet.innerHTML = originalContent;
                exitEditMode();
            }
        }

        function exitEditMode() {
            isEditing = false;
            const sheet = document.getElementById('paperSheet');
            sheet.contentEditable = "false";
            sheet.classList.remove('is-editing');

            document.getElementById('editNoticeBar').style.display = 'none';
            document.getElementById('btnSaveEdit').style.display = 'none';
            document.getElementById('btnCancelEdit').style.display = 'none';
            document.getElementById('labelEditMode').innerText = 'Edit Redaksi Surat';
            document.getElementById('btnToggleEdit').style.display = 'inline-flex';
        }

        async function saveLetterContent() {
            const sheet = document.getElementById('paperSheet');
            const htmlContent = sheet.innerHTML;
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            try {
                const response = await fetch("{{ route('puskesos.surat.simpan-konten', ['id' => $pengajuan->id, 'jenis' => $jenis]) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify({ konten_html: htmlContent })
                });

                const res = await response.json();
                if (res.success) {
                    originalContent = htmlContent;
                    exitEditMode();
                    showToast(res.message || 'Perubahan redaksi surat berhasil disimpan!');
                } else {
                    alert('Gagal menyimpan: ' + (res.message || 'Terjadi kesalahan'));
                }
            } catch (err) {
                console.error(err);
                alert('Terjadi kesalahan jaringan saat menyimpan.');
            }
        }

        function showToast(msg) {
            const toast = document.getElementById('toastNotify');
            const msgEl = document.getElementById('toastMsg');
            msgEl.innerText = msg;
            toast.style.display = 'inline-flex';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 3500);
        }

        @if ($isEditMode)
            document.addEventListener('DOMContentLoaded', function() {
                enterEditMode();
            });
        @endif
    </script>
    @endif
</body>
</html>
