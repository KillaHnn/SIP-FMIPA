<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WelcomeContent extends Model
{
    use HasFactory;

    protected $fillable = [
        'Judul',
        'deskripsi',
        'jadwal_hari',
        'jadwal_jam',
    ];
}
