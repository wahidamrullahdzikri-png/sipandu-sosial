<?php

namespace Database\Seeders;

use App\Models\DataPasien;
use App\Models\DataPemohon;
use App\Models\DesaKelurahan;
use App\Models\DokumenPengajuan;
use App\Models\InfoSosial;
use App\Models\Pengajuan;
use App\Models\StatusHistory;
use App\Models\SuratAdministrasi;
use App\Models\SuratRekomendasi;
use App\Models\User;
use Illuminate\Database\Seeder;

class SamplePengajuanSeeder extends Seeder
{
    public function run(): void
    {
        $desaSuranenggala = DesaKelurahan::where('nama_desa', 'like', '%Suranenggala%')->first()
            ?? DesaKelurahan::first();

        $wargaUser = User::where('role', 'masyarakat')->first()
            ?? User::where('role', 'puskesos')->first();

        $puskesosUser = User::where('role', 'puskesos')->first();
        $dinsosUser = User::where('role', 'dinsos')->first();

        // 1. Pengajuan 1: Baru Masuk (menunggu_verifikasi_desa, Urgent = true)
        $p1 = Pengajuan::create([
            'nomor_pengajuan' => 'JMK-'.date('Ymd').'-0001',
            'user_id' => $wargaUser->id,
            'desa_kelurahan_id' => $desaSuranenggala->id,
            'status' => 'menunggu_verifikasi_desa',
            'tanggal_pengajuan' => now()->subHours(3),
            'is_urgent' => true,
            'catatan_desa' => null,
        ]);

        DataPemohon::create([
            'pengajuan_id' => $p1->id,
            'nik_pemohon' => '3209011203800001',
            'nama_pemohon' => 'Karyono bin Tarmo',
            'hubungan_pasien' => 'orang_tua',
            'nomor_telepon' => '081223344556',
            'alamat' => 'Blok Manis RT 002 / RW 001',
            'rt' => '002',
            'rw' => '001',
            'kelurahan' => $desaSuranenggala->nama_desa,
            'kecamatan' => $desaSuranenggala->kecamatan,
        ]);

        DataPasien::create([
            'pengajuan_id' => $p1->id,
            'nik_pasien' => '3209015502150002',
            'nama_pasien' => 'Ananda Rizki Pratama',
            'jenis_kelamin' => 'laki_laki',
            'tempat_lahir' => 'Cirebon',
            'tanggal_lahir' => '2015-02-15',
            'alamat_pasien' => 'Blok Manis RT 002 / RW 001',
            'rt' => '002',
            'rw' => '001',
            'kelurahan_pasien' => $desaSuranenggala->nama_desa,
            'kecamatan_pasien' => $desaSuranenggala->kecamatan,
            'nomor_telepon_pasien' => '081223344556',
            'nama_rumah_sakit' => 'RSUD Gunung Jati Cirebon',
            'alamat_rumah_sakit' => 'Jl. Kesambi No. 56 Cirebon',
            'tanggal_rawat_inap' => now()->subDays(1),
            'ruang_kelas' => 'ICU / PICU Anak',
        ]);

        InfoSosial::create([
            'pengajuan_id' => $p1->id,
            'status_dtsen' => 'desil_1',
            'keterangan_ekonomi' => 'Keluarga nelayan buruh harian lepas, tidak memiliki penghasilan tetap.',
            'keterangan_tambahan' => 'Pasien masuk ICU anak akibat demam berdarah dengue dengan syok.',
        ]);

        StatusHistory::create([
            'pengajuan_id' => $p1->id,
            'status_lama' => 'draft',
            'status_baru' => 'menunggu_verifikasi_desa',
            'catatan' => 'Permohonan diajukan oleh keluarga pasien.',
            'changed_by' => $wargaUser->id,
            'created_at' => now()->subHours(3),
        ]);

        $this->seedSampleDocs($p1, $wargaUser->id);

        // 2. Pengajuan 2: Sedang Proses Surat Desa (proses_surat_desa)
        $p2 = Pengajuan::create([
            'nomor_pengajuan' => 'JMK-'.date('Ymd').'-0002',
            'user_id' => $wargaUser->id,
            'desa_kelurahan_id' => $desaSuranenggala->id,
            'status' => 'proses_surat_desa',
            'tanggal_pengajuan' => now()->subHours(10),
            'is_urgent' => false,
            'catatan_desa' => 'Seluruh dokumen persyaratan warga valid. Sedang proses register surat kuwu.',
        ]);

        DataPemohon::create([
            'pengajuan_id' => $p2->id,
            'nik_pemohon' => '3209012005750003',
            'nama_pemohon' => 'Sarkowi Subandi',
            'hubungan_pasien' => 'pasangan',
            'nomor_telepon' => '082199887766',
            'alamat' => 'Blok Karang Malang RT 003 / RW 002',
            'rt' => '003',
            'rw' => '002',
            'kelurahan' => $desaSuranenggala->nama_desa,
            'kecamatan' => $desaSuranenggala->kecamatan,
        ]);

        DataPasien::create([
            'pengajuan_id' => $p2->id,
            'nik_pasien' => '3209016008780004',
            'nama_pasien' => 'Ny. Sunesih',
            'jenis_kelamin' => 'perempuan',
            'tempat_lahir' => 'Cirebon',
            'tanggal_lahir' => '1978-08-20',
            'alamat_pasien' => 'Blok Karang Malang RT 003 / RW 002',
            'rt' => '003',
            'rw' => '002',
            'kelurahan_pasien' => $desaSuranenggala->nama_desa,
            'kecamatan_pasien' => $desaSuranenggala->kecamatan,
            'nomor_telepon_pasien' => '082199887766',
            'nama_rumah_sakit' => 'RSUD Waled Kabupaten Cirebon',
            'alamat_rumah_sakit' => 'Jl. Prabu Kiansantang No. 4 Waled',
            'tanggal_rawat_inap' => now()->subDays(2),
            'ruang_kelas' => 'Kelas III Dahlia',
        ]);

        InfoSosial::create([
            'pengajuan_id' => $p2->id,
            'status_dtsen' => 'desil_2',
            'keterangan_ekonomi' => 'Pekerjaan buruh tani musiman, rumah berdinding bata belum diplester.',
            'keterangan_tambahan' => 'Rawat inap pasca operasi kista.',
        ]);

        $this->seedSampleDocs($p2, $wargaUser->id);

        SuratAdministrasi::create([
            'pengajuan_id' => $p2->id,
            'jenis_surat' => 'surat_permohonan',
            'nomor_surat' => '440/045/DS-SRG/XI/2026',
            'tanggal_surat' => date('Y-m-d'),
            'status' => 'draft',
            'dibuat_oleh' => $puskesosUser->id,
        ]);

        // 3. Pengajuan 3: Diteruskan ke Dinas Sosial (diteruskan_ke_dinsos, Urgent = true)
        $p3 = Pengajuan::create([
            'nomor_pengajuan' => 'JMK-'.date('Ymd').'-0003',
            'user_id' => $wargaUser->id,
            'desa_kelurahan_id' => $desaSuranenggala->id,
            'status' => 'diteruskan_ke_dinsos',
            'tanggal_pengajuan' => now()->subDay(),
            'is_urgent' => true,
            'catatan_desa' => 'Tiga surat desa lengkap dicap basah Kuwu. Pasien kritis di HCU.',
        ]);

        DataPemohon::create([
            'pengajuan_id' => $p3->id,
            'nik_pemohon' => '3209010404650005',
            'nama_pemohon' => 'Didi Junaedi',
            'hubungan_pasien' => 'anak',
            'nomor_telepon' => '085211223344',
            'alamat' => 'Blok Duku RT 001 / RW 003',
            'rt' => '001',
            'rw' => '003',
            'kelurahan' => $desaSuranenggala->nama_desa,
            'kecamatan' => $desaSuranenggala->kecamatan,
        ]);

        DataPasien::create([
            'pengajuan_id' => $p3->id,
            'nik_pasien' => '3209010101450006',
            'nama_pasien' => 'Bpk. Rasim Sanusi',
            'jenis_kelamin' => 'laki_laki',
            'tempat_lahir' => 'Cirebon',
            'tanggal_lahir' => '1945-01-01',
            'alamat_pasien' => 'Blok Duku RT 001 / RW 003',
            'rt' => '001',
            'rw' => '003',
            'kelurahan_pasien' => $desaSuranenggala->nama_desa,
            'kecamatan_pasien' => $desaSuranenggala->kecamatan,
            'nomor_telepon_pasien' => '085211223344',
            'nama_rumah_sakit' => 'RSUD Arjawinangun Kabupaten Cirebon',
            'alamat_rumah_sakit' => 'Jl. By Pass Arjawinangun No. 1',
            'tanggal_rawat_inap' => now()->subDays(2),
            'ruang_kelas' => 'HCU / Rawat Intensif',
        ]);

        InfoSosial::create([
            'pengajuan_id' => $p3->id,
            'status_dtsen' => 'desil_1',
            'keterangan_ekonomi' => 'Lansia sebatang kara, penerima bantuan lansia desa.',
            'keterangan_tambahan' => 'Serangan stroke akut membutuhkan penanganan segera.',
        ]);

        $this->seedSampleDocs($p3, $wargaUser->id);

        // 3 Surat Lengkap
        foreach (['surat_permohonan', 'sktm', 'sptjm'] as $st) {
            SuratAdministrasi::create([
                'pengajuan_id' => $p3->id,
                'jenis_surat' => $st,
                'nomor_surat' => '440/'.rand(10, 99).'/'.strtoupper($st).'-SRG/XI/2026',
                'tanggal_surat' => date('Y-m-d'),
                'status' => 'final',
                'dibuat_oleh' => $puskesosUser->id,
            ]);
        }

        StatusHistory::create([
            'pengajuan_id' => $p3->id,
            'status_lama' => 'proses_surat_desa',
            'status_baru' => 'diteruskan_ke_dinsos',
            'catatan' => 'Berkas lengkap dan 3 dokumen administrasi desa resmi diserahkan ke Dinas Sosial Kabupaten Cirebon.',
            'changed_by' => $puskesosUser->id,
            'created_at' => now()->subHours(2),
        ]);

        // 4. Pengajuan 4: Selesai / Rekomendasi Terbit
        $p4 = Pengajuan::create([
            'nomor_pengajuan' => 'JMK-'.date('Ymd', strtotime('-3 days')).'-0001',
            'user_id' => $wargaUser->id,
            'desa_kelurahan_id' => $desaSuranenggala->id,
            'status' => 'selesai',
            'tanggal_pengajuan' => now()->subDays(3),
            'tanggal_selesai' => now()->subDay(),
            'is_urgent' => false,
            'catatan_desa' => 'Selesai diverifikasi desa.',
            'catatan_dinsos' => 'Disetujui. Surat rekomendasi terbit.',
        ]);

        DataPemohon::create([
            'pengajuan_id' => $p4->id,
            'nik_pemohon' => '3209011111900007',
            'nama_pemohon' => 'Munadi',
            'hubungan_pasien' => 'diri_sendiri',
            'nomor_telepon' => '081399887711',
            'alamat' => 'Blok Karang Anyar RT 004 / RW 001',
            'rt' => '004',
            'rw' => '001',
            'kelurahan' => $desaSuranenggala->nama_desa,
            'kecamatan' => $desaSuranenggala->kecamatan,
        ]);

        DataPasien::create([
            'pengajuan_id' => $p4->id,
            'nik_pasien' => '3209011111900007',
            'nama_pasien' => 'Munadi',
            'jenis_kelamin' => 'laki_laki',
            'tempat_lahir' => 'Cirebon',
            'tanggal_lahir' => '1990-11-11',
            'alamat_pasien' => 'Blok Karang Anyar RT 004 / RW 001',
            'rt' => '004',
            'rw' => '001',
            'kelurahan_pasien' => $desaSuranenggala->nama_desa,
            'kecamatan_pasien' => $desaSuranenggala->kecamatan,
            'nomor_telepon_pasien' => '081399887711',
            'nama_rumah_sakit' => 'RSUD Gunung Jati Cirebon',
            'alamat_rumah_sakit' => 'Jl. Kesambi No. 56 Cirebon',
            'tanggal_rawat_inap' => now()->subDays(4),
            'ruang_kelas' => 'Kelas III Bedah',
        ]);

        InfoSosial::create([
            'pengajuan_id' => $p4->id,
            'status_dtsen' => 'desil_2',
            'keterangan_ekonomi' => 'Buruh kuli bangunan.',
            'keterangan_tambahan' => 'Patah tulang tertutup pasca kecelakaan kerja.',
        ]);

        $this->seedSampleDocs($p4, $wargaUser->id);

        foreach (['surat_permohonan', 'sktm', 'sptjm'] as $st) {
            SuratAdministrasi::create([
                'pengajuan_id' => $p4->id,
                'jenis_surat' => $st,
                'nomor_surat' => '440/'.rand(10, 99).'/'.strtoupper($st).'-SRG/XI/2026',
                'tanggal_surat' => date('Y-m-d', strtotime('-2 days')),
                'status' => 'final',
                'dibuat_oleh' => $puskesosUser->id,
            ]);
        }

        SuratRekomendasi::create([
            'pengajuan_id' => $p4->id,
            'nomor_surat' => '460 / 014 / LINJAMSOS / XI / 2026',
            'tanggal_surat' => date('Y-m-d', strtotime('-1 day')),
            'status' => 'terbit',
            'dibuat_oleh' => $dinsosUser->id,
            'catatan' => 'Rekomendasi diterbitkan sesuai kuota JAMKESDA APBD 2026.',
        ]);

        StatusHistory::create([
            'pengajuan_id' => $p4->id,
            'status_lama' => 'disetujui',
            'status_baru' => 'selesai',
            'catatan' => 'Surat Rekomendasi Resmi JAMKESDA diterbitkan dengan Nomor: 460 / 014 / LINJAMSOS / XI / 2026.',
            'changed_by' => $dinsosUser->id,
            'created_at' => now()->subDay(),
        ]);
    }

    private function seedSampleDocs(Pengajuan $p, int $userId): void
    {
        $docs = DokumenPengajuan::getJenisDokumenMasyarakat();
        foreach ($docs as $key => $info) {
            DokumenPengajuan::create([
                'pengajuan_id' => $p->id,
                'jenis_dokumen' => $key,
                'nama_file_asli' => $key.'_scan_contoh.pdf',
                'nama_file' => $key.'_'.time().'.pdf',
                'path_file' => 'dokumen_pengajuan/'.$p->id.'/'.$key.'.pdf',
                'ukuran_file' => 245000,
                'mime_type' => 'application/pdf',
                'status_dokumen' => 'menunggu_pemeriksaan',
                'diunggah_oleh' => $userId,
                'versi' => 1,
            ]);
        }
    }
}
