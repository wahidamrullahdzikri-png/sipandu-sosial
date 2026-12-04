<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminDinsos extends Model
{
    protected $table = 'admin_dinsos';

    protected $fillable = [
        'user_id', 'nama_lengkap', 'jabatan', 'nip', 'nomor_hp',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
