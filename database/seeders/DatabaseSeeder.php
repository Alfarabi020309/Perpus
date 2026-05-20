<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin ──────────────────────────────────────────────
        User::create([
            'name'       => 'Administrator',
            'email'      => 'admin@perpus.com',
            'password'   => Hash::make('admin123'),
            'role'       => 'admin',
            'no_anggota' => 'ADM0001',
            'telepon'    => '081234567890',
        ]);

        // ── Petugas ────────────────────────────────────────────
        User::create([
            'name'       => 'Petugas Perpustakaan',
            'email'      => 'petugas@perpus.com',
            'password'   => Hash::make('petugas123'),
            'role'       => 'petugas',
            'no_anggota' => 'PTG0001',
            'telepon'    => '082345678901',
        ]);

        // ── Anggota ────────────────────────────────────────────
        $users = [
            ['name' => 'Budi Santoso',  'email' => 'budi@perpus.com',  'no_anggota' => 'AGT0001'],
            ['name' => 'Siti Rahayu',   'email' => 'siti@perpus.com',  'no_anggota' => 'AGT0002'],
            ['name' => 'Ahmad Fauzi',   'email' => 'ahmad@perpus.com', 'no_anggota' => 'AGT0003'],
            ['name' => 'Dewi Lestari',  'email' => 'dewi@perpus.com',  'no_anggota' => 'AGT0004'],
        ];

        foreach ($users as $u) {
            User::create(array_merge($u, [
                'password' => Hash::make('password'),
                'role'     => 'user',
                'telepon'  => '08' . rand(100000000, 999999999),
            ]));
        }

        // ── Kategori ───────────────────────────────────────────────
        $kategoris = [
            ['nama' => 'Fiksi',      'warna' => 'from-purple-500 to-indigo-600',  'ikon' => 'fa-dragon',        'deskripsi' => 'Novel, cerpen, dan karya fiksi lainnya'],
            ['nama' => 'Non-Fiksi',  'warna' => 'from-blue-500 to-cyan-600',      'ikon' => 'fa-lightbulb',     'deskripsi' => 'Buku pengetahuan, motivasi, dan pengembangan diri'],
            ['nama' => 'Sains',      'warna' => 'from-green-500 to-teal-600',     'ikon' => 'fa-flask',         'deskripsi' => 'Ilmu pengetahuan alam dan eksakta'],
            ['nama' => 'Teknologi',  'warna' => 'from-gray-600 to-gray-800',      'ikon' => 'fa-microchip',     'deskripsi' => 'Pemrograman, IT, dan teknologi modern'],
            ['nama' => 'Sejarah',    'warna' => 'from-yellow-600 to-orange-600',  'ikon' => 'fa-landmark',      'deskripsi' => 'Sejarah dunia, nasional, dan peradaban'],
            ['nama' => 'Biografi',   'warna' => 'from-pink-500 to-rose-600',      'ikon' => 'fa-user-circle',   'deskripsi' => 'Kisah hidup tokoh-tokoh inspiratif'],
            ['nama' => 'Pendidikan', 'warna' => 'from-indigo-500 to-blue-600',    'ikon' => 'fa-graduation-cap','deskripsi' => 'Buku pelajaran dan referensi akademik'],
            ['nama' => 'Agama',      'warna' => 'from-emerald-500 to-green-700',  'ikon' => 'fa-star-and-crescent','deskripsi' => 'Buku keagamaan dan spiritual'],
            ['nama' => 'Anak-anak',  'warna' => 'from-orange-400 to-yellow-500',  'ikon' => 'fa-child',         'deskripsi' => 'Buku cerita dan edukasi untuk anak'],
            ['nama' => 'Lainnya',    'warna' => 'from-slate-500 to-slate-700',    'ikon' => 'fa-book',          'deskripsi' => 'Kategori lainnya'],
        ];
        foreach ($kategoris as $k) {
            Kategori::create($k);
        }

        // ── Buku ───────────────────────────────────────────────
        $bukus = [
            ['judul' => 'Laskar Pelangi',                'penulis' => 'Andrea Hirata',         'penerbit' => 'Bentang Pustaka',   'isbn' => '9789791227001', 'tahun' => 2005, 'stok' => 5, 'kategori' => 'Fiksi',      'deskripsi' => 'Novel tentang perjuangan anak-anak Belitung dalam menggapai mimpi di tengah keterbatasan.'],
            ['judul' => 'Bumi Manusia',                  'penulis' => 'Pramoedya Ananta Toer', 'penerbit' => 'Lentera Dipantara', 'isbn' => '9789799731232', 'tahun' => 1980, 'stok' => 3, 'kategori' => 'Fiksi',      'deskripsi' => 'Kisah Minke, pemuda pribumi terpelajar di era kolonial Belanda.'],
            ['judul' => 'Sapiens',                       'penulis' => 'Yuval Noah Harari',     'penerbit' => 'KPG',               'isbn' => '9786024244305', 'tahun' => 2011, 'stok' => 4, 'kategori' => 'Sejarah',    'deskripsi' => 'Sejarah singkat umat manusia dari zaman purba hingga era modern.'],
            ['judul' => 'Atomic Habits',                 'penulis' => 'James Clear',           'penerbit' => 'Gramedia',          'isbn' => '9780735211292', 'tahun' => 2018, 'stok' => 6, 'kategori' => 'Non-Fiksi',  'deskripsi' => 'Cara membangun kebiasaan baik dan menghilangkan kebiasaan buruk secara efektif.'],
            ['judul' => 'Clean Code',                    'penulis' => 'Robert C. Martin',      'penerbit' => 'Prentice Hall',     'isbn' => '9780132350884', 'tahun' => 2008, 'stok' => 2, 'kategori' => 'Teknologi',  'deskripsi' => 'Panduan menulis kode yang bersih, mudah dibaca, dan dipelihara.'],
            ['judul' => 'Filosofi Teras',                'penulis' => 'Henry Manampiring',     'penerbit' => 'Kompas',            'isbn' => '9789797099808', 'tahun' => 2018, 'stok' => 7, 'kategori' => 'Non-Fiksi',  'deskripsi' => 'Filsafat Stoa untuk menghadapi tantangan hidup modern.'],
            ['judul' => 'Harry Potter dan Batu Bertuah', 'penulis' => 'J.K. Rowling',          'penerbit' => 'Gramedia',          'isbn' => '9780439708180', 'tahun' => 1997, 'stok' => 4, 'kategori' => 'Fiksi',      'deskripsi' => 'Petualangan Harry Potter di sekolah sihir Hogwarts.'],
            ['judul' => 'The Pragmatic Programmer',      'penulis' => 'Andrew Hunt',           'penerbit' => 'Addison-Wesley',    'isbn' => '9780135957059', 'tahun' => 1999, 'stok' => 3, 'kategori' => 'Teknologi',  'deskripsi' => 'Panduan praktis menjadi programmer profesional.'],
            ['judul' => 'Sejarah Indonesia Modern',      'penulis' => 'M.C. Ricklefs',         'penerbit' => 'Gadjah Mada UP',    'isbn' => '9789794204320', 'tahun' => 2008, 'stok' => 3, 'kategori' => 'Sejarah',    'deskripsi' => 'Sejarah Indonesia dari abad ke-15 hingga masa kini.'],
            ['judul' => 'Biologi untuk SMA',             'penulis' => 'Campbell & Reece',      'penerbit' => 'Erlangga',          'isbn' => '9780321775658', 'tahun' => 2010, 'stok' => 8, 'kategori' => 'Pendidikan', 'deskripsi' => 'Buku teks biologi komprehensif untuk tingkat SMA.'],
            ['judul' => 'Negeri 5 Menara',               'penulis' => 'Ahmad Fuadi',           'penerbit' => 'Gramedia',          'isbn' => '9789792251432', 'tahun' => 2009, 'stok' => 5, 'kategori' => 'Fiksi',      'deskripsi' => 'Kisah inspiratif santri di pesantren Gontor.'],
            ['judul' => 'Thinking, Fast and Slow',       'penulis' => 'Daniel Kahneman',       'penerbit' => 'Farrar Straus',     'isbn' => '9780374275631', 'tahun' => 2011, 'stok' => 4, 'kategori' => 'Non-Fiksi',  'deskripsi' => 'Bagaimana dua sistem berpikir mempengaruhi keputusan kita.'],
        ];

        foreach ($bukus as $b) {
            Buku::create($b);
        }

        // ── Contoh Peminjaman ──────────────────────────────────
        $anggota = User::where('role', 'user')->get();
        $allBuku = Buku::all();

        // Budi: disetujui (sedang dipinjam) — sudah lewat batas (denda)
        Peminjaman::create([
            'user_id'        => $anggota[0]->id,
            'buku_id'        => $allBuku[0]->id,
            'tanggal_pinjam' => now()->subDays(10)->toDateString(),
            'batas_kembali'  => now()->subDays(3)->toDateString(), // sudah terlambat 3 hari
            'status'         => 'disetujui',
            'approved_at'    => now()->subDays(10),
        ]);
        $allBuku[0]->decrement('stok');

        // Budi: menunggu persetujuan
        Peminjaman::create([
            'user_id' => $anggota[0]->id,
            'buku_id' => $allBuku[3]->id,
            'status'  => 'menunggu',
        ]);

        // Siti: disetujui (masih dalam batas)
        Peminjaman::create([
            'user_id'        => $anggota[1]->id,
            'buku_id'        => $allBuku[2]->id,
            'tanggal_pinjam' => now()->subDays(3)->toDateString(),
            'batas_kembali'  => now()->addDays(4)->toDateString(),
            'status'         => 'disetujui',
            'approved_at'    => now()->subDays(3),
        ]);
        $allBuku[2]->decrement('stok');

        // Ahmad: sudah dikembalikan tepat waktu (tanpa denda)
        Peminjaman::create([
            'user_id'         => $anggota[2]->id,
            'buku_id'         => $allBuku[4]->id,
            'tanggal_pinjam'  => now()->subDays(20)->toDateString(),
            'batas_kembali'   => now()->subDays(13)->toDateString(),
            'tanggal_kembali' => now()->subDays(15)->toDateString(), // kembali sebelum batas
            'status'          => 'dikembalikan',
            'approved_at'     => now()->subDays(20),
            'denda'           => 0,
            'denda_lunas'     => true,
        ]);

        // Dewi: ditolak
        Peminjaman::create([
            'user_id'       => $anggota[3]->id,
            'buku_id'       => $allBuku[5]->id,
            'status'        => 'ditolak',
            'catatan_admin' => 'Stok sedang habis, coba lagi nanti.',
        ]);
    }
}
