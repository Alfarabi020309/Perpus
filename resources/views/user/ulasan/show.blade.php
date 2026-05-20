<x-layouts.user title="Ulasan Saya">

<div class="max-w-2xl mx-auto">

    <nav class="flex items-center gap-2 text-sm text-slate-400 mb-6 font-medium">
        <a href="{{ route('user.peminjaman') }}" class="hover:text-indigo-600 transition">Pinjaman Saya</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-slate-700">Ulasan</span>
    </nav>

    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        {{-- Header --}}
        <div class="px-7 py-5 border-b border-slate-50 flex items-center gap-4">
            <div class="w-14 h-20 rounded-2xl overflow-hidden flex-shrink-0 shadow-md relative bg-slate-100">
                <img src="{{ $peminjaman->buku->cover_image }}" alt="{{ $peminjaman->buku->judul }}"
                     class="w-full h-full object-cover absolute inset-0"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                <div class="absolute inset-0 bg-gradient-to-br {{ $peminjaman->buku->cover_gradient }} items-center justify-center" style="display:none">
                    <i class="fas fa-book text-white/60"></i>
                </div>
            </div>
            <div>
                <h2 class="font-extrabold text-slate-800">{{ $peminjaman->buku->judul }}</h2>
                <p class="text-slate-500 text-sm">{{ $peminjaman->buku->penulis }}</p>
            </div>
        </div>

        {{-- Ulasan --}}
        @if($peminjaman->ulasan)
        <div class="px-7 py-6">
            {{-- Bintang --}}
            <div class="flex items-center gap-1 mb-3">
                @for($i = 1; $i <= 5; $i++)
                    <span class="text-2xl {{ $i <= $peminjaman->ulasan->rating ? 'text-amber-400' : 'text-slate-200' }}">★</span>
                @endfor
                <span class="ml-2 text-sm font-bold text-slate-600">{{ $peminjaman->ulasan->rating }}/5</span>
            </div>

            {{-- Komentar --}}
            @if($peminjaman->ulasan->komentar)
                <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100 mb-4">
                    <p class="text-slate-700 text-sm leading-relaxed">{{ $peminjaman->ulasan->komentar }}</p>
                </div>
            @endif

            <p class="text-xs text-slate-400 font-medium">
                <i class="fas fa-clock mr-1"></i>
                Diulas {{ $peminjaman->ulasan->created_at->diffForHumans() }}
            </p>

            {{-- Hapus --}}
            <form action="{{ route('user.ulasan.destroy', $peminjaman->ulasan) }}" method="POST"
                  onsubmit="return confirm('Hapus ulasan ini?')" class="mt-4">
                @csrf @method('DELETE')
                <button class="text-xs text-red-400 hover:text-red-600 font-semibold transition flex items-center gap-1">
                    <i class="fas fa-trash text-xs"></i> Hapus Ulasan
                </button>
            </form>
        </div>
        @else
        <div class="px-7 py-10 text-center">
            <p class="text-slate-400 text-sm mb-4">Belum ada ulasan</p>
            <a href="{{ route('user.ulasan.create', $peminjaman) }}"
               class="inline-flex items-center gap-2 text-white px-5 py-2.5 rounded-2xl text-sm font-bold transition hover:-translate-y-0.5"
               style="background: linear-gradient(135deg, #f59e0b, #f97316)">
                <i class="fas fa-star text-xs"></i> Tulis Ulasan
            </a>
        </div>
        @endif
    </div>

    <a href="{{ route('user.peminjaman') }}"
       class="inline-flex items-center gap-2 text-sm font-bold text-indigo-600 hover:text-indigo-800 transition bg-indigo-50 hover:bg-indigo-100 px-4 py-2.5 rounded-2xl mt-5">
        <i class="fas fa-arrow-left text-xs"></i> Kembali
    </a>
</div>

</x-layouts.user>
