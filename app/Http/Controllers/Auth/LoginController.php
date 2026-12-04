<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectToDashboard(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Proses login menggunakan username atau NIK + password.
     */
    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Username atau NIK wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginField = $request->input('login');
        $password = $request->input('password');

        // Coba login dengan username atau NIK
        $user = User::where('username', $loginField)
            ->orWhere('nik', $loginField)
            ->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'login' => 'Username/NIK atau password yang Anda masukkan salah.',
            ]);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'login' => 'Akun Anda telah dinonaktifkan. Hubungi administrator.',
            ]);
        }

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        return $this->redirectToDashboard($user);
    }

    /**
     * Arahkan pengguna ke dashboard sesuai role-nya.
     */
    private function redirectToDashboard(User $user)
    {
        $route = match ($user->role) {
            'puskesos' => 'puskesos.dashboard',
            'dinsos' => 'dinsos.dashboard',
            'superadmin' => 'superadmin.dashboard',
            default => 'masyarakat.dashboard',
        };

        return redirect()->route($route)
            ->with('success', 'Selamat datang, '.$user->name.'!');
    }
}
