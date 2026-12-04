@extends('layouts.masyarakat')

@section('title', 'Pusat Panduan & Bantuan')

@section('styles')
<style>
    .workflow-chain {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .workflow-item {
        display: flex;
        gap: 14px;
        align-items: flex-start;
        background: #f8fafc;
        border: 2px solid var(--gov-border);
        border-radius: 4px;
        padding: 14px 16px;
        box-shadow: var(--shadow-hard-sm);
    }

    .workflow-num {
        width: 32px;
        height: 32px;
        border-radius: 4px;
        background: var(--gov-navy);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Space Grotesk', sans-serif;
        font-weight: 800;
        font-size: 0.9rem;
        flex-shrink: 0;
        border: 1.5px solid var(--gov-border);
    }

    .workflow-num.final {
        background: var(--gov-green);
    }

    /* FAQ Accordion */
    .faq-container {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .faq-item {
        border: 2px solid var(--gov-border);
        border-radius: 4px;
        background: #ffffff;
        box-shadow: var(--shadow-hard-sm);
        overflow: hidden;
    }

    .faq-header {
        padding: 14px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        background: #ffffff;
        user-select: none;
        transition: background 0.15s;
    }

    .faq-header:hover {
        background: #f8fafc;
    }

    .faq-question {
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--gov-navy);
        line-height: 1.35;
    }

    .faq-icon {
        font-family: 'Space Grotesk', monospace;
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--gov-navy);
        transition: transform 0.2s ease;
        margin-left: 12px;
        flex-shrink: 0;
    }

    .faq-body {
        display: none;
        padding: 14px 16px;
        border-top: 1.5px solid #e2e8f0;
        background: #f8fafc;
        font-size: 0.85rem;
        color: var(--gov-muted);
        line-height: 1.6;
    }

    .faq-item.open .faq-body {
        display: block;
    }

    .faq-item.open .faq-icon {
        transform: rotate(45deg);
    }

    /* Contacts Grid */
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
    }

    @media (min-width: 640px) {
        .contact-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    .contact-box {
        background: #f8fafc;
        border: 2px solid var(--gov-border);
        border-radius: 4px;
        padding: 16px;
        box-shadow: var(--shadow-hard-sm);
    }

    .contact-title {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--gov-navy);
        margin-bottom: 6px;
    }
</style>
@endsection

