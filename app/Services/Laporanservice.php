<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class LaporanService
{
    public const NAMA_BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    public function hitung(int $tahun): array
    {
        $dari = "{$tahun}-01-01";
        $sampai = "{$tahun}-12-31";

        $t = microtime(true);
        $hasil = DB::table('peminjaman')
            ->selectRaw('MONTH(tanggal_pinjam) AS bulan, COUNT(*) AS jumlah')
            ->whereBetween('tanggal_pinjam', [$dari, $sampai])
            ->groupByRaw('MONTH(tanggal_pinjam)')
            ->pluck('jumlah', 'bulan')
            ->all();
        $waktuBulan = round((microtime(true) - $t) * 1000, 1);

        $perBulan = [];
        for ($b = 1; $b <= 12; $b++) {
            $perBulan[] = (int) ($hasil[$b] ?? 0);
        }

        $t = microtime(true);
        $topBuku = DB::table('peminjaman as p')
            ->join('peminjaman_detail as d', 'd.id_peminjaman', '=', 'p.id_peminjaman')
            ->join('eksemplar_buku as e', 'e.kode_eksemplar', '=', 'd.kode_eksemplar')
            ->join('buku as b', 'b.isbn', '=', 'e.isbn')
            ->whereBetween('p.tanggal_pinjam', [$dari, $sampai])
            ->groupBy('b.isbn', 'b.judul')
            ->selectRaw('b.isbn, b.judul, COUNT(*) AS jumlah')
            ->orderByDesc('jumlah')
            ->orderBy('b.isbn')
            ->limit(10)
            ->get();
        $waktuTop = round((microtime(true) - $t) * 1000, 1);

        return [
            'per_bulan'   => $perBulan,
            'total'       => array_sum($perBulan),
            'top_buku'    => $topBuku,
            'waktu_bulan' => $waktuBulan,
            'waktu_top'   => $waktuTop,
        ];
    }
}
