<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $totalGame = Produk::count();
        $totalKategori = Kategori::count();
        $totalPengguna = User::where('role', 'user')->count();

        $gameTerbaru = Produk::with(['kategori', 'user'])
            ->latest()
            ->get();

        return view('admin.laporan.index', compact(
            'totalGame',
            'totalKategori',
            'totalPengguna',
            'gameTerbaru'
        ));
    }
}
