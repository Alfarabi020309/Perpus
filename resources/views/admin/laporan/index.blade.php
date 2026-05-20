<x-layouts.admin title="Laporan">

{{-- ═══ HEADER ═══ --}}
<div class="relative rounded-3xl overflow-hidden mb-6 shadow-xl"
     style="background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%)">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-16 -right-16 w-72 h-72 rounded-full opacity-20"
             style="background: radial-gradient(circle, #a78bfa, transparent)"></div>
        <div class="absolute -bottom-12 -left-12 w-56 h-56 rounded-full opacity-15"
             style="background: radial-gradient(circle, #60a5fa, transparent)"></div>
    </div>
    <div class="relative px-8 py-7 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
                <span class="text-purple-200 text-xs font-semibold tracking-wide">Data Real-time</span>
            </div>
            <h2 class="text-2xl font-extrabold text-white leading-tight">Laporan Perpustakaan</h2>
            <p class="text-purple-200 text-sm mt-1.5">Tahun {{ $tahun }} · {{ now()->translatedFormat('d F Y') }}</p>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            {{-- Filter Tahun --}}
            <form method="GET" action="{{ route('admin.laporan.index') }}" class="flex items-center gap-2">
                <select name="tahun" onchange="this.form.submit()"
                        class="bg-white/10 border border-white/20 text-white text-sm rounded-2xl px-4 py-2.5 font-semibold focus:outline-none focus:ring-2 focus:ring-white/30 cursor-pointer">
                    @foreach($daftarTahun as $t)
                        <option value="{{ $t }}" {{ $t == $tahun ? 'selected' : '' }}
                                style="background:#302b63; color:white">{{ $t }}</option>
                    @endforeach
                </select>
            </form>
            {{-- Cetak --}}
            <button onclick="window.print()"
                    class="flex items-center gap-2 bg-white text-purple-900 px-4 py-2.5 rounded-2xl text-sm font-black hover:bg-purple-50 transition shadow-lg print:hidden">
                <i class="fas fa-print text-xs"></i> Cetak Laporan
            </button>
        </div>
    </div>
</div>

