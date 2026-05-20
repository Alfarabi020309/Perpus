<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

// Root → redirect sesuai role
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    }
    return redirect()->route('login');
});

// ─── ADMIN ROUTES ────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Kelola Buku
    Route::resource('buku', BukuController::class);

    // Kelola Peminjaman
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::patch('/peminjaman/{peminjaman}/approve', [PeminjamanController::class, 'approve'])->name('peminjaman.approve');
    Route::patch('/peminjaman/{peminjaman}/reject', [PeminjamanController::class, 'reject'])->name('peminjaman.reject');
    Route::patch('/peminjaman/{peminjaman}/konfirmasi-kembali', [PeminjamanController::class, 'konfirmasiKembali'])->name('peminjaman.konfirmasi-kembali');
    Route::patch('/peminjaman/{peminjaman}/lunas-denda', [PeminjamanController::class, 'lunasDenda'])->name('peminjaman.lunas-denda');
    Route::patch('/peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');
    Route::delete('/peminjaman/{peminjaman}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');

    // Kelola Anggota
    Route::get('/anggota', [AdminController::class, 'anggota'])->name('anggota');
    Route::delete('/anggota/{user}', [AdminController::class, 'destroyAnggota'])->name('anggota.destroy')->middleware('only-admin');

    // Kelola Kategori (admin & petugas)
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

    // Kelola Petugas (hanya admin)
    Route::get('/petugas', [AdminController::class, 'petugas'])->name('petugas.index')->middleware('only-admin');
    Route::post('/petugas', [AdminController::class, 'storePetugas'])->name('petugas.store')->middleware('only-admin');
    Route::delete('/petugas/{user}', [AdminController::class, 'destroyPetugas'])->name('petugas.destroy')->middleware('only-admin');

    // Laporan (admin & petugas)
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

// ─── USER ROUTES ─────────────────────────────────────────────────
Route::middleware('auth')->prefix('user')->name('user.')->group(function () {

    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/katalog', [UserController::class, 'katalog'])->name('katalog');
    Route::get('/katalog/{buku}', [UserController::class, 'detailBuku'])->name('katalog.show');
    Route::get('/peminjaman', [UserController::class, 'peminjaman'])->name('peminjaman');
    Route::post('/peminjaman', [UserController::class, 'ajukanPinjam'])->name('peminjaman.store');
    Route::delete('/peminjaman/{peminjaman}/batal', [UserController::class, 'batalPengajuan'])->name('peminjaman.batal');
    Route::patch('/peminjaman/{peminjaman}/kembalikan', [UserController::class, 'kembalikan'])->name('peminjaman.kembalikan');
    Route::patch('/peminjaman/{peminjaman}/batal-kembali', [UserController::class, 'batalKembalikan'])->name('peminjaman.batal-kembali');
    Route::get('/peminjaman/{peminjaman}/struk', [UserController::class, 'struk'])->name('peminjaman.struk');

    // Ulasan
    Route::get('/peminjaman/{peminjaman}/ulasan', [\App\Http\Controllers\UlasanController::class, 'create'])->name('ulasan.create');
    Route::post('/peminjaman/{peminjaman}/ulasan', [\App\Http\Controllers\UlasanController::class, 'store'])->name('ulasan.store');
    Route::get('/peminjaman/{peminjaman}/ulasan/lihat', [\App\Http\Controllers\UlasanController::class, 'show'])->name('ulasan.show');
    Route::delete('/ulasan/{ulasan}', [\App\Http\Controllers\UlasanController::class, 'destroy'])->name('ulasan.destroy');
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::patch('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
});

// ─── SHARED PROFILE ──────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
