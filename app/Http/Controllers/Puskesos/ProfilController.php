<?php

namespace App\Http\Controllers\Puskesos;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Puskesos\Concerns\ResolvesPuskesosContext;
use App\Models\AktivitasLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    use ResolvesPuskesosContext;

    /**
     * Tampilkan halaman profil petugas Puskesos dan informasi Desa
     */
    public function index()
    {
        $user = Auth::user();
        $adminPuskesos = $this->resolveAdminPuskesos();
        $desa = $adminPuskesos->desaKelurahan;

        return view('puskesos.profil.index', compact('user', 'adminPuskesos', 'desa'));
    }

    /**
     * Update profil petugas
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $adminPuskesos = $this->resolveAdminPuskesos();

        $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'nomor_hp' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,'.$user->id],
            'password_lama' => ['required_with:password_baru', 'nullable', 'string'],
            'password_baru' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'password_lama.required_with' => 'Kata sandi lama wajib diisi untuk mengubah kata sandi.',
        ]);

        if ($request->filled('password_baru')) {
            if (! Hash::check((string) $request->password_lama, $user->password)) {
                return back()->withErrors(['password_lama' => 'Kata sandi lama yang Anda masukkan tidak sesuai.'])->with('error', 'Kata sandi lama yang Anda masukkan tidak sesuai.');
            }
            $user->password = Hash::make($request->password_baru);
        }

        $user->name = $request->nama_lengkap;
        $user->email = $request->email;
        $user->nomor_telepon = $request->nomor_hp;
        $user->save();

        if ($adminPuskesos) {
            $adminPuskesos->update([
                'nama_lengkap' => $request->nama_lengkap,
                'nomor_hp' => $request->nomor_hp,
            ]);
        }

        AktivitasLog::catat(
            aksi: 'update_profil_puskesos',
            keterangan: "Petugas Puskesos {$user->name} memperbarui data profil akun."
        );

        return back()->with('success', 'Profil dan informasi akun berhasil diperbarui.');
    }
}
