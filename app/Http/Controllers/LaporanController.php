<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    private const NAMA_BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    public function index(Request $request)
    {
        $data = $request->validate([
            'tahun' => ['nullable', 'integer', 'between:2021,' . date('Y')],
        ]);
        $tahun = (int) ($data['tahun'] ?? date('Y'));
        $dari = "{$tahun}-01-01";
        $sampai = "{$tahun}-12-31";

        // 1. Total peminjaman per bulan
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
            $perBulan[] = (int) ($hasil[$b] ?? 0); // bulan tanpa data = 0
        }

        // 2. Top 10 buku paling sering dipinjam pada tahun itu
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

        return view('laporan.index', [
            'tahun'      => $tahun,
            'labelBulan' => self::NAMA_BULAN,
            'perBulan'   => $perBulan,
            'total'      => array_sum($perBulan),
            'topBuku'    => $topBuku,
            'waktuBulan' => $waktuBulan,
            'waktuTop'   => $waktuTop,
        ]);
    }
}
