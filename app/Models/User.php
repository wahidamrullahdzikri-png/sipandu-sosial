<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nik',
        'username',
        'name',
        'email',
        'password',
        'nomor_telepon',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // ─── Role Helpers ────────────────────────────────────────────

    public function isMasyarakat(): bool
    {
        return $this->role === 'masyarakat';
    }

    public function isPuskesos(): bool
    {
        return $this->role === 'puskesos';
    }

    public function isDinsos(): bool
    {
        return $this->role === 'dinsos';
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function getDashboardRoute(): string
    {
        return match ($this->role) {
            'puskesos' => 'puskesos.dashboard',
            'dinsos' => 'dinsos.dashboard',
            'superadmin' => 'superadmin.dashboard',
            default => 'masyarakat.dashboard',
        };
    }

    public function getRoleLabel(): string
    {
        return match ($this->role) {
            'masyarakat' => 'Masyarakat',
            'puskesos' => 'Admin Puskesos',
            'dinsos' => 'Admin Dinas Sosial',
            'superadmin' => 'Super Admin',
            default => 'Pengguna',
        };
    }

    // ─── Relationships ────────────────────────────────────────────

    public function profilMasyarakat()
    {
        return $this->hasOne(ProfilMasyarakat::class);
    }

    public function adminPuskesos()
    {
        return $this->hasOne(AdminPuskesos::class);
    }

    public function adminDinsos()
    {
        return $this->hasOne(AdminDinsos::class);
    }

    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class);
    }
}
