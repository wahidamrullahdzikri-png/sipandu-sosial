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
            'name' => ['required', 'string', 'max:150', 'regex:/^[\pL\s\.\'\-]+$/u'],
            'nomor_telepon' => ['required', 'string', 'regex:/^[0-9]+$/', 'min:10', 'max:15'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'alamat' => ['nullable', 'string', 'max:500'],
            'rt' => ['nullable', 'string', 'regex:/^[0-9]+$/', 'max:5'],
            'rw' => ['nullable', 'string', 'regex:/^[0-9]+$/', 'max:5'],
            'kelurahan' => ['nullable', 'string', 'max:100', 'regex:/^[\pL\s\.\'\-]+$/u'],
            'kecamatan' => ['nullable', 'string', 'max:100', 'regex:/^[\pL\s\.\'\-]+$/u'],
            'password_baru' => ['nullable', 'confirmed', Password::min(6)],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.regex' => 'Nama lengkap hanya boleh berisi huruf, spasi, dan tanda baca nama (tidak boleh mengandung angka).',
            'nomor_telepon.required' => 'Nomor telepon / WhatsApp wajib diisi.',
            'nomor_telepon.regex' => 'Nomor telepon / WhatsApp hanya boleh berisi angka.',
            'nomor_telepon.min' => 'Nomor telepon / WhatsApp minimal 10 digit angka.',
            'nomor_telepon.max' => 'Nomor telepon / WhatsApp maksimal 15 digit angka.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'rt.regex' => 'RT hanya boleh berisi angka.',
            'rw.regex' => 'RW hanya boleh berisi angka.',
            'kelurahan.regex' => 'Nama Desa/Kelurahan tidak boleh mengandung angka.',
            'kecamatan.regex' => 'Nama Kecamatan tidak boleh mengandung angka.',
            'password_baru.confirmed' => 'Konfirmasi kata sandi baru tidak sesuai.',
            'password_baru.min' => 'Kata sandi baru minimal 6 karakter.',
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
