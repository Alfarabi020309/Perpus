<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_buku'        => Buku::count(),
            'total_stok'        => Buku::sum('stok'),
            'dipinjam'          => Peminjaman::where('status', 'disetujui')->count(),
            'menunggu'          => Peminjaman::where('status', 'menunggu')->count(),
            'mengembalikan'     => Peminjaman::where('status', 'mengembalikan')->count(),
            'dikembalikan'      => Peminjaman::where('status', 'dikembalikan')->count(),
            'total_anggota'     => User::where('role', 'user')->count(),
            'buku_habis'        => Buku::where('stok', 0)->count(),
        ];

        $peminjaman_terbaru = Peminjaman::with(['user', 'buku'])
            ->latest()->limit(6)->get();

        $buku_populer = Buku::withCount('peminjamans')
            ->orderByDesc('peminjamans_count')
            ->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'peminjaman_terbaru', 'buku_populer'));
    }

    public function anggota(Request $request)
    {
        $query = User::where('role', 'user');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%$s%")
                  ->orWhere('email', 'like', "%$s%")
                  ->orWhere('no_anggota', 'like', "%$s%");
            });
        }

        $anggota = $query->withCount([
            'peminjamans',
            'peminjamans as active_count' => fn($q) => $q->where('status', 'dipinjam'),
        ])->latest()->paginate(10);

        return view('admin.anggota', compact('anggota'));
    }

    public function destroyAnggota(User $user)
    {
        if ($user->isAdmin() || $user->isPetugas()) {
            return back()->with('error', 'Tidak bisa menghapus akun staff.');
        }
        $user->delete();
        return back()->with('success', 'Anggota berhasil dihapus.');
    }

    public function petugas()
    {
        $petugas = User::where('role', 'petugas')->latest()->get();
        return view('admin.petugas', compact('petugas'));
    }

    public function storePetugas(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $lastPetugas = User::where('role', 'petugas')->orderByDesc('id')->first();
        $lastNum     = $lastPetugas ? (int) substr($lastPetugas->no_anggota, 3) : 0;
        $noAnggota   = 'PTG' . str_pad($lastNum + 1, 4, '0', STR_PAD_LEFT);

        User::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => \Hash::make($request->password),
            'role'       => 'petugas',
            'no_anggota' => $noAnggota,
            'telepon'    => $request->telepon,
        ]);

        return back()->with('success', 'Akun petugas "' . $request->name . '" berhasil dibuat!');
    }

    public function destroyPetugas(User $user)
    {
        if (!$user->isPetugas()) {
            return back()->with('error', 'Bukan akun petugas.');
        }
        $user->delete();
        return back()->with('success', 'Akun petugas berhasil dihapus.');
    }
}
