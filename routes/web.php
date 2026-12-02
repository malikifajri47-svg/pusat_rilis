
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProdukController as AdminProdukController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\LaporanController;

// HALAMAN UTAMA LANGSUNG KE KATALOG
Route::get('/', function () {
    return redirect()->route('produk.index');
})->name('home');

// AUTH
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'store']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// KATALOG
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/{slug}', [ProdukController::class, 'show'])->name('produk.show');

// ADMIN
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('/produk', AdminProdukController::class)
        ->except(['show']);

    Route::resource('/kategori', KategoriController::class)
        ->except(['show']);

    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');
});

// TENTANG
Route::view('/tentang', 'tentang')->name('tentang');