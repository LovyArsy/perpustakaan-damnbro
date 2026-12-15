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
        Schema::create('peminjaman_detail', function (Blueprint $table) {
            $table->string('id_detail', 10)->primary();
            $table->string('id_peminjaman', 10);
            $table->string('kode_eksemplar', 20);
            $table->string('kondisi_saat_pinjam', 50);
            $table->string('kondisi_saat_kembali', 50)->nullable();

            $table->foreign('id_peminjaman', 'fk_detail_peminjaman')
                ->references('id_peminjaman')->on('peminjaman')
                ->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('kode_eksemplar', 'fk_detail_eksemplar')
                ->references('kode_eksemplar')->on('eksemplar_buku')
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->unique(['id_peminjaman', 'kode_eksemplar'], 'uq_detail_peminjaman_eksemplar');
        });

        DB::statement("ALTER TABLE peminjaman_detail
            ADD CONSTRAINT chk_detail_kondisi_pinjam  CHECK (kondisi_saat_pinjam IN ('Baik','Cukup','Rusak Ringan','Rusak Berat')),
            ADD CONSTRAINT chk_detail_kondisi_kembali CHECK (kondisi_saat_kembali IS NULL OR kondisi_saat_kembali IN ('Baik','Cukup','Rusak Ringan','Rusak Berat'))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman_detail_');
    }
};
