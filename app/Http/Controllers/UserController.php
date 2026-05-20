<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        $stats = [
            'sedang_pinjam'  => $user->activePeminjaman()->count(),
            'menunggu'       => $user->peminjamans()->where('status', 'menunggu')->count(),
            'total_pinjam'   => $user->peminjamans()->count(),
            'sudah_kembali'  => $user->peminjamans()->where('status', 'dikembalikan')->count(),
        ];

        $peminjaman_aktif = $user->peminjamans()
            ->with('buku')
            ->where('status', 'disetujui')
            ->latest()->get();

        $peminjaman_menunggu = $user->peminjamans()
            ->with('buku')
            ->where('status', 'menunggu')
            ->latest()->get();

        $riwayat = $user->peminjamans()
            ->with('buku')
            ->whereIn('status', ['dikembalikan', 'ditolak'])
            ->latest()->limit(5)->get();

        return view('user.dashboard', compact(
            'stats', 'peminjaman_aktif', 'peminjaman_menunggu', 'riwayat'
        ));
    }

    public function katalog(Request $request)
    {
        $query = Buku::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('judul', 'like', "%$s%")
                  ->orWhere('penulis', 'like', "%$s%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $buku      = $query->latest()->paginate(12);
        $kategoris = \App\Models\Kategori::orderBy('nama')->pluck('nama');

        return view('user.katalog', compact('buku', 'kategoris'));
    }

    public function detailBuku(Buku $buku)
    {
        $user = Auth::user();

        $pengajuanAktif = $user->peminjamans()
            ->where('buku_id', $buku->id)
            ->whereIn('status', ['menunggu', 'disetujui', 'mengembalikan'])
            ->first();

        // Ambil ulasan buku (terbaru, max 10)
        $ulasans = \App\Models\Ulasan::with('user')
            ->where('buku_id', $buku->id)
            ->latest()
            ->limit(10)
            ->get();

        $ratingRata  = round($ulasans->avg('rating') ?? 0, 1);
        $totalUlasan = $ulasans->count();

        return view('user.detail-buku', compact('buku', 'pengajuanAktif', 'ulasans', 'ratingRata', 'totalUlasan'));
    }

    public function peminjaman()
    {
        $peminjamans = Auth::user()->peminjamans()
            ->with('buku')
            ->latest()
            ->paginate(10);

        return view('user.peminjaman', compact('peminjamans'));
    }

    public function ajukanPinjam(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
        ]);

        $buku = Buku::findOrFail($request->buku_id);
        $user = Auth::user();

        // Cek stok
        if ($buku->stok <= 0) {
            return back()->with('error', 'Maaf, stok buku sedang habis.');
        }

        // Cek apakah sudah ada pengajuan aktif untuk buku ini
        $sudahAda = $user->peminjamans()
            ->where('buku_id', $buku->id)
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->exists();

        if ($sudahAda) {
            return back()->with('error', 'Kamu sudah memiliki pengajuan aktif untuk buku ini.');
        }

        // Buat pengajuan dengan status menunggu (BELUM kurangi stok)
        Peminjaman::create([
            'user_id'        => $user->id,
            'buku_id'        => $buku->id,
            'tanggal_pinjam' => null, // diisi saat admin approve
            'status'         => 'menunggu',
        ]);

        return redirect()->route('user.peminjaman')
            ->with('success', 'Pengajuan pinjam buku "' . $buku->judul . '" berhasil dikirim! Tunggu persetujuan admin.');
    }

    public function batalPengajuan(Peminjaman $peminjaman)
    {
        // Pastikan milik user ini dan masih menunggu
        if ($peminjaman->user_id !== Auth::id() || !$peminjaman->isMenunggu()) {
            return back()->with('error', 'Tidak dapat membatalkan pengajuan ini.');
        }

        $peminjaman->delete();

        return back()->with('success', 'Pengajuan berhasil dibatalkan.');
    }

    public function kembalikan(Peminjaman $peminjaman)
    {
        if ($peminjaman->user_id !== Auth::id()) {
            return back()->with('error', 'Akses ditolak.');
        }

        if (!$peminjaman->isDisetujui()) {
            return back()->with('error', 'Buku ini tidak sedang dalam status dipinjam.');
        }

        // Ubah status jadi mengembalikan — menunggu konfirmasi admin
        $peminjaman->update([
            'status' => 'mengembalikan',
        ]);

        return redirect()->route('user.peminjaman')
            ->with('success', 'Pengajuan pengembalian buku "' . $peminjaman->buku->judul . '" berhasil dikirim! Tunggu konfirmasi admin.');
    }

    public function batalKembalikan(Peminjaman $peminjaman)
    {
        if ($peminjaman->user_id !== Auth::id() || !$peminjaman->isMengembalikan()) {
            return back()->with('error', 'Tidak dapat membatalkan pengajuan ini.');
        }

        $peminjaman->update(['status' => 'disetujui']);

        return back()->with('success', 'Pengajuan pengembalian dibatalkan.');
    }

    public function struk(Peminjaman $peminjaman)
    {
        // Pastikan milik user ini dan sudah dikembalikan
        if ($peminjaman->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$peminjaman->isDikembalikan()) {
            return redirect()->route('user.peminjaman')
                ->with('error', 'Struk hanya tersedia untuk buku yang sudah dikembalikan.');
        }

        $peminjaman->load(['user', 'buku']);

        return view('user.struk', compact('peminjaman'));
    }

    public function profile()
    {
        return view('user.profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'     => 'required|string|max:255',
            'telepon'  => 'nullable|string|max:20',
            'alamat'   => 'nullable|string|max:500',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->name    = $request->name;
        $user->telepon = $request->telepon;
        $user->alamat  = $request->alamat;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
