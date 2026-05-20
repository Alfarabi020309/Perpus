<x-layouts.user title="Beranda">

{{-- WELCOME BANNER --}}
<div class="relative rounded-3xl overflow-hidden mb-7 shadow-2xl"
     style="background: linear-gradient(135deg, #0f0c29 0%, #302b63 40%, #24243e 100%)">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-20 -right-20 w-80 h-80 rounded-full opacity-20"
             style="background: radial-gradient(circle, #a78bfa, transparent)"></div>
        <div class="absolute -bottom-10 -left-10 w-60 h-60 rounded-full opacity-15"
             style="background: radial-gradient(circle, #60a5fa, transparent)"></div>
        <svg class="absolute inset-0 w-full h-full opacity-[0.05]" xmlns="http://www.w3.org/2000/svg">
            <defs><pattern id="g" width="32" height="32" patternUnits="userSpaceOnUse">
                <path d="M 32 0 L 0 0 0 32" fill="none" stroke="white" stroke-width="0.5"/>
            </pattern></defs>
            <rect width="100%" height="100%" fill="url(#g)"/>
        </svg>
    </div>
    <div class="relative px-7 py-7 flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></div>
                <span class="text-purple-200 text-xs font-semibold tracking-wide">Anggota Aktif</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white leading-tight">Halo, {{ Auth::user()->name }}! 👋</h1>
            <p class="text-purple-200 text-sm mt-1.5 flex items-center gap-2">
                <span class="bg-white/15 px-2.5 py-0.5 rounded-full text-xs font-bold text-white">{{ Auth::user()->no_anggota }}</span>
                <span>· {{ now()->translatedFormat('d F Y') }}</span>
            </p>
        </div>
        <div class="hidden sm:block">
            <div class="w-20 h-20 rounded-3xl flex items-center justify-center border border-white/20"
                 style="background: rgba(255,255,255,0.1)">
                <i class="fas fa-book-open text-white/50 text-4xl"></i>
            </div>
        </div>
    </div>
</div>

{{-- STATS --}}
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-7">
    @foreach([
        ['label'=>'Menunggu',        'value'=>$stats['menunggu'],       'icon'=>'fa-hourglass-half', 'bg'=>'from-yellow-400 to-amber-500',  'shadow'=>'shadow-yellow-200'],
        ['label'=>'Sedang Dipinjam', 'value'=>$stats['sedang_pinjam'],  'icon'=>'fa-book-reader',   'bg'=>'from-blue-500 to-cyan-500',     'shadow'=>'shadow-blue-200'],
        ['label'=>'Total Pinjaman',  'value'=>$stats['total_pinjam'],   'icon'=>'fa-history',       'bg'=>'from-violet-500 to-purple-600', 'shadow'=>'shadow-violet-200'],
        ['label'=>'Dikembalikan',    'value'=>$stats['sudah_kembali'],  'icon'=>'fa-check-circle',  'bg'=>'from-emerald-400 to-teal-500',  'shadow'=>'shadow-emerald-200'],
    ] as $s)
    <div class="relative overflow-hidden rounded-3xl p-5 shadow-lg {{ $s['shadow'] }} hover:-translate-y-1 transition-all duration-300"
         style="background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7)); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.8)">
        <div class="absolute -top-3 -right-3 w-16 h-16 rounded-full opacity-20 bg-gradient-to-br {{ $s['bg'] }}"></div>
        <div class="w-11 h-11 rounded-2xl flex items-center justify-center shadow-md mb-4 bg-gradient-to-br {{ $s['bg'] }}">
            <i class="fas {{ $s['icon'] }} text-white text-sm"></i>
        </div>
        <p class="text-3xl font-black text-slate-800 leading-none">{{ $s['value'] }}</p>
        <p class="text-xs text-slate-500 font-bold mt-1.5 uppercase tracking-wide">{{ $s['label'] }}</p>
    </div>
    @endforeach
</div>

