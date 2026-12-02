<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang - Pusat Rilis</title>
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
                <a href="{{ route('produk.index') }}" class="font-medium text-[#a9a7b5] hover:text-[#f5f1e8]">Katalog</a>
                <a href="{{ route('tentang') }}" class="font-semibold text-[#ffc93c]">Tentang</a>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <span class="hidden text-sm text-[#a9a7b5] sm:inline">
                        Halo, {{ Auth::user()->name }}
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


    <!-- HERO -->
    <header class="mx-auto max-w-[1440px] px-6 py-16 lg:px-20 lg:py-[100px]">
        <div class="flex max-w-3xl flex-col items-start gap-5">

            <span class="rounded-full bg-[#3a2a1a] px-[14px] py-[7px] text-xs font-medium text-[#ffc93c]">
                TENTANG PUSAT RILIS
            </span>

            <h1 class="font-display text-[44px] uppercase leading-[50px] lg:text-[76px] lg:leading-[84px]">
                Rumah Semua Gim 3D Studio Kami
            </h1>

            <p class="max-w-2xl text-[15px] leading-[23px] text-[#a9a7b5] lg:text-lg lg:leading-[28px]">
                Pusat Rilis adalah tempat untuk menemukan gim 3D buatan studio kami,
                membaca detailnya, lalu langsung memainkannya lewat itch.io.
            </p>

        </div>
    </header>


    <!-- YANG KAMI TAWARKAN -->
    <section class="mx-auto max-w-[1440px] px-6 pb-16 lg:px-20 lg:pb-20">

        <h2 class="font-display mb-2 text-[32px] uppercase tracking-[0.01em] lg:text-[44px]">
            Apa yang Kamu Temukan
        </h2>
        <p class="mb-10 text-sm text-[#a9a7b5]">
            Tiga hal yang bisa kamu lakukan di Pusat Rilis.
        </p>

        <div class="grid gap-6 md:grid-cols-3">

            <div class="rounded-2xl border border-[#34343f] bg-[#1a1a22] p-6">
                <p class="font-display mb-4 text-5xl text-[#e63946]">01</p>
                <h3 class="mb-2 text-lg font-semibold">Katalog gim</h3>
                <p class="text-sm leading-[21px] text-[#a9a7b5]">
                    Jelajahi semua gim yang tersedia, lengkap dengan kategori dan pencarian judul.
                </p>
            </div>

            <div class="rounded-2xl border border-[#34343f] bg-[#1a1a22] p-6">
                <p class="font-display mb-4 text-5xl text-[#e63946]">02</p>
                <h3 class="mb-2 text-lg font-semibold">Detail lengkap</h3>
                <p class="text-sm leading-[21px] text-[#a9a7b5]">
                    Baca deskripsi, kategori, dan informasi tiap gim sebelum kamu mencobanya.
                </p>
            </div>

            <div class="rounded-2xl border border-[#34343f] bg-[#1a1a22] p-6">
                <p class="font-display mb-4 text-5xl text-[#e63946]">03</p>
                <h3 class="mb-2 text-lg font-semibold">Langsung main</h3>
                <p class="text-sm leading-[21px] text-[#a9a7b5]">
                    Satu tombol membuka gim di itch.io, tanpa langkah yang rumit.
                </p>
            </div>

        </div>

    </section>


    <!-- AJAKAN -->
    <section class="bg-[#1a1a22]">
        <div class="mx-auto flex max-w-[1440px] flex-col items-start justify-between gap-6 px-6 py-16 md:flex-row md:items-center lg:px-20">

            <div>
                <h2 class="font-display text-[32px] uppercase tracking-[0.01em] lg:text-[44px]">
                    Siap Main?
                </h2>
                <p class="mt-2 text-sm text-[#a9a7b5]">
                    Lihat katalog dan pilih gim pertamamu.
                </p>
            </div>

            <a href="{{ route('produk.index') }}"
               class="rounded-xl bg-[#e63946] px-7 py-[15px] text-base font-semibold transition hover:bg-[#c92d3a]">
                Lihat Katalog
            </a>

        </div>
    </section>


    <!-- FOOTER -->
    <footer class="bg-[#1a1a22]">
        <div class="mx-auto flex max-w-[1440px] flex-col items-center justify-between gap-4 border-t border-[#34343f] px-6 py-10 md:flex-row lg:px-20">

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