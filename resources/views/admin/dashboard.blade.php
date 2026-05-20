<x-layouts.admin title="Dashboard">

{{-- WELCOME BANNER --}}
<div class="relative rounded-3xl overflow-hidden mb-6 shadow-xl"
     style="background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%)">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-16 -right-16 w-72 h-72 rounded-full opacity-20"
             style="background: radial-gradient(circle, #a78bfa, transparent)"></div>
        <div class="absolute -bottom-12 -left-12 w-56 h-56 rounded-full opacity-15"
             style="background: radial-gradient(circle, #60a5fa, transparent)"></div>
        <svg class="absolute inset-0 w-full h-full opacity-[0.05]" xmlns="http://www.w3.org/2000/svg">
            <defs><pattern id="grid" width="32" height="32" patternUnits="userSpaceOnUse">
                <path d="M 32 0 L 0 0 0 32" fill="none" stroke="white" stroke-width="0.5"/>
            </pattern></defs>
            <rect width="100%" height="100%" fill="url(#grid)"/>
        </svg>
    </div>
    <div class="relative px-8 py-7 flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
                <span class="text-purple-200 text-xs font-semibold tracking-wide">Sistem Aktif</span>
            </div>
            <h2 class="text-2xl font-extrabold text-white leading-tight">Halo, {{ Auth::user()->name }}! 👋</h2>
            <p class="text-purple-200 text-sm mt-1.5">{{ now()->translatedFormat('l, d F Y') }} · Selamat bekerja hari ini</p>
        </div>
        <div class="hidden md:flex items-center gap-3">
            <a href="{{ route('admin.buku.create') }}"
               class="flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white px-4 py-2.5 rounded-2xl text-sm font-semibold transition border border-white/20">
                <i class="fas fa-plus text-xs"></i> Tambah Buku
            </a>
            <a href="{{ route('admin.peminjaman.create') }}"
               class="flex items-center gap-2 bg-white text-purple-900 px-4 py-2.5 rounded-2xl text-sm font-black hover:bg-purple-50 transition shadow-lg">
                <i class="fas fa-clipboard-check text-xs"></i> Catat Pinjam
            </a>
        </div>
    </div>
</div>

{{-- STATS --}}
<div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
@php
$cards = [
    ['label'=>'Total Buku',   'value'=>$stats['total_buku'],    'icon'=>'fa-book',               'bg'=>'from-violet-500 to-purple-600',   'shadow'=>'shadow-violet-200'],
    ['label'=>'Total Stok',   'value'=>$stats['total_stok'],    'icon'=>'fa-layer-group',         'bg'=>'from-blue-500 to-cyan-500',       'shadow'=>'shadow-blue-200'],
    ['label'=>'Menunggu',       'value'=>$stats['menunggu'],       'icon'=>'fa-hourglass-half',  'bg'=>'from-yellow-400 to-amber-500',  'shadow'=>'shadow-yellow-200'],
    ['label'=>'Dipinjam',       'value'=>$stats['dipinjam'],       'icon'=>'fa-book-reader',     'bg'=>'from-amber-400 to-orange-500',  'shadow'=>'shadow-amber-200'],
    ['label'=>'Proses Kembali', 'value'=>$stats['mengembalikan'],  'icon'=>'fa-undo',            'bg'=>'from-orange-400 to-red-400',    'shadow'=>'shadow-orange-200'],
    ['label'=>'Dikembalikan',   'value'=>$stats['dikembalikan'],   'icon'=>'fa-check-double',    'bg'=>'from-emerald-400 to-teal-500',  'shadow'=>'shadow-emerald-200'],
    ['label'=>'Anggota',        'value'=>$stats['total_anggota'],  'icon'=>'fa-users',           'bg'=>'from-pink-500 to-rose-500',     'shadow'=>'shadow-pink-200'],
];
@endphp
@foreach($cards as $c)
<div class="relative overflow-hidden rounded-3xl p-5 shadow-lg {{ $c['shadow'] }} hover:-translate-y-1 transition-all duration-300 cursor-default"
     style="background: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0.05) 100%); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2)">
    {{-- Colored blob --}}
    <div class="absolute -top-4 -right-4 w-20 h-20 rounded-full opacity-30 bg-gradient-to-br {{ $c['bg'] }}"></div>
    <div class="relative">
        <div class="w-11 h-11 rounded-2xl flex items-center justify-center shadow-lg mb-4 bg-gradient-to-br {{ $c['bg'] }}">
            <i class="fas {{ $c['icon'] }} text-white text-sm"></i>
        </div>
        <p class="text-3xl font-black text-slate-800 leading-none">{{ $c['value'] }}</p>
        <p class="text-xs text-slate-500 font-bold mt-1.5 uppercase tracking-wide">{{ $c['label'] }}</p>
    </div>
