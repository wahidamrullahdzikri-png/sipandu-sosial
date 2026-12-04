<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\DokumenPengajuan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class DokumenController extends Controller
{
    /**
     * Tampilkan atau unduh dokumen secara aman dengan verifikasi hak akses.
     */
    public function show(int $id)
    {
        $dokumen = DokumenPengajuan::with('pengajuan')->findOrFail($id);
        $user = Auth::user();

        // Cek otorisasi
        $isOwner = $dokumen->pengajuan->user_id === $user->id;
        $isAdmin = in_array($user->role, ['puskesos', 'dinsos', 'superadmin']);

        if (! $isOwner && ! $isAdmin) {
            abort(Response::HTTP_FORBIDDEN, 'Anda tidak memiliki akses ke dokumen ini.');
        }

        if (! Storage::disk('local')->exists($dokumen->path_file)) {
            abort(Response::HTTP_NOT_FOUND, 'File dokumen tidak ditemukan di server.');
        }

        return Storage::disk('local')->response(
            $dokumen->path_file,
            $dokumen->nama_file_asli,
            [
                'Content-Disposition' => 'inline; filename="'.$dokumen->nama_file_asli.'"',
            ]
        );
    }

    /**
     * Download dokumen secara langsung
     */
    public function download(int $id)
    {
        $dokumen = DokumenPengajuan::with('pengajuan')->findOrFail($id);
        $user = Auth::user();

        $isOwner = $dokumen->pengajuan->user_id === $user->id;
        $isAdmin = in_array($user->role, ['puskesos', 'dinsos', 'superadmin']);

        if (! $isOwner && ! $isAdmin) {
            abort(Response::HTTP_FORBIDDEN, 'Anda tidak memiliki akses ke dokumen ini.');
        }

        if (! Storage::disk('local')->exists($dokumen->path_file)) {
            abort(Response::HTTP_NOT_FOUND, 'File dokumen tidak ditemukan di server.');
        }

        return Storage::disk('local')->download($dokumen->path_file, $dokumen->nama_file_asli);
    }
}
