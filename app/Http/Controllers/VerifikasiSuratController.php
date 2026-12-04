<?php

namespace App\Http\Controllers;

use App\Models\SuratAdministrasi;
use Illuminate\Http\Request;

class VerifikasiSuratController extends Controller
{
    /**
     * Halaman publik verifikasi keaslian tanda tangan digital surat desa
     */
    public function show($token)
    {
        $surat = SuratAdministrasi::with([
            'pengajuan.dataPasien',
            'pengajuan.desaKelurahan',
        ])
            ->where('qr_token', $token)
            ->first();

        if (! $surat) {
            return view('verifikasi.invalid', ['token' => $token]);
        }

        $pengajuan = $surat->pengajuan;
        $pasien = $pengajuan->dataPasien;
        $desa = $pengajuan->desaKelurahan;

        // Sensor NIK untuk privasi masyarakat (misal: 320912******0001)
        $nikRaw = $pasien->nik_pasien ?? '3209000000000000';
        $nikSensor = strlen($nikRaw) >= 16
            ? substr($nikRaw, 0, 6) . '******' . substr($nikRaw, -4)
            : substr($nikRaw, 0, 4) . '****';

        $jenisLabel = match ($surat->jenis_surat) {
            'surat_permohonan' => 'Surat Permohonan Rekomendasi JAMKESDA',
            'sktm' => 'Surat Keterangan Tidak Mampu (SKTM)',
            'sptjm' => 'Surat Pernyataan Tanggung Jawab Mutlak (SPTJM)',
            default => strtoupper($surat->jenis_surat),
        };

        return view('verifikasi.show', compact('surat', 'pengajuan', 'pasien', 'desa', 'nikSensor', 'jenisLabel'));
    }
}
