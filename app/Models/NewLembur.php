<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewLembur extends Model
{
    use HasFactory;
    protected $table = 'new_lembur';
    protected $guarded = ['id'];
    protected $casts = ['is_hari_besar' => 'boolean'];

    // Relasi: 1 Header punya banyak Detail
    public function details()
    {
        return $this->hasMany(NewLemburDetail::class, 'new_lembur_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
