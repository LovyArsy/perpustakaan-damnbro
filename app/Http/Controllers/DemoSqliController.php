<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * KHUSUS DEMO TAHAP 6. Hanya aktif saat APP_ENV=local dan hanya untuk admin.
 */
class DemoSqliController extends Controller
{
    public function rentan(Request $request)
    {
        abort_unless(app()->environment('local'), 404);
        $q = (string) $request->query('q', '');
        $sql = "SELECT isbn, judul FROM buku WHERE judul = '" . $q . "' LIMIT 20";   // SALAH: input ditempel

        try {
            $hasil = DB::select($sql);
            $error = null;
        } catch (\Throwable $e) {
            $hasil = [];
            $error = $e->getMessage();
        }
        return view('demo.sqli', ['versi' => 'RENTAN', 'q' => $q, 'sql' => $sql, 'hasil' => $hasil, 'error' => $error]);
    }

    public function aman(Request $request)
    {
        abort_unless(app()->environment('local'), 404);
        $data = $request->validate(['q' => ['nullable', 'string', 'max:255']]);   // validasi input
        $q = $data['q'] ?? '';
        $sql = 'SELECT isbn, judul FROM buku WHERE judul = ? LIMIT 20';             // BENAR: prepared statement
        $hasil = DB::select($sql, [$q]);

        return view('demo.sqli', ['versi' => 'AMAN', 'q' => $q, 'sql' => $sql, 'hasil' => $hasil, 'error' => null]);
    }
}