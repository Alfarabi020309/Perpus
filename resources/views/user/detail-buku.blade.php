<x-layouts.user title="{{ $buku->judul }}">

<div class="max-w-3xl mx-auto">
    <nav class="flex items-center gap-2 text-sm text-slate-400 mb-6 font-medium">
        <a href="{{ route('user.katalog') }}" class="hover:text-indigo-600 transition">Katalog</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-slate-700 truncate">{{ $buku->judul }}</span>
    </nav>

    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden mb-6">
        <div class="md:flex">

            {{-- COVER --}}
            <div class="md:w-64 flex-shrink-0 relative overflow-hidden bg-slate-100" style="min-height: 320px">
                <img src="{{ $buku->cover_image }}"
                     alt="{{ $buku->judul }}"
                     class="w-full h-full object-cover absolute inset-0"
                     onerror="this.style.display='none'; document.getElementById('detail-fallback').style.display='flex'">

                {{-- Fallback --}}
                <div id="detail-fallback"
                     class="absolute inset-0 bg-gradient-to-br {{ $buku->cover_gradient }} flex-col items-center justify-center p-6"
                     style="display:none">
                    <i class="fas fa-book text-white/30 text-7xl mb-4"></i>
                    <p class="text-white/80 font-bold text-sm text-center leading-tight">{{ $buku->judul }}</p>
                    <p class="text-white/60 text-xs mt-1 text-center">{{ $buku->penulis }}</p>
                </div>

                {{-- Overlay info di bawah cover --}}
                <div class="absolute bottom-0 left-0 right-0 p-4"
                     style="background: linear-gradient(to top, rgba(0,0,0,0.7), transparent)">
                    @if($buku->kategori)
                        <span class="inline-block bg-white/20 backdrop-blur text-white text-[10px] font-bold px-2.5 py-1 rounded-xl mb-1">
                            {{ $buku->kategori }}
                        </span>
                    @endif
                </div>
            </div>

            {{-- DETAIL --}}
            <div class="p-7 flex-1">
                <h1 class="text-2xl font-extrabold text-slate-800 leading-tight mb-1">{{ $buku->judul }}</h1>
                <p class="text-slate-500 font-semibold">
                    {{ $buku->penulis }}
                    @if($buku->penerbit)
                        <span class="text-slate-300 mx-1.5">·</span>
                        <span class="text-slate-400 font-medium">{{ $buku->penerbit }}</span>
                    @endif
                </p>

                <div class="grid grid-cols-3 gap-3 my-5">
                    @foreach([
                        ['label'=>'Tahun',  'value'=>$buku->tahun,                                   'icon'=>'fa-calendar',    'color'=>'text-indigo-500'],
                        ['label'=>'Stok',   'value'=>$buku->stok > 0 ? $buku->stok.' buku' : 'Habis','icon'=>'fa-layer-group', 'color'=>$buku->stok > 0 ? 'text-emerald-500' : 'text-red-500'],
                        ['label'=>'ISBN',   'value'=>$buku->isbn ?? '—',                             'icon'=>'fa-barcode',     'color'=>'text-slate-400'],
                    ] as $m)
                    <div class="bg-slate-50 rounded-2xl p-3.5 text-center border border-slate-100">
                        <i class="fas {{ $m['icon'] }} {{ $m['color'] }} text-sm mb-2 block"></i>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wide mb-1">{{ $m['label'] }}</p>
                        <p class="font-bold text-slate-800 text-sm">{{ $m['value'] }}</p>
                    </div>
                    @endforeach
                </div>

                @if($buku->deskripsi)
                    <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100 mb-5">
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $buku->deskripsi }}</p>
                    </div>
                @endif

                {{-- ACTION --}}
                @if($pengajuanAktif)
                    @if($pengajuanAktif->isMenunggu())
                        <div class="flex items-center gap-3 rounded-2xl px-5 py-4 border-2"
                             style="background: #fefce8; border-color: #fde047">
                            <div class="w-10 h-10 rounded-xl bg-yellow-300 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-hourglass-half text-yellow-800"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-bold text-yellow-800">Pengajuan sedang menunggu persetujuan admin</p>
                                <p class="text-xs text-yellow-600 mt-0.5">Kamu akan mendapat notifikasi setelah diproses</p>
                            </div>
                            <form action="{{ route('user.peminjaman.batal', $pengajuanAktif) }}" method="POST"
                                  onsubmit="return confirm('Batalkan pengajuan ini?')">
                                @csrf @method('DELETE')
                                <button class="text-xs font-bold text-yellow-700 bg-yellow-200 hover:bg-yellow-300 px-3 py-1.5 rounded-xl transition flex-shrink-0">
                                    Batalkan
                                </button>
                            </form>
                        </div>
                    @elseif($pengajuanAktif->isDisetujui())
                        <div class="flex items-center gap-3 bg-blue-50 border-2 border-blue-200 rounded-2xl px-5 py-4">
                            <div class="w-10 h-10 rounded-xl bg-blue-200 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-book-reader text-blue-700"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-bold text-blue-800">Sedang kamu pinjam</p>
                                <p class="text-xs text-blue-600 mt-0.5">Kembalikan buku ini ke perpustakaan</p>
                            </div>
                            <a href="{{ route('user.peminjaman') }}"
                               class="text-xs font-bold text-blue-700 bg-blue-200 hover:bg-blue-300 px-3 py-1.5 rounded-xl transition">
                                Lihat →
                            </a>
                        </div>
                    @endif
                @elseif($buku->stok > 0)
                    <form action="{{ route('user.peminjaman.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                        <button type="submit"
                                onclick="return confirm('Ajukan peminjaman buku \'{{ addslashes($buku->judul) }}\'?\n\nPengajuan akan diproses oleh admin.')"
                                class="w-full py-4 rounded-2xl font-extrabold text-white text-sm tracking-wide transition hover:-translate-y-1 hover:shadow-xl active:translate-y-0"
                                style="background: linear-gradient(135deg, #6366f1, #8b5cf6); box-shadow: 0 8px 25px rgba(99,102,241,0.35)">
                            <i class="fas fa-paper-plane mr-2"></i> Ajukan Peminjaman
                        </button>
                        <p class="text-center text-xs text-slate-400 mt-2 font-medium">
                            <i class="fas fa-info-circle text-indigo-400 mr-1"></i>
                            Pengajuan akan disetujui oleh admin terlebih dahulu
                        </p>
                    </form>
                @else
                    <div class="bg-red-50 border-2 border-red-200 rounded-2xl px-5 py-4 text-center">
                        <i class="fas fa-times-circle text-red-400 text-2xl mb-2 block"></i>
                        <p class="text-sm font-bold text-red-600">Stok buku sedang habis</p>
                        <p class="text-xs text-red-400 mt-1">Coba lagi nanti</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <a href="{{ route('user.katalog') }}"
       class="inline-flex items-center gap-2 text-sm font-bold text-indigo-600 hover:text-indigo-800 transition bg-indigo-50 hover:bg-indigo-100 px-4 py-2.5 rounded-2xl">
        <i class="fas fa-arrow-left text-xs"></i> Kembali ke Katalog
    </a>

    {{-- ULASAN --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden mt-6">
        <div class="px-7 py-5 border-b border-slate-50 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center shadow-sm"
                     style="background: linear-gradient(135deg, #f59e0b, #f97316)">
                    <i class="fas fa-star text-white text-sm"></i>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 text-sm">Ulasan Pembaca</h3>
                    <p class="text-xs text-slate-400">{{ $totalUlasan }} ulasan</p>
                </div>
            </div>
            {{-- Rating rata-rata --}}
            @if($totalUlasan > 0)
            <div class="text-right">
                <div class="flex items-center gap-1 justify-end">
                    @for($i = 1; $i <= 5; $i++)
                        <span class="text-lg {{ $i <= round($ratingRata) ? 'text-amber-400' : 'text-slate-200' }}">★</span>
                    @endfor
                </div>
                <p class="text-xs text-slate-500 font-semibold mt-0.5">{{ $ratingRata }}/5 rata-rata</p>
            </div>
            @endif
        </div>

        @if($ulasans->isEmpty())
            <div class="py-12 text-center">
                <div class="text-4xl mb-2">💬</div>
                <p class="text-slate-400 text-sm font-medium">Belum ada ulasan</p>
                <p class="text-slate-300 text-xs mt-1">Jadilah yang pertama mengulas buku ini</p>
            </div>
        @else
            <div class="divide-y divide-slate-50">
                @foreach($ulasans as $u)
                <div class="px-7 py-5">
                    <div class="flex items-start gap-4">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white font-black text-sm flex-shrink-0 shadow-sm"
                             style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
                            {{ strtoupper(substr($u->user->name, 0, 1)) }}
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-1">
                                <p class="font-bold text-slate-800 text-sm">{{ $u->user->name }}</p>
                                <p class="text-xs text-slate-400">{{ $u->created_at->diffForHumans() }}</p>
                            </div>
                            {{-- Bintang --}}
                            <div class="flex items-center gap-0.5 mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <span class="text-base {{ $i <= $u->rating ? 'text-amber-400' : 'text-slate-200' }}">★</span>
                                @endfor
                                <span class="ml-1.5 text-xs font-bold text-slate-500">{{ $u->rating }}/5</span>
                            </div>
                            @if($u->komentar)
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $u->komentar }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

</x-layouts.user>
