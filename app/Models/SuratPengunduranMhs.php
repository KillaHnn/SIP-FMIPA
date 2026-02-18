<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratPengunduranMhs extends Model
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
        'thn_akademik_pengunduran',
        'tanggal_pengunduran',
        'tahun_terakhir_aktif',
        'file_ktm',
        'file_pengajuan',
        'file_pengantarDept',
    ];

    
}
