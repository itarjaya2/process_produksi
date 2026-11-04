<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewLemburStaffDetail extends Model
{
    protected $table = 'new_lemburstaff_details';
    protected $guarded = ['id'];

    // Relasi: Banyak Detail Staff milik 1 Header Staff
    public function header()
    {
        return $this->belongsTo(NewLemburStaff::class, 'new_lemburstaff_id');
    }
}
