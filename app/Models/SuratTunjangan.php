<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratTunjangan extends Model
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
        'nama_ortu',
        'nip_nrp_ortu',
        'pangkat_golongan',
        'nama_instansi',
        'file_ktm',
        'file_spp',
        'status',
        'catatan',
    ];

    
}
