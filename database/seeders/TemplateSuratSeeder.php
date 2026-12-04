<?php

namespace Database\Seeders;

use App\Models\TemplateSurat;
use App\Models\User;
use Illuminate\Database\Seeder;

class TemplateSuratSeeder extends Seeder
{
    public function run(): void
    {
        $superadmin = User::where('role', 'superadmin')->first();
        $adminId = $superadmin ? $superadmin->id : 1;

        $templates = [
            [
                'jenis_surat' => 'surat_permohonan',
                'nama_template' => 'Format Standar Surat Permohonan Desa / Kuwu',
                'keterangan' => 'Template resmi permohonan rekomendasi JAMKESDA dari Pemerintah Desa ke Kepala Dinas Sosial Kab. Cirebon.',
                'is_active' => true,
                'konten_template' => '<div style="font-family: \'Times New Roman\', serif; line-height: 1.5; color: #000;">
<div style="border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 20px;">
    <table style="width: 100%; border-collapse: collapse; border: none;">
        <tr>
            <td style="width: 80px; vertical-align: middle; text-align: center; padding: 0;">
                <img src="/images/surat/logo_cirebon.png" alt="Logo Pemkab Cirebon" style="width: 72px; height: auto;" />
            </td>
            <td style="text-align: center; vertical-align: middle; padding: 0 10px;">
                <h3 style="margin: 0; font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">PEMERINTAH KABUPATEN CIREBON</h3>
                <h4 style="margin: 2px 0; font-size: 12pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">KECAMATAN {{kecamatan}}</h4>
                <h2 style="margin: 3px 0; font-size: 15pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">KANTOR KUWU / KELURAHAN {{desa}}</h2>
                <p style="margin: 2px 0 0; font-size: 9.5pt; font-style: normal; color: #111;">{{alamat_kantor}} | Telp: {{telepon_kantor}}</p>
            </td>
            <td style="width: 80px; padding: 0;"></td>
        </tr>
    </table>
</div>

<table style="width: 100%; margin-bottom: 15px; font-size: 14px;">
    <tr>
        <td style="width: 10%;">Nomor</td>
        <td style="width: 50%;">: {{nomor_surat}}</td>
        <td style="width: 40%; text-align: right;">{{desa}}, {{tanggal_surat}}</td>
    </tr>
    <tr>
        <td>Sifat</td>
        <td>: Penting / Segera</td>
        <td>Kepada Yth.</td>
    </tr>
    <tr>
        <td>Lampiran</td>
        <td>: 1 (satu) Berkas</td>
        <td><strong>Kepala Dinas Sosial Kab. Cirebon</strong></td>
    </tr>
    <tr>
        <td>Perihal</td>
        <td>: <u>Permohonan Rekomendasi JAMKESDA</u></td>
        <td>di - <br>&nbsp;&nbsp;&nbsp;&nbsp;<strong>SUMBER</strong></td>
    </tr>
</table>

<p style="text-indent: 30px; text-align: justify; font-size: 14px;">
    Dengan hormat, bersama ini Kuwu / Lurah {{desa}} Kecamatan {{kecamatan}} Kabupaten Cirebon, menerangkan bahwa warga kami yang tersebut di bawah ini:
</p>

<table style="width: 90%; margin: 10px auto; font-size: 14px;">
    <tr><td style="width: 30%;">Nama Pasien</td><td>: <strong>{{nama_pasien}}</strong></td></tr>
    <tr><td>NIK Pasien</td><td>: {{nik_pasien}}</td></tr>
    <tr><td>Tempat / Tgl Lahir</td><td>: {{tempat_lahir}}, {{tanggal_lahir}}</td></tr>
    <tr><td>Jenis Kelamin</td><td>: {{jenis_kelamin}}</td></tr>
    <tr><td>Alamat</td><td>: {{alamat_lengkap_pasien}}</td></tr>
    <tr><td>Sedang Dirawat di</td><td>: <strong>{{nama_rumah_sakit}}</strong> (Tgl Masuk: {{tanggal_rawat_inap}})</td></tr>
    <tr><td>Status DTSEN</td><td>: {{status_dtsen}}</td></tr>
</table>

<p style="text-indent: 30px; text-align: justify; font-size: 14px;">
    Bahwa yang bersangkutan benar-benar tergolong keluarga tidak mampu (ekonomi lemah) dan saat ini sedang memerlukan bantuan pembiayaan jaminan kesehatan rawat inap di rumah sakit tersebut melalui program JAMKESDA Kabupaten Cirebon.
</p>

<p style="text-indent: 30px; text-align: justify; font-size: 14px;">
    Demikian permohonan ini kami sampaikan, atas bantuan dan perkenan Bapak Kepala Dinas Sosial kami ucapkan terima kasih.
</p>

{{ttd_digital_kuwu}}
</div>',
            ],
            [
                'jenis_surat' => 'sktm',
                'nama_template' => 'Format Standar Surat Keterangan Tidak Mampu (SKTM)',
                'keterangan' => 'Template resmi SKTM dari Pemerintah Desa/Kelurahan untuk keperluan JAMKESDA.',
                'is_active' => true,
                'konten_template' => '<div style="font-family: \'Times New Roman\', serif; line-height: 1.5; color: #000;">
<div style="border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 20px;">
    <table style="width: 100%; border-collapse: collapse; border: none;">
        <tr>
            <td style="width: 80px; vertical-align: middle; text-align: center; padding: 0;">
                <img src="/images/surat/logo_cirebon.png" alt="Logo Pemkab Cirebon" style="width: 72px; height: auto;" />
            </td>
            <td style="text-align: center; vertical-align: middle; padding: 0 10px;">
                <h3 style="margin: 0; font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">PEMERINTAH KABUPATEN CIREBON</h3>
                <h4 style="margin: 2px 0; font-size: 12pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">KECAMATAN {{kecamatan}}</h4>
                <h2 style="margin: 3px 0; font-size: 15pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">KANTOR KUWU / KELURAHAN {{desa}}</h2>
                <p style="margin: 2px 0 0; font-size: 9.5pt; font-style: normal; color: #111;">{{alamat_kantor}} | Telp: {{telepon_kantor}}</p>
            </td>
            <td style="width: 80px; padding: 0;"></td>
        </tr>
    </table>
</div>

<div style="text-align: center; margin-bottom: 20px;">
    <h3 style="margin:0; text-decoration: underline; text-transform:uppercase;">SURAT KETERANGAN TIDAK MAMPU</h3>
    <p style="margin:4px 0 0; font-size: 13px;">Nomor: {{nomor_surat}}</p>
</div>

<p style="text-indent: 30px; text-align: justify; font-size: 14px;">
    Yang bertanda tangan di bawah ini, Kuwu / Lurah {{desa}} Kecamatan {{kecamatan}} Kabupaten Cirebon, dengan ini menerangkan dengan sebenarnya bahwa:
</p>

<table style="width: 90%; margin: 10px auto; font-size: 14px;">
    <tr><td style="width: 30%;">Nama Lengkap</td><td>: <strong>{{nama_pasien}}</strong></td></tr>
    <tr><td>NIK</td><td>: {{nik_pasien}}</td></tr>
    <tr><td>Tempat / Tgl Lahir</td><td>: {{tempat_lahir}}, {{tanggal_lahir}}</td></tr>
    <tr><td>Jenis Kelamin</td><td>: {{jenis_kelamin}}</td></tr>
    <tr><td>Alamat</td><td>: {{alamat_lengkap_pasien}}</td></tr>
    <tr><td>Pekerjaan</td><td>: Tidak Bekerja / Buruh Harian Lepas</td></tr>
</table>

<p style="text-indent: 30px; text-align: justify; font-size: 14px;">
    Adalah benar-benar penduduk Desa {{desa}} Kecamatan {{kecamatan}} Kabupaten Cirebon, yang berdasarkan data dan pengamatan di lapangan tergolong dalam <strong>KELUARGA TIDAK MAMPU (MISKIN / RENTAN MISKIN)</strong>.
</p>

<p style="text-indent: 30px; text-align: justify; font-size: 14px;">
    Surat keterangan ini dibuat dan diberikan kepada yang bersangkutan khusus untuk kelengkapan administrasi <strong>Permohonan Jaminan Kesehatan Daerah (JAMKESDA) Kabupaten Cirebon</strong> di Rumah Sakit {{nama_rumah_sakit}}.
</p>

<p style="text-indent: 30px; text-align: justify; font-size: 14px;">
    Demikian surat keterangan ini kami buat dengan sebenarnya agar dapat dipergunakan sebagaimana mestinya.
</p>

{{ttd_digital_kuwu}}
</div>',
            ],
            [
                'jenis_surat' => 'sptjm',
                'nama_template' => 'Format Standar SPTJM Kuwu / Lurah',
                'keterangan' => 'Surat Pernyataan Tanggung Jawab Mutlak Kuwu/Lurah atas kebenaran data warga tidak mampu.',
                'is_active' => true,
                'konten_template' => '<div style="font-family: \'Times New Roman\', serif; line-height: 1.5; color: #000;">
<div style="border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 20px;">
    <table style="width: 100%; border-collapse: collapse; border: none;">
        <tr>
            <td style="width: 80px; vertical-align: middle; text-align: center; padding: 0;">
                <img src="/images/surat/logo_cirebon.png" alt="Logo Pemkab Cirebon" style="width: 72px; height: auto;" />
            </td>
            <td style="text-align: center; vertical-align: middle; padding: 0 10px;">
                <h3 style="margin: 0; font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">PEMERINTAH KABUPATEN CIREBON</h3>
                <h4 style="margin: 2px 0; font-size: 12pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">KECAMATAN {{kecamatan}}</h4>
                <h2 style="margin: 3px 0; font-size: 15pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">KANTOR KUWU / KELURAHAN {{desa}}</h2>
                <p style="margin: 2px 0 0; font-size: 9.5pt; font-style: normal; color: #111;">{{alamat_kantor}} | Telp: {{telepon_kantor}}</p>
            </td>
            <td style="width: 80px; padding: 0;"></td>
        </tr>
    </table>
</div>

<div style="text-align: center; margin-bottom: 20px;">
    <h3 style="margin:0; text-decoration: underline; text-transform:uppercase;">SURAT PERNYATAAN TANGGUNG JAWAB MUTLAK (SPTJM)</h3>
    <p style="margin:4px 0 0; font-size: 13px;">Nomor: {{nomor_surat}}</p>
</div>

<p style="font-size: 14px;">Yang bertanda tangan di bawah ini:</p>
<table style="width: 90%; margin: 5px auto 15px; font-size: 14px;">
    <tr><td style="width: 25%;">Nama</td><td>: <strong>{{nama_kuwu}}</strong></td></tr>
    <tr><td>Jabatan</td><td>: {{jabatan_pejabat}} {{desa}} Kec. {{kecamatan}}</td></tr>
    <tr><td>Alamat Kantor</td><td>: {{alamat_kantor}}</td></tr>
</table>

<p style="text-align: justify; font-size: 14px;">Dengan ini menyatakan dengan sadar dan sebenar-benarnya serta bertanggung jawab penuh bahwa:</p>
<table style="width: 90%; margin: 5px auto 15px; font-size: 14px;">
    <tr><td style="width: 25%;">Nama Pasien</td><td>: <strong>{{nama_pasien}}</strong></td></tr>
    <tr><td>NIK Pasien</td><td>: {{nik_pasien}}</td></tr>
    <tr><td>Alamat</td><td>: {{alamat_lengkap_pasien}}</td></tr>
    <tr><td>Status Pasien</td><td>: Pasien Rawat Inap di {{nama_rumah_sakit}}</td></tr>
</table>

<p style="text-indent: 30px; text-align: justify; font-size: 14px;">
    Adalah benar warga kami yang bertempat tinggal di Desa {{desa}} dan tergolong keluarga tidak mampu (miskin), serta seluruh berkas administrasi dan data yang diajukan untuk memperoleh bantuan JAMKESDA Kabupaten Cirebon adalah benar dan sah.
</p>

<p style="text-indent: 30px; text-align: justify; font-size: 14px;">
    Apabila di kemudian hari terbukti pernyataan ini tidak benar atau dipalsukan, maka saya bersedia menerima sanksi sesuai dengan peraturan perundang-undangan yang berlaku.
</p>

<p style="text-indent: 30px; text-align: justify; font-size: 14px;">
    Demikian Surat Pernyataan Tanggung Jawab Mutlak (SPTJM) ini dibuat dengan penuh tanggung jawab.
</p>

{{ttd_digital_kuwu}}
</div>',
            ],
            [
                'jenis_surat' => 'surat_rekomendasi',
                'nama_template' => 'Format Standar Surat Rekomendasi JAMKESDA Dinas Sosial ke Dinas Kesehatan',
                'keterangan' => 'Surat rekomendasi resmi Dinas Sosial Kabupaten Cirebon ke Kepala Dinas Kesehatan Kabupaten Cirebon untuk permohonan pembiayaan rumah sakit.',
                'is_active' => true,
                'konten_template' => '<div class="surat-jamkesda" style="font-family: Arial, Helvetica, sans-serif; font-size: 11pt; line-height: 1.35; color: #000;">
    <!-- KOP SURAT RESMI DINAS SOSIAL KABUPATEN CIREBON -->
    <table style="width: 100%; border-collapse: collapse; border: none; margin-bottom: 0;">
        <tr>
            <td style="width: 95px; vertical-align: middle; text-align: left; padding: 0 0 4px 0;">
                <img src="/images/surat/logo_cirebon.png" alt="Logo Pemkab Cirebon" style="width: 86px; height: auto; display: block;" />
            </td>
            <td style="text-align: center; vertical-align: middle; padding: 0 10px 4px 0;">
                <div style="font-family: Arial, Helvetica, sans-serif; font-size: 14pt; font-weight: bold; letter-spacing: 0.5px; margin: 0; line-height: 1.15; color: #000;">
                    PEMERINTAH KABUPATEN CIREBON
                </div>
                <div style="font-family: Arial, Helvetica, sans-serif; font-size: 21pt; font-weight: bold; letter-spacing: 3.5px; margin: 3px 0 1px 0; line-height: 1.15; color: #000;">
                    D I N A S &nbsp; S O S I A L
                </div>
                <div style="font-family: Arial, Helvetica, sans-serif; font-size: 9.5pt; line-height: 1.25; color: #000; margin-top: 3px;">
                    Jln. Sunan Drajat No. 16 Telp./Fax. (0231) 321728 SUMBER
                </div>
                <div style="font-family: Arial, Helvetica, sans-serif; font-size: 9.5pt; line-height: 1.25; color: #000;">
                    E-mail <u style="color: #0000ee;">dinsos.kabcirebon@yahoo.co.id</u> &nbsp;Kode pos 45611
                </div>
            </td>
        </tr>
    </table>

    <!-- GARIS PEMISAH KOP SURAT (Solid black line) -->
    <div style="border-top: 2px solid #000; height: 1px; margin: 4px 0 14px 0;"></div>

    <!-- TANGGAL, NOMOR, LAMPIRAN, HAL & ALAMAT TUJUAN -->
    <table style="width: 100%; border-collapse: collapse; font-family: Arial, Helvetica, sans-serif; font-size: 10.5pt; margin-bottom: 12px; line-height: 1.3;">
        <tr>
            <td style="width: 13%; vertical-align: top; padding: 1px 0;">Nomor</td>
            <td style="width: 42%; vertical-align: top; padding: 1px 0;">: {{NOMOR}}</td>
            <td style="width: 45%; vertical-align: top; text-align: right; padding: 1px 15px 1px 0;">Cirebon, {{TANGGAL_SURAT}}</td>
        </tr>
        <tr>
            <td style="vertical-align: top; padding: 1px 0;">Lampiran</td>
            <td style="vertical-align: top; padding: 1px 0;">: {{LAMPIRAN}}</td>
            <td style="vertical-align: top; padding: 1px 0 1px 40px;">Kepada</td>
        </tr>
        <tr>
            <td style="vertical-align: top; padding: 1px 0;">Hal</td>
            <td style="vertical-align: top; padding: 1px 0;">: {{HAL}}</td>
            <td style="vertical-align: top; padding: 1px 0 1px 40px;">Yth. Kepala Dinas Kesehatan</td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 0;"></td>
            <td style="vertical-align: top; padding: 1px 0 1px 55px;">di</td>
        </tr>
        <tr>
            <td colspan="2" style="padding: 0;"></td>
            <td style="vertical-align: top; padding: 1px 0 1px 75px; letter-spacing: 2px;"><strong>S U M B E R</strong></td>
        </tr>
    </table>

    <!-- PARAGRAF PEMBUKA -->
    <p style="font-family: Arial, Helvetica, sans-serif; font-size: 10.5pt; text-align: justify; text-indent: 2.5em; margin: 14px 0 10px 0; line-height: 1.35; color: #000;">
        Berdasarkan Surat Keterangan dari Desa {{ASAL_NAMA}} Kecamatan {{ASAL_KECAMATAN}} Kabupaten Cirebon Nomor: {{ASAL_NOMOR}} Tanggal {{ASAL_TANGGAL}} tentang Permohonan Keringanan Pembiayaan Rumah Sakit, dengan mempertimbangkan kondisi pasien atas nama :
    </p>

    <!-- TABEL DATA PASIEN & KEPALA KELUARGA -->
    <table style="width: 100%; border-collapse: collapse; font-family: Arial, Helvetica, sans-serif; font-size: 10.5pt; margin: 6px 0 10px 0; line-height: 1.35; color: #000;">
        <tr>
            <td style="width: 25%; vertical-align: top; padding: 1.5px 0 1.5px 2.5em;">Nama</td>
            <td style="width: 2%; vertical-align: top; padding: 1.5px 0;">:</td>
            <td style="width: 73%; vertical-align: top; padding: 1.5px 0;">{{PASIEN_NAMA}}</td>
        </tr>
        <tr>
            <td style="vertical-align: top; padding: 1.5px 0 1.5px 2.5em;">NIK</td>
            <td style="vertical-align: top; padding: 1.5px 0;">:</td>
            <td style="vertical-align: top; padding: 1.5px 0;">{{PASIEN_NIK}}</td>
        </tr>
        <tr>
            <td style="vertical-align: top; padding: 1.5px 0 1.5px 2.5em;">Tempat Tanggal Lahir</td>
            <td style="vertical-align: top; padding: 1.5px 0;">:</td>
            <td style="vertical-align: top; padding: 1.5px 0;">{{PASIEN_TTL}}</td>
        </tr>
        <tr>
            <td style="vertical-align: top; padding: 1.5px 0 1.5px 2.5em;">Jenis Kelamin</td>
            <td style="vertical-align: top; padding: 1.5px 0;">:</td>
            <td style="vertical-align: top; padding: 1.5px 0;">{{PASIEN_JK}}</td>
        </tr>
        <tr>
            <td style="vertical-align: top; padding: 1.5px 0 1.5px 2.5em;">Pekerjaan</td>
            <td style="vertical-align: top; padding: 1.5px 0;">:</td>
            <td style="vertical-align: top; padding: 1.5px 0;">{{PASIEN_PEKERJAAN}}</td>
        </tr>
        <tr>
            <td style="vertical-align: top; padding: 1.5px 0 1.5px 2.5em;">Alamat</td>
            <td style="vertical-align: top; padding: 1.5px 0;">:</td>
            <td style="vertical-align: top; padding: 1.5px 0;">{{PASIEN_ALAMAT}}</td>
        </tr>
        <tr>
            <td colspan="3" style="height: 8px;"></td>
        </tr>
        <tr>
            <td style="vertical-align: top; padding: 1.5px 0 1.5px 2.5em;">Nama Kepala Keluarga</td>
            <td style="vertical-align: top; padding: 1.5px 0;">:</td>
            <td style="vertical-align: top; padding: 1.5px 0;">{{KK_NAMA}}</td>
        </tr>
        <tr>
            <td style="vertical-align: top; padding: 1.5px 0 1.5px 2.5em;">NIK</td>
            <td style="vertical-align: top; padding: 1.5px 0;">:</td>
            <td style="vertical-align: top; padding: 1.5px 0;">{{KK_NIK}}</td>
        </tr>
        <tr>
            <td style="vertical-align: top; padding: 1.5px 0 1.5px 2.5em;">Pekerjaan</td>
            <td style="vertical-align: top; padding: 1.5px 0;">:</td>
            <td style="vertical-align: top; padding: 1.5px 0;">{{KK_PEKERJAAN}}</td>
        </tr>
        <tr>
            <td style="vertical-align: top; padding: 1.5px 0 1.5px 2.5em;">Rumah Sakit</td>
            <td style="vertical-align: top; padding: 1.5px 0;">:</td>
            <td style="vertical-align: top; padding: 1.5px 0;">{{RUMAH_SAKIT}}</td>
        </tr>
    </table>

    <!-- PARAGRAF DESIL / KETERANGAN KELUARGA TIDAK MAMPU -->
    <p style="font-family: Arial, Helvetica, sans-serif; font-size: 10.5pt; text-align: justify; text-indent: 2.5em; margin: 12px 0 10px 0; line-height: 1.35; color: #000;">
        Orang tersebut merupakan keluarga tidak mampu, terdaftar pada {{STATUS_DESIL}} saat ini sedang membutuhkan bantuan biaya perawatan rumah sakit, atas dasar itu kami meminta bantuan kepada Dinas Kesehatan Kabupaten Cirebon untuk dapat membayarkan tagihan tersebut.
    </p>

    <!-- PARAGRAF PENUTUP -->
    <p style="font-family: Arial, Helvetica, sans-serif; font-size: 10.5pt; text-align: justify; text-indent: 2.5em; margin: 10px 0 18px 0; line-height: 1.35; color: #000;">
        Demikian agar menjadi maklum, atas bantuan dan kerjasamanya kami ucapkan terima kasih.
    </p>

    <!-- TANDA TANGAN KEPALA DINAS SOSIAL DENGAN QR CODE RESMI -->
    <div style="margin-left: 52%; width: 48%; text-align: center; margin-top: 14px;">
        <div style="font-family: Arial, Helvetica, sans-serif; font-size: 10.5pt; line-height: 1.25; color: #000;">
            KEPALA DINAS SOSIAL<br>
            KABUPATEN CIREBON
        </div>
        <div style="margin: 8px auto; width: 85px; height: 85px; display: flex; align-items: center; justify-content: center;">
            {{QR_CODE_SVG}}
        </div>
        <div style="font-family: Arial, Helvetica, sans-serif; font-size: 10.5pt; font-weight: bold; text-decoration: underline; line-height: 1.2; color: #000;">
            {{PEJABAT_NAMA}}
        </div>
        <div style="font-family: Arial, Helvetica, sans-serif; font-size: 10pt; line-height: 1.2; margin-top: 2px; color: #000;">
            {{PEJABAT_PANGKAT}}
        </div>
        <div style="font-family: Arial, Helvetica, sans-serif; font-size: 10pt; line-height: 1.2; margin-top: 2px; color: #000;">
            NIP. {{PEJABAT_NIP}}
        </div>
    </div>

    <!-- FOOTER CATATAN HUKUM BSrE BSSN -->
    <div style="margin-top: 35px; font-family: Arial, Helvetica, sans-serif; font-size: 8.5pt; text-align: left; color: #222; font-style: normal; line-height: 1.2;">
        Dokumen ini telah ditandatangani secara elektronik yang diterbitkan oleh Balai Sertifikasi Elektronik (BSrE), BSSN
    </div>
</div>',
            ],
        ];

        foreach ($templates as $t) {
            TemplateSurat::updateOrCreate(
                ['jenis_surat' => $t['jenis_surat'], 'desa_kelurahan_id' => null],
                array_merge($t, ['dibuat_oleh' => $adminId])
            );
        }
    }
}
