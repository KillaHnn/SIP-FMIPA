<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratPerpanjangMS extends Model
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
        'dosen_pembimbing',
        'tahun_akhir_perpanjang',
        'file_tabel',
        'status',
        'catatan'
    ];

    
}
