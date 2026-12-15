<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('anggota')->after('password');
            $table->string('id_pengguna', 10)->nullable()->unique()->after('role');

            $table->foreign('id_pengguna', 'fk_users_pengguna')
                ->references('id_pengguna')->on('pengguna')
                ->cascadeOnUpdate()->nullOnDelete();
        });

        DB::statement("ALTER TABLE users ADD CONSTRAINT chk_users_role
            CHECK (role IN ('admin', 'petugas', 'anggota'))");
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE users DROP CHECK chk_users_role');
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign('fk_users_pengguna');
            $table->dropUnique(['id_pengguna']);
            $table->dropColumn(['role', 'id_pengguna']);
        });
    }
};
