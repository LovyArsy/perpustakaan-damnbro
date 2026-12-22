<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\LaporanService;
use Illuminate\Http\Request;

class ApiLaporanController extends Controller
{
    public function index(Request $request, LaporanService $service)
    {
        $data = $request->validate([
            'tahun' => ['nullable', 'integer', 'between:2021,' . date('Y')],
        ]);
        $tahun = (int) ($data['tahun'] ?? date('Y'));
        $h = $service->hitung($tahun);

        return response()->json([
            'tahun'       => $tahun,
            'total'       => $h['total'],
            'per_bulan'   => $h['per_bulan'],
            'top_buku'    => $h['top_buku'],
            'waktu_bulan' => $h['waktu_bulan'],
            'waktu_top'   => $h['waktu_top'],
        ]);
    }
}
