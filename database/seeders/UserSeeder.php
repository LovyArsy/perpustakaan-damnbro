<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Hash cukup dibuat sekali; bcrypt sengaja lambat
        $password = Hash::make('password123');
        $now = now();

        DB::table('users')->insert([
            ['name' => 'Admin Perpustakaan', 'email' => 'admin@perpus.test', 'password' => $password,
             'role' => 'admin', 'id_pengguna' => null, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Petugas Satu', 'email' => 'petugas1@perpus.test', 'password' => $password,
             'role' => 'petugas', 'id_pengguna' => null, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Petugas Dua', 'email' => 'petugas2@perpus.test', 'password' => $password,
             'role' => 'petugas', 'id_pengguna' => null, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 1.000 akun anggota dari pengguna yang Aktif (nanti dipakai juga untuk CSV JMeter)
        $anggota = DB::table('pengguna')->where('status_akun', 'Aktif')
            ->orderBy('id_pengguna')->limit(1000)
            ->get(['id_pengguna', 'nama_lengkap', 'email']);

        foreach ($anggota->chunk(500) as $potongan) {
            DB::table('users')->insert($potongan->map(fn ($p) => [
                'name' => $p->nama_lengkap, 'email' => $p->email, 'password' => $password,
                'role' => 'anggota', 'id_pengguna' => $p->id_pengguna,
                'created_at' => $now, 'updated_at' => $now,
            ])->all());
        }

        $this->command->info('users: 3 staf + ' . $anggota->count() . ' anggota');
    }
}
