@extends('layouts.admin')

@section('title', 'Edit Game')

@section('content')

@php
    $field = 'w-full rounded-[10px] border border-[#34343f] bg-[#1a1a22] px-4 py-3.5 text-[15px] text-[#f5f1e8] outline-none transition placeholder:text-[#a9a7b5] focus:border-[#e63946] [color-scheme:dark]';
    $label = 'text-sm font-medium text-[#f5f1e8]';
@endphp

<div class="admin-header">
    <div>
        <h1 class="admin-heading">Edit Game</h1>
        <p class="admin-subtitle">Ubah informasi game.</p>
    </div>
</div>

<div class="max-w-[560px]">

    @if ($errors->any())
        <div class="mb-6 rounded-[10px] border border-[#e63946]/40 bg-[#e63946]/10 p-4 text-sm text-[#ff8a93]">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.produk.update', $produk->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="flex flex-col gap-5">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-2">
            <label for="nama_gim" class="{{ $label }}">Nama Game</label>
            <input id="nama_gim" type="text" name="nama_gim"
                   value="{{ old('nama_gim', $produk->nama_gim) }}"
                   placeholder="Judul gim"
                   required
                   class="{{ $field }}">
        </div>

        <div class="flex flex-col gap-2">
            <label for="kategori_id" class="{{ $label }}">Kategori</label>
            <select id="kategori_id" name="kategori_id" required class="{{ $field }}">
                <option value="">Pilih Kategori</option>
                @foreach ($kategori as $item)
                    <option value="{{ $item->id }}"
                        {{ old('kategori_id', $produk->kategori_id) == $item->id ? 'selected' : '' }}>
                        {{ $item->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col gap-2">
            <label for="genre" class="{{ $label }}">Genre</label>
            <input id="genre" type="text" name="genre"
                   value="{{ old('genre', $produk->genre) }}"
                   placeholder="Contoh: Horor, Puzzle"
                   class="{{ $field }}">
        </div>

        <div class="flex flex-col gap-2">
            <label for="deskripsi" class="{{ $label }}">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="5" required
                      placeholder="Tulis deskripsi gim di sini."
                      class="{{ $field }} resize-y">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
        </div>

        <div class="flex flex-col gap-2">
            <label for="link_itchio" class="{{ $label }}">Link itch.io</label>
            <input id="link_itchio" type="url" name="link_itchio"
                   value="{{ old('link_itchio', $produk->link_itchio) }}"
                   placeholder="https://namastudio.itch.io/judul-gim"
                   required
                   class="{{ $field }}">
        </div>

        <div class="flex flex-col gap-2">
            <span class="{{ $label }}">Gambar Game</span>

            <label for="gambar"
                   class="flex cursor-pointer flex-col items-center justify-center gap-1 rounded-[10px] border border-dashed border-[#34343f] bg-[#1a1a22] px-4 py-8 text-center transition hover:border-[#e63946]">
                <span id="nama-file" class="text-[15px] font-medium">Ketuk untuk memilih gambar</span>
                <span class="text-xs text-[#a9a7b5]">JPG/PNG, maks. 2 MB</span>
            </label>

            <input id="gambar" type="file" name="gambar" accept="image/*" class="sr-only">
        </div>

        <!-- PRATINJAU GAMBAR SAAT INI -->
        @if ($produk->gambar)
            <div class="relative flex h-[120px] items-end overflow-hidden rounded-[10px] border border-[#34343f]">
                <img src="{{ asset('storage/' . $produk->gambar) }}"
                     alt="Gambar {{ $produk->nama_gim }}"
                     class="absolute inset-0 h-full w-full object-cover">
                <span class="relative m-3 rounded-full bg-black/60 px-3 py-1 text-xs font-medium">
                    Gambar saat ini
                </span>
            </div>
        @endif

        <div class="mt-2 flex flex-col gap-3">
            <button type="submit"
                    class="w-full rounded-xl bg-[#e63946] px-7 py-[15px] text-base font-semibold text-[#f5f1e8] transition hover:bg-[#c92d3a]">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.produk.index') }}"
               class="w-full rounded-xl border border-[#34343f] px-7 py-[13px] text-center text-base font-semibold text-[#f5f1e8] transition hover:bg-[#24242f]">
                Batal
            </a>
        </div>
    </form>

</div>

<script>
    document.getElementById('gambar').addEventListener('change', function () {
        document.getElementById('nama-file').textContent =
            this.files.length ? this.files[0].name : 'Ketuk untuk memilih gambar';
    });
</script>

@endsection