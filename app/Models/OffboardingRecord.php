<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OffboardingRecord extends Model
{
    protected $fillable = [
        'karyawanstaff_id',
        'karyawan_id',
        'tanggal_pengajuan',
        'tanggal_kerja_terakhir',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengajuan' => 'date',
            'tanggal_kerja_terakhir' => 'date',
        ];
    }

    public function karyawanstaff(): BelongsTo
    {
        return $this->belongsTo(Karyawanstaff::class);
    }

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class);
    }
}
