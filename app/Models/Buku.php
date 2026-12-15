<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';
    protected $primaryKey = 'isbn';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'isbn', 'judul', 'tahun_terbit', 'jumlah_halaman', 'format_buku', 'durasi_akses_digital',
    ];
}
