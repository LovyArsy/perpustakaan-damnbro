<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Katalog untuk anggota: tanpa data pengadaan, hanya ringkasan ketersediaan
        DB::statement("
            CREATE OR REPLACE VIEW v_katalog AS
            SELECT b.isbn, b.judul, b.tahun_terbit, b.format_buku,
                   COUNT(e.kode_eksemplar)                    AS total_eksemplar,
                   COALESCE(SUM(e.status_eksemplar = 'Tersedia'), 0) AS tersedia
            FROM buku b
            LEFT JOIN eksemplar_buku e ON e.isbn = b.isbn
            GROUP BY b.isbn, b.judul, b.tahun_terbit, b.format_buku");

        // Data pengguna tanpa telepon, alamat, tanggal lahir; email disamarkan
        DB::statement("
            CREATE OR REPLACE VIEW v_pengguna_ringkas AS
            SELECT id_pengguna, nama_lengkap, jenis_pengguna, status_akun, batas_maximal, denda,
                   CONCAT(LEFT(email, 2), '***', SUBSTRING(email, LOCATE('@', email))) AS email_samaran
            FROM pengguna");

        // Ringkasan bulanan untuk manajemen: hanya angka, tanpa data pribadi
        DB::statement("
            CREATE OR REPLACE VIEW v_ringkasan_bulanan AS
            SELECT DATE_FORMAT(tanggal_pinjam, '%Y-%m') AS bulan,
                   COUNT(*)                     AS jumlah_peminjaman,
                   SUM(tanggal_kembali IS NULL) AS belum_kembali
            FROM peminjaman
            GROUP BY DATE_FORMAT(tanggal_pinjam, '%Y-%m')");
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_katalog, v_pengguna_ringkas, v_ringkasan_bulanan');
    }
};