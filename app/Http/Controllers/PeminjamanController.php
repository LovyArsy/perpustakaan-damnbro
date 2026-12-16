<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use App\Exceptions\TransaksiGagal;
use App\Models\EksemplarBuku;
use App\Services\PeminjamanService;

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

    public function create()
    {
        // Contoh kode eksemplar Tersedia, sebagai bantuan saat uji coba
        $contoh = EksemplarBuku::where('status_eksemplar', 'Tersedia')
            ->where('kode_eksemplar', '>=', sprintf('EKS%07d', mt_rand(1, 140000)))
            ->orderBy('kode_eksemplar')->limit(5)->pluck('kode_eksemplar');

        return view('peminjaman.create', compact('contoh'));
    }

    public function store(Request $request, PeminjamanService $service)
    {
        $data = $request->validate([
            'id_pengguna'      => ['required', 'regex:/^USR\d{6}$/i'],
            'kode_eksemplar'   => ['required', 'array', 'min:1', 'max:3'],
            'kode_eksemplar.*' => ['nullable', 'regex:/^EKS\d{7}$/i'],
        ]);

        try {
            $id = $service->pinjam(strtoupper($data['id_pengguna']), $data['kode_eksemplar']);
        } catch (TransaksiGagal $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('peminjaman.show', $id)->with('success', "Peminjaman {$id} berhasil dibuat.");
    }

    public function kembali(Request $request, Peminjaman $peminjaman, PeminjamanService $service)
    {
        $data = $request->validate([
            'kondisi'   => ['nullable', 'array'],
            'kondisi.*' => ['in:Baik,Cukup,Rusak Ringan,Rusak Berat'],
        ]);

        try {
            $denda = $service->kembalikan($peminjaman->id_peminjaman, $data['kondisi'] ?? []);
        } catch (TransaksiGagal $e) {
            return back()->with('error', $e->getMessage());
        }

        $pesan = 'Buku berhasil dikembalikan.' . ($denda > 0 ? ' Denda: Rp' . number_format($denda, 0, ',', '.') : '');
        return redirect()->route('peminjaman.show', $peminjaman)->with('success', $pesan);
    }
}
