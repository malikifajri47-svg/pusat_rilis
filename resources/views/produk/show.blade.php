<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $produk->nama_gim }} - Pusat Rilis</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#0f0f14] text-[#f5f1e8]" style="font-family: 'Inter', system-ui, sans-serif;">

    <!-- NAVBAR -->
    <nav class="sticky top-0 z-50 border-b border-[#34343f] bg-[#0f0f14]">
        <div class="mx-auto flex max-w-[1440px] flex-wrap items-center justify-between gap-4 px-6 py-5 lg:px-20">

            <a href="/" class="flex items-center gap-3">
                <span class="font-display flex h-10 w-10 items-center justify-center rounded-[10px] bg-[#e63946] text-xl">PR</span>
                <span class="font-display text-[26px] uppercase tracking-[0.04em]">Pusat Rilis</span>
            </a>

            <div class="hidden items-center gap-9 text-base md:flex">
                <a href="/" class="font-medium text-[#a9a7b5] hover:text-[#f5f1e8]">Beranda</a>
                <a href="{{ route('produk.index') }}" class="font-semibold text-[#ffc93c]">Katalog</a>
                <a href="/#cara-memainkan" class="font-medium text-[#a9a7b5] hover:text-[#f5f1e8]">Tentang</a>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <span class="hidden text-sm text-[#a9a7b5] sm:inline">
                        Halo, {{ auth()->user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="rounded-xl border border-[#34343f] px-[22px] py-[11px] text-[15px] font-semibold transition hover:bg-[#24242f]">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-xl border border-[#34343f] px-[22px] py-[11px] text-[15px] font-semibold transition hover:bg-[#24242f]">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}"
                       class="rounded-xl bg-[#e63946] px-[22px] py-[11px] text-[15px] font-semibold transition hover:bg-[#c92d3a]">
                        Daftar
                    </a>
                @endauth
            </div>

        </div>
    </nav>


    <!-- BREADCRUMB -->
    <div class="mx-auto flex max-w-[1440px] flex-wrap items-center gap-2.5 px-6 py-6 text-sm lg:px-20">
        <a href="/" class="text-[#a9a7b5] hover:text-[#f5f1e8]">Beranda</a>
        <span class="text-[#34343f]">/</span>
        <a href="{{ route('produk.index') }}" class="text-[#a9a7b5] hover:text-[#f5f1e8]">Katalog</a>
        <span class="text-[#34343f]">/</span>
        <span class="font-medium text-[#ffc93c]">{{ $produk->nama_gim }}</span>
    </div>


    <!-- DETAIL GAME -->
    <main class="mx-auto max-w-[1440px] px-6 pb-16 pt-4 lg:px-20 lg:pb-20">

        <div class="grid gap-10 lg:grid-cols-[1fr_480px] lg:gap-14">

            <!-- COVER -->
            <div class="relative flex h-[260px] flex-col items-center justify-center gap-1.5 overflow-hidden rounded-[20px] sm:h-[360px] lg:h-[460px]"
                 style="background-image: linear-gradient(148deg, #7a1f2b 0%, #1b1b3a 71%);">

                @if($produk->gambar)
                    <img
                        src="{{ asset('storage/' . $produk->gambar) }}"
                        alt="{{ $produk->nama_gim }}"
                        class="absolute inset-0 h-full w-full object-cover"
                    >
                @else
                    <span class="font-display text-[72px] opacity-35 lg:text-[110px]">GIM 3D</span>
                    <span class="text-[13px] font-medium opacity-60">Cover / cuplikan layar utama</span>
                @endif

            </div>


            <!-- INFORMASI -->
            <div class="flex flex-col items-start gap-5">

                <span class="rounded-full bg-[#3a2a1a] px-3.5 py-[7px] text-[13px] font-medium text-[#ffc93c]">
                    {{ $produk->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                </span>

                <h1 class="font-display text-[44px] uppercase leading-[1.1] tracking-[0.01em] lg:text-[64px]">
                    {{ $produk->nama_gim }}
                </h1>

                <p class="whitespace-pre-line text-[17px] leading-[27px] text-[#a9a7b5]">
                    {{ $produk->deskripsi ?: 'Belum ada deskripsi untuk game ini.' }}
                </p>

                <!-- SPESIFIKASI -->
                <div class="w-full overflow-hidden rounded-[14px] border border-[#34343f] bg-[#1a1a22] text-[15px]">

                    <div class="flex items-center justify-between px-5 py-3.5">
                        <span class="text-[#a9a7b5]">Platform</span>
                        <span class="font-semibold">PC (Windows)</span>
                    </div>

                    <div class="flex items-center justify-between px-5 py-3.5">
                        <span class="text-[#a9a7b5]">Kategori</span>
                        <span class="font-semibold">{{ $produk->kategori->nama_kategori ?? '-' }}</span>
                    </div>

                    @if($produk->genre)
                        <div class="flex items-center justify-between px-5 py-3.5">
                            <span class="text-[#a9a7b5]">Genre</span>
                            <span class="font-semibold">{{ $produk->genre }}</span>
                        </div>
                    @endif

                    <div class="flex items-center justify-between px-5 py-3.5">
                        <span class="text-[#a9a7b5]">Pengembang</span>
                        <span class="font-semibold">{{ $produk->user->name ?? '-' }}</span>
                    </div>

                    <div class="flex items-center justify-between px-5 py-3.5">
                        <span class="text-[#a9a7b5]">Status</span>
                        <span class="font-semibold">{{ $produk->link_itchio ? 'Sudah rilis' : 'Segera hadir' }}</span>
                    </div>

                </div>

                <!-- TOMBOL AKSI -->
                <div class="flex w-full flex-col gap-3">

                    @auth
                        @if($produk->link_itchio)
                            <a
                                href="{{ $produk->link_itchio }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="block w-full rounded-xl bg-[#e63946] px-8 py-[18px] text-center text-lg font-semibold transition hover:bg-[#c92d3a]"
                            >
                                Mainkan di itch.io
                            </a>
                        @else
                            <span class="block w-full cursor-default rounded-xl bg-[#24242f] px-8 py-[18px] text-center text-lg font-semibold text-[#a9a7b5]">
                                Segera Hadir
                            </span>

                            <p class="text-[13px] text-[#a9a7b5]">
                                Link game belum tersedia.
                            </p>
                        @endif
                    @else
                        <div class="rounded-[14px] border border-[#34343f] bg-[#1a1a22] p-6">
                            <h3 class="text-lg font-semibold">
                                Siap Memainkan Game Ini?
                            </h3>

                            <p class="mt-2 text-sm leading-[21px] text-[#a9a7b5]">
                                Login terlebih dahulu untuk membuka dan memainkan game.
                            </p>

                            <a
                                href="{{ route('login') }}"
                                class="mt-5 block w-full rounded-xl bg-[#e63946] px-8 py-[18px] text-center text-lg font-semibold transition hover:bg-[#c92d3a]"
                            >
                                Login untuk Mainkan Game
                            </a>

                            <p class="mt-4 text-sm text-[#a9a7b5]">
                                Belum punya akun?
                                <a href="{{ route('register') }}" class="font-semibold text-[#ffc93c] hover:underline">
                                    Daftar sekarang
                                </a>
                            </p>
                        </div>
                    @endauth

                </div>

            </div>

        </div>

    </main>


    <!-- FOOTER -->
    <footer class="bg-[#1a1a22]">
        <div class="mx-auto flex max-w-[1440px] flex-col items-center justify-between gap-4 px-6 py-10 md:flex-row lg:px-20">

            <a href="/" class="flex items-center gap-3">
                <span class="font-display flex h-10 w-10 items-center justify-center rounded-[10px] bg-[#e63946] text-xl">PR</span>
                <span class="font-display text-[26px] uppercase tracking-[0.04em]">Pusat Rilis</span>
            </a>

            <p class="text-sm text-[#a9a7b5]">
                © {{ date('Y') }} Pusat Rilis · Karya siswa PPLG SMKN 21 Jakarta
            </p>

        </div>
    </footer>

</body>
</html>