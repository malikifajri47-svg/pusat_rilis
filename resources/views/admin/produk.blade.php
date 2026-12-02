@extends('layouts.admin')

@section('title', 'Kelola Game')

@section('content')
<div class="admin-header">
    <div>
        <h1 class="admin-heading">Kelola Game</h1>
        <p class="admin-subtitle">Daftar game yang tersedia di website.</p>
    </div>

    <a href="{{ route('admin.produk.create') }}" class="game-button">
        + Tambah Game
    </a>
</div>

@if (session('success'))
    <div class="admin-stat-card">
        {{ session('success') }}
    </div>
@endif

<div class="admin-table-container">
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
                    <td>{{ $produk->kategori->nama_kategori }}</td>
                    <td>{{ $produk->genre ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.produk.edit', $produk->id) }}">
                            Edit
                        </a>

                        <form action="{{ route('admin.produk.destroy', $produk->id) }}"
                              method="POST"
                              style="display:inline">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    onclick="return confirm('Yakin ingin menghapus game ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada game yang ditambahkan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection