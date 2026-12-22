<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EksemplarSeeder extends Seeder
{
    private const JUMLAH = 150_000;
    private const CHUNK  = 1000;

    public function run(): void
    {
        $mulai = microtime(true);

        // Hanya buku Cetak yang punya eksemplar fisik
        $bukuCetak = DB::table('buku')->where('format_buku', 'Cetak')
            ->pluck('tahun_terbit', 'isbn')->all();
        $isbn = array_keys($bukuCetak);
        shuffle($isbn);
        $n = count($isbn);
        $sekarang = time();
        $batch = [];

        for ($i = 1; $i <= self::JUMLAH; $i++) {
            // Buku populer punya lebih banyak eksemplar (distribusi tidak merata)
            $pilih = $isbn[min($n - 1, (int) ($n * $this->r() ** 2))];
            $tahunAwal = max((int) $bukuCetak[$pilih], 2000);

            $kondisi = $this->acak(['Baik' => 75, 'Cukup' => 18, 'Rusak Ringan' => 5, 'Rusak Berat' => 2]);
            $status = match (true) {
                $kondisi === 'Rusak Berat' => 'Rusak',
                $this->r() < 0.02          => 'Hilang',
                default                    => 'Tersedia', // 'Dipinjam' diatur oleh PeminjamanSeeder
            };

            $batch[] = [
                'kode_eksemplar'    => sprintf('EKS%07d', $i),
                'isbn'              => (string) $pilih,
                'kondisi_eksemplar' => $kondisi,
                'status_eksemplar'  => $status,
                'tanggal_pengadaan' => date('Y-m-d', mt_rand(strtotime("$tahunAwal-01-01"), $sekarang)),
                'sumber_pengadaan'  => $this->acak(['Pembelian' => 60, 'Hibah' => 20,
                    'Sumbangan Alumni' => 10, 'Pengadaan Pemerintah' => 10]),
            ];

            if (count($batch) === self::CHUNK) {
                DB::table('eksemplar_buku')->insert($batch);
                $batch = [];
            }
        }
        if ($batch) {
            DB::table('eksemplar_buku')->insert($batch);
        }

        $this->command->info('eksemplar_buku: ' . self::JUMLAH . ' baris, ' . round(microtime(true) - $mulai, 2) . ' detik');
    }

    private function r(): float
    {
        return mt_rand() / (mt_getrandmax() + 1);
    }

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
