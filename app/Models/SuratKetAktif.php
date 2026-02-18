<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratKetAktif extends Model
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
        'tahun_akademik_cuti',
        'semester_cuti',
        'alasan_cuti',
        'tanggal_lapor',
        'tahun_akademik_aktif',
        'semester_aktif',
        'file_pengantar',
        'file_surat_cuti',
        'file_bukti_spp',
        'surat_cuti_id',
    ];

    

}