</div>
@endforeach
</div>

{{-- MAIN GRID --}}
<div class="grid lg:grid-cols-5 gap-5">

    {{-- PEMINJAMAN TERBARU --}}
    <div class="lg:col-span-3 rounded-3xl overflow-hidden shadow-lg"
         style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); border: 1px solid rgba(255,255,255,0.1)">
        <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center"
                     style="background: rgba(255,255,255,0.15)">
                    <i class="fas fa-clock text-white text-sm"></i>
                </div>
                <div>
                    <h2 class="font-bold text-white text-sm">Peminjaman Terbaru</h2>
                    <p class="text-indigo-300 text-xs">{{ $peminjaman_terbaru->count() }} transaksi terakhir</p>
                </div>
            </div>
            <a href="{{ route('admin.peminjaman.index') }}"
               class="text-xs font-bold text-indigo-300 hover:text-white transition flex items-center gap-1.5 bg-white/10 hover:bg-white/20 px-3 py-1.5 rounded-xl">
                Lihat semua <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        @if($peminjaman_terbaru->isEmpty())
            <div class="py-16 text-center">
                <i class="fas fa-inbox text-white/20 text-4xl mb-3 block"></i>
                <p class="text-white/40 text-sm font-medium">Belum ada peminjaman</p>
            </div>
        @else
            <div class="divide-y divide-white/5">
                @foreach($peminjaman_terbaru as $p)
                <div class="px-6 py-3.5 flex items-center gap-4 hover:bg-white/5 transition group">
                    <div class="w-10 h-10 rounded-2xl flex items-center justify-center text-white font-black text-sm flex-shrink-0"
                         style="background: linear-gradient(135deg, #8b5cf6, #6366f1)">
                        {{ strtoupper(substr($p->user->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-white truncate">{{ $p->buku->judul }}</p>
                        <p class="text-xs text-indigo-300 mt-0.5">
                            {{ $p->user->name }} · {{ $p->tanggal_pinjam ? $p->tanggal_pinjam->format('d M Y') : 'Menunggu' }}
                        </p>
                    </div>
                    @if($p->status === 'disetujui')
                        <span class="px-3 py-1.5 bg-blue-400/20 text-blue-300 rounded-xl text-xs font-bold flex-shrink-0">
                            <div class="inline-block w-1.5 h-1.5 rounded-full bg-blue-400 animate-pulse mr-1"></div>
                            Sedang Dipinjam
                        </span>
                    @elseif($p->status === 'menunggu')
                        <span class="px-3 py-1.5 bg-yellow-400/20 text-yellow-300 rounded-xl text-xs font-bold flex-shrink-0">
                            <i class="fas fa-hourglass-half mr-1"></i>Menunggu
                        </span>
                    @elseif($p->status === 'mengembalikan')
                        <span class="px-3 py-1.5 bg-orange-400/20 text-orange-300 rounded-xl text-xs font-bold flex-shrink-0">
                            <i class="fas fa-undo mr-1 animate-pulse"></i>Proses Kembali
                        </span>
                    @elseif($p->status === 'dikembalikan')
                        <span class="px-3 py-1.5 bg-emerald-400/20 text-emerald-300 rounded-xl text-xs font-bold flex-shrink-0">
                            <i class="fas fa-check-circle mr-1"></i>Sudah Dikembalikan
                        </span>
                    @else
                        <span class="px-3 py-1.5 bg-red-400/20 text-red-300 rounded-xl text-xs font-bold flex-shrink-0">
                            <i class="fas fa-times mr-1"></i>Ditolak
                        </span>
                    @endif
                </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- RIGHT COLUMN --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- BUKU POPULER --}}
        <div class="rounded-3xl overflow-hidden shadow-lg"
             style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border: 1px solid rgba(255,255,255,0.08)">
            <div class="px-5 py-4 border-b border-white/10 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center"
                     style="background: linear-gradient(135deg, #f59e0b, #f97316)">
                    <i class="fas fa-fire text-white text-sm"></i>
                </div>
                <div>
                    <h2 class="font-bold text-white text-sm">Buku Populer</h2>
                    <p class="text-slate-400 text-xs">Paling banyak dipinjam</p>
                </div>
            </div>
            @if($buku_populer->isEmpty())
                <div class="py-8 text-center text-slate-500 text-sm">Belum ada data</div>
            @else
                <div class="p-3 space-y-1">
                    @foreach($buku_populer as $i => $b)
                    <div class="flex items-center gap-3 px-3 py-2.5 rounded-2xl hover:bg-white/5 transition">
                        <div class="w-8 h-8 rounded-xl flex items-center justify-center text-xs font-black flex-shrink-0
                            {{ $i===0 ? 'text-yellow-900' : ($i===1 ? 'text-slate-600' : ($i===2 ? 'text-orange-900' : 'text-slate-500')) }}"
                             style="background: {{ $i===0 ? 'linear-gradient(135deg,#fbbf24,#f59e0b)' : ($i===1 ? 'linear-gradient(135deg,#e2e8f0,#cbd5e1)' : ($i===2 ? 'linear-gradient(135deg,#fb923c,#f97316)' : 'rgba(255,255,255,0.1)')) }}">
                            {{ $i + 1 }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-white truncate">{{ $b->judul }}</p>
                            <p class="text-xs text-slate-400">{{ $b->peminjamans_count }}× dipinjam</p>
                        </div>
                        @if($i === 0)<i class="fas fa-crown text-yellow-400 text-xs flex-shrink-0"></i>@endif
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- QUICK ACTIONS --}}
        <div class="rounded-3xl overflow-hidden shadow-lg p-5"
             style="background: linear-gradient(135deg, #064e3b 0%, #065f46 100%); border: 1px solid rgba(255,255,255,0.08)">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center"
                     style="background: rgba(255,255,255,0.15)">
                    <i class="fas fa-bolt text-white text-sm"></i>
                </div>
                <h2 class="font-bold text-white text-sm">Aksi Cepat</h2>
            </div>
            <div class="space-y-2">
                @foreach([
                    ['route'=>'admin.buku.create',       'label'=>'Tambah Buku Baru',  'icon'=>'fa-plus',            'bg'=>'rgba(99,102,241,0.3)',  'hover'=>'rgba(99,102,241,0.5)'],
                    ['route'=>'admin.peminjaman.create', 'label'=>'Catat Peminjaman',  'icon'=>'fa-clipboard-check', 'bg'=>'rgba(16,185,129,0.3)',  'hover'=>'rgba(16,185,129,0.5)'],
                    ['route'=>'admin.anggota',           'label'=>'Kelola Anggota',    'icon'=>'fa-users',           'bg'=>'rgba(236,72,153,0.3)',  'hover'=>'rgba(236,72,153,0.5)'],
                ] as $action)
                <a href="{{ route($action['route']) }}"
                   class="flex items-center gap-3 p-3 rounded-2xl transition group"
                   style="background: {{ $action['bg'] }}; border: 1px solid rgba(255,255,255,0.1)"
                   onmouseover="this.style.background='{{ $action['hover'] }}'"
                   onmouseout="this.style.background='{{ $action['bg'] }}'">
                    <div class="w-8 h-8 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                        <i class="fas {{ $action['icon'] }} text-white text-xs"></i>
                    </div>
                    <span class="text-sm font-semibold text-white">{{ $action['label'] }}</span>
                    <i class="fas fa-chevron-right text-white/40 ml-auto text-xs group-hover:translate-x-0.5 transition-transform"></i>
                </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

</x-layouts.admin>
