<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratKeterangan extends Model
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
        'tahun_akademik',
        'semester',
        'keperluan_surat',
        'file_ktm',
        'file_spp',
        'status',
        'catatan',
    ];

    
}
