<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AktivitasLog extends Model
{
    public $timestamps = false;

    protected $table = 'aktivitas_logs';

    protected $fillable = [
        'user_id',
        'role',
        'aksi',
        'model_type',
        'model_id',
        'keterangan',
        'data_lama',
        'data_baru',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'data_lama' => 'array',
            'data_baru' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function catat(string $aksi, string $keterangan, ?Model $model = null, ?array $dataLama = null, ?array $dataBaru = null): self
    {
        $user = auth()->user();

        return self::create([
            'user_id' => $user?->id,
            'role' => $user?->role,
            'aksi' => $aksi,
            'model_type' => $model ? get_class($model) : null,
            'model_id' => $model?->id,
            'keterangan' => $keterangan,
            'data_lama' => $dataLama,
            'data_baru' => $dataBaru,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
        ]);
    }
}
