
@extends('layouts.admin')

@section('title', 'Laporan Admin')

@section('content')

<header class="admin-header">
    <div>
        <h2 class="admin-heading">Laporan</h2>
        <p class="admin-subtitle">
            Ringkasan data game dan pengguna Pusat Rilis.
        </p>
    </div>

    <button onclick="window.print()"
        class="rounded-lg bg-indigo-600 px-5 py-3 font-semibold text-white hover:bg-indigo-700">
        Cetak Laporan
    </button>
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

    <div class="mb-5 flex items-center justify-between">
        <div>
            <h3 class="text-xl font-bold">Data Game</h3>
            <p class="mt-1 text-sm text-slate-400">
                Daftar seluruh game yang terdaftar.
            </p>
        </div>

        <span class="text-sm text-slate-400">
            {{ now()->format('d/m/Y') }}
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Game</th>
                    <th>Kategori</th>
                    <th>Genre</th>
                    <th>Pengunggah</th>
                    <th>Tanggal Dibuat</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($gameTerbaru as $game)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $game->nama_gim }}</td>
                        <td>{{ $game->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $game->genre ?? '-' }}</td>
                        <td>{{ $game->user->name ?? '-' }}</td>
                        <td>{{ $game->created_at->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada data game.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</section>

<style>
    @media print {
        body {
            background: white !important;
            color: black !important;
        }

        .admin-sidebar,
        button {
            display: none !important;
        }

        .admin-main {
            margin: 0 !important;
            padding: 20px !important;
        }

        .admin-stat-card,
        .admin-table-container {
            break-inside: avoid;
        }
    }
</style>

@endsection
