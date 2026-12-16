<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PeminjamanSeeder extends Seeder
{
    private const JUMLAH = 1_000_000;
    private const CHUNK  = 1000;
    private const MULAI  = '2021-01-01';

    public function run(): void
    {
        ini_set('memory_limit', '1024M');
        $mulai = microtime(true);

        // 1. Ambil data induk
        $jenisPengguna = DB::table('pengguna')->pluck('jenis_pengguna', 'id_pengguna')->all();
        $idPengguna = array_keys($jenisPengguna);
        shuffle($idPengguna);
        $nPengguna = count($idPengguna);

        $semuaEksemplar = DB::table('eksemplar_buku')->pluck('kode_eksemplar')->all();
        $nEksemplar = count($semuaEksemplar);
        $tersedia = DB::table('eksemplar_buku')->where('status_eksemplar', 'Tersedia')
            ->pluck('kode_eksemplar')->all();
        shuffle($tersedia);

        // 2. Bagi 1 juta peminjaman ke tiap hari: tren naik per tahun,
        //    ramai saat semester, sepi saat libur dan akhir pekan
        $hariAwal  = intdiv(strtotime(self::MULAI . ' UTC'), 86400);
        $hariIni   = intdiv(strtotime(date('Y-m-d') . ' UTC'), 86400);
        $hariAkhir = $hariIni - 1;

        $faktorBulan = [1 => 0.8, 1.1, 1.2, 1.15, 1.1, 0.9, 0.6, 0.7, 1.2, 1.25, 1.2, 0.7];
        $faktorTahun = [2021 => 0.7, 2022 => 0.9, 2023 => 1.0, 2024 => 1.1, 2025 => 1.2, 2026 => 1.3];
        $faktorHari  = [0 => 0.3, 1 => 1.0, 1.0, 1.0, 1.0, 1.0, 6 => 0.6]; // 0 = Minggu

        $bobot = [];
        for ($d = $hariAwal; $d <= $hariAkhir; $d++) {
            $ts = $d * 86400;
            $bobot[$d] = ($faktorTahun[(int) gmdate('Y', $ts)] ?? 1.3)
                * $faktorBulan[(int) gmdate('n', $ts)]
                * $faktorHari[(int) gmdate('w', $ts)];
        }
        $totalBobot = array_sum($bobot);
        $perHari = [];
        foreach ($bobot as $d => $w) {
            $perHari[$d] = (int) floor(self::JUMLAH * $w / $totalBobot);
        }
        $daftarHari = array_keys($perHari);
        for ($sisa = self::JUMLAH - array_sum($perHari); $sisa > 0; $sisa--) {
            $perHari[$daftarHari[array_rand($daftarHari)]]++;
        }

        // 3. Buat peminjaman secara kronologis (ID urut sesuai tanggal)
        $lamaPinjam = ['Mahasiswa' => 14, 'Dosen' => 30, 'Umum' => 7];
        $batchPinjam = [];
        $batchDetail = [];
        $sedangDipinjam = [];
        $no = 0;
        $noDetail = 0;

        foreach ($perHari as $hari => $jumlah) {
            $tglPinjam = gmdate('Y-m-d', $hari * 86400);
            $umur = $hariIni - $hari; // berapa hari yang lalu

            for ($j = 0; $j < $jumlah; $j++) {
                $idPinjam = sprintf('PMJ%07d', ++$no);
                // Sebagian kecil pengguna sangat aktif meminjam
                $user = $idPengguna[min($nPengguna - 1, (int) ($nPengguna * $this->r() ** 2))];
                $lama = $lamaPinjam[$jenisPengguna[$user]];
                $jumlahBuku = (int) $this->acak(['1' => 60, '2' => 30, '3' => 10]);

                // Hanya peminjaman 60 hari terakhir yang mungkin belum kembali
                $belumKembali = $umur <= 60 && $this->r() < ($umur <= $lama ? 0.6 : 0.15);

                $kodeDipilih = [];
                if ($belumKembali && count($tersedia) >= $jumlahBuku) {
                    // Eksemplar yang sedang dipinjam diambil dari stok Tersedia, tidak dobel
                    for ($k = 0; $k < $jumlahBuku; $k++) {
                        $kodeDipilih[] = array_pop($tersedia);
                    }
                    array_push($sedangDipinjam, ...$kodeDipilih);
                } else {
                    $belumKembali = false;
                    while (count($kodeDipilih) < $jumlahBuku) {
                        $kode = $semuaEksemplar[mt_rand(0, $nEksemplar - 1)];
                        if (! in_array($kode, $kodeDipilih, true)) {
                            $kodeDipilih[] = $kode;
                        }
                    }
                }

                $tglKembali = null;
                if (! $belumKembali) {
                    // 80% tepat waktu, 20% terlambat 1-21 hari
                    $hariKembali = $this->r() < 0.2 ? mt_rand($lama + 1, $lama + 21) : mt_rand(1, $lama);
                    $tglKembali = gmdate('Y-m-d', ($hari + min($hariKembali, $umur)) * 86400);
                }

                $batchPinjam[] = [
                    'id_peminjaman'         => $idPinjam,
                    'id_pengguna'           => $user,
                    'tanggal_pinjam'        => $tglPinjam,
                    'tanggal_harus_kembali' => gmdate('Y-m-d', ($hari + $lama) * 86400),
                    'tanggal_kembali'       => $tglKembali,
                ];

                foreach ($kodeDipilih as $kode) {
                    $kondisi = $this->acak(['Baik' => 85, 'Cukup' => 12, 'Rusak Ringan' => 3]);
                    $batchDetail[] = [
                        'id_detail'            => sprintf('DTL%07d', ++$noDetail),
                        'id_peminjaman'        => $idPinjam,
                        'kode_eksemplar'       => $kode,
                        'kondisi_saat_pinjam'  => $kondisi,
                        'kondisi_saat_kembali' => $tglKembali === null ? null
                            : ($this->r() < 0.9 ? $kondisi : $this->turunkan($kondisi)),
                    ];
                }

                if (count($batchPinjam) === self::CHUNK) {
                    $this->simpan($batchPinjam, $batchDetail);
                }
                if ($no % 100_000 === 0) {
                    $this->command->info("  ... {$no} peminjaman");
                }
            }
        }
        $this->simpan($batchPinjam, $batchDetail);

        // 4. Eksemplar yang sedang dipinjam -> status 'Dipinjam'
        foreach (array_chunk($sedangDipinjam, 1000) as $potongan) {
            DB::table('eksemplar_buku')->whereIn('kode_eksemplar', $potongan)
                ->update(['status_eksemplar' => 'Dipinjam']);
        }

        // 5. Denda berjalan: Rp1.000 per hari keterlambatan untuk buku yang belum kembali
        DB::statement("
            UPDATE pengguna p
            JOIN (
                SELECT id_pengguna, SUM(DATEDIFF(CURDATE(), tanggal_harus_kembali)) * 1000 AS total
                FROM peminjaman
                WHERE tanggal_kembali IS NULL AND tanggal_harus_kembali < CURDATE()
                GROUP BY id_pengguna
            ) x ON x.id_pengguna = p.id_pengguna
            SET p.denda = x.total
        ");

        DB::table('nomor_urut')->updateOrInsert(['nama' => 'peminjaman'], ['nilai' => $no]);
        DB::table('nomor_urut')->updateOrInsert(['nama' => 'detail'], ['nilai' => $noDetail]);

        $this->command->info("peminjaman: {$no} baris, peminjaman_detail: {$noDetail} baris, "
            . round(microtime(true) - $mulai, 2) . ' detik');
    }

    /** Insert peminjaman dulu, baru detailnya (urutan FK) */
    private function simpan(array &$pinjam, array &$detail): void
    {
        if ($pinjam) {
            DB::table('peminjaman')->insert($pinjam);
        }
        foreach (array_chunk($detail, self::CHUNK) as $potongan) {
            DB::table('peminjaman_detail')->insert($potongan);
        }
        $pinjam = [];
        $detail = [];
    }

    private function turunkan(string $kondisi): string
    {
        return ['Baik' => 'Cukup', 'Cukup' => 'Rusak Ringan', 'Rusak Ringan' => 'Rusak Berat'][$kondisi];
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
            if ($r <= 0) return (string) $nilai;
        }
        return (string) array_key_first($bobot);
    }
}
