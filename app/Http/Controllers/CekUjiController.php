<?php

namespace App\Http\Controllers;

use App\Exceptions\TransaksiGagal;
use App\Services\PeminjamanService;
use Illuminate\Support\Facades\DB;

class CekUjiController extends Controller
{
    public function index()
    {
        $mulai = microtime(true);

        // 1. Eksemplar di lebih dari satu peminjaman aktif (harus kosong)
        $dobel = DB::select("
            SELECT d.kode_eksemplar, COUNT(*) AS jumlah
            FROM peminjaman_detail d
            JOIN peminjaman p ON p.id_peminjaman = d.id_peminjaman
            WHERE p.tanggal_kembali IS NULL
            GROUP BY d.kode_eksemplar
            HAVING COUNT(*) > 1");

        // 2. Status eksemplar vs detail peminjaman aktif (harus sama)
        $eksemplarDipinjam = DB::table('eksemplar_buku')->where('status_eksemplar', 'Dipinjam')->count();
        $detailAktif = DB::table('peminjaman_detail as d')
            ->join('peminjaman as p', 'p.id_peminjaman', '=', 'd.id_peminjaman')
            ->whereNull('p.tanggal_kembali')
            ->count();

        // 3. Pengguna yang melebihi batas pinjam hari ini (harus kosong)
        $lewatBatas = DB::select("
            SELECT p.id_pengguna, COUNT(*) AS dipinjam, g.batas_maximal
            FROM peminjaman p
            JOIN peminjaman_detail d ON d.id_peminjaman = p.id_peminjaman
            JOIN pengguna g ON g.id_pengguna = p.id_pengguna
            WHERE p.tanggal_kembali IS NULL AND p.tanggal_pinjam = CURDATE()
            GROUP BY p.id_pengguna, g.batas_maximal
            HAVING COUNT(*) > g.batas_maximal");

        // 4. Peminjaman hari ini yang belum dikembalikan
        $tertinggal = DB::table('peminjaman')
            ->where('tanggal_pinjam', today()->toDateString())
            ->whereNull('tanggal_kembali')
            ->orderBy('id_peminjaman')
            ->get();

        // 5. Metrik MySQL
        $status = collect(DB::select("SHOW GLOBAL STATUS WHERE Variable_name IN
            ('Threads_connected','Max_used_connections','Innodb_row_lock_waits','Innodb_row_lock_time')"))
            ->pluck('Value', 'Variable_name');

        // Ringkasan jumlah data
        $jumlah = [
            'peminjaman'        => DB::table('peminjaman')->count(),
            'peminjaman_detail' => DB::table('peminjaman_detail')->count(),
            'transaksi_hari_ini'=> DB::table('peminjaman')->where('tanggal_pinjam', today()->toDateString())->count(),
        ];

        $waktu = round((microtime(true) - $mulai) * 1000);

        return view('cek-uji.index', compact(
            'dobel', 'eksemplarDipinjam', 'detailAktif', 'lewatBatas',
            'tertinggal', 'status', 'jumlah', 'waktu'
        ));
    }

    /** Mengembalikan semua peminjaman hari ini yang tertinggal akibat timeout */
    public function kembalikanSemua(PeminjamanService $service)
    {
        $ids = DB::table('peminjaman')
            ->where('tanggal_pinjam', today()->toDateString())
            ->whereNull('tanggal_kembali')
            ->pluck('id_peminjaman');

        $berhasil = 0;
        $gagal = [];
        foreach ($ids as $id) {
            try {
                $service->kembalikan($id, []);
                $berhasil++;
            } catch (TransaksiGagal $e) {
                $gagal[] = "{$id}: {$e->getMessage()}";
            }
        }

        $pesan = "{$berhasil} peminjaman dikembalikan.";
        if ($gagal) {
            return back()->with('error', $pesan . ' Gagal: ' . implode('; ', $gagal));
        }
        return back()->with('success', $pesan);
    }
}