@section('content')
<div style="max-width: 900px; margin: 0 auto;">

    <!-- Title -->
    <div style="margin-bottom: 24px;">
        <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 1.35rem; font-weight: 700; color: var(--gov-navy); margin-bottom: 4px;">
            Pusat Panduan & Layanan Bantuan
        </h2>
        <p style="color: var(--gov-muted); font-size: 0.85rem; margin: 0;">
            Petunjuk resmi prosedur pelayanan JAMKESDA Kabupaten Cirebon.
        </p>
    </div>

    <!-- 1. Alur Pengajuan -->
    <div class="neo-card">
        <div class="neo-card-header">
            <h3 class="neo-card-title">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                <span>Alur Pengajuan JAMKESDA</span>
            </h3>
        </div>

        <div class="workflow-chain">
            <div class="workflow-item">
                <div class="workflow-num">1</div>
                <div>
                    <strong style="font-size: 0.9rem; color: var(--gov-navy);">Pasien Dirawat Inap di Rumah Sakit Mitra</strong>
                    <p style="font-size: 0.82rem; color: var(--gov-muted); margin: 3px 0 0;">
                        Pasien masuk dan menjalani rawat inap di kelas 3 pada rumah sakit yang bekerja sama dengan Pemkab Cirebon (seperti RSUD Waled, RSUD Arjawinangun, dll).
                    </p>
                </div>
            </div>

            <div class="workflow-item">
                <div class="workflow-num">2</div>
                <div>
                    <strong style="font-size: 0.9rem; color: var(--gov-navy);">Isi Formulir & Unggah Dokumen Berkas</strong>
                    <p style="font-size: 0.82rem; color: var(--gov-muted); margin: 3px 0 0;">
                        Pemohon mengisi data pasien, rumah sakit, dan mengunggah berkas KTP, KK, Surat Keterangan Rawat Inap RS, foto pasien, dan foto rumah.
                    </p>
                </div>
            </div>

            <div class="workflow-item">
                <div class="workflow-num">3</div>
                <div>
                    <strong style="font-size: 0.9rem; color: var(--gov-navy);">Pemeriksaan oleh Puskesos Desa</strong>
                    <p style="font-size: 0.82rem; color: var(--gov-muted); margin: 3px 0 0;">
                        Admin Puskesos Desa memeriksa keabsahan domisili dan dokumen. Puskesos menerbitkan <em>Surat Permohonan Desa, SKTM, dan SPTJM Kuwu/Lurah</em> secara terpadu, lalu meneruskannya ke Dinas Sosial.
                    </p>
                </div>
            </div>

            <div class="workflow-item">
                <div class="workflow-num">4</div>
                <div>
                    <strong style="font-size: 0.9rem; color: var(--gov-navy);">Verifikasi Akhir oleh Dinas Sosial</strong>
                    <p style="font-size: 0.82rem; color: var(--gov-muted); margin: 3px 0 0;">
                        Tim Linjamsos Dinas Sosial memeriksa data DTSEN dan menerbitkan <strong>Surat Rekomendasi JAMKESDA</strong> resmi.
                    </p>
                </div>
            </div>

            <div class="workflow-item">
                <div class="workflow-num final">✓</div>
                <div>
                    <strong style="font-size: 0.9rem; color: var(--gov-green-dark);">Unduh Surat Rekomendasi & Serahkan ke RS</strong>
                    <p style="font-size: 0.82rem; color: var(--gov-muted); margin: 3px 0 0;">
                        Pemohon dapat mengunduh surat rekomendasi resmi (.PDF) dari akun SIPANDU SOSIAL dan menyerahkannya ke loket kasir / administrasi rumah sakit.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Tanya Jawab (FAQ) -->
    <div class="neo-card">
        <div class="neo-card-header">
            <h3 class="neo-card-title">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Pertanyaan yang Sering Diajukan (FAQ)</span>
            </h3>
        </div>

        <div class="faq-container">
            <div class="faq-item">
                <div class="faq-header" onclick="toggleFaq(this)">
                    <span class="faq-question">Siapa saja yang berhak mendapatkan bantuan JAMKESDA?</span>
                    <span class="faq-icon">+</span>
                </div>
                <div class="faq-body">
                    Warga ber-KTP/KK Kabupaten Cirebon yang sedang dirawat inap di rumah sakit di ruang perawatan Kelas 3, terdaftar pada Data DTSEN Desil 1–5, atau Desil 6–10 yang benar-benar dalam kondisi tidak mampu secara ekonomi dan tidak memiliki kartu BPJS aktif.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-header" onclick="toggleFaq(this)">
                    <span class="faq-question">Apakah pemohon harus datang langsung ke kantor desa untuk membuat SKTM?</span>
                    <span class="faq-icon">+</span>
                </div>
                <div class="faq-body">
                    Tidak perlu. Melalui SIPANDU SOSIAL, SKTM, Surat Permohonan Desa, dan SPTJM Kuwu diurus dan diunggah langsung oleh <strong>Admin Puskesos Desa</strong> Anda setelah data awal Anda diverifikasi secara daring.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-header" onclick="toggleFaq(this)">
                    <span class="faq-question">Bagaimana jika status permohonan tertulis "Perlu Perbaikan"?</span>
                    <span class="faq-icon">+</span>
                </div>
                <div class="faq-body">
                    Buka menu <strong>Pengajuan Saya</strong>, klik tombol <strong>"Perbaiki / Edit"</strong>, baca catatan yang diberikan petugas, pilih file baru untuk dokumen yang diminta perbaikan, kemudian klik <strong>"Kirimkan Kembali Perbaikan"</strong>.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-header" onclick="toggleFaq(this)">
                    <span class="faq-question">Berapa lama batas waktu pengajuan setelah pasien masuk rumah sakit?</span>
                    <span class="faq-icon">+</span>
                </div>
                <div class="faq-body">
                    Sesuai petunjuk booklet JAMKESDA, pengajuan paling lambat <strong>3 x 24 jam</strong> hari kerja sejak pasien masuk rawat inap rumah sakit agar proses jaminan dapat segera diterbitkan sebelum pasien pulang.
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Kontak Pelayanan -->
    <div class="neo-card">
        <div class="neo-card-header">
            <h3 class="neo-card-title">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                <span>Kontak & Layanan Bantuan</span>
            </h3>
        </div>

        <div class="contact-grid">
            <div class="contact-box">
                <div class="contact-title">Dinas Sosial Kabupaten Cirebon</div>
                <p style="font-size: 0.82rem; color: var(--gov-muted); margin: 0 0 8px;">
                    Bidang Perlindungan & Jaminan Sosial (Linjamsos)<br>
                    Jl. Sunan Drajat No. 10, Sumber, Cirebon
                </p>
                <div style="font-size: 0.82rem; font-weight: 700; color: var(--gov-navy);">
                    Jam Pelayanan: Senin - Jumat (08.00 - 15.30 WIB)
                </div>
            </div>

            <div class="contact-box">
                <div class="contact-title">Layanan Darurat Rumah Sakit Daerah</div>
                <p style="font-size: 0.82rem; color: var(--gov-muted); margin: 0 0 6px;">
                    <strong>RSUD Waled:</strong> Jl. Prabu Kiansantang No. 4, Waled<br>
                    <strong>RSUD Arjawinangun:</strong> Jl. Bypass Palimanan-Jakarta KM 2
                </p>
                <div style="font-size: 0.82rem; font-weight: 700; color: var(--gov-blue);">
                    IGD Melayani 24 Jam
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    function toggleFaq(header) {
        const item = header.parentElement;
        item.classList.toggle('open');
    }
</script>
@endsection