<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    use HasFactory;

    /**
     * Wajib: Beritahu model nama tabel yang benar.
     */
    protected $table = 'pengumumans'; // <-- PASTIKAN BARIS INI ADA

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'judul',
        'isi',
        'tanggal_publikasi',
    ];
}

