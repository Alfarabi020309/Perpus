<x-layouts.admin title="Data Peminjaman" subtitle="Kelola semua transaksi peminjaman buku">

@if($menungguCount > 0 || $mengembalikanCount > 0)
<div class="space-y-3 mb-5">
    @if($menungguCount > 0)
    <div class="flex items-center gap-4 rounded-2xl px-5 py-4 shadow-lg"
         style="background: linear-gradient(135deg, #fef3c7, #fde68a); border: 1px solid #fcd34d">
        <div class="w-10 h-10 rounded-xl bg-amber-400 flex items-center justify-center flex-shrink-0 shadow">
            <i class="fas fa-hourglass-half text-white"></i>
        </div>
        <div class="flex-1">
            <p class="font-bold text-amber-900">{{ $menungguCount }} pengajuan pinjam menunggu persetujuan</p>
            <p class="text-xs text-amber-700 mt-0.5">Segera tinjau dan setujui atau tolak</p>
        </div>
        <a href="?status=menunggu"
           class="bg-amber-500 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-amber-600 transition flex-shrink-0">
            Tinjau →
        </a>
    </div>
    @endif

    @if($mengembalikanCount > 0)
    <div class="flex items-center gap-4 rounded-2xl px-5 py-4 shadow-lg"
         style="background: linear-gradient(135deg, #fff7ed, #fed7aa); border: 1px solid #fb923c">
        <div class="w-10 h-10 rounded-xl bg-orange-500 flex items-center justify-center flex-shrink-0 shadow">
            <i class="fas fa-undo text-white"></i>
        </div>
        <div class="flex-1">
            <p class="font-bold text-orange-900">{{ $mengembalikanCount }} pengajuan pengembalian menunggu konfirmasi</p>
            <p class="text-xs text-orange-700 mt-0.5">Konfirmasi bahwa buku sudah diterima kembali</p>
        </div>
        <a href="?status=mengembalikan"
           class="bg-orange-500 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-orange-600 transition flex-shrink-0">
            Konfirmasi →
        </a>
    </div>
    @endif
</div>
@endif

<div class="flex flex-col sm:flex-row gap-3 mb-5">
    <form method="GET" class="flex gap-2 flex-1 flex-wrap">
        <div class="relative flex-1 min-w-48">
            <div class="absolute left-3.5 top-1/2 -translate-y-1/2 w-7 h-7 rounded-lg bg-indigo-100 flex items-center justify-center">
                <i class="fas fa-search text-indigo-500 text-xs"></i>
            </div>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama / judul buku..."
                   class="w-full pl-12 pr-4 py-2.5 border-2 border-slate-100 rounded-2xl text-sm bg-white focus:outline-none focus:border-indigo-400 transition font-medium">
        </div>
        <select name="status" class="border-2 border-slate-100 rounded-2xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-indigo-400 transition font-semibold text-slate-600">
            <option value="">Semua Status</option>
            <option value="menunggu"      {{ request('status') === 'menunggu'      ? 'selected' : '' }}>⏳ Menunggu Pinjam</option>
            <option value="disetujui"     {{ request('status') === 'disetujui'     ? 'selected' : '' }}>📤 Sedang Dipinjam</option>
            <option value="mengembalikan" {{ request('status') === 'mengembalikan' ? 'selected' : '' }}>🔄 Menunggu Konfirmasi Kembali</option>
            <option value="dikembalikan"  {{ request('status') === 'dikembalikan'  ? 'selected' : '' }}>✅ Sudah Dikembalikan</option>
            <option value="ditolak"       {{ request('status') === 'ditolak'       ? 'selected' : '' }}>❌ Ditolak</option>
        </select>
        <button type="submit" class="bg-slate-800 text-white px-4 py-2.5 rounded-2xl text-sm font-bold hover:bg-slate-700 transition">Filter</button>
        @if(request('search') || request('status'))
            <a href="{{ route('admin.peminjaman.index') }}" class="bg-slate-100 text-slate-600 px-4 py-2.5 rounded-2xl text-sm font-bold hover:bg-slate-200 transition">Reset</a>
        @endif
    </form>
    <a href="{{ route('admin.peminjaman.create') }}"
       class="flex items-center gap-2 text-white px-5 py-2.5 rounded-2xl text-sm font-bold transition hover:-translate-y-0.5 hover:shadow-lg whitespace-nowrap"
       style="background: linear-gradient(135deg, #10b981, #059669)">
        <i class="fas fa-plus text-xs"></i> Catat Langsung
    </a>
</div>

