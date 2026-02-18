<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratRekomendasiKampusMengajar extends Model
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
        'akreditasi_prodi',
        'file_pengantarDept',
        'file_surat_persetujuan',
        'file_sptjm',
        'file_transkrip_kumulatif',
        'file_keterangan_dokter'
    ];

    
}
