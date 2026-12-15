<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->string('isbn', 20)->primary();
            $table->string('judul', 255);
            $table->year('tahun_terbit');
            $table->integer('jumlah_halaman');
            $table->string('format_buku', 50);
            $table->string('durasi_akses_digital', 50)->nullable(); // hanya untuk E-Book/Audiobook

            $table->index(['format_buku', 'tahun_terbit'], 'idx_buku_format_tahun');
        });

        DB::statement("ALTER TABLE buku
            ADD CONSTRAINT chk_buku_format  CHECK (format_buku IN ('Cetak','E-Book','Audiobook')),
            ADD CONSTRAINT chk_buku_halaman CHECK (jumlah_halaman > 0)");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
