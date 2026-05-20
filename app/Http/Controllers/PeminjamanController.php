<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'buku']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->whereHas('buku', fn($b) => $b->where('judul', 'like', "%$s%"))
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%$s%"));
            });
        }

        $peminjamans        = $query->latest()->paginate(10);
        $menungguCount      = Peminjaman::where('status', 'menunggu')->count();
        $mengembalikanCount = Peminjaman::where('status', 'mengembalikan')->count();

        // Hitung total denda belum lunas
        $totalDendaBelumLunas = Peminjaman::where('denda', '>', 0)
            ->where('denda_lunas', false)
            ->sum('denda');

        return view('admin.peminjaman.index', compact(
            'peminjamans', 'menungguCount', 'mengembalikanCount', 'totalDendaBelumLunas'
        ));
    }

    public function create()
    {
        $bukus   = Buku::where('stok', '>', 0)->orderBy('judul')->get();
        $anggota = User::where('role', 'user')->orderBy('name')->get();

        return view('admin.peminjaman.create', compact('bukus', 'anggota'));
    }

    /** Admin catat peminjaman langsung */
    public function store(Request $request)
    {
        $request->validate([
            'user_id'        => 'required|exists:users,id',
            'buku_id'        => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->stok <= 0) {
            return back()->withErrors(['buku_id' => 'Stok buku habis.'])->withInput();
        }

        $tanggalPinjam = $request->tanggal_pinjam;
        $batasKembali  = \Carbon\Carbon::parse($tanggalPinjam)
            ->addDays(Peminjaman::BATAS_HARI)->toDateString();

        Peminjaman::create([
            'user_id'        => $request->user_id,
            'buku_id'        => $request->buku_id,
            'tanggal_pinjam' => $tanggalPinjam,
            'batas_kembali'  => $batasKembali,
            'status'         => 'disetujui',
            'approved_at'    => now(),
        ]);

        $buku->decrement('stok');

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Peminjaman dicatat! Batas kembali: ' . \Carbon\Carbon::parse($batasKembali)->format('d M Y'));
    }

    /** Admin setujui pengajuan user */
    public function approve(Peminjaman $peminjaman)
    {
        if (!$peminjaman->isMenunggu()) {
            return back()->with('error', 'Pengajuan ini tidak dalam status menunggu.');
        }

        if ($peminjaman->buku->stok <= 0) {
            return back()->with('error', 'Stok buku habis, tidak bisa disetujui.');
        }

        $tanggalPinjam = now()->toDateString();
        $batasKembali  = now()->addDays(Peminjaman::BATAS_HARI)->toDateString();

        $peminjaman->update([
            'status'         => 'disetujui',
            'tanggal_pinjam' => $tanggalPinjam,
            'batas_kembali'  => $batasKembali,
            'approved_at'    => now(),
            'catatan_admin'  => null,
        ]);

        $peminjaman->buku->decrement('stok');

        return back()->with('success',
            'Pengajuan "' . $peminjaman->buku->judul . '" disetujui! ' .
            'Batas kembali: ' . \Carbon\Carbon::parse($batasKembali)->format('d M Y')
        );
    }

    /** Admin tolak pengajuan */
    public function reject(Request $request, Peminjaman $peminjaman)
    {
        if (!$peminjaman->isMenunggu()) {
            return back()->with('error', 'Pengajuan ini tidak dalam status menunggu.');
        }

        $peminjaman->update([
            'status'        => 'ditolak',
            'catatan_admin' => $request->catatan,
        ]);

        return back()->with('success', 'Pengajuan berhasil ditolak.');
    }

    /** Admin konfirmasi pengembalian — hitung denda */
    public function konfirmasiKembali(Peminjaman $peminjaman)
    {
        if (!$peminjaman->isMengembalikan()) {
            return back()->with('error', 'Status peminjaman tidak valid.');
        }

        $tanggalKembali = now()->toDateString();
        $denda          = $peminjaman->denda_hitung; // hitung dari model

        $peminjaman->update([
            'status'          => 'dikembalikan',
            'tanggal_kembali' => $tanggalKembali,
            'denda'           => $denda,
            'denda_lunas'     => $denda === 0, // langsung lunas kalau tidak ada denda
        ]);

        $peminjaman->buku->increment('stok');

        $msg = 'Pengembalian "' . $peminjaman->buku->judul . '" dikonfirmasi!';
        if ($denda > 0) {
            $msg .= ' Denda keterlambatan: Rp ' . number_format($denda, 0, ',', '.');
        }

        return back()->with($denda > 0 ? 'warning' : 'success', $msg);
    }

    /** Admin tandai denda sudah lunas */
    public function lunasDenda(Peminjaman $peminjaman)
    {
        if ($peminjaman->denda_lunas) {
            return back()->with('error', 'Denda sudah lunas.');
        }

        $peminjaman->update(['denda_lunas' => true]);

        return back()->with('success', 'Denda Rp ' . number_format($peminjaman->denda, 0, ',', '.') . ' telah dilunasi!');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        if ($peminjaman->isDisetujui() || $peminjaman->isMengembalikan()) {
            $peminjaman->buku->increment('stok');
        }

        $peminjaman->delete();

        return back()->with('success', 'Data peminjaman berhasil dihapus!');
    }
}
