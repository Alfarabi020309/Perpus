<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Buku;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::withCount(['bukus'])->orderBy('nama')->get();
        return view('admin.kategori.index', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'      => 'required|string|max:100|unique:kategoris,nama',
            'warna'     => 'required|string',
            'ikon'      => 'required|string',
            'deskripsi' => 'nullable|string|max:255',
        ]);

        Kategori::create($request->only('nama', 'warna', 'ikon', 'deskripsi'));

        return back()->with('success', 'Kategori "' . $request->nama . '" berhasil ditambahkan!');
    }

    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'nama'      => 'required|string|max:100|unique:kategoris,nama,' . $kategori->id,
            'warna'     => 'required|string',
            'ikon'      => 'required|string',
            'deskripsi' => 'nullable|string|max:255',
        ]);

        $namaLama = $kategori->nama;

        $kategori->update($request->only('nama', 'warna', 'ikon', 'deskripsi'));

        // Update semua buku yang pakai kategori lama
        if ($namaLama !== $request->nama) {
            Buku::where('kategori', $namaLama)->update(['kategori' => $request->nama]);
        }

        return back()->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(Kategori $kategori)
    {
        $jumlahBuku = Buku::where('kategori', $kategori->nama)->count();

        if ($jumlahBuku > 0) {
            // Set kategori buku jadi null
            Buku::where('kategori', $kategori->nama)->update(['kategori' => null]);
        }

        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus.' .
            ($jumlahBuku > 0 ? " $jumlahBuku buku dikosongkan kategorinya." : ''));
    }
}
