<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_log', function (Blueprint $table) {
            $table->id('id_log');
            $table->string('nama_tabel', 50);
            $table->string('aksi', 10);                  // INSERT / UPDATE / DELETE
            $table->string('id_data', 20);               // primary key baris yang berubah
            $table->json('data_lama')->nullable();
            $table->json('data_baru')->nullable();
            $table->string('pelaku', 150);               // user aplikasi, atau user MySQL
            $table->timestamp('waktu')->useCurrent();
            $table->index(['nama_tabel', 'waktu'], 'idx_audit_tabel_waktu');
        });

        // Pelaku: email user aplikasi (diisi Laravel lewat @app_user), kalau kosong pakai user MySQL
        $pelaku = "COALESCE(@app_user, CURRENT_USER())";

        DB::unprepared("
            CREATE TRIGGER trg_buku_update AFTER UPDATE ON buku FOR EACH ROW
            INSERT INTO audit_log (nama_tabel, aksi, id_data, data_lama, data_baru, pelaku)
            VALUES ('buku', 'UPDATE', OLD.isbn,
                JSON_OBJECT('judul', OLD.judul, 'tahun_terbit', OLD.tahun_terbit, 'format_buku', OLD.format_buku),
                JSON_OBJECT('judul', NEW.judul, 'tahun_terbit', NEW.tahun_terbit, 'format_buku', NEW.format_buku),
                {$pelaku})");

        DB::unprepared("
            CREATE TRIGGER trg_buku_delete AFTER DELETE ON buku FOR EACH ROW
            INSERT INTO audit_log (nama_tabel, aksi, id_data, data_lama, pelaku)
            VALUES ('buku', 'DELETE', OLD.isbn,
                JSON_OBJECT('judul', OLD.judul, 'tahun_terbit', OLD.tahun_terbit, 'format_buku', OLD.format_buku),
                {$pelaku})");

        DB::unprepared("
            CREATE TRIGGER trg_peminjaman_insert AFTER INSERT ON peminjaman FOR EACH ROW
            INSERT INTO audit_log (nama_tabel, aksi, id_data, data_baru, pelaku)
            VALUES ('peminjaman', 'INSERT', NEW.id_peminjaman,
                JSON_OBJECT('id_pengguna', NEW.id_pengguna, 'tanggal_pinjam', NEW.tanggal_pinjam,
                            'tanggal_harus_kembali', NEW.tanggal_harus_kembali),
                {$pelaku})");

        DB::unprepared("
            CREATE TRIGGER trg_peminjaman_update AFTER UPDATE ON peminjaman FOR EACH ROW
            INSERT INTO audit_log (nama_tabel, aksi, id_data, data_lama, data_baru, pelaku)
            VALUES ('peminjaman', 'UPDATE', OLD.id_peminjaman,
                JSON_OBJECT('tanggal_kembali', OLD.tanggal_kembali),
                JSON_OBJECT('tanggal_kembali', NEW.tanggal_kembali),
                {$pelaku})");

        DB::unprepared("
            CREATE TRIGGER trg_pengguna_update AFTER UPDATE ON pengguna FOR EACH ROW
            INSERT INTO audit_log (nama_tabel, aksi, id_data, data_lama, data_baru, pelaku)
            VALUES ('pengguna', 'UPDATE', OLD.id_pengguna,
                JSON_OBJECT('status_akun', OLD.status_akun, 'denda', OLD.denda, 'jenis_pengguna', OLD.jenis_pengguna),
                JSON_OBJECT('status_akun', NEW.status_akun, 'denda', NEW.denda, 'jenis_pengguna', NEW.jenis_pengguna),
                {$pelaku})");
    }

    public function down(): void
    {
        foreach (['trg_buku_update', 'trg_buku_delete', 'trg_peminjaman_insert',
                  'trg_peminjaman_update', 'trg_pengguna_update'] as $t) {
            DB::unprepared("DROP TRIGGER IF EXISTS {$t}");
        }
        Schema::dropIfExists('audit_log');
    }
};