<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Pusat Rilis</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#0f0f14] text-[#f5f1e8]" style="font-family: 'Inter', system-ui, sans-serif;">

    <div class="flex min-h-screen">

        <!-- PANEL KIRI -->
        <div class="hidden flex-col justify-center gap-6 px-20 lg:flex lg:w-1/2"
             style="background-image: linear-gradient(129deg, #7a1f2b 0%, #1b1b3a 71%);">

            <a href="{{ route('produk.index') }}" class="flex items-center gap-3">
                <span class="font-display flex h-10 w-10 items-center justify-center rounded-[10px] bg-[#e63946] text-xl">PR</span>
                <span class="font-display text-[26px] uppercase tracking-[0.04em]">Pusat Rilis</span>
            </a>

            <h2 class="font-display text-[72px] uppercase leading-[80px]">
                Gabung di Pusat Rilis
            </h2>

            <p class="max-w-md text-lg leading-7">
                Daftar gratis dan temukan gim 3D karya studio kami.
            </p>

        </div>

        <!-- PANEL FORM -->
        <div class="flex flex-1 items-center justify-center px-6 py-10">
            <div class="flex w-full max-w-[420px] flex-col gap-5">

                <!-- brand (hanya di layar kecil) -->
                <a href="{{ route('produk.index') }}" class="mb-2 flex items-center gap-3 lg:hidden">
                    <span class="font-display flex h-10 w-10 items-center justify-center rounded-[10px] bg-[#e63946] text-xl">PR</span>
                    <span class="font-display text-[26px] uppercase tracking-[0.04em]">Pusat Rilis</span>
                </a>

                <h1 class="font-display text-[48px] uppercase tracking-[0.01em]">
                    Daftar
                </h1>

                <p class="text-base leading-6 text-[#a9a7b5]">
                    Buat akun baru untuk mulai menjelajahi Pusat Rilis.
                </p>

                @if ($errors->any())
                    <div class="rounded-[10px] border border-[#e63946]/40 bg-[#e63946]/10 p-4 text-sm text-[#ff8a93]">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ url('/register') }}" method="POST" class="flex flex-col gap-5">
                    @csrf

                    <div class="flex flex-col gap-2">
                        <label for="name" class="text-sm font-medium">Nama lengkap</label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Nama kamu"
                            required
                            class="w-full rounded-[10px] border border-[#34343f] bg-[#1a1a22] px-4 py-3.5 text-[15px] text-[#f5f1e8] outline-none transition placeholder:text-[#a9a7b5] focus:border-[#e63946]"
                        >
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="email" class="text-sm font-medium">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            required
                            class="w-full rounded-[10px] border border-[#34343f] bg-[#1a1a22] px-4 py-3.5 text-[15px] text-[#f5f1e8] outline-none transition placeholder:text-[#a9a7b5] focus:border-[#e63946]"
                        >
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="password" class="text-sm font-medium">Password</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            required
                            class="w-full rounded-[10px] border border-[#34343f] bg-[#1a1a22] px-4 py-3.5 text-[15px] text-[#f5f1e8] outline-none transition placeholder:text-[#a9a7b5] focus:border-[#e63946]"
                        >
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="password_confirmation" class="text-sm font-medium">Konfirmasi password</label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            placeholder="Ulangi password"
                            required
                            class="w-full rounded-[10px] border border-[#34343f] bg-[#1a1a22] px-4 py-3.5 text-[15px] text-[#f5f1e8] outline-none transition placeholder:text-[#a9a7b5] focus:border-[#e63946]"
                        >
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-[#e63946] px-7 py-4 text-[17px] font-semibold transition hover:bg-[#c92d3a]"
                    >
                        Buat Akun
                    </button>
                </form>

                <div class="flex justify-center gap-1.5 text-[15px]">
                    <span class="text-[#a9a7b5]">Sudah punya akun?</span>
                    <a href="{{ route('login') }}" class="font-semibold text-[#ffc93c] hover:underline">
                        Masuk
                    </a>
                </div>

                <div class="text-center">
                    <a href="{{ route('produk.index') }}" class="text-xs text-[#a9a7b5] hover:text-[#f5f1e8]">
                        ← Kembali ke Katalog
                    </a>
                </div>

            </div>
        </div>

    </div>

</body>
</html>