<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewLemburStaff extends Model
{
    use HasFactory;
    protected $table = 'new_lemburstaff';
    protected $guarded = ['id'];
    protected $casts = ['is_hari_besar' => 'boolean'];

    // Relasi: 1 Header Staff punya banyak Detail Staff
    public function details()
    {
        return $this->hasMany(NewLemburStaffDetail::class, 'new_lemburstaff_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
