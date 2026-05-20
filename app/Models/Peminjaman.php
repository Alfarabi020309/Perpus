<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';

    protected $fillable = [
        'user_id', 'buku_id',
        'tanggal_pinjam', 'batas_kembali', 'tanggal_kembali',
        'status', 'catatan_admin', 'approved_at',
        'denda', 'denda_lunas',
    ];

    protected $casts = [
        'tanggal_pinjam'  => 'date',
        'batas_kembali'   => 'date',
        'tanggal_kembali' => 'date',
        'approved_at'     => 'datetime',
        'denda_lunas'     => 'boolean',
    ];

    // Konstanta denda
    const BATAS_HARI   = 7;       // maks pinjam 7 hari
    const DENDA_PER_HARI = 1000;  // Rp 1.000/hari

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }

    public function ulasan()
    {
        return $this->hasOne(Ulasan::class);
    }

    public function isMenunggu(): bool       { return $this->status === 'menunggu'; }
    public function isDisetujui(): bool      { return $this->status === 'disetujui'; }
    public function isDitolak(): bool        { return $this->status === 'ditolak'; }
    public function isMengembalikan(): bool  { return $this->status === 'mengembalikan'; }
    public function isDikembalikan(): bool   { return $this->status === 'dikembalikan'; }

    /** Hitung hari keterlambatan (0 jika belum terlambat) */
    public function getHariTerlambatAttribute(): int
    {
        if (!$this->batas_kembali) return 0;

        $acuan = $this->tanggal_kembali ?? now()->startOfDay();
        $terlambat = $this->batas_kembali->diffInDays($acuan, false);

        return max(0, (int) $terlambat);
    }

    /** Hitung denda berdasarkan keterlambatan */
    public function getDendaHitungAttribute(): int
    {
        return $this->hari_terlambat * self::DENDA_PER_HARI;
    }

    /** Apakah sudah melewati batas kembali */
    public function getTerlambatAttribute(): bool
    {
        if (!$this->batas_kembali || !$this->isDisetujui()) return false;
        return now()->startOfDay()->gt($this->batas_kembali);
    }

    /** Format denda ke rupiah */
    public function getDendaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->denda, 0, ',', '.');
    }

    /** Format denda hitung ke rupiah */
    public function getDendaHitungFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->denda_hitung, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'menunggu'      => 'Menunggu Persetujuan',
            'disetujui'     => 'Sedang Dipinjam',
            'ditolak'       => 'Ditolak',
            'mengembalikan' => 'Menunggu Konfirmasi Kembali',
            'dikembalikan'  => 'Sudah Dikembalikan',
            default         => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'menunggu'      => 'bg-yellow-100 text-yellow-700 border-yellow-200',
            'disetujui'     => 'bg-blue-100 text-blue-700 border-blue-200',
            'ditolak'       => 'bg-red-100 text-red-700 border-red-200',
            'mengembalikan' => 'bg-orange-100 text-orange-700 border-orange-200',
            'dikembalikan'  => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            default         => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }
}
