@extends('layouts.admin')

@section('title', 'Kelola Kategori')

@section('content')
<div class="admin-header">
    <div>
        <h1 class="admin-heading">Kelola Kategori</h1>
        <p class="admin-subtitle">Daftar kategori game.</p>
    </div>

    <a href="{{ route('admin.kategori.create') }}"
       class="game-button inline-block rounded-xl bg-[#e63946] px-[26px] py-[13px] text-[15px] font-semibold text-[#f5f1e8] transition hover:bg-[#c92d3a]">
        + Tambah Kategori
    </a>
</div>

@if (session('success'))
    <div class="mb-6 rounded-[10px] border border-[#3ddc97]/30 bg-[#12362a] px-4 py-3 text-sm text-[#3ddc97]">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-6 rounded-[10px] border border-[#e63946]/40 bg-[#e63946]/10 px-4 py-3 text-sm text-[#ff8a93]">
        {{ session('error') }}
    </div>
@endif

<div class="admin-table-container">
    <div class="overflow-x-auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah Game</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($kategori as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_kategori }}</td>
                        <td>{{ $item->produks_count }}</td>
                        <td>{{ $item->deskripsi ?? '-' }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.kategori.edit', $item->id) }}">
                                    Edit
                                </a>

                                <form action="{{ route('admin.kategori.destroy', $item->id) }}"
                                      method="POST"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')

                                    {{-- sengaja tanpa type="submit" agar tidak kena style tombol admin global --}}
                                    <button
                                        class="cursor-pointer rounded-full bg-[#e63946]/15 px-3.5 py-[7px] text-[13px] font-medium text-[#ff8a93] transition hover:bg-[#e63946] hover:text-[#f5f1e8]"
                                        onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection