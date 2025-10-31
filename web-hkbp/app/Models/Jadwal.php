<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwal_ibadah';
    
    protected $fillable = [
        'tanggal',
        'waktu',
        'tempat',
        'pengkhotbah',  // 👈 TAMBAHKAN INI
        'keterangan',
    ];
}