
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Rilis - Katalog Game</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#0f0f14] text-[#f5f1e8]" style="font-family: 'Inter', system-ui, sans-serif;">

    <!-- NAVBAR -->
    <nav class="sticky top-0 z-50 border-b border-[#34343f] bg-[#0f0f14]">
        <div class="mx-auto flex max-w-[1440px] flex-wrap items-center justify-between gap-4 px-6 py-5 lg:px-20">

            <a href="{{ route('produk.index') }}" class="flex items-center gap-3">
                <span class="font-display flex h-10 w-10 items-center justify-center rounded-[10px] bg-[#e63946] text-xl">PR</span>
                <span class="font-display text-[26px] uppercase tracking-[0.04em]">Pusat Rilis</span>
            </a>

            <div class="hidden items-center gap-9 text-base md:flex">
                <a href="{{ route('produk.index') }}"
                   class="{{ request()->routeIs('produk.*') ? 'font-semibold text-[#ffc93c]' : 'font-medium text-[#a9a7b5] hover:text-[#f5f1e8]' }}">
                    Katalog
                </a>

                <a href="{{ route('tentang') }}"
                   class="{{ request()->routeIs('tentang') ? 'font-semibold text-[#ffc93c]' : 'font-medium text-[#a9a7b5] hover:text-[#f5f1e8]' }}">
                    Tentang
                </a>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <span class="hidden text-sm text-[#a9a7b5] sm:inline">
                        Halo, {{ Auth::user()->name }}
                    </span>

                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="rounded-xl border border-[#34343f] px-5 py-3 text-sm font-semibold transition hover:bg-[#24242f]">
                            Dashboard
                        </a>
                    @endif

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

    <!-- HERO -->
    <header>
        <div class="mx-auto grid max-w-[1440px] items-center gap-12 px-6 py-16 lg:grid-cols-2 lg:px-20 lg:py-[100px]">

            <div class="flex flex-col items-start gap-5">

                <span class="rounded-full bg-[#3a2a1a] px-[14px] py-[7px] text-xs font-medium text-[#ffc93c]">
                    GIM 3D · RILIS TERBARU
                </span>

                <h1 class="font-display text-[44px] uppercase leading-[50px] lg:text-[76px] lg:leading-[84px]">
                    Mainkan Gim 3D Buatan Studio Kami
                </h1>

                <p class="max-w-xl text-[15px] leading-[23px] text-[#a9a7b5] lg:text-lg lg:leading-[28px]">
                    Pusat Rilis adalah rumah semua gim 3D studio kami. Temukan gim,
                    baca detailnya, lalu langsung mainkan lewat itch.io.
                </p>

                <div class="flex w-full flex-col gap-4 sm:w-auto sm:flex-row">
                    <a href="#katalog"
                       class="rounded-xl bg-[#e63946] px-7 py-[15px] text-center text-base font-semibold transition hover:bg-[#c92d3a]">
                        Lihat Katalog
                    </a>

                    <a href="#cara-memainkan"
                       class="rounded-xl border border-[#34343f] px-7 py-[14px] text-center text-base font-semibold transition hover:bg-[#24242f]">
                        Cara Bermain
                    </a>
                </div>

            </div>

            <div class="flex h-[220px] flex-col items-center justify-center gap-1.5 rounded-2xl lg:h-[440px] lg:rounded-[20px]"
                 style="background-image: linear-gradient(148deg, #7a1f2b 0%, #1b1b3a 71%);">
                <span class="font-display text-[64px] opacity-35 lg:text-[96px]">GIM 3D</span>
                <span class="text-xs font-medium opacity-60">Cuplikan layar gim</span>
            </div>

        </div>
    </header>

    <!-- KATALOG GAME -->
    @php
        $gradients = [
            'linear-gradient(154deg, #7a1f2b 0%, #1b1b3a 71%)',
            'linear-gradient(154deg, #1f3a7a 0%, #1b1b3a 71%)',
            'linear-gradient(154deg, #7a5a1f 0%, #2a1b1b 71%)',
        ];
    @endphp

    <main id="katalog" class="mx-auto max-w-[1440px] px-6 py-16 lg:px-20 lg:py-20">

        <div class="mb-10 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <h2 class="font-display mb-2 text-[32px] uppercase tracking-[0.01em] lg:text-[44px]">
                    Katalog Gim
                </h2>

                <p class="text-sm text-[#a9a7b5]">
                    Temukan berbagai gim yang tersedia di Pusat Rilis.
                </p>
            </div>

            <p class="text-sm text-[#a9a7b5]">
                {{ $produks->count() }} game tersedia
            </p>
        </div>

        <!-- SEARCH -->
        <form action="{{ route('produk.index') }}"
              method="GET"
              class="mb-10 flex flex-col gap-3 sm:flex-row">

            <input
                type="text"
                name="search"
                value="{{ $search ?? '' }}"
                placeholder="Cari nama game..."
                class="w-full flex-1 rounded-xl border border-[#34343f] bg-[#1a1a22] px-5 py-3.5 text-[#f5f1e8] outline-none transition placeholder:text-[#a9a7b5] focus:border-[#e63946]"
            >

            <button type="submit"
                class="rounded-xl bg-[#e63946] px-8 py-3.5 font-semibold transition hover:bg-[#c92d3a]">
                Cari Game
            </button>

            @if(!empty($search))
                <a href="{{ route('produk.index') }}"
                   class="rounded-xl border border-[#34343f] px-6 py-3.5 text-center font-semibold transition hover:bg-[#24242f]">
                    Reset
                </a>
            @endif

        </form>

        <!-- GAME GRID -->
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">

            @forelse ($produks as $produk)

                <article class="group flex flex-col overflow-hidden rounded-2xl border border-[#34343f] bg-[#1a1a22] transition hover:border-[#e63946]">

                    <!-- COVER -->
                    <div class="relative flex h-[190px] flex-col items-center justify-center gap-1.5 overflow-hidden"
                         style="background-image: {{ $gradients[$loop->index % 3] }};">

                        @if ($produk->gambar)
                            <img
                                src="{{ asset('storage/' . $produk->gambar) }}"
                                alt="{{ $produk->nama_gim }}"
                                class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105"
                            >
                        @else
                            <span class="font-display text-[40px] opacity-35">GIM 3D</span>
                            <span class="text-xs font-medium opacity-60">Cover gim</span>
                        @endif

                    </div>

                    <!-- INFORMASI GAME -->
                    <div class="flex flex-1 flex-col gap-3 p-[22px]">

                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-[#3a2a1a] px-3.5 py-[7px] text-xs font-medium text-[#ffc93c]">
                                {{ $produk->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                            </span>

                            @if ($produk->genre)
                                <span class="text-xs text-[#a9a7b5]">{{ $produk->genre }}</span>
                            @endif
                        </div>

                        <h3 class="font-display text-[26px] tracking-[0.02em]">
                            {{ $produk->nama_gim }}
                        </h3>

                        <p class="flex-1 text-sm leading-[21px] text-[#a9a7b5]">
                            {{ Str::limit($produk->deskripsi, 110) }}
                        </p>

                        <a href="{{ route('produk.show', $produk->slug) }}"
                           class="mt-1 block rounded-xl bg-[#e63946] py-3 text-center text-[15px] font-semibold transition hover:bg-[#c92d3a]">
                            Lihat Detail
                        </a>

                    </div>

                </article>

            @empty

                <div class="col-span-full rounded-2xl border border-[#34343f] bg-[#1a1a22] py-20 text-center">

                    <div class="mb-5 text-5xl">🎮</div>

                    <h3 class="font-display mb-2 text-2xl uppercase">
                        @if(!empty($search))
                            Game Tidak Ditemukan
                        @else
                            Belum Ada Game
                        @endif
                    </h3>

                    <p class="text-[#a9a7b5]">
                        @if(!empty($search))
                            Coba gunakan kata kunci pencarian lainnya.
                        @else
                            Game akan ditampilkan di sini setelah ditambahkan.
                        @endif
                    </p>

                </div>

            @endforelse

        </div>

    </main>

    <!-- CARA MEMAINKAN -->
    <section id="cara-memainkan" class="bg-[#1a1a22]">
        <div class="mx-auto max-w-[1440px] px-6 py-16 lg:px-20 lg:py-20">

            <h2 class="font-display mb-2 text-[32px] uppercase tracking-[0.01em] lg:text-[44px]">
                Cara Memainkan
            </h2>

            <p class="mb-10 text-sm text-[#a9a7b5]">
                Tiga langkah dari katalog sampai masuk ke gim.
            </p>

            <div class="grid gap-6 md:grid-cols-3">

                <div class="rounded-2xl border border-[#34343f] p-6">
                    <p class="font-display mb-4 text-5xl text-[#e63946]">01</p>
                    <h3 class="mb-2 text-lg font-semibold">Pilih gim</h3>
                    <p class="text-sm leading-[21px] text-[#a9a7b5]">
                        Jelajahi katalog atau cari judul gim yang kamu mau.
                    </p>
                </div>

                <div class="rounded-2xl border border-[#34343f] p-6">
                    <p class="font-display mb-4 text-5xl text-[#e63946]">02</p>
                    <h3 class="mb-2 text-lg font-semibold">Baca detail</h3>
                    <p class="text-sm leading-[21px] text-[#a9a7b5]">
                        Lihat deskripsi, kategori, dan cuplikan gim.
                    </p>
                </div>

                <div class="rounded-2xl border border-[#34343f] p-6">
                    <p class="font-display mb-4 text-5xl text-[#e63946]">03</p>
                    <h3 class="mb-2 text-lg font-semibold">Mainkan</h3>
                    <p class="text-sm leading-[21px] text-[#a9a7b5]">
                        Tekan tombol untuk membuka gim di itch.io.
                    </p>
                </div>

            </div>

        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-[#1a1a22]">
        <div class="mx-auto flex max-w-[1440px] flex-col items-center justify-between gap-4 px-6 py-10 md:flex-row lg:px-20">

            <a href="{{ route('produk.index') }}" class="flex items-center gap-3">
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
