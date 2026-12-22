<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(fn ($w) => $w->where('judul', 'like', "%{$cari}%")->orWhere('isbn', $cari));
        }
        if ($request->filled('format')) {
            $query->where('format_buku', $request->format);
        }

        $buku = $query->orderBy('isbn')->simplePaginate(20)->withQueryString();
        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        return view('buku.form', ['buku' => new Buku()]);
    }

    public function store(Request $request)
    {
        Buku::create($this->validasi($request, new Buku()));
        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        return view('buku.form', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $buku->update($this->validasi($request, $buku));
        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        try {
            $buku->delete();
        } catch (QueryException $e) {
            // FK restrictOnDelete dari migration bekerja di sini
            return back()->with('error', 'Buku tidak bisa dihapus karena masih punya eksemplar.');
        }
        return back()->with('success', 'Buku berhasil dihapus.');
    }

    private function validasi(Request $request, Buku $buku): array
    {
        $data = $request->validate([
            'isbn'                 => $buku->exists ? [] : ['required', 'string', 'max:20', 'unique:buku,isbn'],
            'judul'                => ['required', 'string', 'max:255'],
            'tahun_terbit'         => ['required', 'integer', 'between:1901,' . date('Y')],
            'jumlah_halaman'       => ['required', 'integer', 'min:1'],
            'format_buku'          => ['required', 'in:Cetak,E-Book,Audiobook'],
            'durasi_akses_digital' => ['nullable', 'required_unless:format_buku,Cetak', 'string', 'max:50'],
        ]);

        if ($data['format_buku'] === 'Cetak') {
            $data['durasi_akses_digital'] = null;
        }
        unset($data['isbn']);
        if (! $buku->exists) {
            $data['isbn'] = $request->isbn;
        }
        return $data;
    }
}
