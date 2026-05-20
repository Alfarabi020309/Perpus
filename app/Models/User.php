<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'no_anggota', 'telepon', 'alamat',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function isAdmin(): bool    { return $this->role === 'admin'; }
    public function isPetugas(): bool  { return $this->role === 'petugas'; }
    public function isStaff(): bool    { return in_array($this->role, ['admin', 'petugas']); }
    public function isUser(): bool     { return $this->role === 'user'; }

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function activePeminjaman()
    {
        return $this->hasMany(Peminjaman::class)->where('status', 'disetujui');
    }
}
