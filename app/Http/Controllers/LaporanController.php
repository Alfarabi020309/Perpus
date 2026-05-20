<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tahun = (int) $request->get('tahun', now()->year);

        // ── Laporan peminjaman per bulan (12 bulan dalam tahun dipilih) ──────
        $peminjamanPerBulan = [];
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $base = Peminjaman::whereYear('created_at', $tahun)
                              ->whereMonth('created_at', $bulan);

            $jumlahPinjam   = (clone $base)->count();
            $jumlahKembali  = (clone $base)->where('status', 'dikembalikan')->count();
            $jumlahDenda    = (clone $base)->where('denda', '>', 0)->sum('denda');

            $peminjamanPerBulan[] = [
                'bulan'          => $bulan,
                'nama_bulan'     => \Carbon\Carbon::create()->month($bulan)->translatedFormat('F'),
                'jumlah_pinjam'  => $jumlahPinjam,
                'jumlah_kembali' => $jumlahKembali,
                'jumlah_denda'   => $jumlahDenda,
            ];
        }

        // ── Buku terpopuler (top 10) ─────────────────────────────────────────
        $bukuTerpopuler = Buku::withCount('peminjamans')
            ->with('ulasans')
            ->orderByDesc('peminjamans_count')
            ->limit(10)
            ->get()
            ->map(function ($buku) {
                $buku->rating_rata = round($buku->ulasans->avg('rating') ?? 0, 1);
                return $buku;
            });

        // ── Laporan denda ────────────────────────────────────────────────────
        $totalDenda        = Peminjaman::where('denda', '>', 0)->sum('denda');
        $totalDendaLunas   = Peminjaman::where('denda', '>', 0)->where('denda_lunas', true)->sum('denda');
        $totalDendaBelumLunas = Peminjaman::where('denda', '>', 0)->where('denda_lunas', false)->sum('denda');

        // ── Laporan per kategori ─────────────────────────────────────────────
        $laporanKategori = Kategori::all()->map(function ($kat) {
            $jumlahBuku      = Buku::where('kategori', $kat->nama)->count();
            $jumlahPeminjaman = Peminjaman::whereHas('buku', fn($q) => $q->where('kategori', $kat->nama))->count();
            return [
                'nama'             => $kat->nama,
                'warna'            => $kat->warna ?? '#6366f1',
                'ikon'             => $kat->ikon ?? 'fa-tag',
                'jumlah_buku'      => $jumlahBuku,
                'jumlah_peminjaman'=> $jumlahPeminjaman,
            ];
        })->sortByDesc('jumlah_peminjaman')->values();

        // ── Stat cards ───────────────────────────────────────────────────────
        $totalPeminjaman = Peminjaman::whereYear('created_at', $tahun)->count();
        $totalBuku       = Buku::count();

        // ── Data petugas ─────────────────────────────────────────────────────
        $dataPetugas = User::where('role', 'petugas')
            ->orderBy('created_at')
            ->get();

        // ── Daftar tahun untuk filter ────────────────────────────────────────
        $tahunAwal   = (int) (Peminjaman::min(DB::raw('YEAR(created_at)')) ?? now()->year);
        $tahunAkhir  = now()->year;
        $daftarTahun = range($tahunAkhir, max($tahunAwal, $tahunAkhir - 5));

        return view('admin.laporan.index', compact(
            'tahun',
            'daftarTahun',
            'peminjamanPerBulan',
            'bukuTerpopuler',
            'totalDenda',
            'totalDendaLunas',
            'totalDendaBelumLunas',
            'laporanKategori',
            'totalPeminjaman',
            'totalBuku',
            'dataPetugas'
        ));
    }
}
