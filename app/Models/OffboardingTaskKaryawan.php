<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OffboardingTaskKaryawan extends Model
{
    protected $table = 'offboarding_task_karyawan';

    protected $fillable = [
        'offboarding_task_id',
        'karyawanstaff_id',
        'karyawan_id',
        'status',
    ];

    public function offboardingTask(): BelongsTo
    {
        return $this->belongsTo(OffboardingTask::class);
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
