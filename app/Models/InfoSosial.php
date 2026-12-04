<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InfoSosial extends Model
{
    protected $table = 'info_sosials';

    protected $fillable = [
        'pengajuan_id',
        'status_dtsen',
        'keterangan_ekonomi',
        'keterangan_tambahan',
    ];

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }

    public function getDesilLabelAttribute(): string
    {
        if ($this->status_dtsen === 'belum_tahu') {
            return 'Belum Mengetahui Desil DTSEN';
        }

        $number = str_replace('desil_', '', $this->status_dtsen);

        return 'Desil '.$number.' ('.($number <= 5 ? 'Prioritas DTSEN 1-5' : 'DTSEN 6-10 / Kondisi Khusus').')';
    }

    public function isHighDesil(): bool
    {
        return in_array($this->status_dtsen, ['desil_6', 'desil_7', 'desil_8', 'desil_9', 'desil_10', 'belum_tahu']);
    }
}
