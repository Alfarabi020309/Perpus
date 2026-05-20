<x-layouts.admin title="Kelola Buku" subtitle="Manajemen koleksi buku perpustakaan">

<div class="flex flex-col sm:flex-row gap-3 mb-6">
    <form method="GET" class="flex gap-2 flex-1 flex-wrap">
        <div class="relative flex-1 min-w-48">
            <div class="absolute left-3.5 top-1/2 -translate-y-1/2 w-7 h-7 rounded-lg bg-indigo-100 flex items-center justify-center">
                <i class="fas fa-search text-indigo-500 text-xs"></i>
            </div>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari judul, penulis, kategori..."
                   class="w-full pl-12 pr-4 py-2.5 border-2 border-slate-100 rounded-2xl text-sm bg-white focus:outline-none focus:border-indigo-400 transition font-medium">
        </div>
        <select name="kategori" class="border-2 border-slate-100 rounded-2xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:border-indigo-400 transition font-semibold text-slate-600">
            <option value="">Semua Kategori</option>
            @foreach($kategoris as $k)
                <option value="{{ $k }}" {{ request('kategori') === $k ? 'selected' : '' }}>{{ $k }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-slate-800 text-white px-4 py-2.5 rounded-2xl text-sm font-bold hover:bg-slate-700 transition">
            Filter
        </button>
        @if(request('search') || request('kategori'))
            <a href="{{ route('admin.buku.index') }}" class="bg-slate-100 text-slate-600 px-4 py-2.5 rounded-2xl text-sm font-bold hover:bg-slate-200 transition">Reset</a>
        @endif
    </form>
    <a href="{{ route('admin.buku.create') }}"
       class="flex items-center gap-2 text-white px-5 py-2.5 rounded-2xl text-sm font-bold transition hover:-translate-y-0.5 hover:shadow-lg whitespace-nowrap"
       style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
        <i class="fas fa-plus text-xs"></i> Tambah Buku
    </a>
</div>

<div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
    @if($buku->isEmpty())
        <div class="py-24 text-center">
            <div class="w-20 h-20 bg-slate-100 rounded-3xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-book text-slate-300 text-3xl"></i>
            </div>
            <p class="text-lg font-bold text-slate-500">Belum ada buku</p>
            <a href="{{ route('admin.buku.create') }}" class="mt-2 inline-block text-indigo-600 hover:underline text-sm font-bold">+ Tambah buku pertama</a>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr style="background: linear-gradient(135deg, #f8faff, #f5f3ff)">
                        <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Buku</th>
                        <th class="px-5 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Penulis</th>
                        <th class="px-5 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-5 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Tahun</th>
                        <th class="px-5 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Stok</th>
                        <th class="px-5 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Rating</th>
                        <th class="px-5 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($buku as $item)
                    <tr class="hover:bg-slate-50/60 transition group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                {{-- Cover thumbnail --}}
                                <div class="w-10 h-14 rounded-xl overflow-hidden flex-shrink-0 shadow-md relative bg-slate-100">
                                    <img src="{{ $item->cover_image }}"
                                         alt="{{ $item->judul }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover absolute inset-0"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                    <div class="absolute inset-0 bg-gradient-to-br {{ $item->cover_gradient }} items-center justify-center"
                                         style="display:none">
                                        <i class="fas fa-book text-white/60 text-xs"></i>
                                    </div>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800">{{ $item->judul }}</p>
                                    @if($item->isbn)
                                        <p class="text-xs text-slate-400 font-medium mt-0.5">ISBN: {{ $item->isbn }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-slate-600 font-medium">{{ $item->penulis }}</td>
                        <td class="px-5 py-4">
                            @if($item->kategori)
                                <span class="px-3 py-1.5 rounded-xl text-xs font-bold"
                                      style="background: linear-gradient(135deg, #eef2ff, #f5f3ff); color: #4f46e5">
                                    {{ $item->kategori }}
                                </span>
                            @else
                                <span class="text-slate-300 font-medium">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-slate-600 font-semibold">{{ $item->tahun }}</td>
                        <td class="px-5 py-4">
                            <span class="px-3 py-1.5 rounded-xl text-xs font-black
                                {{ $item->stok > 3 ? 'bg-emerald-100 text-emerald-700' : ($item->stok > 0 ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                {{ $item->stok }} buku
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition">
                                <a href="{{ route('admin.buku.show', $item) }}"
                                   class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-indigo-100 hover:text-indigo-700 flex items-center justify-center transition" title="Detail">
                                    <i class="fas fa-eye text-xs"></i>
                                </a>
                                <a href="{{ route('admin.buku.edit', $item) }}"
                                   class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-amber-100 hover:text-amber-700 flex items-center justify-center transition" title="Edit">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                                <form action="{{ route('admin.buku.destroy', $item) }}" method="POST"
                                      onsubmit="return confirm('Yakin hapus buku ini?')">
                                    @csrf @method('DELETE')
                                    <button class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-red-100 hover:text-red-700 flex items-center justify-center transition" title="Hapus">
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
        @if($buku->hasPages())
            <div class="px-6 py-4 border-t border-slate-50">{{ $buku->withQueryString()->links() }}</div>
        @endif
    @endif
</div>

</x-layouts.admin>
