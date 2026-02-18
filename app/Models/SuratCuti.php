<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratCuti extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'nim',
        'no_hp',
        'email',
        'departemen',
        'strata',
        'program_studi',
        'semester',
        // waktu_cuti
        'tahun_akademik_cuti',
        'semester_cuti',
        'alasan_cuti',
        'file_pengajuan',
        'file_pengantarDept',
        'file_suKet',
        'status',
        'catatan',
    ];

    
}
