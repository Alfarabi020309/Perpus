<x-layouts.user title="Katalog Buku">

<div class="mb-7">
    <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Katalog Buku</h1>
    <p class="text-slate-600 text-sm mt-1">Temukan dan pinjam buku favoritmu</p>
</div>

<form method="GET" class="flex flex-col sm:flex-row gap-3 mb-8">
    <div class="relative flex-1">
        <div class="absolute left-4 top-1/2 -translate-y-1/2 w-8 h-8 rounded-xl bg-indigo-100 flex items-center justify-center">
            <i class="fas fa-search text-indigo-500 text-sm"></i>
        </div>
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari judul atau penulis..."
               class="w-full pl-14 pr-4 py-3.5 border-2 border-white/80 rounded-2xl text-sm focus:outline-none focus:border-indigo-400 transition font-medium placeholder-slate-400"
               style="background: rgba(255,255,255,0.8); backdrop-filter: blur(10px)">
    </div>
    <select name="kategori"
            class="border-2 border-white/80 rounded-2xl px-4 py-3.5 text-sm focus:outline-none focus:border-indigo-400 transition font-semibold text-slate-600 min-w-40"
            style="background: rgba(255,255,255,0.8)">
        <option value="">Semua Kategori</option>
        @foreach($kategoris as $k)
            <option value="{{ $k }}" {{ request('kategori') === $k ? 'selected' : '' }}>{{ $k }}</option>
        @endforeach
    </select>
    <button type="submit"
            class="px-6 py-3.5 rounded-2xl text-sm font-bold text-white transition hover:-translate-y-0.5 hover:shadow-lg"
            style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
        <i class="fas fa-search mr-2"></i> Cari
    </button>
    @if(request('search') || request('kategori'))
        <a href="{{ route('user.katalog') }}"
           class="px-5 py-3.5 rounded-2xl text-sm font-bold transition"
           style="background: rgba(255,255,255,0.8); color: #475569">
            <i class="fas fa-times mr-1"></i> Reset
        </a>
    @endif
</form>

@if($buku->isEmpty())
    <div class="text-center py-24 rounded-3xl" style="background: rgba(255,255,255,0.6)">
        <div class="w-20 h-20 bg-slate-100 rounded-3xl flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-search text-slate-300 text-3xl"></i>
        </div>
        <p class="text-lg font-bold text-slate-500">Buku tidak ditemukan</p>
        <a href="{{ route('user.katalog') }}" class="mt-2 inline-block text-indigo-600 hover:underline text-sm font-semibold">Lihat semua buku</a>
    </div>
@else
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5 mb-8">
        @foreach($buku as $item)
        <a href="{{ route('user.katalog.show', $item) }}"
           class="group rounded-3xl overflow-hidden hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 shadow-lg"
           style="background: rgba(255,255,255,0.85); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.9)">
            <div class="relative h-52 overflow-hidden bg-slate-100">
                <img src="{{ $item->cover_image }}" alt="{{ $item->judul }}" loading="lazy"
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                <div class="absolute inset-0 bg-gradient-to-br {{ $item->cover_gradient }} items-center justify-center flex-col p-4" style="display:none">
                    <i class="fas fa-book text-white/40 text-5xl mb-3"></i>
                    <p class="text-white/80 text-xs font-bold text-center leading-tight line-clamp-3">{{ $item->judul }}</p>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                    <span class="text-white text-xs font-bold flex items-center gap-1.5">
                        <i class="fas fa-eye text-xs"></i> Lihat Detail
                    </span>
                </div>
                @if($item->stok === 0)
                    <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                        <span class="bg-red-500 text-white text-xs font-black px-3 py-1.5 rounded-xl shadow-lg">
                            <i class="fas fa-times mr-1"></i> Habis
                        </span>
                    </div>
                @endif
                @if($item->kategori)
                    <span class="absolute top-2.5 left-2.5 bg-black/40 backdrop-blur-sm text-white text-[10px] font-bold px-2.5 py-1 rounded-xl">
                        {{ $item->kategori }}
                    </span>
                @endif
            </div>
            <div class="p-4">
                <h3 class="font-bold text-slate-800 text-sm leading-tight line-clamp-2 mb-1">{{ $item->judul }}</h3>
                <p class="text-xs text-slate-500 truncate font-medium">{{ $item->penulis }}</p>
                <div class="flex items-center justify-between mt-3 pt-3 border-t border-slate-100">
                    <div class="flex items-center gap-1.5">
                        <div class="w-2 h-2 rounded-full {{ $item->stok > 0 ? 'bg-emerald-400' : 'bg-red-400' }}"></div>
                        <span class="text-xs font-bold {{ $item->stok > 0 ? 'text-emerald-600' : 'text-red-500' }}">
                            {{ $item->stok > 0 ? $item->stok.' tersedia' : 'Habis' }}
                        </span>
                    </div>
                    @php $rata = round($item->ulasans()->avg('rating') ?? 0, 1); @endphp
                    @if($rata > 0)
                        <span class="text-xs font-bold text-amber-500 flex items-center gap-0.5">
                            ★ {{ $rata }}
                        </span>
                    @else
                        <span class="text-xs text-slate-400 font-semibold">{{ $item->tahun }}</span>
                    @endif
                </div>
            </div>
        </a>
        @endforeach
    </div>
    @if($buku->hasPages())
        <div class="flex justify-center">{{ $buku->withQueryString()->links() }}</div>
    @endif
@endif

</x-layouts.user>
