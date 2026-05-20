<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller
{
    /** Form tulis ulasan */
    public function create(Peminjaman $peminjaman)
    {
        // Hanya pemilik, sudah dikembalikan, belum pernah ulasan
        if ($peminjaman->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$peminjaman->isDikembalikan()) {
            return redirect()->route('user.peminjaman')
                ->with('error', 'Ulasan hanya bisa diberikan setelah buku dikembalikan.');
        }

        if ($peminjaman->ulasan) {
            return redirect()->route('user.ulasan.show', $peminjaman)
                ->with('info', 'Kamu sudah memberikan ulasan untuk buku ini.');
        }

        $peminjaman->load('buku');

        return view('user.ulasan.create', compact('peminjaman'));
    }

    /** Simpan ulasan */
    public function store(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$peminjaman->isDikembalikan()) {
            return back()->with('error', 'Tidak dapat memberikan ulasan.');
        }

        if ($peminjaman->ulasan) {
            return back()->with('error', 'Kamu sudah memberikan ulasan untuk buku ini.');
        }

        $request->validate([
            'rating'   => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:1000',
        ]);

        Ulasan::create([
            'user_id'       => Auth::id(),
            'buku_id'       => $peminjaman->buku_id,
            'peminjaman_id' => $peminjaman->id,
            'rating'        => $request->rating,
            'komentar'      => $request->komentar,
        ]);

        return redirect()->route('user.peminjaman')
            ->with('success', 'Ulasan berhasil dikirim! Terima kasih atas penilaianmu.');
    }

    /** Lihat ulasan sendiri */
    public function show(Peminjaman $peminjaman)
    {
        if ($peminjaman->user_id !== Auth::id()) {
            abort(403);
        }

        $peminjaman->load(['buku', 'ulasan']);

        return view('user.ulasan.show', compact('peminjaman'));
    }

    /** Hapus ulasan */
    public function destroy(Ulasan $ulasan)
    {
        if ($ulasan->user_id !== Auth::id()) {
            abort(403);
        }

        $ulasan->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}
