<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratMagang extends Model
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
        'jumlah_sks',
        'ipk',
        'lokasi_kegiatan',
        'jenis_kegiatan',
        'file_pengantarDept',
        'file_surat_persetujuan',
        'file_sptjm',
    ];

    
}
