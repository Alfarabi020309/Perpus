<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('judul', 'like', "%$s%")
                  ->orWhere('penulis', 'like', "%$s%")
                  ->orWhere('kategori', 'like', "%$s%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $buku      = $query->latest()->paginate(10);
        $kategoris = \App\Models\Kategori::orderBy('nama')->pluck('nama');

        return view('admin.buku.index', compact('buku', 'kategoris'));
    }

    public function create()
    {
        $kategoris = \App\Models\Kategori::orderBy('nama')->pluck('nama');
        return view('admin.buku.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'     => 'required|string|max:255',
            'penulis'   => 'required|string|max:255',
            'tahun'     => 'required|integer|min:1900|max:' . date('Y'),
            'stok'      => 'required|integer|min:0',
            'kategori'  => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'isbn'      => 'nullable|string|max:20',
            'penerbit'  => 'nullable|string|max:255',
            'cover'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('cover')) {
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        } else {
            unset($validated['cover']);
        }

        Buku::create($validated);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku "' . $validated['judul'] . '" berhasil ditambahkan!');
    }

    public function show(Buku $buku)
    {
        $peminjamans = $buku->peminjamans()->with('user')->latest()->paginate(10);
        return view('admin.buku.show', compact('buku', 'peminjamans'));
    }

    public function edit(Buku $buku)
    {
        $kategoris = \App\Models\Kategori::orderBy('nama')->pluck('nama');
        return view('admin.buku.edit', compact('buku', 'kategoris'));
    }

    public function update(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'judul'     => 'required|string|max:255',
            'penulis'   => 'required|string|max:255',
            'tahun'     => 'required|integer|min:1900|max:' . date('Y'),
            'stok'      => 'required|integer|min:0',
            'kategori'  => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'isbn'      => 'nullable|string|max:20',
            'penerbit'  => 'nullable|string|max:255',
            'cover'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('cover')) {
            // Hapus cover lama
            if ($buku->cover) {
                \Storage::disk('public')->delete($buku->cover);
            }
            $validated['cover'] = $request->file('cover')->store('covers', 'public');
        } else {
            unset($validated['cover']);
        }

        // Hapus cover jika user centang "hapus cover"
        if ($request->boolean('hapus_cover') && $buku->cover) {
            \Storage::disk('public')->delete($buku->cover);
            $validated['cover'] = null;
        }

        $buku->update($validated);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();
        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil dihapus!');
    }
}
