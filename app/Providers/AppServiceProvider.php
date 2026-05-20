<?php

namespace App\Providers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Share data ke semua view layout admin — satu query per request, bukan per komponen
        View::composer('layouts.admin', function ($view) {
            $view->with([
                'sidebarTotalBuku'    => Buku::count(),
                'sidebarActivePinjam' => Peminjaman::whereIn('status', ['menunggu', 'mengembalikan'])->count(),
                'sidebarKatCount'     => Kategori::count(),
            ]);
        });

        // Share data ke semua view layout user
        View::composer('layouts.user', function ($view) {
            if (auth()->check() && auth()->user()->isUser()) {
                $view->with([
                    'sidebarActivePinjamUser' => auth()->user()->activePeminjaman()->count(),
                ]);
            }
        });
    }
}
