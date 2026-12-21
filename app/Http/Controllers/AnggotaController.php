<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Fitur untuk akun ber-role "anggota".
 * Semua data peminjaman SELALU dibatasi ke id_pengguna milik akun yang login,
 * jadi anggota tidak bisa melihat data anggota lain.
 */
class AnggotaController extends Controller
{
    /** Ambil data pengguna yang terhubung dengan akun login. */
    private function pengguna(Request $request): Pengguna
    {
        $id = $request->user()->id_pengguna;
        abort_if($id === null, 403, 'Akun ini belum terhubung dengan data anggota. Hubungi petugas.');

        return Pengguna::findOrFail($id);
    }

    /** Katalog buku (hanya lihat) + jumlah eksemplar tersedia. */
    public function katalog(Request $request)
    {
        $request->validate([
            'cari'   => ['nullable', 'string', 'max:100'],
            'format' => ['nullable', 'in:Cetak,E-Book,Audiobook'],
        ]);

        $query = Buku::query();
        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(fn ($w) => $w->where('judul', 'like', "%{$cari}%")->orWhere('isbn', $cari));
        }
        if ($request->filled('format')) {
            $query->where('format_buku', $request->format);
        }

        $buku = $query->orderBy('isbn')->simplePaginate(20)->withQueryString(); // isbn = primary key, cepat tanpa filesort

        // Hitung stok hanya untuk buku di halaman ini (1 query, lewat index isbn)
        $stok = DB::table('eksemplar_buku')
            ->whereIn('isbn', $buku->pluck('isbn'))
            ->groupBy('isbn')
            ->selectRaw("isbn, COUNT(*) AS total, SUM(status_eksemplar = 'Tersedia') AS tersedia")
            ->get()
            ->keyBy('isbn');

        return view('anggota.katalog', compact('buku', 'stok'));
    }

    /** Riwayat peminjaman milik anggota yang login. */
    public function riwayat(Request $request)
    {
        $request->validate([
            'status' => ['nullable', 'in:dipinjam,terlambat,kembali'],
        ]);

        $pengguna = $this->pengguna($request);

        $query = Peminjaman::query()
            ->where('id_pengguna', $pengguna->id_pengguna)
            ->with('detail.eksemplar.buku:isbn,judul');

        match ($request->status) {
            'dipinjam'  => $query->whereNull('tanggal_kembali'),
            'terlambat' => $query->whereNull('tanggal_kembali')->where('tanggal_harus_kembali', '<', today()),
            'kembali'   => $query->whereNotNull('tanggal_kembali'),
            default     => null,
        };

        $peminjaman = $query->orderByDesc('tanggal_pinjam')
            ->orderByDesc('id_peminjaman')
            ->simplePaginate(10)
            ->withQueryString();

        return view('anggota.riwayat', compact('peminjaman', 'pengguna'));
    }

    /** Profil, batas pinjam, dan denda. */
    public function profil(Request $request)
    {
        $pengguna = $this->pengguna($request);
        $ringkasan = self::ringkasan($pengguna->id_pengguna);

        return view('anggota.profil', compact('pengguna', 'ringkasan'));
    }

    /**
     * Angka ringkas untuk dashboard & profil anggota.
     * Dipanggil juga dari DashboardController.
     */
    public static function ringkasan(string $idPengguna): array
    {
        $aktif = Peminjaman::query()
            ->where('id_pengguna', $idPengguna)
            ->whereNull('tanggal_kembali')
            ->with('detail.eksemplar.buku:isbn,judul')
            ->orderBy('tanggal_harus_kembali')
            ->get();

        return [
            'aktif'          => $aktif,
            'buku_dipinjam'  => $aktif->sum(fn ($p) => $p->detail->count()),
            'terlambat'      => $aktif->filter(fn ($p) => $p->tanggal_harus_kembali->lt(today()))->count(),
            'total_transaksi'=> Peminjaman::where('id_pengguna', $idPengguna)->count(),
        ];
    }
}
