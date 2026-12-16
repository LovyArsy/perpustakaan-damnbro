<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EksemplarBuku extends Model
{
    protected $table = 'eksemplar_buku';
    protected $primaryKey = 'kode_eksemplar';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'kode_eksemplar', 'isbn', 'kondisi_eksemplar', 'status_eksemplar',
        'tanggal_pengadaan', 'sumber_pengadaan',
    ];

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class, 'isbn', 'isbn');
    }
}
