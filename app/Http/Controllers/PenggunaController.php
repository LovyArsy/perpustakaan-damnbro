<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    private const BATAS = ['Mahasiswa' => 3, 'Dosen' => 10, 'Umum' => 2];

    public function index(Request $request)
    {
        $query = Pengguna::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(fn ($w) => $w->where('nama_lengkap', 'like', "%{$cari}%")->orWhere('id_pengguna', $cari));
        }
        if ($request->filled('jenis')) {
            $query->where('jenis_pengguna', $request->jenis);
        }
        if ($request->filled('status')) {
            $query->where('status_akun', $request->status);
        }

        $pengguna = $query->orderBy('id_pengguna')->simplePaginate(20)->withQueryString();
        return view('pengguna.index', compact('pengguna'));
    }

    public function create()
    {
        return view('pengguna.form', ['pengguna' => new Pengguna()]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['id_pengguna'] = $this->idBaru();
        $data['denda'] = 0;
        Pengguna::create($data);
        return redirect()->route('pengguna.index')->with('success', "Pengguna {$data['id_pengguna']} berhasil ditambahkan.");
    }

    public function edit(Pengguna $pengguna)
    {
        return view('pengguna.form', compact('pengguna'));
    }

    public function update(Request $request, Pengguna $pengguna)
    {
        $pengguna->update($this->validasi($request, $pengguna));
        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(Pengguna $pengguna)
    {
        try {
            $pengguna->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Pengguna tidak bisa dihapus karena punya riwayat peminjaman. Ubah statusnya menjadi Nonaktif.');
        }
        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    private function validasi(Request $request, ?Pengguna $pengguna = null): array
    {
        $data = $request->validate([
            'nama_lengkap'   => ['required', 'string', 'max:100'],
            'email'          => ['required', 'email', 'max:100',
                                 Rule::unique('pengguna', 'email')->ignore($pengguna?->id_pengguna, 'id_pengguna')],
            'no_telepon'     => ['nullable', 'regex:/^08[0-9]{8,11}$/'],
            'alamat_lengkap' => ['nullable', 'string', 'max:255'],
            'tanggal_lahir'  => ['nullable', 'date', 'before:today'],
            'jenis_pengguna' => ['required', 'in:Mahasiswa,Dosen,Umum'],
            'status_akun'    => ['required', 'in:Aktif,Nonaktif,Diblokir'],
        ]);
        $data['batas_maximal'] = self::BATAS[$data['jenis_pengguna']];
        return $data;
    }

    private function idBaru(): string
    {
        $terakhir = Pengguna::max('id_pengguna'); // misal USR100000
        return sprintf('USR%06d', (int) substr($terakhir, 3) + 1);
    }
}
