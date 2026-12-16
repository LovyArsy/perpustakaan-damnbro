<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengguna;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'cari'   => ['nullable', 'string', 'max:50'],
            'status' => ['nullable', 'in:dipinjam,terlambat,kembali'],
            'dari'   => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $mulai = microtime(true);
        $query = Peminjaman::query()->with('pengguna:id_pengguna,nama_lengkap,jenis_pengguna');

        // Cari: ID peminjaman / ID pengguna (cepat, lewat index) atau nama pengguna
        if ($request->filled('cari')) {
            $cari = strtoupper(trim($request->cari));
            if (preg_match('/^PMJ\d+$/', $cari)) {
                $query->where('id_peminjaman', $cari);
            } elseif (preg_match('/^USR\d+$/', $cari)) {
                $query->where('id_pengguna', $cari);
            } else {
                $query->whereIn('id_pengguna',
                    Pengguna::select('id_pengguna')->where('nama_lengkap', 'like', '%' . $request->cari . '%'));
            }
        }

        match ($request->status) {
            'dipinjam'  => $query->whereNull('tanggal_kembali'),
            'terlambat' => $query->whereNull('tanggal_kembali')->where('tanggal_harus_kembali', '<', today()),
            'kembali'   => $query->whereNotNull('tanggal_kembali'),
            default     => null,
        };

        if ($request->filled('dari')) {
            $query->where('tanggal_pinjam', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->where('tanggal_pinjam', '<=', $request->sampai);
        }

        // Urutan harus unik untuk cursor: tanggal + id sebagai pemecah seri
        $peminjaman = $query->orderByDesc('tanggal_pinjam')
            ->orderByDesc('id_peminjaman')
            ->cursorPaginate(20)
            ->withQueryString();

        $waktu = round((microtime(true) - $mulai) * 1000, 1);

        return view('peminjaman.index', compact('peminjaman', 'waktu'));
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['pengguna', 'detail.eksemplar.buku']);
        return view('peminjaman.show', compact('peminjaman'));
    }
}
