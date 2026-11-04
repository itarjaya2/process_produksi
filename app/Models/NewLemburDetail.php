<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewLemburDetail extends Model
{
    use HasFactory;
    protected $table = 'new_lembur_details';
    protected $guarded = ['id'];

    // Relasi: Banyak Detail milik 1 Header
    public function header()
    {
        return $this->belongsTo(NewLembur::class, 'new_lembur_id');
    }
}
