<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $produks = Produk::with('kategori')
            ->when($search, function ($query, $search) {
                $query->where('nama_gim', 'ILIKE', "%{$search}%");
            })
            ->latest()
            ->get();

        return view('produk.index', compact('produks', 'search'));
    }

public function show($slug)
{
    $produk = Produk::with('kategori')
        ->where('slug', $slug)
        ->firstOrFail();

    return view('produk.show', compact('produk'));
}
}