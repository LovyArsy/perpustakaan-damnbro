<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BukuSeeder extends Seeder
{
    private const JUMLAH = 50_000;
    private const CHUNK  = 1000;

    private array $awal = ['Pengantar', 'Dasar-Dasar', 'Pemrograman', 'Manajemen', 'Analisis', 'Teori',
        'Metode', 'Panduan Praktis', 'Sejarah', 'Psikologi', 'Ekonomi', 'Hukum', 'Algoritma', 'Sistem',
        'Desain', 'Statistika', 'Filsafat', 'Kimia', 'Fisika', 'Biologi'];
    private array $topik = ['Basis Data', 'Jaringan Komputer', 'Keamanan Siber', 'Akuntansi',
        'Pemasaran Digital', 'Bisnis Modern', 'Pendidikan Karakter', 'Kecerdasan Buatan',
        'Web dengan Laravel', 'Pemerintahan Daerah', 'Lingkungan Hidup', 'Kesehatan Masyarakat',
        'Sastra Indonesia', 'Arsitektur', 'Aplikasi Android', 'Data Science', 'Komunikasi Massa',
        'Perbankan Syariah', 'Energi Terbarukan', 'Robotika'];
    private array $akhir = ['', '', '', ' Edisi Revisi', ' Jilid 1', ' Jilid 2', ' untuk Pemula', ' Tingkat Lanjut'];

    public function run(): void
    {
        $mulai = microtime(true);
        $batch = [];

        for ($i = 1; $i <= self::JUMLAH; $i++) {
            $format = $this->acak(['Cetak' => 60, 'E-Book' => 30, 'Audiobook' => 10]);

            $batch[] = [
                'isbn'                 => '978' . sprintf('%010d', $i),
                'judul'                => $this->awal[array_rand($this->awal)] . ' '
                                        . $this->topik[array_rand($this->topik)]
                                        . $this->akhir[array_rand($this->akhir)],
                // sqrt() membuat tahun terbit lebih banyak di tahun-tahun terbaru
                'tahun_terbit'         => 1990 + (int) floor(36.999 * sqrt($this->r())),
                'jumlah_halaman'       => mt_rand(80, 800),
                'format_buku'          => $format,
                'durasi_akses_digital' => $format === 'Cetak' ? null
                    : $this->acak(['7 hari' => 30, '14 hari' => 40, '30 hari' => 20, 'Selamanya' => 10]),
            ];

            if (count($batch) === self::CHUNK) {
                DB::table('buku')->insert($batch);
                $batch = [];
            }
        }
        if ($batch) {
            DB::table('buku')->insert($batch);
        }

        $this->command->info('buku: ' . self::JUMLAH . ' baris, ' . round(microtime(true) - $mulai, 2) . ' detik');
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
