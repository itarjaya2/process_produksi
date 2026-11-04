<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LemburActivityLog extends Model
{
    protected $table = 'lembur_activity_logs';

    protected $fillable = [
        'module',
        'header_id',
        'department',
        'employee_name',
        'event_type',
        'user_id',
        'changes',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'changes' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
