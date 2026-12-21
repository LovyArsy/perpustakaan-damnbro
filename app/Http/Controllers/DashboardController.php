<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $data = ['user' => $user];

        // Anggota: tambahkan ringkasan pinjaman miliknya sendiri
        if ($user->role === 'anggota' && $user->id_pengguna) {
            $data['pengguna']  = Pengguna::find($user->id_pengguna);
            $data['ringkasan'] = AnggotaController::ringkasan($user->id_pengguna);
        }

        return view('dashboard', $data);
    }
}
