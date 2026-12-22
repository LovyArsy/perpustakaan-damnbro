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
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->string('id_peminjaman', 10)->primary();
            $table->string('id_pengguna', 10);
            $table->date('tanggal_pinjam');
            $table->date('tanggal_harus_kembali');
            $table->date('tanggal_kembali')->nullable(); // NULL = belum dikembalikan

            $table->foreign('id_pengguna', 'fk_peminjaman_pengguna')
                ->references('id_pengguna')->on('pengguna')
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->index('tanggal_pinjam', 'idx_peminjaman_tanggal_pinjam');
        });

        DB::statement("ALTER TABLE peminjaman
            ADD CONSTRAINT chk_peminjaman_jatuh_tempo CHECK (tanggal_harus_kembali >= tanggal_pinjam),
            ADD CONSTRAINT chk_peminjaman_kembali     CHECK (tanggal_kembali IS NULL OR tanggal_kembali >= tanggal_pinjam)");
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
