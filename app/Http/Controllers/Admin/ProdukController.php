<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    // Menampilkan semua game
    public function index()
    {
        $produks = Produk::with('kategori')
            ->latest()
            ->get();

        return view('admin.produk.index', compact('produks'));
    }

    // Form tambah game
    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.produk.create', compact('kategori'));
    }

    // Menyimpan game baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_gim' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'deskripsi' => 'required|string',
            'genre' => 'nullable|string|max:100',
            'gambar' => 'nullable|image|max:2048',
            'link_itchio' => 'required|url',
        ]);

        $data['slug'] = Str::slug($data['nama_gim']);
        $data['user_id'] = Auth::id();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')
                ->store('produk', 'public');
        }

        Produk::create($data);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Game berhasil ditambahkan.');
    }

    // Form edit game
    public function edit(Produk $produk)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.produk.edit', compact('produk', 'kategori'));
    }

    // Memperbarui game
    public function update(Request $request, Produk $produk)
    {
        $data = $request->validate([
            'nama_gim' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'deskripsi' => 'required|string',
            'genre' => 'nullable|string|max:100',
            'gambar' => 'nullable|image|max:2048',
            'link_itchio' => 'required|url',
        ]);

        $data['slug'] = Str::slug($data['nama_gim']);

        if ($request->hasFile('gambar')) {
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }

            $data['gambar'] = $request->file('gambar')
                ->store('produk', 'public');
        }

        $produk->update($data);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Game berhasil diperbarui.');
    }

    // Menghapus game
    public function destroy(Produk $produk)
    {
        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Game berhasil dihapus.');
    }
}
