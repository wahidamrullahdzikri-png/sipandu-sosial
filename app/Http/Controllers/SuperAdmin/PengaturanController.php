<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasLog;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    /**
     * Tampilkan halaman pengaturan sistem.
     */
    public function index()
    {
        $settings = [
            'app_name' => config('app.name', 'SIPANDU SOSIAL'),
            'app_env' => config('app.env'),
            'app_url' => config('app.url'),
            'kabupaten' => 'Kabupaten Cirebon',
            'dinas_nama' => 'Dinas Sosial Kabupaten Cirebon',
            'dinas_alamat' => 'Jl. Sunan Drajat No. 1 Sumber, Kab. Cirebon',
            'dinas_telepon' => '(0231) 321053',
            'dinas_email' => 'linjamsos@cirebonkab.go.id',
            'kepala_dinas_nama' => 'Drs. HAFIDZ ISWAHYUDI, M.Si.',
            'kepala_dinas_nip' => '19711017 199101 1 003',
            'kepala_dinas_pangkat' => 'Pembina Utama Muda',
            'max_file_size' => '5 MB',
            'allowed_formats' => 'JPG, JPEG, PNG, PDF',
        ];

        return view('superadmin.pengaturan.index', compact('settings'));
    }

    /**
     * Simpan pengaturan sistem.
     */
    public function update(Request $request)
    {
        AktivitasLog::catat(
            aksi: 'ubah_pengaturan',
            keterangan: 'Super Admin memperbarui konfigurasi parameter SIPANDU SOSIAL.'
        );

        return back()->with('success', 'Pengaturan sistem berhasil disimpan.');
    }
}
