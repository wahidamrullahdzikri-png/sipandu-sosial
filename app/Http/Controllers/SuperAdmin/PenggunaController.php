<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AdminDinsos;
use App\Models\AdminPuskesos;
use App\Models\AktivitasLog;
use App\Models\DesaKelurahan;
use App\Models\ProfilMasyarakat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PenggunaController extends Controller
{
    /**
     * Tampilkan daftar seluruh pengguna sistem dengan filter dan pencarian.
     */
    public function index(Request $request)
    {
        $query = User::with(['adminPuskesos.desaKelurahan', 'adminDinsos']);

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'aktif');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $penggunas = $query->latest()->paginate(12)->withQueryString();

        $roleCounts = [
            'total' => User::count(),
            'masyarakat' => User::where('role', 'masyarakat')->count(),
            'puskesos' => User::where('role', 'puskesos')->count(),
            'dinsos' => User::where('role', 'dinsos')->count(),
            'superadmin' => User::where('role', 'superadmin')->count(),
        ];

        return view('superadmin.pengguna.index', compact('penggunas', 'roleCounts'));
    }

    /**
     * Tampilkan form pembuatan pengguna baru.
     */
    public function create()
    {
        $desas = DesaKelurahan::where('is_active', true)->orderBy('nama_desa')->get();

        return view('superadmin.pengguna.create', compact('desas'));
    }

    /**
     * Simpan pengguna baru.
     */
    public function store(Request $request)
    {
        $rules = [
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'min:4', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::min(6)],
            'nomor_telepon' => ['nullable', 'string', 'max:20'],
            'role' => ['required', 'in:masyarakat,puskesos,dinsos,superadmin'],
            'nik' => ['nullable', 'digits:16', 'unique:users,nik'],
        ];

        if ($request->role === 'puskesos') {
            $rules['desa_kelurahan_id'] = ['required', 'exists:desa_kelurahans,id'];
            $rules['jabatan_puskesos'] = ['nullable', 'string', 'max:100'];
        }

        if ($request->role === 'dinsos') {
            $rules['nip_dinsos'] = ['nullable', 'string', 'max:50'];
            $rules['jabatan_dinsos'] = ['nullable', 'string', 'max:150'];
        }

        $request->validate($rules, [
            'username.unique' => 'Username sudah digunakan oleh akun lain.',
            'nik.digits' => 'NIK harus 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar.',
            'desa_kelurahan_id.required' => 'Pilih Desa/Kelurahan penugasan untuk Admin Puskesos.',
        ]);

        DB::beginTransaction();

        try {
            $user = User::create([
                'name' => $request->name,
                'username' => strtolower($request->username),
                'email' => $request->email ?: null,
                'password' => $request->password,
                'nomor_telepon' => $request->nomor_telepon,
                'role' => $request->role,
                'nik' => $request->nik ?: null,
                'is_active' => $request->boolean('is_active', true),
            ]);

            if ($request->role === 'puskesos') {
                AdminPuskesos::create([
                    'user_id' => $user->id,
                    'desa_kelurahan_id' => $request->desa_kelurahan_id,
                    'nama_lengkap' => $user->name,
                    'jabatan' => $request->jabatan_puskesos ?: 'Admin Puskesos',
                    'nomor_hp' => $user->nomor_telepon,
                ]);
            } elseif ($request->role === 'dinsos') {
                AdminDinsos::create([
                    'user_id' => $user->id,
                    'nama_lengkap' => $user->name,
                    'jabatan' => $request->jabatan_dinsos ?: 'Staf Dinas Sosial',
                    'nip' => $request->nip_dinsos,
                    'nomor_hp' => $user->nomor_telepon,
                ]);
            } elseif ($request->role === 'masyarakat') {
                ProfilMasyarakat::create([
                    'user_id' => $user->id,
                    'nik' => $user->nik,
                    'nama_lengkap' => $user->name,
                    'nomor_telepon' => $user->nomor_telepon,
                    'email' => $user->email,
                ]);
            }

            AktivitasLog::catat(
                aksi: 'tambah_pengguna',
                keterangan: "Super Admin menambahkan pengguna baru: {$user->name} ({$user->username}) role {$user->role}.",
                model: $user
            );

            DB::commit();

            return redirect()->route('superadmin.pengguna.index')
                ->with('success', "Pengguna {$user->name} ({$user->role}) berhasil ditambahkan!");

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->with('error', 'Gagal menambahkan pengguna: '.$e->getMessage());
        }
    }

    /**
     * Tampilkan form edit pengguna.
     */
    public function edit(int $id)
    {
        $pengguna = User::with(['adminPuskesos', 'adminDinsos'])->findOrFail($id);
        $desas = DesaKelurahan::where('is_active', true)->orderBy('nama_desa')->get();

        return view('superadmin.pengguna.edit', compact('pengguna', 'desas'));
    }

    /**
     * Update data pengguna.
     */
    public function update(Request $request, int $id)
    {
        $user = User::findOrFail($id);

        $rules = [
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'min:4', 'max:50', 'alpha_dash', 'unique:users,username,'.$user->id],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'nomor_telepon' => ['nullable', 'string', 'max:20'],
            'nik' => ['nullable', 'digits:16', 'unique:users,nik,'.$user->id],
            'password' => ['nullable', Password::min(6)],
        ];

        if ($user->role === 'puskesos') {
            $rules['desa_kelurahan_id'] = ['required', 'exists:desa_kelurahans,id'];
        }

        $request->validate($rules);

        DB::beginTransaction();

        try {
            $user->name = $request->name;
            $user->username = strtolower($request->username);
            $user->email = $request->email ?: null;
            $user->nomor_telepon = $request->nomor_telepon;
            $user->nik = $request->nik ?: null;

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            if ($request->has('is_active')) {
                // Jangan izinkan deaktifasi akun sendiri
                if ($user->id !== auth()->id()) {
                    $user->is_active = $request->boolean('is_active');
                }
            }

            $user->save();

            // Update role specific data
            if ($user->role === 'puskesos') {
                AdminPuskesos::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'desa_kelurahan_id' => $request->desa_kelurahan_id,
                        'nama_lengkap' => $user->name,
                        'jabatan' => $request->jabatan_puskesos ?: 'Admin Puskesos',
                        'nomor_hp' => $user->nomor_telepon,
                    ]
                );
            } elseif ($user->role === 'dinsos') {
                AdminDinsos::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'nama_lengkap' => $user->name,
                        'jabatan' => $request->jabatan_dinsos ?: 'Staf Dinas Sosial',
                        'nip' => $request->nip_dinsos,
                        'nomor_hp' => $user->nomor_telepon,
                    ]
                );
            }

            AktivitasLog::catat(
                aksi: 'ubah_pengguna',
                keterangan: "Super Admin memperbarui data pengguna: {$user->name} ({$user->username}).",
                model: $user
            );

            DB::commit();

            return redirect()->route('superadmin.pengguna.index')
                ->with('success', "Data pengguna {$user->name} berhasil diperbarui!");

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->with('error', 'Gagal memperbarui pengguna: '.$e->getMessage());
        }
    }

    /**
     * Toggle status aktif/non-aktif akun pengguna.
     */
    public function toggleStatus(int $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri!');
        }

        $user->is_active = ! $user->is_active;
        $user->save();

        $statusText = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        AktivitasLog::catat(
            aksi: 'toggle_status_pengguna',
            keterangan: "Akun pengguna {$user->name} ({$user->username}) telah {$statusText}.",
            model: $user
        );

        return back()->with('success', "Akun {$user->name} berhasil {$statusText}!");
    }

    /**
     * Hapus pengguna sistem.
     */
    public function destroy(int $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri!');
        }

        $userName = $user->name;

        DB::beginTransaction();

        try {
            // Hapus relasi profile/admin
            if ($user->role === 'puskesos') {
                AdminPuskesos::where('user_id', $user->id)->delete();
            } elseif ($user->role === 'dinsos') {
                AdminDinsos::where('user_id', $user->id)->delete();
            } elseif ($user->role === 'masyarakat') {
                ProfilMasyarakat::where('user_id', $user->id)->delete();
            }

            $user->delete();

            AktivitasLog::catat(
                aksi: 'hapus_pengguna',
                keterangan: "Pengguna {$userName} (ID: {$id}) dihapus oleh Super Admin."
            );

            DB::commit();

            return redirect()->route('superadmin.pengguna.index')
                ->with('success', "Pengguna {$userName} berhasil dihapus.");

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal menghapus pengguna (kemungkinan memiliki riwayat pengajuan): '.$e->getMessage());
        }
    }
}
