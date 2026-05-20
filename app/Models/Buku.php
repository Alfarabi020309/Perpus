<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $fillable = [
        'judul', 'penulis', 'penerbit', 'isbn',
        'tahun', 'stok', 'kategori', 'deskripsi', 'cover',
    ];

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class, 'buku_id');
    }

    public function ulasans()
    {
        return $this->hasMany(Ulasan::class, 'buku_id');
    }

    public function getRatingRataAttribute(): float
    {
        return round($this->ulasans()->avg('rating') ?? 0, 1);
    }

    /**
     * URL gambar cover buku.
     * Prioritas: 1) Upload manual, 2) Open Library by ISBN,
     *            3) Open Library by judul, 4) Google Books by judul+penulis
     */
    public function getCoverImageAttribute(): ?string
    {
        // 1. Cover yang sudah diupload manual
        if ($this->cover && file_exists(public_path('storage/' . $this->cover))) {
            return asset('storage/' . $this->cover);
        }

        // 2. Open Library by ISBN (paling akurat)
        if ($this->isbn) {
            $cleanIsbn = preg_replace('/[^0-9X]/', '', strtoupper($this->isbn));
            if (strlen($cleanIsbn) >= 10) {
                return "https://covers.openlibrary.org/b/isbn/{$cleanIsbn}-L.jpg";
            }
        }

        // 3. Google Books API by judul + penulis (fallback)
        $query = urlencode($this->judul . ' ' . $this->penulis);
        return "https://books.google.com/books/content?vid=ISBN&printsec=frontcover&img=1&zoom=1&source=gbs_api&q={$query}";
    }

    /**
     * Gradient Tailwind untuk fallback cover (saat gambar gagal load)
     */
    public function getCoverGradientAttribute(): string
    {
        $colors = [
            'Fiksi'      => 'from-purple-500 to-indigo-600',
            'Non-Fiksi'  => 'from-blue-500 to-cyan-600',
            'Sains'      => 'from-green-500 to-teal-600',
            'Teknologi'  => 'from-gray-600 to-gray-800',
            'Sejarah'    => 'from-yellow-600 to-orange-600',
            'Biografi'   => 'from-pink-500 to-rose-600',
            'Pendidikan' => 'from-indigo-500 to-blue-600',
            'Agama'      => 'from-emerald-500 to-green-700',
            'Anak-anak'  => 'from-orange-400 to-yellow-500',
            'Lainnya'    => 'from-slate-500 to-slate-700',
        ];

        return $colors[$this->kategori] ?? 'from-slate-500 to-slate-700';
    }

    /**
     * Alias lama agar tidak break view yang masih pakai cover_url
     */
    public function getCoverUrlAttribute(): string
    {
        return $this->cover_gradient;
    }
}
