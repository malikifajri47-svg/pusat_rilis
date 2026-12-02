@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<header class="admin-header">
    <div>
        <h2 class="admin-heading">Dashboard</h2>
        <p class="admin-subtitle">
            Selamat datang di panel admin Pusat Rilis.
        </p>
    </div>

    <span class="rounded-full bg-[#3a2a1a] px-3.5 py-[7px] text-[13px] font-medium text-[#ffc93c]">
        Administrator
    </span>
</header>

<section class="admin-stats">

    <div class="admin-stat-card">
        <p class="admin-stat-label">Total Game</p>
        <h3 class="admin-stat-number">{{ $totalGame }}</h3>
    </div>

    <div class="admin-stat-card">
        <p class="admin-stat-label">Total Kategori</p>
        <h3 class="admin-stat-number">{{ $totalKategori }}</h3>
    </div>

    <div class="admin-stat-card">
        <p class="admin-stat-label">Total Pengguna</p>
        <h3 class="admin-stat-number">{{ $totalPengguna }}</h3>
    </div>

</section>

<section class="admin-table-container mt-8">

    <div>
        <h3>Game Terbaru</h3>
    </div>

    <div class="overflow-x-auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nama Game</th>
                    <th>Kategori</th>
                    <th>Genre</th>
                    <th>Tanggal Dibuat</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($gameTerbaru as $game)
                    <tr>
                        <td class="font-semibold! text-[#f5f1e8]!">{{ $game->nama_gim }}</td>
                        <td class="font-normal!">{{ $game->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $game->genre ?? '-' }}</td>
                        <td>{{ $game->created_at->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada game.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

@endsection