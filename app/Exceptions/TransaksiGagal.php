<?php

namespace App\Exceptions;

use RuntimeException;

/** Dilempar saat aturan bisnis peminjaman dilanggar (batas pinjam, buku tidak tersedia, dll.) */
class TransaksiGagal extends RuntimeException
{
}
