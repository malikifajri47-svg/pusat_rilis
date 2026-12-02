@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')

@php
    $field = 'w-full rounded-[10px] border border-[#34343f] bg-[#1a1a22] px-4 py-3.5 text-[15px] text-[#f5f1e8] outline-none transition placeholder:text-[#a9a7b5] focus:border-[#e63946] [color-scheme:dark]';
    $label = 'text-sm font-medium text-[#f5f1e8]';
@endphp

<div class="admin-header">
    <div>
        <h1 class="admin-heading">Edit Kategori</h1>
        <p class="admin-subtitle">Ubah informasi kategori game.</p>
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

    <form action="{{ route('admin.kategori.update', $kategori->id) }}"
          method="POST"
          class="flex flex-col gap-5">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-2">
            <label for="nama_kategori" class="{{ $label }}">Nama Kategori</label>
            <input id="nama_kategori" type="text" name="nama_kategori"
                   value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                   placeholder="Contoh: Horor-Komedi"
                   required
                   class="{{ $field }}">
        </div>

        <div class="flex flex-col gap-2">
            <label for="deskripsi" class="{{ $label }}">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="5"
                      placeholder="Tulis deskripsi kategori di sini."
                      class="{{ $field }} resize-y">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
        </div>

        <div class="mt-2 flex flex-col gap-3">
            <button type="submit"
                    class="w-full rounded-xl bg-[#e63946] px-7 py-[15px] text-base font-semibold text-[#f5f1e8] transition hover:bg-[#c92d3a]">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.kategori.index') }}"
               class="w-full rounded-xl border border-[#34343f] px-7 py-[13px] text-center text-base font-semibold text-[#f5f1e8] transition hover:bg-[#24242f]">
                Batal
            </a>
        </div>
    </form>

</div>

@endsection