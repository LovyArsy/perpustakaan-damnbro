<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\TransaksiGagal;
use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengguna;
use App\Services\PeminjamanService;
use Illuminate\Http\Request;

class ApiPeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'cari'   => ['nullable', 'string', 'max:50'],
            'status' => ['nullable', 'in:dipinjam,terlambat,kembali'],
            'dari'   => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $query = Peminjaman::query()->with('pengguna:id_pengguna,nama_lengkap,jenis_pengguna');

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

        return $query->orderByDesc('tanggal_pinjam')
            ->orderByDesc('id_peminjaman')
            ->cursorPaginate(20)
            ->withQueryString();
    }

    public function store(Request $request, PeminjamanService $service)
    {
        $data = $request->validate([
            'id_pengguna'      => ['required', 'regex:/^USR\d{6}$/i'],
            'kode_eksemplar'   => ['required', 'array', 'min:1', 'max:3'],
            'kode_eksemplar.*' => ['required', 'regex:/^EKS\d{7}$/i'],
        ]);

        try {
            $id = $service->pinjam(strtoupper($data['id_pengguna']), $data['kode_eksemplar']);
        } catch (TransaksiGagal $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['id_peminjaman' => $id], 201);
    }

    public function kembali(string $id, Request $request, PeminjamanService $service)
    {
        $data = $request->validate([
            'kondisi'   => ['nullable', 'array'],
            'kondisi.*' => ['in:Baik,Cukup,Rusak Ringan,Rusak Berat'],
        ]);

        try {
            $denda = $service->kembalikan(strtoupper($id), $data['kondisi'] ?? []);
        } catch (TransaksiGagal $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['denda' => $denda]);
    }
}
