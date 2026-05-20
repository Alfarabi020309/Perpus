<x-layouts.user title="Pinjaman Saya">

<div class="mb-7">
    <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Pinjaman Saya</h1>
    <p class="text-slate-600 text-sm mt-1">Riwayat semua peminjaman buku kamu</p>
</div>

@if($peminjamans->isEmpty())
    <div class="rounded-3xl py-24 text-center shadow-lg"
         style="background: rgba(255,255,255,0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.9)">
        <div class="w-20 h-20 bg-slate-100 rounded-3xl flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-clipboard text-slate-300 text-3xl"></i>
        </div>
        <p class="text-lg font-bold text-slate-500">Belum ada riwayat pinjaman</p>
        <p class="text-sm text-slate-400 mt-1">Mulai pinjam buku dari katalog</p>
        <a href="{{ route('user.katalog') }}"
           class="mt-5 inline-flex items-center gap-2 text-white px-6 py-3 rounded-2xl text-sm font-bold transition hover:-translate-y-0.5 hover:shadow-lg"
           style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
            <i class="fas fa-book"></i> Jelajahi Katalog
        </a>
    </div>
@else
    <div class="space-y-3">
        @foreach($peminjamans as $p)
        <div class="rounded-3xl p-5 flex items-center gap-5 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 shadow-md"
             style="background: rgba(255,255,255,0.85); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.9)">
            <div class="w-14 h-20 rounded-2xl overflow-hidden flex-shrink-0 shadow-md relative bg-slate-200">
                <img src="{{ $p->buku->cover_image }}" alt="{{ $p->buku->judul }}" loading="lazy"
                     class="w-full h-full object-cover absolute inset-0"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                <div class="absolute inset-0 bg-gradient-to-br {{ $p->buku->cover_gradient }} items-center justify-center" style="display:none">
                    <i class="fas fa-book text-white/70 text-lg"></i>
                </div>
            </div>
            <div class="flex-1 min-w-0">
                <h3 class="font-bold text-slate-800 truncate">{{ $p->buku->judul }}</h3>
                <p class="text-sm text-slate-500 font-medium mt-0.5">{{ $p->buku->penulis }}</p>
                <div class="flex flex-wrap items-center gap-3 mt-2">
                    <span class="flex items-center gap-1.5 text-xs text-slate-500 font-medium">
                        <i class="fas fa-calendar-plus text-indigo-400"></i>
                        {{ $p->tanggal_pinjam ? $p->tanggal_pinjam->format('d M Y') : 'Menunggu' }}
                    </span>
                    @if($p->tanggal_kembali)
                        <span class="flex items-center gap-1.5 text-xs text-emerald-600 font-medium">
                            <i class="fas fa-calendar-check text-emerald-400"></i>
                            {{ $p->tanggal_kembali->format('d M Y') }}
                        </span>
                    @else
                        <span class="flex items-center gap-1.5 text-xs text-amber-600 font-semibold">
                            <div class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></div>
                            {{ $p->tanggal_pinjam ? $p->tanggal_pinjam->diffForHumans() : 'Baru diajukan' }}
                        </span>
                    @endif
                </div>
            </div>
            @if($p->status === 'menunggu')
                <div class="flex-shrink-0 flex flex-col items-end gap-2">
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl text-xs font-black"
                          style="background: rgba(253,224,71,0.2); color: #a16207; border: 1px solid rgba(253,224,71,0.4)">
                        <i class="fas fa-hourglass-half text-xs"></i>
                        Menunggu
                    </span>
                    <form action="{{ route('user.peminjaman.batal', $p) }}" method="POST"
                          onsubmit="return confirm('Batalkan pengajuan ini?')">
                        @csrf @method('DELETE')
                        <button class="text-xs text-red-400 hover:text-red-600 font-semibold transition flex items-center gap-1">
                            <i class="fas fa-times text-xs"></i> Batalkan
                        </button>
                    </form>
                </div>

            @elseif($p->status === 'disetujui')
                <div class="flex-shrink-0 flex flex-col items-end gap-2">
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl text-xs font-black"
                          style="background: rgba(59,130,246,0.15); color: #1d4ed8; border: 1px solid rgba(59,130,246,0.3)">
                        <div class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></div>
                        Dipinjam
                    </span>
                    <form action="{{ route('user.peminjaman.kembalikan', $p) }}" method="POST"
                          onsubmit="return confirm('Ajukan pengembalian buku ini?\nAdmin akan mengkonfirmasi pengembalian.')">
                        @csrf @method('PATCH')
                        <button class="inline-flex items-center gap-1.5 text-xs font-bold text-white px-3 py-1.5 rounded-xl transition hover:opacity-90 hover:shadow-md"
                                style="background: linear-gradient(135deg, #10b981, #059669)">
                            <i class="fas fa-undo text-xs"></i> Ajukan Kembali
                        </button>
                    </form>
                </div>

            @elseif($p->status === 'mengembalikan')
                <div class="flex-shrink-0 flex flex-col items-end gap-2">
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl text-xs font-black"
                          style="background: rgba(249,115,22,0.15); color: #c2410c; border: 1px solid rgba(249,115,22,0.3)">
                        <i class="fas fa-hourglass-half text-xs animate-pulse"></i>
                        Menunggu Konfirmasi
                    </span>
                    <form action="{{ route('user.peminjaman.batal-kembali', $p) }}" method="POST"
                          onsubmit="return confirm('Batalkan pengajuan pengembalian?')">
                        @csrf @method('PATCH')
                        <button class="text-xs text-orange-500 hover:text-orange-700 font-semibold transition flex items-center gap-1">
                            <i class="fas fa-times text-xs"></i> Batalkan
                        </button>
                    </form>
                </div>

            @elseif($p->status === 'ditolak')
                <div class="flex-shrink-0 text-right">
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl text-xs font-black"
                          style="background: rgba(239,68,68,0.15); color: #dc2626; border: 1px solid rgba(239,68,68,0.3)">
                        <i class="fas fa-times text-xs"></i>
                        Ditolak
                    </span>
                    @if($p->catatan_admin)
                        <p class="text-xs text-red-400 mt-1.5 italic max-w-36">{{ $p->catatan_admin }}</p>
                    @endif
                </div>

            @elseif($p->status === 'dikembalikan')
                <div class="flex-shrink-0 flex flex-col items-end gap-2">
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl text-xs font-black"
                          style="background: rgba(52,211,153,0.2); color: #059669; border: 1px solid rgba(52,211,153,0.3)">
                        <i class="fas fa-check text-xs"></i>
                        Dikembalikan
                    </span>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('user.peminjaman.struk', $p) }}"
                           class="inline-flex items-center gap-1.5 text-xs font-bold text-white px-3 py-1.5 rounded-xl transition hover:opacity-90 hover:shadow-md"
                           style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
                            <i class="fas fa-receipt text-xs"></i> Struk
                        </a>
                        @if($p->ulasan)
                            <a href="{{ route('user.ulasan.show', $p) }}"
                               class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1.5 rounded-xl transition hover:opacity-90 border"
                               style="background: #fef3c7; color: #92400e; border-color: #fcd34d">
                                <span class="text-amber-400">★</span> {{ $p->ulasan->rating }}/5
                            </a>
                        @else
                            <a href="{{ route('user.ulasan.create', $p) }}"
                               class="inline-flex items-center gap-1.5 text-xs font-bold text-white px-3 py-1.5 rounded-xl transition hover:opacity-90 hover:shadow-md"
                               style="background: linear-gradient(135deg, #f59e0b, #f97316)">
                                <i class="fas fa-star text-xs"></i> Ulas
                            </a>
                        @endif
                    </div>
                </div>

            @endif
        </div>
        @endforeach
    </div>
    @if($peminjamans->hasPages())
        <div class="mt-6 flex justify-center">{{ $peminjamans->links() }}</div>
    @endif
@endif

</x-layouts.user>
