<?php

namespace Database\Seeders;

use App\Models\AdminDinsos;
use App\Models\AdminPuskesos;
use App\Models\DesaKelurahan;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ─── 1. Buat Desa Contoh ──────────────────────────────────
        $desa = DesaKelurahan::firstOrCreate(
            ['kode_desa' => '3209010001'],
            [
                'nama_desa' => 'Suranenggala Kidul',
                'kecamatan' => 'Suranenggala',
                'kabupaten' => 'Cirebon',
                'provinsi' => 'Jawa Barat',
                'alamat_kantor' => 'Jl. Raya Suranenggala No. 1',
                'nama_kuwu_lurah' => 'H. Ahmad Supardi',
                'jabatan_pejabat' => 'Kuwu',
                'is_active' => true,
            ]
        );

        // ─── 2. Admin Puskesos ─────────────────────────────────────
        $userPuskesos = User::firstOrCreate(
            ['username' => 'puskesos'],
            [
                'name' => 'Admin Puskesos Suranenggala',
                'email' => 'puskesos@sipandu.test',
                'password' => 'admin123',
                'nomor_telepon' => '081234567890',
                'role' => 'puskesos',
                'is_active' => true,
            ]
        );

        AdminPuskesos::firstOrCreate(
            ['user_id' => $userPuskesos->id],
            [
                'desa_kelurahan_id' => $desa->id,
                'nama_lengkap' => 'Admin Puskesos Suranenggala',
                'jabatan' => 'Admin Puskesos',
                'nomor_hp' => '081234567890',
            ]
        );

        // ─── 3. Admin Dinas Sosial ─────────────────────────────────
        $userDinsos = User::firstOrCreate(
            ['username' => 'dinsos'],
            [
                'name' => 'Admin Dinas Sosial',
                'email' => 'dinsos@sipandu.test',
                'password' => 'admin123',
                'nomor_telepon' => '081234567891',
                'role' => 'dinsos',
                'is_active' => true,
            ]
        );

        AdminDinsos::firstOrCreate(
            ['user_id' => $userDinsos->id],
            [
                'nama_lengkap' => 'Admin Dinas Sosial Kab. Cirebon',
                'jabatan' => 'Staf Bidang Perlindungan dan Jaminan Sosial',
                'nip' => '197001012000011001',
                'nomor_hp' => '081234567891',
            ]
        );

        // ─── 4. Super Admin ────────────────────────────────────────
        User::firstOrCreate(
            ['username' => 'superadmin'],
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@sipandu.test',
                'password' => 'admin123',
                'nomor_telepon' => '081234567892',
                'role' => 'superadmin',
                'is_active' => true,
            ]
        );

        $this->command->info('');
        $this->command->info('═══════════════════════════════════════════');
        $this->command->info('  Akun berhasil dibuat:');
        $this->command->info('───────────────────────────────────────────');
        $this->command->info('  Puskesos   → username: puskesos   / admin123');
        $this->command->info('  Dinsos     → username: dinsos     / admin123');
        $this->command->info('  SuperAdmin → username: superadmin / admin123');
        $this->command->info('═══════════════════════════════════════════');
    }
}
