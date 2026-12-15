<?php

namespace Database\Seeders;

use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PenggunaSeeder extends Seeder
{
    private const JUMLAH = 100_000;
    private const CHUNK  = 1000;   // jumlah baris per satu INSERT

    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $mulai = microtime(true);
        $batch = [];

        for ($i = 1; $i <= self::JUMLAH; $i++) {
            $jenis = $this->acak(['Mahasiswa' => 70, 'Dosen' => 10, 'Umum' => 20]);
            [$usiaMin, $usiaMax] = match ($jenis) {
                'Mahasiswa' => [18, 25],
                'Dosen'     => [27, 65],
                'Umum'      => [15, 70],
            };
            $nama = $faker->name();

            $batch[] = [
                'id_pengguna'    => sprintf('USR%06d', $i),
                'jenis_pengguna' => $jenis,
                'nama_lengkap'   => $nama,
                'email'          => Str::slug($nama, '.') . $i . '@' . $faker->freeEmailDomain(),
                'no_telepon'     => Crypt::encryptString('08' . $faker->numerify('##########')),
                'alamat_lengkap' => $faker->address(),
                'tanggal_lahir'  => $faker->dateTimeBetween("-{$usiaMax} years", "-{$usiaMin} years")->format('Y-m-d'),
                'batas_maximal'  => ['Mahasiswa' => 3, 'Dosen' => 10, 'Umum' => 2][$jenis],
                'denda'          => 0,
                'status_akun'    => $this->acak(['Aktif' => 85, 'Nonaktif' => 10, 'Diblokir' => 5]),
            ];

            if (count($batch) === self::CHUNK) {
                DB::table('pengguna')->insert($batch);
                $batch = [];
            }
        }
        if ($batch) {
            DB::table('pengguna')->insert($batch);
        }

        $this->command->info('pengguna: ' . self::JUMLAH . ' baris, '
            . round(microtime(true) - $mulai, 2) . ' detik');
    }

    /** Memilih nilai acak berdasarkan bobot, misal ['A' => 70, 'B' => 30] */
    private function acak(array $bobot): string
    {
        $r = mt_rand(1, array_sum($bobot));
        foreach ($bobot as $nilai => $b) {
            $r -= $b;
            if ($r <= 0) return $nilai;
        }
        return array_key_first($bobot);
    }
}
