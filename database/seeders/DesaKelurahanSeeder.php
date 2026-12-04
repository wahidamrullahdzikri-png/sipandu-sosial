<?php

namespace Database\Seeders;

use App\Models\DesaKelurahan;
use App\Support\WilayahCirebon;
use Illuminate\Database\Seeder;

class DesaKelurahanSeeder extends Seeder
{
    public function run(): void
    {
        $allWilayah = WilayahCirebon::getAll();
        $kecCode = 1;

        foreach ($allWilayah as $kecamatan => $desas) {
            $desaCode = 1;
            foreach ($desas as $namaDesa) {
                // Tentukan gelar kuwu atau lurah (Kelurahan di Sumber)
                $isKelurahan = ($kecamatan === 'Sumber' && in_array($namaDesa, ['Sumber', 'Tukmudal', 'Kemantren', 'Perbutulan', 'Kenanga', 'Pasalakan', 'Gegunung', 'Kaliwadas']));
                $jabatan = $isKelurahan ? 'Lurah' : 'Kuwu';

                $existing = DesaKelurahan::where('nama_desa', $namaDesa)
                    ->where('kecamatan', $kecamatan)
                    ->first();

                if ($existing) {
                    $existing->update([
                        'kabupaten' => 'Cirebon',
                        'provinsi' => 'Jawa Barat',
                        'nama_kuwu_lurah' => $existing->nama_kuwu_lurah ?: ('Pejabat '.$jabatan.' '.$namaDesa),
                        'jabatan_pejabat' => $jabatan,
                        'alamat_kantor' => $existing->alamat_kantor ?: ('Jl. Raya '.($isKelurahan ? 'Kelurahan' : 'Desa').' '.$namaDesa.', Kec. '.$kecamatan),
                        'telepon_kantor' => $existing->telepon_kantor ?: ('0231-'.rand(100000, 999999)),
                        'format_nomor_surat' => $existing->format_nomor_surat ?: ('{NOMOR}/DS-'.strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $namaDesa), 0, 3)).'/{BULAN_ROMAWI}/{TAHUN}'),
                        'is_active' => true,
                    ]);
                } else {
                    $baseKode = sprintf('3209%02d%04d', $kecCode, $desaCode);
                    $kodeDesa = $baseKode;
                    $attempt = 1;
                    while (DesaKelurahan::where('kode_desa', $kodeDesa)->exists()) {
                        $kodeDesa = sprintf('3209%02d%03d%d', $kecCode, $desaCode, $attempt);
                        $attempt++;
                    }

                    DesaKelurahan::create([
                        'kode_desa' => $kodeDesa,
                        'nama_desa' => $namaDesa,
                        'kecamatan' => $kecamatan,
                        'kabupaten' => 'Cirebon',
                        'provinsi' => 'Jawa Barat',
                        'nama_kuwu_lurah' => 'Pejabat '.$jabatan.' '.$namaDesa,
                        'jabatan_pejabat' => $jabatan,
                        'alamat_kantor' => 'Jl. Raya '.($isKelurahan ? 'Kelurahan' : 'Desa').' '.$namaDesa.', Kec. '.$kecamatan,
                        'telepon_kantor' => '0231-'.rand(100000, 999999),
                        'format_nomor_surat' => '{NOMOR}/DS-'.strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $namaDesa), 0, 3)).'/{BULAN_ROMAWI}/{TAHUN}',
                        'is_active' => true,
                    ]);
                }

                $desaCode++;
            }
            $kecCode++;
        }
    }
}
