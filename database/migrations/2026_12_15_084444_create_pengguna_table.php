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
        Schema::create('pengguna', function (Blueprint $table) {
            $table->string('id_pengguna', 10)->primary();
            $table->string('jenis_pengguna', 20);
            $table->string('nama_lengkap', 100);
            $table->string('email', 100)->unique();
            $table->text('no_telepon')->nullable();
            $table->string('alamat_lengkap', 255)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->integer('batas_maximal')->default(3);
            $table->decimal('denda', 15, 2)->default(0);
            $table->string('status_akun', 20)->default('Aktif');

            $table->index(['jenis_pengguna', 'status_akun'], 'idx_pengguna_jenis_status');
        });

        DB::statement("ALTER TABLE pengguna
            ADD CONSTRAINT chk_pengguna_jenis  CHECK (jenis_pengguna IN ('Mahasiswa','Dosen','Umum')),
            ADD CONSTRAINT chk_pengguna_status CHECK (status_akun IN ('Aktif','Nonaktif','Diblokir')),
            ADD CONSTRAINT chk_pengguna_batas  CHECK (batas_maximal BETWEEN 0 AND 20),
            ADD CONSTRAINT chk_pengguna_denda  CHECK (denda >= 0)");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};
