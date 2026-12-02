<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') - Pusat Rilis</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="admin-layout">

    <aside class="admin-sidebar">

        <div class="admin-logo">
            Pusat Rilis
        </div>

        <nav class="admin-menu">

            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('admin.produk.index') }}"
               class="{{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                Kelola Game
            </a>

            <a href="{{ route('admin.kategori.index') }}"
               class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                Kelola Kategori
            </a>

            <a href="{{ route('admin.laporan.index') }}"
               class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                Laporan
            </a>

        </nav>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="admin-logout">
                Logout
            </button>
        </form>

    </aside>

    <main class="admin-main">
        @yield('content')
    </main>

</body>
</html>
