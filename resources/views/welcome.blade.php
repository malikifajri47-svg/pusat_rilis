
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Rilis</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#09090b] text-white">

    <nav class="flex items-center justify-between px-8 py-5 border-b border-zinc-800">
        <a href="{{ route('home') }}" class="text-2xl font-bold text-red-500">
            PUSAT RILIS
        </a>

        <div class="flex items-center gap-6">
            <a href="{{ route('home') }}" class="text-red-500">Beranda</a>
            <a href="{{ route('produk.index') }}" class="hover:text-red-500">Katalog</a>
            <a href="{{ route('tentang') }}" class="hover:text-red-500">Tentang</a>
        </div>

        <div class="flex items-center gap-3">
            @auth
                <span>{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="bg-red-600 px-4 py-2 rounded-lg">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}"
                   class="bg-red-600 px-4 py-2 rounded-lg">Register</a>
            @endauth
        </div>
    </nav>

    <section class="px-8 py-28 text-center">
        <p class="text-red-500 font-semibold mb-4">SELAMAT DATANG DI PUSAT RILIS</p>

        <h1 class="text-5xl md:text-7xl font-bold mb-6">
            TEMUKAN GAME<br>
            <span class="text-red-500">FAVORITMU</span>
        </h1>

        <p class="text-zinc-400 max-w-xl mx-auto mb-8">
            Temukan berbagai game menarik dari para kreator.
            Jelajahi katalog dan mainkan game favoritmu.
        </p>

        <a href="{{ route('produk.index') }}"
           class="inline-block bg-red-600 hover:bg-red-700 px-8 py-3 rounded-lg font-semibold">
            Jelajahi Katalog
        </a>
    </section>

    <section class="px-8 py-12">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold">Game Terbaru</h2>
            <a href="{{ route('produk.index') }}" class="text-red-500">
                Lihat Semua
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse ($produks as $produk)
                <div class="bg-zinc-900 border border-zinc-800 rounded-xl overflow-hidden">
                    @if ($produk->gambar)
                        <img src="{{ asset('storage/' . $produk->gambar) }}"
                             class="w-full h-48 object-cover"
                             alt="{{ $produk->nama_gim }}">
                    @endif

                    <div class="p-5">
                        <h3 class="text-xl font-bold mb-2">
                            {{ $produk->nama_gim }}
                        </h3>

                        <p class="text-zinc-400 text-sm mb-4">
                            {{ Str::limit($produk->deskripsi, 100) }}
                        </p>

                        <a href="{{ route('produk.show', $produk->slug) }}"
                           class="text-red-500">
                            Lihat Detail →
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-zinc-400">Belum ada game yang tersedia.</p>
            @endforelse
        </div>
    </section>

    <footer class="border-t border-zinc-800 text-center py-6 text-zinc-500">
        © {{ date('Y') }} Pusat Rilis
    </footer>

</body>
</html>