{{-- ═══ STAT CARDS ═══ --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
@php
$statCards = [
    [
        'label'  => 'Total Peminjaman',
        'value'  => number_format($totalPeminjaman),
        'sub'    => 'Tahun ' . $tahun,
        'icon'   => 'fa-clipboard-list',
        'bg'     => 'from-violet-500 to-purple-600',
        'shadow' => 'shadow-violet-200',
    ],
    [
        'label'  => 'Denda Terkumpul',
        'value'  => 'Rp ' . number_format($totalDenda, 0, ',', '.'),
        'sub'    => 'Semua waktu',
        'icon'   => 'fa-coins',
        'bg'     => 'from-emerald-500 to-teal-600',
        'shadow' => 'shadow-emerald-200',
    ],
    [
        'label'  => 'Denda Belum Lunas',
        'value'  => 'Rp ' . number_format($totalDendaBelumLunas, 0, ',', '.'),
        'sub'    => 'Perlu ditagih',
        'icon'   => 'fa-exclamation-circle',
        'bg'     => 'from-red-500 to-rose-600',
        'shadow' => 'shadow-red-200',
    ],
    [
        'label'  => 'Total Buku',
        'value'  => number_format($totalBuku),
        'sub'    => 'Dalam koleksi',
        'icon'   => 'fa-book',
        'bg'     => 'from-blue-500 to-cyan-500',
        'shadow' => 'shadow-blue-200',
    ],
];
@endphp
@foreach($statCards as $card)
<div class="relative overflow-hidden rounded-3xl p-5 shadow-lg {{ $card['shadow'] }} hover:-translate-y-1 transition-all duration-300 bg-white">
    <div class="absolute -top-4 -right-4 w-20 h-20 rounded-full opacity-10 bg-gradient-to-br {{ $card['bg'] }}"></div>
    <div class="relative">
        <div class="w-11 h-11 rounded-2xl flex items-center justify-center shadow-lg mb-4 bg-gradient-to-br {{ $card['bg'] }}">
            <i class="fas {{ $card['icon'] }} text-white text-sm"></i>
        </div>
        <p class="text-xl font-black text-slate-800 leading-none">{{ $card['value'] }}</p>
        <p class="text-xs text-slate-500 font-bold mt-1.5 uppercase tracking-wide">{{ $card['label'] }}</p>
        <p class="text-[11px] text-slate-400 mt-0.5">{{ $card['sub'] }}</p>
    </div>
</div>
@endforeach
</div>

{{-- ═══ PEMINJAMAN PER BULAN ═══ --}}
<div class="bg-white rounded-3xl shadow-sm overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center bg-gradient-to-br from-indigo-500 to-purple-600 shadow">
            <i class="fas fa-calendar-alt text-white text-sm"></i>
        </div>
        <div>
            <h3 class="font-bold text-slate-800 text-sm">Peminjaman Per Bulan</h3>
            <p class="text-slate-400 text-xs">Rekap 12 bulan tahun {{ $tahun }}</p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="text-left px-6 py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">Bulan</th>
                    <th class="text-center px-4 py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">Jumlah Pinjam</th>
                    <th class="text-center px-4 py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">Jumlah Kembali</th>
                    <th class="text-right px-6 py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">Total Denda</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($peminjamanPerBulan as $row)
                <tr class="table-row hover:bg-slate-50/60 transition">
                    <td class="px-6 py-3.5 font-semibold text-slate-700">{{ $row['nama_bulan'] }}</td>
                    <td class="px-4 py-3.5 text-center">
                        @if($row['jumlah_pinjam'] > 0)
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-indigo-100 text-indigo-700 font-bold text-sm">
                                {{ $row['jumlah_pinjam'] }}
                            </span>
                        @else
                            <span class="text-slate-300 font-medium">—</span>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 text-center">
                        @if($row['jumlah_kembali'] > 0)
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 font-bold text-sm">
                                {{ $row['jumlah_kembali'] }}
                            </span>
                        @else
                            <span class="text-slate-300 font-medium">—</span>
                        @endif
                    </td>
                    <td class="px-6 py-3.5 text-right font-semibold {{ $row['jumlah_denda'] > 0 ? 'text-red-600' : 'text-slate-300' }}">
                        {{ $row['jumlah_denda'] > 0 ? 'Rp ' . number_format($row['jumlah_denda'], 0, ',', '.') : '—' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="bg-slate-50 border-t-2 border-slate-200">
                    <td class="px-6 py-3.5 font-black text-slate-700 text-sm">Total</td>
                    <td class="px-4 py-3.5 text-center font-black text-indigo-700">
                        {{ array_sum(array_column($peminjamanPerBulan, 'jumlah_pinjam')) }}
                    </td>
                    <td class="px-4 py-3.5 text-center font-black text-emerald-700">
                        {{ array_sum(array_column($peminjamanPerBulan, 'jumlah_kembali')) }}
                    </td>
                    <td class="px-6 py-3.5 text-right font-black text-red-600">
                        Rp {{ number_format(array_sum(array_column($peminjamanPerBulan, 'jumlah_denda')), 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

{{-- ═══ BUKU TERPOPULER ═══ --}}
<div class="bg-white rounded-3xl shadow-sm overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center bg-gradient-to-br from-amber-400 to-orange-500 shadow">
            <i class="fas fa-fire text-white text-sm"></i>
        </div>
        <div>
            <h3 class="font-bold text-slate-800 text-sm">Buku Terpopuler</h3>
            <p class="text-slate-400 text-xs">Top 10 berdasarkan jumlah peminjaman</p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="text-center px-4 py-3 text-xs font-bold text-slate-500 uppercase tracking-wide w-12">#</th>
                    <th class="text-left px-4 py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">Judul</th>
                    <th class="text-left px-4 py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">Penulis</th>
                    <th class="text-left px-4 py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">Kategori</th>
                    <th class="text-center px-4 py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">Total Dipinjam</th>
                    <th class="text-center px-4 py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">Rating</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($bukuTerpopuler as $i => $buku)
                <tr class="table-row hover:bg-slate-50/60 transition">
                    <td class="px-4 py-3.5 text-center">
                        @if($i === 0)
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center mx-auto font-black text-xs"
                                 style="background: linear-gradient(135deg,#fbbf24,#f59e0b); color:#78350f">1</div>
                        @elseif($i === 1)
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center mx-auto font-black text-xs"
                                 style="background: linear-gradient(135deg,#e2e8f0,#cbd5e1); color:#475569">2</div>
                        @elseif($i === 2)
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center mx-auto font-black text-xs"
                                 style="background: linear-gradient(135deg,#fb923c,#f97316); color:#7c2d12">3</div>
                        @else
                            <span class="text-slate-400 font-bold">{{ $i + 1 }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-3.5">
                        <p class="font-semibold text-slate-800 leading-tight">{{ $buku->judul }}</p>
                        @if($buku->isbn)
                            <p class="text-xs text-slate-400 mt-0.5">ISBN: {{ $buku->isbn }}</p>
                        @endif
                    </td>
                    <td class="px-4 py-3.5 text-slate-600">{{ $buku->penulis }}</td>
                    <td class="px-4 py-3.5">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-semibold bg-indigo-50 text-indigo-700">
                            {{ $buku->kategori }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-xl text-xs font-bold bg-amber-50 text-amber-700">
                            {{ $buku->peminjamans_count }}×
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-center">
                        @if($buku->rating_rata > 0)
                            <div class="flex items-center justify-center gap-1">
                                <i class="fas fa-star text-amber-400 text-xs"></i>
                                <span class="font-bold text-slate-700 text-xs">{{ $buku->rating_rata }}</span>
                            </div>
                        @else
                            <span class="text-slate-300 text-xs">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-slate-400 text-sm">
                        <i class="fas fa-book-open text-3xl mb-2 block opacity-30"></i>
                        Belum ada data peminjaman
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ═══ LAPORAN PER KATEGORI ═══ --}}
<div class="bg-white rounded-3xl shadow-sm overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center bg-gradient-to-br from-teal-500 to-emerald-600 shadow">
            <i class="fas fa-tags text-white text-sm"></i>
        </div>
        <div>
            <h3 class="font-bold text-slate-800 text-sm">Laporan Per Kategori</h3>
            <p class="text-slate-400 text-xs">Distribusi buku dan peminjaman per kategori</p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="text-left px-6 py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">Kategori</th>
                    <th class="text-center px-4 py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">Jumlah Buku</th>
                    <th class="text-center px-4 py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">Jumlah Peminjaman</th>
                    <th class="text-left px-6 py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">Proporsi Pinjam</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @php $maxPinjam = $laporanKategori->max('jumlah_peminjaman') ?: 1; @endphp
                @forelse($laporanKategori as $kat)
                <tr class="table-row hover:bg-slate-50/60 transition">
                    <td class="px-6 py-3.5">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center flex-shrink-0"
                                 style="background: {{ $kat['warna'] }}20; color: {{ $kat['warna'] }}">
                                <i class="fas {{ $kat['ikon'] }} text-xs"></i>
                            </div>
                            <span class="font-semibold text-slate-700">{{ $kat['nama'] }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-center">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-slate-100 text-slate-700 font-bold text-sm">
                            {{ $kat['jumlah_buku'] }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-center">
                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-xl text-xs font-bold bg-indigo-50 text-indigo-700">
                            {{ $kat['jumlah_peminjaman'] }}
                        </span>
                    </td>
                    <td class="px-6 py-3.5">
                        <div class="flex items-center gap-2">
                            <div class="flex-1 bg-slate-100 rounded-full h-2 overflow-hidden">
                                <div class="h-2 rounded-full transition-all duration-500"
                                     style="width: {{ $maxPinjam > 0 ? round($kat['jumlah_peminjaman'] / $maxPinjam * 100) : 0 }}%; background: {{ $kat['warna'] }}"></div>
                            </div>
                            <span class="text-xs text-slate-400 font-medium w-8 text-right">
                                {{ $maxPinjam > 0 ? round($kat['jumlah_peminjaman'] / $maxPinjam * 100) : 0 }}%
                            </span>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-slate-400 text-sm">
                        <i class="fas fa-tags text-3xl mb-2 block opacity-30"></i>
                        Belum ada kategori
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ═══ DATA PETUGAS ═══ --}}
<div class="bg-white rounded-3xl shadow-sm overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center bg-gradient-to-br from-pink-500 to-rose-600 shadow">
            <i class="fas fa-user-tie text-white text-sm"></i>
        </div>
        <div>
            <h3 class="font-bold text-slate-800 text-sm">Data Petugas</h3>
            <p class="text-slate-400 text-xs">{{ $dataPetugas->count() }} petugas terdaftar</p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="text-center px-4 py-3 text-xs font-bold text-slate-500 uppercase tracking-wide w-12">No</th>
                    <th class="text-left px-4 py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">Nama</th>
                    <th class="text-left px-4 py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">Email</th>
                    <th class="text-left px-4 py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">No. ID</th>
                    <th class="text-left px-4 py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">Telepon</th>
                    <th class="text-left px-4 py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">Bergabung Sejak</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($dataPetugas as $i => $petugas)
                <tr class="table-row hover:bg-slate-50/60 transition">
                    <td class="px-4 py-3.5 text-center text-slate-400 font-medium">{{ $i + 1 }}</td>
                    <td class="px-4 py-3.5">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center text-white font-bold text-xs flex-shrink-0"
                                 style="background: linear-gradient(135deg, #ec4899, #f43f5e)">
                                {{ strtoupper(substr($petugas->name, 0, 1)) }}
                            </div>
                            <span class="font-semibold text-slate-800">{{ $petugas->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-slate-600">{{ $petugas->email }}</td>
                    <td class="px-4 py-3.5">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-bold bg-pink-50 text-pink-700 font-mono">
                            {{ $petugas->no_anggota ?? '—' }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-slate-600">{{ $petugas->telepon ?? '—' }}</td>
                    <td class="px-4 py-3.5 text-slate-500 text-xs">
                        {{ $petugas->created_at ? $petugas->created_at->translatedFormat('d F Y') : '—' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-slate-400 text-sm">
                        <i class="fas fa-user-tie text-3xl mb-2 block opacity-30"></i>
                        Belum ada petugas terdaftar
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ═══ TANDA TANGAN ═══ --}}
<div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-7 mt-6">
    <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center shadow-sm"
                 style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
                <i class="fas fa-signature text-white text-sm"></i>
            </div>
            <div>
                <h3 class="font-bold text-slate-800 text-sm">Tanda Tangan</h3>
                <p class="text-slate-400 text-xs">Isi nama kepala perpustakaan sebelum mencetak</p>
            </div>
        </div>
        {{-- Form isi nama kepala --}}
        <div class="flex items-center gap-2 print:hidden" x-data>
            <div class="flex flex-col gap-1.5">
                <input type="text" id="nama-kepala" placeholder="Nama Kepala Perpustakaan"
                       oninput="document.getElementById('ttd-nama').textContent = this.value || '________________________'"
                       class="border-2 border-slate-100 rounded-xl px-3 py-2 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium w-64"
                       value="">
                <input type="text" id="nip-kepala" placeholder="NIP (opsional)"
                       oninput="document.getElementById('ttd-nip').textContent = this.value || '____________________'"
                       class="border-2 border-slate-100 rounded-xl px-3 py-2 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium w-64">
            </div>
        </div>
    </div>

    <div class="flex justify-between items-start">

        {{-- Kiri: Mengetahui --}}
        <div class="text-center w-52">
            <p class="text-sm font-semibold text-slate-700 mb-0.5">Mengetahui,</p>
            <p class="text-sm text-slate-500">Kepala Perpustakaan</p>
            <div class="mt-20 mb-2 border-b-2 border-slate-700 w-44 mx-auto"></div>
            <p class="text-sm font-bold text-slate-800">
                ( <span id="ttd-nama">________________________</span> )
            </p>
            <p class="text-xs text-slate-400 mt-0.5">
                NIP. <span id="ttd-nip">____________________</span>
            </p>
        </div>

        {{-- Tengah: Info cetak --}}
        <div class="text-center pt-2">
            <p class="text-xs text-slate-400 mb-1">Dicetak pada</p>
            <p class="text-sm font-bold text-slate-700">{{ now()->translatedFormat('d F Y') }}</p>
            <p class="text-xs text-slate-400 mt-0.5">Pukul {{ now()->format('H:i') }} WIB</p>
            <div class="mt-4 px-4 py-2 bg-slate-50 rounded-2xl border border-slate-100">
                <p class="text-xs text-slate-400 font-medium">PerpusApp</p>
                <p class="text-xs text-slate-300">Sistem Perpustakaan Digital</p>
            </div>
        </div>

        {{-- Kanan: Dibuat oleh --}}
        <div class="text-center w-52">
            <p class="text-sm font-semibold text-slate-700 mb-0.5">Dibuat oleh,</p>
            <p class="text-sm text-slate-500">{{ Auth::user()->isAdmin() ? 'Administrator' : 'Petugas' }}</p>
            <div class="mt-20 mb-2 border-b-2 border-slate-700 w-44 mx-auto"></div>
            <p class="text-sm font-bold text-slate-800">( {{ Auth::user()->name }} )</p>
            <p class="text-xs text-slate-400 mt-0.5">{{ Auth::user()->no_anggota }}</p>
        </div>

    </div>
</div>

{{-- Print styles --}}
<style>
@media print {
    .print\:hidden { display: none !important; }
    body { background: white !important; }
    aside, header { display: none !important; }
    main { padding: 0 !important; overflow: visible !important; height: auto !important; }
    .rounded-3xl { border-radius: 8px !important; }
    .shadow-sm, .shadow-lg, .shadow-xl { box-shadow: none !important; }
    @page { margin: 1.5cm; size: A4; }
}
</style>

</x-layouts.admin>