{{-- PENGAJUAN MENUNGGU --}}
@if($peminjaman_menunggu->isNotEmpty())
<div class="rounded-3xl overflow-hidden mb-5 shadow-lg"
     style="background: linear-gradient(135deg, #78350f 0%, #92400e 100%); border: 1px solid rgba(255,255,255,0.1)">
    <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center bg-yellow-400">
                <i class="fas fa-hourglass-half text-yellow-900 text-sm"></i>
            </div>
            <div>
                <h2 class="font-bold text-white text-sm">Menunggu Persetujuan Admin</h2>
                <p class="text-amber-300 text-xs">{{ $peminjaman_menunggu->count() }} pengajuan sedang diproses</p>
            </div>
        </div>
    </div>
    <div class="divide-y divide-white/5">
        @foreach($peminjaman_menunggu as $p)
        <div class="px-6 py-4 flex items-center gap-4 hover:bg-white/5 transition">
            <div class="w-12 h-16 rounded-2xl overflow-hidden flex-shrink-0 shadow-md relative bg-amber-900">
                <img src="{{ $p->buku->cover_image }}" alt="{{ $p->buku->judul }}" loading="lazy"
                     class="w-full h-full object-cover absolute inset-0"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                <div class="absolute inset-0 bg-gradient-to-br {{ $p->buku->cover_gradient }} items-center justify-center" style="display:none">
                    <i class="fas fa-book text-white/60 text-sm"></i>
                </div>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-bold text-white truncate">{{ $p->buku->judul }}</p>
                <p class="text-sm text-amber-300 mt-0.5">{{ $p->buku->penulis }}</p>
                <p class="text-xs text-amber-400 mt-1">
                    <i class="fas fa-clock mr-1"></i>Diajukan {{ $p->created_at->diffForHumans() }}
                </p>
            </div>
            <div class="flex flex-col items-end gap-2 flex-shrink-0">
                <span class="px-3 py-1.5 bg-yellow-400/20 text-yellow-300 rounded-xl text-xs font-bold border border-yellow-400/30">
                    <i class="fas fa-hourglass-half mr-1"></i> Menunggu
                </span>
                <form action="{{ route('user.peminjaman.batal', $p) }}" method="POST"
                      onsubmit="return confirm('Batalkan pengajuan ini?')">
                    @csrf @method('DELETE')
                    <button class="text-xs text-amber-400 hover:text-red-300 transition font-medium">
                        <i class="fas fa-times mr-1"></i> Batalkan
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- BUKU AKTIF DIPINJAM --}}
@if($peminjaman_aktif->isNotEmpty())
<div class="rounded-3xl overflow-hidden mb-7 shadow-lg"
     style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); border: 1px solid rgba(255,255,255,0.1)">
    <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center"
                 style="background: linear-gradient(135deg, #f59e0b, #f97316)">
                <i class="fas fa-book-reader text-white text-sm"></i>
            </div>
            <div>
                <h2 class="font-bold text-white text-sm">Sedang Dipinjam</h2>
                <p class="text-indigo-300 text-xs">{{ $peminjaman_aktif->count() }} buku aktif</p>
            </div>
        </div>
        <a href="{{ route('user.peminjaman') }}"
           class="text-xs font-bold text-indigo-300 hover:text-white bg-white/10 hover:bg-white/20 px-3 py-1.5 rounded-xl transition flex items-center gap-1.5">
            Lihat semua <i class="fas fa-arrow-right text-[10px]"></i>
        </a>
    </div>
    <div class="divide-y divide-white/5">
        @foreach($peminjaman_aktif as $p)
        <div class="px-6 py-4 flex items-center gap-4 hover:bg-white/5 transition">
            <div class="w-12 h-16 rounded-2xl overflow-hidden flex-shrink-0 shadow-md relative bg-slate-700">
                <img src="{{ $p->buku->cover_image }}" alt="{{ $p->buku->judul }}" loading="lazy"
                     class="w-full h-full object-cover absolute inset-0"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                <div class="absolute inset-0 bg-gradient-to-br {{ $p->buku->cover_gradient }} items-center justify-center" style="display:none">
                    <i class="fas fa-book text-white/60 text-sm"></i>
                </div>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-bold text-white truncate">{{ $p->buku->judul }}</p>
                <p class="text-sm text-indigo-300 mt-0.5">{{ $p->buku->penulis }}</p>
                <div class="flex items-center gap-1.5 mt-1.5">
                    <div class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></div>
                    <p class="text-xs text-amber-300 font-semibold">Dipinjam {{ $p->tanggal_pinjam ? $p->tanggal_pinjam->diffForHumans() : '' }}</p>
                </div>
            </div>
            <div class="flex-shrink-0 flex flex-col items-end gap-2">
                <span class="px-3 py-1.5 bg-blue-400/20 text-blue-300 rounded-xl text-xs font-bold border border-blue-400/30">Aktif</span>
                <form action="{{ route('user.peminjaman.kembalikan', $p) }}" method="POST"
                      onsubmit="return confirm('Ajukan pengembalian buku ini?\nAdmin akan mengkonfirmasi.')">
                    @csrf @method('PATCH')
                    <button class="inline-flex items-center gap-1.5 text-xs font-bold text-white px-3 py-1.5 rounded-xl transition hover:opacity-90"
                            style="background: linear-gradient(135deg, #10b981, #059669)">
                        <i class="fas fa-undo text-xs"></i> Ajukan Kembali
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- BOTTOM GRID --}}
<div class="grid md:grid-cols-2 gap-6">

    {{-- Quick Actions --}}
    <div>
        <h2 class="font-bold text-slate-700 text-sm mb-3 flex items-center gap-2">
            <i class="fas fa-bolt text-amber-500"></i> Aksi Cepat
        </h2>
        <div class="space-y-2.5">
            @foreach([
                ['route'=>'user.katalog',    'label'=>'Cari & Pinjam Buku',    'desc'=>'Jelajahi koleksi perpustakaan',  'icon'=>'fa-search',         'bg'=>'from-violet-500 to-purple-600',  'card'=>'from-violet-50 to-purple-50',  'border'=>'border-violet-100'],
                ['route'=>'user.peminjaman', 'label'=>'Riwayat Pinjaman',       'desc'=>'Lihat semua riwayat peminjaman', 'icon'=>'fa-clipboard-list', 'bg'=>'from-emerald-400 to-teal-500',   'card'=>'from-emerald-50 to-teal-50',   'border'=>'border-emerald-100'],
                ['route'=>'user.profile',    'label'=>'Profil & Kartu Anggota', 'desc'=>'Kelola informasi akun kamu',     'icon'=>'fa-id-card',        'bg'=>'from-pink-500 to-rose-500',      'card'=>'from-pink-50 to-rose-50',      'border'=>'border-pink-100'],
            ] as $a)
            <a href="{{ route($a['route']) }}"
               class="flex items-center gap-4 bg-gradient-to-r {{ $a['card'] }} border {{ $a['border'] }} rounded-2xl p-4 hover:shadow-lg hover:-translate-y-0.5 transition-all group">
                <div class="w-11 h-11 rounded-2xl flex items-center justify-center shadow-md flex-shrink-0 bg-gradient-to-br {{ $a['bg'] }} group-hover:scale-110 transition">
                    <i class="fas {{ $a['icon'] }} text-white text-sm"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-bold text-slate-800 text-sm">{{ $a['label'] }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $a['desc'] }}</p>
                </div>
                <i class="fas fa-chevron-right text-slate-300 text-xs group-hover:text-indigo-400 group-hover:translate-x-0.5 transition-all"></i>
            </a>
            @endforeach
        </div>
    </div>

    {{-- Riwayat --}}
    <div>
        <h2 class="font-bold text-slate-700 text-sm mb-3 flex items-center gap-2">
            <i class="fas fa-history text-slate-400"></i> Riwayat Terakhir
        </h2>
        @if($riwayat->isEmpty())
            <div class="rounded-2xl p-8 text-center border border-dashed border-slate-200"
                 style="background: linear-gradient(135deg, rgba(255,255,255,0.8), rgba(255,255,255,0.5))">
                <div class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-book text-slate-300 text-2xl"></i>
                </div>
                <p class="text-sm font-semibold text-slate-500">Belum ada riwayat</p>
                <a href="{{ route('user.katalog') }}" class="mt-2 inline-block text-indigo-600 text-xs font-bold hover:underline">
                    Mulai pinjam buku →
                </a>
            </div>
        @else
            <div class="rounded-2xl overflow-hidden divide-y divide-white/50 shadow-lg"
                 style="background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(255,255,255,0.7)); border: 1px solid rgba(255,255,255,0.8)">
                @foreach($riwayat as $p)
                <div class="px-5 py-3.5 flex items-center gap-3 hover:bg-white/60 transition">
                    <div class="w-9 h-12 rounded-xl overflow-hidden flex-shrink-0 shadow-sm relative bg-slate-200">
                        <img src="{{ $p->buku->cover_image }}" alt="{{ $p->buku->judul }}" loading="lazy"
                             class="w-full h-full object-cover absolute inset-0"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                        <div class="absolute inset-0 bg-gradient-to-br {{ $p->buku->cover_gradient }} items-center justify-center" style="display:none">
                            <i class="fas fa-book text-white/60 text-xs"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-slate-800 truncate">{{ $p->buku->judul }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">Kembali {{ $p->tanggal_kembali ? $p->tanggal_kembali->format('d M Y') : '-' }}</p>
                    </div>
                    <div class="w-7 h-7 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check text-emerald-600 text-xs"></i>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

</x-layouts.user>
