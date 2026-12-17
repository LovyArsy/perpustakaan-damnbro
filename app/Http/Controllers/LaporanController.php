<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\LaporanService;

class LaporanController extends Controller
{
    public function index(Request $request, LaporanService $service)
    {
        $data = $request->validate([
            'tahun' => ['nullable', 'integer', 'between:2021,' . date('Y')],
        ]);
        $tahun = (int) ($data['tahun'] ?? date('Y'));
        $h = $service->hitung($tahun);

        return view('laporan.index', [
            'tahun'      => $tahun,
            'labelBulan' => LaporanService::NAMA_BULAN,
            'perBulan'   => $h['per_bulan'],
            'total'      => $h['total'],
            'topBuku'    => $h['top_buku'],
            'waktuBulan' => $h['waktu_bulan'],
            'waktuTop'   => $h['waktu_top'],
        ]);
    }
}
