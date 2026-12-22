<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengguna extends Model
{
    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_pengguna', 'jenis_pengguna', 'nama_lengkap', 'email', 'no_telepon',
        'alamat_lengkap', 'tanggal_lahir', 'batas_maximal', 'denda', 'status_akun',
    ];

    protected function casts(): array
    {
        return [
            'no_telepon'    => 'encrypted', // otomatis dekripsi saat dibaca, enkripsi saat disimpan
            'tanggal_lahir' => 'date',
        ];
    }
}
