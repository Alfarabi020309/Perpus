<x-layouts.user title="Tulis Ulasan">

<div class="max-w-2xl mx-auto">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-slate-400 mb-6 font-medium">
        <a href="{{ route('user.peminjaman') }}" class="hover:text-indigo-600 transition">Pinjaman Saya</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-slate-700">Tulis Ulasan</span>
    </nav>

    {{-- Info Buku --}}
    <div class="rounded-3xl overflow-hidden mb-5 shadow-lg"
         style="background: linear-gradient(135deg, #1e1b4b 0%, #3730a3 50%, #4f46e5 100%)">
        <div class="p-6 flex items-center gap-5">
            <div class="w-16 h-22 rounded-2xl overflow-hidden flex-shrink-0 shadow-xl relative bg-indigo-900" style="height:88px">
                <img src="{{ $peminjaman->buku->cover_image }}" alt="{{ $peminjaman->buku->judul }}"
                     class="w-full h-full object-cover absolute inset-0"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                <div class="absolute inset-0 bg-gradient-to-br {{ $peminjaman->buku->cover_gradient }} items-center justify-center" style="display:none">
                    <i class="fas fa-book text-white/60 text-xl"></i>
                </div>
            </div>
            <div>
                <p class="text-indigo-300 text-xs font-semibold uppercase tracking-wide mb-1">Berikan ulasan untuk</p>
                <h2 class="text-white font-extrabold text-lg leading-tight">{{ $peminjaman->buku->judul }}</h2>
                <p class="text-indigo-200 text-sm mt-1">{{ $peminjaman->buku->penulis }}</p>
                <p class="text-indigo-300 text-xs mt-1.5">
                    Dipinjam {{ $peminjaman->tanggal_pinjam?->format('d M Y') }} ·
                    Dikembalikan {{ $peminjaman->tanggal_kembali?->format('d M Y') }}
                </p>
            </div>
        </div>
    </div>

    {{-- Form Ulasan --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-7"
         x-data="{ rating: 0, hover: 0 }">

        <h3 class="font-bold text-slate-800 mb-6 flex items-center gap-2">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center shadow-sm"
                 style="background: linear-gradient(135deg, #f59e0b, #f97316)">
                <i class="fas fa-star text-white text-sm"></i>
            </div>
            Tulis Ulasanmu
        </h3>

        <form action="{{ route('user.ulasan.store', $peminjaman) }}" method="POST" class="space-y-6">
            @csrf

            {{-- RATING BINTANG --}}
            <div>
                <label class="block text-xs font-black text-slate-600 mb-3 uppercase tracking-wide">
                    Rating <span class="text-red-500">*</span>
                </label>

                <div class="flex items-center gap-2 mb-2">
                    @for($i = 1; $i <= 5; $i++)
                    <button type="button"
                            @click="rating = {{ $i }}"
                            @mouseenter="hover = {{ $i }}"
                            @mouseleave="hover = 0"
                            class="text-4xl transition-transform hover:scale-110 focus:outline-none">
                        <span :class="(hover || rating) >= {{ $i }} ? 'text-amber-400' : 'text-slate-200'">★</span>
                    </button>
                    @endfor
                    <input type="hidden" name="rating" :value="rating">
                    <span class="ml-3 text-sm font-bold text-slate-500" x-text="
                        rating === 0 ? 'Pilih rating' :
                        rating === 1 ? '⭐ Sangat Buruk' :
                        rating === 2 ? '⭐⭐ Buruk' :
                        rating === 3 ? '⭐⭐⭐ Cukup' :
                        rating === 4 ? '⭐⭐⭐⭐ Bagus' :
                        '⭐⭐⭐⭐⭐ Sangat Bagus'
                    "></span>
                </div>

                @error('rating')
                    <p class="text-red-500 text-xs font-medium mt-1">
                        <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                    </p>
                @enderror
            </div>

            {{-- KOMENTAR --}}
            <div>
                <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">
                    Komentar <span class="text-slate-400 font-normal normal-case">(opsional)</span>
                </label>
                <textarea name="komentar" rows="4"
                          class="w-full border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition resize-none font-medium"
                          placeholder="Bagikan pengalamanmu membaca buku ini... Apakah ceritanya menarik? Apakah kamu merekomendasikannya?">{{ old('komentar') }}</textarea>
                @error('komentar')
                    <p class="text-red-500 text-xs font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- SUBMIT --}}
            <div class="flex gap-3 pt-2">
                <button type="submit"
                        :disabled="rating === 0"
                        :class="rating === 0 ? 'opacity-50 cursor-not-allowed' : 'hover:-translate-y-0.5 hover:shadow-lg'"
                        class="flex items-center gap-2 text-white px-6 py-3 rounded-2xl text-sm font-bold transition"
                        style="background: linear-gradient(135deg, #f59e0b, #f97316)">
                    <i class="fas fa-paper-plane text-xs"></i> Kirim Ulasan
                </button>
                <a href="{{ route('user.peminjaman') }}"
                   class="flex items-center gap-2 bg-slate-100 text-slate-700 px-6 py-3 rounded-2xl text-sm font-bold hover:bg-slate-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

</x-layouts.user>
