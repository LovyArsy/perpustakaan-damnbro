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
        Schema::create('eksemplar_buku', function (Blueprint $table) {
            $table->string('kode_eksemplar', 20)->primary();
            $table->string('isbn', 20);
            $table->string('kondisi_eksemplar', 50)->default('Baik');
            $table->string('status_eksemplar', 50)->default('Tersedia');
            $table->date('tanggal_pengadaan');
            $table->string('sumber_pengadaan', 100)->nullable();

            $table->foreign('isbn', 'fk_eksemplar_buku')
                ->references('isbn')->on('buku')
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->index('status_eksemplar', 'idx_eksemplar_status');
        });

        DB::statement("ALTER TABLE eksemplar_buku
            ADD CONSTRAINT chk_eksemplar_kondisi CHECK (kondisi_eksemplar IN ('Baik','Cukup','Rusak Ringan','Rusak Berat')),
            ADD CONSTRAINT chk_eksemplar_status  CHECK (status_eksemplar IN ('Tersedia','Dipinjam','Rusak','Hilang'))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eksemplar_buku');
    }
};
