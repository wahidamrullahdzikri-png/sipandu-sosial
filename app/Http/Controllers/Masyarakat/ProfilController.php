<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\ProfilMasyarakat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $profil = $user->profilMasyarakat ?: new ProfilMasyarakat;

        return view('masyarakat.profil.index', compact('user', 'profil'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'alamat' => ['nullable', 'string', 'max:500'],
            'rt' => ['nullable', 'string', 'max:5'],
            'rw' => ['nullable', 'string', 'max:5'],
            'kelurahan' => ['nullable', 'string', 'max:100'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'password_baru' => ['nullable', 'confirmed', Password::min(6)],
        ]);

        $user->name = $request->name;
        $user->nomor_telepon = $request->nomor_telepon;
        $user->email = $request->email;

        if ($request->filled('password_baru')) {
            $user->password = Hash::make($request->password_baru);
        }

        $user->save();

        ProfilMasyarakat::updateOrCreate(
            ['user_id' => $user->id],
            [
                'nik' => $user->nik,
                'nama_lengkap' => $request->name,
                'nomor_telepon' => $request->nomor_telepon,
                'email' => $request->email,
                'alamat' => $request->alamat,
                'rt' => $request->rt,
                'rw' => $request->rw,
                'kelurahan' => $request->kelurahan,
                'kecamatan' => $request->kecamatan,
            ]
        );

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }
}
