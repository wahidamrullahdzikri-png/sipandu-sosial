<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ProfilMasyarakat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Tampilkan halaman registrasi masyarakat.
     */
    public function showRegistrationForm()
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->getDashboardRoute());
        }

        return view('auth.register');
    }

    /**
     * Proses registrasi akun masyarakat.
     * Akun masyarakat dibuat oleh masyarakat sendiri.
     */
    public function register(Request $request)
    {
        $request->validate([
            'nik' => ['required', 'digits:16', 'unique:users,nik'],
            'name' => ['required', 'string', 'max:150', 'regex:/^[\pL\s\.\'\-]+$/u'],
            'username' => ['required', 'string', 'min:4', 'max:50', 'regex:/^[a-zA-Z0-9\s_-]+$/', 'unique:users,username'],
            'nomor_telepon' => ['required', 'string', 'regex:/^[0-9]+$/', 'min:10', 'max:15'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(6)],
            'alamat' => ['nullable', 'string', 'max:500'],
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar. Gunakan NIK lain atau login.',
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.regex' => 'Nama lengkap hanya boleh berisi huruf, spasi, dan tanda baca nama (tidak boleh mengandung angka).',
            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 4 karakter.',
            'username.regex' => 'Username hanya boleh mengandung huruf, angka, spasi, dan tanda hubung.',
            'username.unique' => 'Username sudah digunakan. Pilih username lain.',
            'nomor_telepon.required' => 'Nomor WhatsApp wajib diisi.',
            'nomor_telepon.regex' => 'Nomor WhatsApp hanya boleh berisi angka (tanpa huruf atau simbol).',
            'nomor_telepon.min' => 'Nomor WhatsApp minimal 10 digit angka.',
            'nomor_telepon.max' => 'Nomor WhatsApp maksimal 15 digit angka.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        DB::beginTransaction();

        try {
            $user = User::create([
                'nik' => $request->nik,
                'username' => strtolower($request->username),
                'name' => $request->name,
                'email' => $request->email ?: null,
                'password' => $request->password,
                'nomor_telepon' => $request->nomor_telepon,
                'role' => 'masyarakat',
                'is_active' => true,
            ]);

            ProfilMasyarakat::create([
                'user_id' => $user->id,
                'nik' => $request->nik,
                'nama_lengkap' => $request->name,
                'nomor_telepon' => $request->nomor_telepon,
                'email' => $request->email ?: null,
                'alamat' => $request->alamat,
            ]);

            DB::commit();

            return redirect()->route('login')
                ->with('success', 'Pendaftaran akun berhasil! Silakan masuk menggunakan NIK / Username dan kata sandi Anda.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Terjadi kesalahan saat mendaftarkan akun. Silakan coba lagi.')
                ->withInput($request->except('password', 'password_confirmation'));
        }
    }
}
