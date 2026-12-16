<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PeminjamanDetail extends Model
{
    protected $table = 'peminjaman_detail';
    protected $primaryKey = 'id_detail';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_detail', 'id_peminjaman', 'kode_eksemplar', 'kondisi_saat_pinjam', 'kondisi_saat_kembali',
    ];

    public function eksemplar(): BelongsTo
    {
        return $this->belongsTo(EksemplarBuku::class, 'kode_eksemplar', 'kode_eksemplar');
    }
}
