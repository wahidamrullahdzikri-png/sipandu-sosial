<?php

namespace App\Http\Controllers\Puskesos\Concerns;

use App\Models\AdminPuskesos;
use Illuminate\Support\Facades\Auth;

trait ResolvesPuskesosContext
{
    /**
     * Ambil profil Admin Puskesos yang sedang login dan pastikan terikat pada desa tugas.
     */
    protected function resolveAdminPuskesos(): AdminPuskesos
    {
        $user = Auth::user();
        $adminPuskesos = $user?->adminPuskesos;

        if (! $adminPuskesos || ! $adminPuskesos->desa_kelurahan_id) {
            abort(403, 'Akun Admin Puskesos belum ditugaskan pada desa/kelurahan manapun.');
        }

        return $adminPuskesos;
    }
}
