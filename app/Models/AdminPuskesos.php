<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminPuskesos extends Model
{
    protected $table = 'admin_puskesos';

    protected $fillable = [
        'user_id', 'desa_kelurahan_id', 'nama_lengkap',
        'jabatan', 'nomor_hp',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function desaKelurahan()
    {
        return $this->belongsTo(DesaKelurahan::class);
    }
}
