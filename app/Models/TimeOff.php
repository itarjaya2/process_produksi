<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeOff extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_berakhir' => 'date',
    ];

    public const JENIS = [
        'I' => 'Izin',
        'IK' => 'Izin Khusus',
        'C' => 'Cuti',
        'CK' => 'Cuti Khusus',
        'S' => 'Sakit',
        'SKD' => 'Sakit dengan keterangan dokter',
        'TELAT' => 'Terlambat',
        'DL' => 'Dinas Luar',
    ];

    public const STATUS = [
        'Waiting' => 'Waiting',
        'Waiting List' => 'Waiting List',
        'Approve' => 'Approve',
        'Revisi' => 'Revision',
        'Declined' => 'Decline',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function karyawanstaff()
    {
        return $this->belongsTo(Karyawanstaff::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getPemohonAttribute()
    {
        return $this->karyawan ?? $this->karyawanstaff;
    }
}