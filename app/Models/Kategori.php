<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $fillable = ['nama', 'warna', 'ikon', 'deskripsi'];

    public function bukus()
    {
        return $this->hasMany(Buku::class, 'kategori', 'nama');
    }

    public function getBukuCountAttribute(): int
    {
        return Buku::where('kategori', $this->nama)->count();
    }
}
