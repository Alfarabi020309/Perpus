<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$errors = [];

// 1. Cek kolom baru di tabel peminjamans
try {
    $cols = \Illuminate\Support\Facades\Schema::getColumnListing('peminjamans');
    $needed = ['batas_kembali', 'denda', 'denda_lunas'];
    foreach ($needed as $col) {
        if (!in_array($col, $cols)) {
            $errors[] = "Kolom '$col' tidak ada di tabel peminjamans";
        }
    }
    echo "[OK] Kolom peminjamans: " . implode(', ', $cols) . "\n";
} catch(Exception $e) { $errors[] = "Schema: " . $e->getMessage(); }

// 2. Cek model Peminjaman
try {
    $p = App\Models\Peminjaman::with(['user','buku'])->first();
    if ($p) {
        $ht  = $p->hari_terlambat;
        $dh  = $p->denda_hitung;
        $tl  = $p->terlambat;
        $df  = $p->denda_format;
        $sl  = $p->status_label;
        echo "[OK] Peminjaman model: hari_terlambat=$ht, denda_hitung=$dh, terlambat=" . ($tl?'ya':'tidak') . "\n";
        echo "[OK] status_label=$sl, denda_format=$df\n";
    }
} catch(Exception $e) { $errors[] = "Peminjaman model: " . $e->getMessage(); }

// 3. Cek semua route
try {
    $routes = [
        'admin.peminjaman.approve', 'admin.peminjaman.reject',
        'admin.peminjaman.konfirmasi-kembali', 'admin.peminjaman.lunas-denda',
        'admin.peminjaman.destroy', 'admin.petugas.index',
        'admin.petugas.store', 'admin.petugas.destroy',
        'admin.kategori.index',
        'user.ulasan.create', 'user.ulasan.store',
        'user.peminjaman.kembalikan', 'user.peminjaman.batal-kembali',
        'user.peminjaman.struk',
    ];
    foreach ($routes as $r) {
        try {
            route($r, ['peminjaman'=>1,'user'=>1,'kategori'=>1,'ulasan'=>1]);
            echo "[OK] $r\n";
        } catch(Exception $e) {
            $errors[] = "Route missing: $r";
            echo "[FAIL] $r\n";
        }
    }
} catch(Exception $e) { $errors[] = "Routes: " . $e->getMessage(); }

// 4. Cek controller methods
try {
    $ctrl = new App\Http\Controllers\PeminjamanController();
    $methods = ['index','create','store','approve','reject','konfirmasiKembali','lunasDenda','destroy'];
    foreach ($methods as $m) {
        if (!method_exists($ctrl, $m)) {
            $errors[] = "Method PeminjamanController::$m tidak ada";
        }
    }
    echo "[OK] PeminjamanController methods OK\n";
} catch(Exception $e) { $errors[] = "PeminjamanController: " . $e->getMessage(); }

// 5. Cek AdminController
try {
    $ctrl = new App\Http\Controllers\AdminController();
    $methods = ['dashboard','anggota','destroyAnggota','petugas','storePetugas','destroyPetugas'];
    foreach ($methods as $m) {
        if (!method_exists($ctrl, $m)) {
            $errors[] = "Method AdminController::$m tidak ada";
        }
    }
    echo "[OK] AdminController methods OK\n";
} catch(Exception $e) { $errors[] = "AdminController: " . $e->getMessage(); }

// 6. Cek User model
try {
    $u = App\Models\User::first();
    echo "[OK] User: isAdmin=" . ($u->isAdmin()?'y':'n') .
         ", isPetugas=" . ($u->isPetugas()?'y':'n') .
         ", isStaff=" . ($u->isStaff()?'y':'n') . "\n";
} catch(Exception $e) { $errors[] = "User model: " . $e->getMessage(); }

// 7. Cek view files kritis
$views = [
    'resources/views/admin/peminjaman/index.blade.php',
    'resources/views/admin/petugas.blade.php',
    'resources/views/admin/kategori/index.blade.php',
    'resources/views/user/peminjaman.blade.php',
    'resources/views/user/struk.blade.php',
    'resources/views/user/ulasan/create.blade.php',
    'resources/views/layouts/admin.blade.php',
    'resources/views/layouts/user.blade.php',
];
foreach ($views as $v) {
    if (file_exists($v)) echo "[OK] $v\n";
    else $errors[] = "Missing: $v";
}

echo "\n";
if (empty($errors)) {
    echo "=== ALL OK ===\n";
} else {
    echo "=== " . count($errors) . " ERROR(S) ===\n";
    foreach ($errors as $e) echo "[ERROR] $e\n";
}
