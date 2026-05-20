<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjamans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('buku_id')->constrained('bukus')->onDelete('cascade');
            $table->date('tanggal_pinjam')->nullable();
            $table->date('tanggal_kembali')->nullable();
            // menunggu       = user ajukan pinjam, belum disetujui admin
            // disetujui      = admin approve pinjam, stok berkurang
            // ditolak        = admin tolak pengajuan pinjam
            // mengembalikan  = user ajukan kembali, menunggu konfirmasi admin
            // dikembalikan   = admin konfirmasi kembali, stok bertambah
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'mengembalikan', 'dikembalikan'])
                  ->default('menunggu');
            $table->text('catatan_admin')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
    }
};