<div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
    @if($peminjamans->isEmpty())
        <div class="py-24 text-center">
            <div class="w-20 h-20 bg-slate-100 rounded-3xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-clipboard text-slate-300 text-3xl"></i>
            </div>
            <p class="text-lg font-bold text-slate-500">Belum ada data peminjaman</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr style="background: linear-gradient(135deg, #f8faff, #f0fdf4)">
                        <th class="px-5 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Peminjam</th>
                        <th class="px-5 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Buku</th>
                        <th class="px-5 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Tgl Ajuan</th>
                        <th class="px-5 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Tgl Pinjam</th>
                        <th class="px-5 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-5 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($peminjamans as $p)
                    <tr class="hover:bg-slate-50/60 transition {{ $p->isMenunggu() ? 'bg-yellow-50/40' : '' }}">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-2xl flex items-center justify-center text-white font-black text-sm flex-shrink-0 shadow-sm"
                                     style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
                                    {{ strtoupper(substr($p->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800">{{ $p->user->name }}</p>
                                    <p class="text-xs text-slate-400 font-medium">{{ $p->user->no_anggota }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-bold text-slate-800">{{ $p->buku->judul }}</p>
                            <p class="text-xs text-slate-400 font-medium mt-0.5">{{ $p->buku->penulis }}</p>
                        </td>
                        <td class="px-5 py-4 text-slate-600 font-semibold text-xs">
                            {{ $p->created_at->format('d M Y') }}<br>
                            <span class="text-slate-400">{{ $p->created_at->diffForHumans() }}</span>
                        </td>
                        <td class="px-5 py-4 text-slate-600 font-semibold text-xs">
                            {{ $p->tanggal_pinjam ? $p->tanggal_pinjam->format('d M Y') : '—' }}
                            @if($p->tanggal_kembali)
                                <br><span class="text-emerald-600">Kembali: {{ $p->tanggal_kembali->format('d M Y') }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-black border {{ $p->status_color }}">
                                @if($p->isMenunggu())
                                    <i class="fas fa-hourglass-half text-[10px]"></i>
                                @elseif($p->isDisetujui())
                                    <div class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></div>
                                @elseif($p->isMengembalikan())
                                    <i class="fas fa-undo text-[10px] animate-pulse"></i>
                                @elseif($p->isDitolak())
                                    <i class="fas fa-times-circle text-[10px]"></i>
                                @elseif($p->isDikembalikan())
                                    <i class="fas fa-check-circle text-[10px]"></i>
                                @endif
                                {{ $p->status_label }}
                            </span>
                            @if($p->isDitolak() && $p->catatan_admin)
                                <p class="text-xs text-red-400 mt-1 italic">{{ $p->catatan_admin }}</p>
                            @endif
                            @if($p->isDikembalikan() && $p->tanggal_kembali)
                                <p class="text-xs text-emerald-600 font-semibold mt-1">
                                    <i class="fas fa-calendar-check mr-1"></i>{{ $p->tanggal_kembali->format('d M Y') }}
                                </p>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-1.5 flex-wrap">

                                {{-- APPROVE --}}
                                @if($p->isMenunggu())
                                    <form action="{{ route('admin.peminjaman.approve', $p) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="flex items-center gap-1 bg-emerald-500 text-white hover:bg-emerald-600 px-3 py-1.5 rounded-xl text-xs font-bold transition shadow-sm">
                                            <i class="fas fa-check text-[10px]"></i> Setujui
                                        </button>
                                    </form>

                                    {{-- REJECT --}}
                                    <div x-data="{ open: false }" class="relative">
                                        <button @click="open = !open"
                                                class="flex items-center gap-1 bg-red-100 text-red-700 hover:bg-red-200 px-3 py-1.5 rounded-xl text-xs font-bold transition">
                                            <i class="fas fa-times text-[10px]"></i> Tolak
                                        </button>
                                        <div x-show="open" @click.outside="open = false" x-cloak
                                             x-transition
                                             class="absolute right-0 top-9 z-50 w-64 bg-white rounded-2xl shadow-2xl border border-slate-100 p-4">
                                            <p class="text-xs font-bold text-slate-700 mb-2">Alasan penolakan (opsional)</p>
                                            <form action="{{ route('admin.peminjaman.reject', $p) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <textarea name="catatan" rows="2"
                                                          class="w-full border-2 border-slate-100 rounded-xl px-3 py-2 text-xs focus:outline-none focus:border-red-400 resize-none mb-2"
                                                          placeholder="Contoh: stok habis, dll"></textarea>
                                                <button class="w-full bg-red-500 text-white py-2 rounded-xl text-xs font-bold hover:bg-red-600 transition">
                                                    Konfirmasi Tolak
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endif

                                {{-- KONFIRMASI KEMBALI --}}
                                @if($p->isMengembalikan())
                                    <form action="{{ route('admin.peminjaman.konfirmasi-kembali', $p) }}" method="POST"
                                          onsubmit="return confirm('Konfirmasi buku sudah diterima kembali?')">
                                        @csrf @method('PATCH')
                                        <button class="flex items-center gap-1 bg-orange-500 text-white hover:bg-orange-600 px-3 py-1.5 rounded-xl text-xs font-bold transition shadow-sm">
                                            <i class="fas fa-check text-[10px]"></i> Konfirmasi Kembali
                                        </button>
                                    </form>
                                @endif

                                {{-- HAPUS --}}
                                <form action="{{ route('admin.peminjaman.destroy', $p) }}" method="POST"
                                      onsubmit="return confirm('Hapus data ini?')">
                                    @csrf @method('DELETE')
                                    <button class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-red-100 hover:text-red-700 flex items-center justify-center transition">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($peminjamans->hasPages())
            <div class="px-6 py-4 border-t border-slate-50">{{ $peminjamans->withQueryString()->links() }}</div>
        @endif
    @endif
</div>

</x-layouts.admin>
