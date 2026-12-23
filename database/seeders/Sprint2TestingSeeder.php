<?php

namespace Database\Seeders;

use App\Models\AdminPuskesos;
use App\Models\DataPasien;
use App\Models\DataPemohon;
use App\Models\DesaKelurahan;
use App\Models\DokumenPengajuan;
use App\Models\InfoSosial;
use App\Models\PemeriksaanDokumen;
use App\Models\Pengajuan;
use App\Models\ProfilMasyarakat;
use App\Models\StatusHistory;
use App\Models\SuratAdministrasi;
use App\Models\SuratRekomendasi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Seeder idempoten khusus environment pengujian Sprint 2.
 * Dilengkapi pengaman agar tidak berjalan pada database utama.
 */
class Sprint2TestingSeeder extends Seeder
{
    public function run(): void
    {
        $dbName = (string) config('database.connections.'.config('database.default').'.database');

        if (! app()->environment('testing') && ! str_contains(strtolower($dbName), 'test')) {
            throw new RuntimeException(
                "Pengaman aktif: Sprint2TestingSeeder hanya boleh dijalankan pada database pengujian (*test*), bukan '{$dbName}'."
            );
        }

        // 1. Seed data master yang sudah idempoten
        $this->call([
            DesaKelurahanSeeder::class,
            UserSeeder::class,
            TemplateSuratSeeder::class,
        ]);

        // Password akun tambahan diambil dari environment lokal (tidak di-hardcode)
        $extraPassword = (string) (env('SPRINT2_TEST_PASS') ?: Str::random(20));

        // 2. Ambil dua desa berbeda untuk pengujian isolasi wilayah Admin Desa
        $desaUtama = DesaKelurahan::where('kode_desa', '3209010001')->firstOrFail();
        $desaKedua = DesaKelurahan::where('id', '!=', $desaUtama->id)->orderBy('id')->firstOrFail();

        $puskesosUtama = User::where('username', 'puskesos')->firstOrFail();
        $dinsosUser = User::where('username', 'dinsos')->firstOrFail();

        // 3. Tambah akun uji lintas desa & akun warga (aktif + nonaktif)
        $puskesosKedua = User::firstOrCreate(
            ['username' => 'puskesos_desa2'],
            [
                'name' => 'UJI-SPRINT2 Admin Puskesos Desa 2',
                'email' => 'puskesos_desa2@testing.sipandu.local',
                'password' => Hash::make($extraPassword),
                'nomor_telepon' => '081200000002',
                'role' => 'puskesos',
                'is_active' => true,
            ]
        );

        AdminPuskesos::firstOrCreate(
            ['user_id' => $puskesosKedua->id],
            [
                'desa_kelurahan_id' => $desaKedua->id,
                'nama_lengkap' => 'UJI-SPRINT2 Admin Puskesos Desa 2',
                'jabatan' => 'Admin Puskesos',
                'nomor_hp' => '081200000002',
            ]
        );

        $wargaUji = User::firstOrCreate(
            ['username' => 'warga_uji'],
            [
                'nik' => '3209990101900001',
                'name' => 'UJI-SPRINT2 Warga Pemohon',
                'email' => 'warga_uji@testing.sipandu.local',
                'password' => Hash::make($extraPassword),
                'nomor_telepon' => '081200000011',
                'role' => 'masyarakat',
                'is_active' => true,
            ]
        );

        ProfilMasyarakat::firstOrCreate(
            ['user_id' => $wargaUji->id],
            [
                'nik' => '3209990101900001',
                'nama_lengkap' => 'UJI-SPRINT2 Warga Pemohon',
                'nomor_telepon' => '081200000011',
                'email' => 'warga_uji@testing.sipandu.local',
                'alamat' => 'Jl. Pengujian No. 10 (Data Fiktif)',
                'rt' => '001',
                'rw' => '002',
                'kelurahan' => $desaUtama->nama_desa,
                'kecamatan' => $desaUtama->kecamatan,
            ]
        );

        User::firstOrCreate(
            ['username' => 'warga_nonaktif'],
            [
                'nik' => '3209990101900002',
                'name' => 'UJI-SPRINT2 Akun Nonaktif',
                'email' => 'warga_nonaktif@testing.sipandu.local',
                'password' => Hash::make($extraPassword),
                'nomor_telepon' => '081200000012',
                'role' => 'masyarakat',
                'is_active' => false,
            ]
        );

        // 4. Data dummy 10 pengajuan mencakup seluruh status alur utama
        $cases = [
            [
                'nomor' => 'JMK-UJI2-0001',
                'desa' => $desaUtama,
                'status' => 'draft',
                'is_urgent' => false,
                'nik_pasien' => '3209991001900001',
                'nama_pasien' => 'UJI-SPRINT2 Pasien Draft',
                'jk' => 'laki_laki',
                'tgl_lahir' => '1990-01-10',
                'rs' => 'RSUD Gunung Jati Cirebon',
                'ruang' => 'Kelas III',
                'desil' => 'desil_2',
                'ekonomi' => 'Pekerjaan fiktif buruh harian untuk uji status draft.',
                'catatan_desa' => null,
                'catatan_dinsos' => null,
                'alasan_tolak' => null,
                'surat_desa' => [],
                'rekomendasi' => null,
                'doc_revisi' => false,
            ],
            [
                'nomor' => 'JMK-UJI2-0002',
                'desa' => $desaUtama,
                'status' => 'menunggu_verifikasi_desa',
                'is_urgent' => true,
                'nik_pasien' => '3209991002150002',
                'nama_pasien' => 'UJI-SPRINT2 Pasien Urgent Desa',
                'jk' => 'laki_laki',
                'tgl_lahir' => '2015-02-10',
                'rs' => 'RSUD Gunung Jati Cirebon',
                'ruang' => 'ICU Anak',
                'desil' => 'desil_1',
                'ekonomi' => 'Keluarga fiktif prasejahtera untuk uji antrean urgent desa.',
                'catatan_desa' => null,
                'catatan_dinsos' => null,
                'alasan_tolak' => null,
                'surat_desa' => [],
                'rekomendasi' => null,
                'doc_revisi' => false,
            ],
            [
                'nomor' => 'JMK-UJI2-0003',
                'desa' => $desaUtama,
                'status' => 'perbaikan_desa',
                'is_urgent' => false,
                'nik_pasien' => '3209991003850003',
                'nama_pasien' => 'UJI-SPRINT2 Pasien Revisi Desa',
                'jk' => 'perempuan',
                'tgl_lahir' => '1985-03-10',
                'rs' => 'RSUD Waled Kabupaten Cirebon',
                'ruang' => 'Kelas III Dahlia',
                'desil' => 'desil_2',
                'ekonomi' => 'Data fiktif untuk uji status dikembalikan desa ke warga.',
                'catatan_desa' => 'Foto KTP pasien fiktif kurang jelas (uji perbaikan).',
                'catatan_dinsos' => null,
                'alasan_tolak' => null,
                'surat_desa' => [],
                'rekomendasi' => null,
                'doc_revisi' => true,
            ],
            [
                'nomor' => 'JMK-UJI2-0004',
                'desa' => $desaUtama,
                'status' => 'proses_surat_desa',
                'is_urgent' => false,
                'nik_pasien' => '3209991004780004',
                'nama_pasien' => 'UJI-SPRINT2 Pasien Proses Surat',
                'jk' => 'perempuan',
                'tgl_lahir' => '1978-04-10',
                'rs' => 'RSUD Arjawinangun Kabupaten Cirebon',
                'ruang' => 'Kelas III',
                'desil' => 'desil_3',
                'ekonomi' => 'Data fiktif siap uji pembuatan 3 surat desa.',
                'catatan_desa' => 'Dokumen fiktif sesuai. Lanjut register 3 surat desa.',
                'catatan_dinsos' => null,
                'alasan_tolak' => null,
                'surat_desa' => [
                    ['jenis' => 'surat_permohonan', 'nomor' => '440/UJI-004/PERMOHONAN/XII/2026', 'status' => 'draft'],
                ],
                'rekomendasi' => null,
                'doc_revisi' => false,
            ],
            [
                'nomor' => 'JMK-UJI2-0005',
                'desa' => $desaUtama,
                'status' => 'diteruskan_ke_dinsos',
                'is_urgent' => true,
                'nik_pasien' => '3209991005500005',
                'nama_pasien' => 'UJI-SPRINT2 Pasien Antrean Dinsos Urgent',
                'jk' => 'laki_laki',
                'tgl_lahir' => '1950-05-10',
                'rs' => 'RSUD Gunung Jati Cirebon',
                'ruang' => 'HCU',
                'desil' => 'desil_1',
                'ekonomi' => 'Data fiktif lansia tidak mampu untuk uji telaah Dinsos urgent.',
                'catatan_desa' => 'Tiga surat desa lengkap (data uji).',
                'catatan_dinsos' => null,
                'alasan_tolak' => null,
                'surat_desa' => [
                    ['jenis' => 'surat_permohonan', 'nomor' => '440/UJI-005/PERMOHONAN/XII/2026', 'status' => 'final'],
                    ['jenis' => 'sktm', 'nomor' => '441/UJI-005/SKTM/XII/2026', 'status' => 'final'],
                    ['jenis' => 'sptjm', 'nomor' => '442/UJI-005/SPTJM/XII/2026', 'status' => 'final'],
                ],
                'rekomendasi' => null,
                'doc_revisi' => false,
            ],
            [
                'nomor' => 'JMK-UJI2-0006',
                'desa' => $desaUtama,
                'status' => 'diteruskan_ke_dinsos',
                'is_urgent' => false,
                'nik_pasien' => '3209991006820006',
                'nama_pasien' => 'UJI-SPRINT2 Pasien Desil 6 Dinsos',
                'jk' => 'perempuan',
                'tgl_lahir' => '1982-06-10',
                'rs' => 'RS Ciremai Cirebon',
                'ruang' => 'Kelas III',
                'desil' => 'desil_6',
                'ekonomi' => 'Data fiktif kondisi khusus katastropik (Desil 6) dengan SPTM.',
                'catatan_desa' => 'Diajukan untuk uji keputusan perbaikan/penolakan Dinsos.',
                'catatan_dinsos' => null,
                'alasan_tolak' => null,
                'surat_desa' => [
                    ['jenis' => 'surat_permohonan', 'nomor' => '440/UJI-006/PERMOHONAN/XII/2026', 'status' => 'final'],
                    ['jenis' => 'sktm', 'nomor' => '441/UJI-006/SKTM/XII/2026', 'status' => 'final'],
                    ['jenis' => 'sptjm', 'nomor' => '442/UJI-006/SPTJM/XII/2026', 'status' => 'final'],
                ],
                'rekomendasi' => null,
                'doc_revisi' => false,
            ],
            [
                'nomor' => 'JMK-UJI2-0007',
                'desa' => $desaUtama,
                'status' => 'disetujui',
                'is_urgent' => false,
                'nik_pasien' => '3209991007930007',
                'nama_pasien' => 'UJI-SPRINT2 Pasien Siap Rekomendasi',
                'jk' => 'laki_laki',
                'tgl_lahir' => '1993-07-10',
                'rs' => 'RS Mitra Plumbon',
                'ruang' => 'Kelas III',
                'desil' => 'desil_2',
                'ekonomi' => 'Data fiktif telah disetujui Dinsos, siap penomoran surat rekomendasi.',
                'catatan_desa' => 'Berkas lengkap terverifikasi desa (data uji).',
                'catatan_dinsos' => 'Disetujui kelaikan jaminan (data uji).',
                'alasan_tolak' => null,
                'surat_desa' => [
                    ['jenis' => 'surat_permohonan', 'nomor' => '440/UJI-007/PERMOHONAN/XII/2026', 'status' => 'final'],
                    ['jenis' => 'sktm', 'nomor' => '441/UJI-007/SKTM/XII/2026', 'status' => 'final'],
                    ['jenis' => 'sptjm', 'nomor' => '442/UJI-007/SPTJM/XII/2026', 'status' => 'final'],
                ],
                'rekomendasi' => null,
                'doc_revisi' => false,
            ],
            [
                'nomor' => 'JMK-UJI2-0008',
                'desa' => $desaUtama,
                'status' => 'selesai',
                'is_urgent' => false,
                'nik_pasien' => '3209991008880008',
                'nama_pasien' => 'UJI-SPRINT2 Pasien Rekomendasi Terbit',
                'jk' => 'laki_laki',
                'tgl_lahir' => '1988-08-10',
                'rs' => 'RSUD Gunung Jati Cirebon',
                'ruang' => 'Kelas III Bedah',
                'desil' => 'desil_1',
                'ekonomi' => 'Data fiktif rekomendasi terbit untuk uji preview, DOCX, dan verifikasi publik.',
                'catatan_desa' => 'Terverifikasi desa (data uji).',
                'catatan_dinsos' => 'Rekomendasi terbit (data uji).',
                'alasan_tolak' => null,
                'surat_desa' => [
                    ['jenis' => 'surat_permohonan', 'nomor' => '440/UJI-008/PERMOHONAN/XII/2026', 'status' => 'final'],
                    ['jenis' => 'sktm', 'nomor' => '441/UJI-008/SKTM/XII/2026', 'status' => 'final'],
                    ['jenis' => 'sptjm', 'nomor' => '442/UJI-008/SPTJM/XII/2026', 'status' => 'final'],
                ],
                'rekomendasi' => '460 / UJI-001 / LINJAMSOS / XII / 2026',
                'doc_revisi' => false,
            ],
            [
                'nomor' => 'JMK-UJI2-0009',
                'desa' => $desaUtama,
                'status' => 'ditolak',
                'is_urgent' => false,
                'nik_pasien' => '3209991009910009',
                'nama_pasien' => 'UJI-SPRINT2 Pasien Ditolak',
                'jk' => 'perempuan',
                'tgl_lahir' => '1991-09-10',
                'rs' => 'RSUD Waled Kabupaten Cirebon',
                'ruang' => 'Kelas III',
                'desil' => 'desil_4',
                'ekonomi' => 'Data fiktif untuk uji statistik dan tampilan status ditolak.',
                'catatan_desa' => 'Sudah diteruskan desa (data uji).',
                'catatan_dinsos' => 'Tidak memenuhi syarat (data uji).',
                'alasan_tolak' => 'Contoh alasan penolakan: peserta terdeteksi memiliki asuransi aktif (data uji).',
                'surat_desa' => [
                    ['jenis' => 'surat_permohonan', 'nomor' => '440/UJI-009/PERMOHONAN/XII/2026', 'status' => 'final'],
                    ['jenis' => 'sktm', 'nomor' => '441/UJI-009/SKTM/XII/2026', 'status' => 'final'],
                    ['jenis' => 'sptjm', 'nomor' => '442/UJI-009/SPTJM/XII/2026', 'status' => 'final'],
                ],
                'rekomendasi' => null,
                'doc_revisi' => false,
            ],
            [
                'nomor' => 'JMK-UJI2-0010',
                'desa' => $desaKedua,
                'status' => 'menunggu_verifikasi_desa',
                'is_urgent' => false,
                'nik_pasien' => '3209991010950010',
                'nama_pasien' => 'UJI-SPRINT2 Pasien Desa Lain',
                'jk' => 'laki_laki',
                'tgl_lahir' => '1995-10-10',
                'rs' => 'RSUD Arjawinangun Kabupaten Cirebon',
                'ruang' => 'Kelas III',
                'desil' => 'desil_2',
                'ekonomi' => 'Data fiktif khusus uji isolasi wilayah antar desa (TC-24).',
                'catatan_desa' => null,
                'catatan_dinsos' => null,
                'alasan_tolak' => null,
                'surat_desa' => [],
                'rekomendasi' => null,
                'doc_revisi' => false,
            ],
        ];

        foreach ($cases as $idx => $case) {
            $pengajuan = Pengajuan::updateOrCreate(
                ['nomor_pengajuan' => $case['nomor']],
                [
                    'user_id' => $wargaUji->id,
                    'desa_kelurahan_id' => $case['desa']->id,
                    'status' => $case['status'],
                    'is_urgent' => $case['is_urgent'],
                    'catatan_desa' => $case['catatan_desa'],
                    'catatan_dinsos' => $case['catatan_dinsos'],
                    'alasan_penolakan' => $case['alasan_tolak'],
                    'tanggal_pengajuan' => $case['status'] === 'draft' ? null : now()->subDays(10 - $idx),
                    'tanggal_selesai' => $case['status'] === 'selesai' ? now()->subDay() : null,
                ]
            );

            DataPemohon::updateOrCreate(
                ['pengajuan_id' => $pengajuan->id],
                [
                    'nik_pemohon' => '3209990101900001',
                    'nama_pemohon' => 'UJI-SPRINT2 Warga Pemohon',
                    'hubungan_pasien' => 'keluarga_lainnya',
                    'nomor_telepon' => '081200000011',
                    'alamat' => 'Jl. Pengujian No. 10 (Data Fiktif)',
                    'rt' => '001',
                    'rw' => '002',
                    'kelurahan' => $case['desa']->nama_desa,
                    'kecamatan' => $case['desa']->kecamatan,
                ]
            );

            DataPasien::updateOrCreate(
                ['pengajuan_id' => $pengajuan->id],
                [
                    'nik_pasien' => $case['nik_pasien'],
                    'nama_pasien' => $case['nama_pasien'],
                    'jenis_kelamin' => $case['jk'],
                    'tempat_lahir' => 'Cirebon',
                    'tanggal_lahir' => $case['tgl_lahir'],
                    'alamat_pasien' => 'Blok Pengujian RT 001 / RW 002 (Data Fiktif)',
                    'rt' => '001',
                    'rw' => '002',
                    'kelurahan_pasien' => $case['desa']->nama_desa,
                    'kecamatan_pasien' => $case['desa']->kecamatan,
                    'nomor_telepon_pasien' => '081200000011',
                    'nama_rumah_sakit' => $case['rs'],
                    'alamat_rumah_sakit' => 'Alamat Rumah Sakit Dummy',
                    'tanggal_rawat_inap' => now()->subDays(3)->toDateString(),
                    'ruang_kelas' => $case['ruang'],
                ]
            );

            InfoSosial::updateOrCreate(
                ['pengajuan_id' => $pengajuan->id],
                [
                    'status_dtsen' => $case['desil'],
                    'keterangan_ekonomi' => $case['ekonomi'],
                    'keterangan_tambahan' => 'Data dummy aman Sprint 2 — bukan data warga sebenarnya.',
                ]
            );

            $jenisDocs = array_keys(DokumenPengajuan::getJenisDokumenMasyarakat());
            foreach ($jenisDocs as $jenisDoc) {
                $isSptm = $jenisDoc === 'sptm_pribadi';
                if ($isSptm && ! in_array($case['desil'], ['desil_6', 'desil_7', 'desil_8', 'desil_9', 'desil_10', 'belum_tahu'], true)) {
                    continue;
                }

                $statusDoc = match (true) {
                    $case['doc_revisi'] && $jenisDoc === 'ktp_pasien' => 'perlu_diperbaiki',
                    in_array($case['status'], ['proses_surat_desa', 'diteruskan_ke_dinsos', 'disetujui', 'selesai'], true) => 'sesuai',
                    default => 'menunggu_pemeriksaan',
                };

                $doc = DokumenPengajuan::updateOrCreate(
                    ['pengajuan_id' => $pengajuan->id, 'jenis_dokumen' => $jenisDoc],
                    [
                        'nama_file_asli' => "{$jenisDoc}_uji_sprint2.pdf",
                        'nama_file' => "{$jenisDoc}_uji_{$pengajuan->id}.pdf",
                        'path_file' => "dokumen_pengajuan/testing/{$pengajuan->id}/{$jenisDoc}.pdf",
                        'ukuran_file' => 128000,
                        'mime_type' => 'application/pdf',
                        'status_dokumen' => $statusDoc,
                        'catatan_dokumen' => $statusDoc === 'perlu_diperbaiki' ? 'Contoh catatan perbaikan dokumen KTP dummy.' : null,
                        'diunggah_oleh' => $wargaUji->id,
                        'versi' => 1,
                    ]
                );

                if ($statusDoc === 'perlu_diperbaiki' && PemeriksaanDokumen::where('dokumen_id', $doc->id)->doesntExist()) {
                    PemeriksaanDokumen::create([
                        'pengajuan_id' => $pengajuan->id,
                        'dokumen_id' => $doc->id,
                        'pemeriksa_id' => $puskesosUtama->id,
                        'role_pemeriksa' => 'puskesos',
                        'hasil' => 'perlu_diperbaiki',
                        'catatan' => 'Contoh hasil pemeriksaan dokumen KTP buram (data uji).',
                    ]);
                }
            }

            foreach ($case['surat_desa'] as $s) {
                SuratAdministrasi::updateOrCreate(
                    ['pengajuan_id' => $pengajuan->id, 'jenis_surat' => $s['jenis']],
                    [
                        'nomor_surat' => $s['nomor'],
                        'tanggal_surat' => now()->toDateString(),
                        'path_final' => $s['status'] === 'final' ? "surat_desa/testing/{$pengajuan->id}/{$s['jenis']}.pdf" : null,
                        'status' => $s['status'],
                        'dibuat_oleh' => $puskesosUtama->id,
                        'catatan' => 'Register surat desa dummy Sprint 2.',
                    ]
                );
            }

            if ($case['rekomendasi'] !== null) {
                SuratRekomendasi::updateOrCreate(
                    ['pengajuan_id' => $pengajuan->id],
                    [
                        'nomor_surat' => $case['rekomendasi'],
                        'tanggal_surat' => now()->toDateString(),
                        'status' => 'terbit',
                        'dibuat_oleh' => $dinsosUser->id,
                        'catatan' => 'Surat rekomendasi dummy untuk pengujian Sprint 2.',
                    ]
                );
            }

            $historyCatatan = "Status pengujian Sprint 2: {$case['status']}.";
            StatusHistory::firstOrCreate(
                [
                    'pengajuan_id' => $pengajuan->id,
                    'status_baru' => $case['status'],
                    'catatan' => $historyCatatan,
                ],
                [
                    'status_lama' => $case['status'] === 'draft' ? null : 'draft',
                    'changed_by' => match ($case['status']) {
                        'disetujui', 'selesai', 'ditolak' => $dinsosUser->id,
                        'perbaikan_desa', 'proses_surat_desa', 'diteruskan_ke_dinsos' => $puskesosUtama->id,
                        default => $wargaUji->id,
                    },
                    'created_at' => now()->subDays(10 - $idx),
                ]
            );
        }
    }
}
