<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalGame = Produk::count();
        $totalKategori = Kategori::count();
        $totalPengguna = User::count();

        $gameTerbaru = Produk::with('kategori')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalGame',
            'totalKategori',
            'totalPengguna',
            'gameTerbaru'
        ));
    }
}

