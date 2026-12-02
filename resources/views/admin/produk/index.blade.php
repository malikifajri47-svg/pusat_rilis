@extends('layouts.admin')

@section('title', 'Kelola Game')

@section('content')
<div class="admin-header">
    <div>
        <h1 class="admin-heading">Kelola Game</h1>
        <p class="admin-subtitle">Daftar game yang tersedia di website.</p>
    </div>

    <a href="{{ route('admin.produk.create') }}"
       class="game-button inline-block rounded-xl bg-[#e63946] px-[26px] py-[13px] text-[15px] font-semibold text-[#f5f1e8] transition hover:bg-[#c92d3a]">
        + Tambah Game
    </a>
</div>

@if (session('success'))
    <div class="mb-6 rounded-[10px] border border-[#3ddc97]/30 bg-[#12362a] px-4 py-3 text-sm text-[#3ddc97]">
        {{ session('success') }}
    </div>
@endif

<div class="admin-table-container">
    <div class="overflow-x-auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Game</th>
                    <th>Kategori</th>
                    <th>Genre</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($produks as $produk)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $produk->nama_gim }}</td>
                        <td>{{ $produk->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $produk->genre ?? '-' }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.produk.edit', $produk->id) }}">
                                    Edit
                                </a>

                                <form action="{{ route('admin.produk.destroy', $produk->id) }}"
                                      method="POST"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')

                                    {{-- sengaja tanpa type="submit" agar tidak kena style tombol admin global --}}
                                    <button
                                        class="cursor-pointer rounded-full bg-[#e63946]/15 px-3.5 py-[7px] text-[13px] font-medium text-[#ff8a93] transition hover:bg-[#e63946] hover:text-[#f5f1e8]"
                                        onclick="return confirm('Yakin ingin menghapus game ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada game yang ditambahkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection