<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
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

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    protected function changes(): Attribute
    {
        return Attribute::make(
            get: static function ($value): array {
                if (is_array($value)) {
                    return $value;
                }

                $decoded = json_decode((string) $value, true);
                if (is_string($decoded)) {
                    $decoded = json_decode($decoded, true);
                }

                return is_array($decoded) ? $decoded : [];
            },
            set: static function ($value): string {
                if (is_string($value)) {
                    $decoded = json_decode($value, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        return json_encode($decoded);
                    }
                }

                return json_encode($value ?? []);
            },
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
