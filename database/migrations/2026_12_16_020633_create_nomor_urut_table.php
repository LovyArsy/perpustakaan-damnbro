<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nomor_urut', function (Blueprint $table) {
            $table->string('nama', 30)->primary();
            $table->unsignedBigInteger('nilai');
        });

        // Mulai dari nomor terakhir yang sudah ada (hasil seeder)
        DB::statement("INSERT INTO nomor_urut (nama, nilai)
            SELECT 'peminjaman', COALESCE(CAST(SUBSTRING(MAX(id_peminjaman), 4) AS UNSIGNED), 0) FROM peminjaman
            UNION ALL
            SELECT 'detail', COALESCE(CAST(SUBSTRING(MAX(id_detail), 4) AS UNSIGNED), 0) FROM peminjaman_detail");
    }

    public function down(): void
    {
        Schema::dropIfExists('nomor_urut');
    }
};
