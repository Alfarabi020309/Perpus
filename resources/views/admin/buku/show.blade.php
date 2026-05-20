<x-layouts.admin title="Detail Buku">

<div class="max-w-3xl space-y-6">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-start gap-5">
            <div class="w-20 h-28 rounded-xl bg-gradient-to-br {{ $buku->cover_url }} flex items-center justify-center flex-shrink-0 shadow-lg">
                <i class="fas fa-book text-white text-2xl"></i>
            </div>
            <div class="flex-1">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">{{ $buku->judul }}</h2>
                        <p class="text-gray-500 mt-1">{{ $buku->penulis }}
                            @if($buku->penerbit) · {{ $buku->penerbit }} @endif
                        </p>
                        @if($buku->isbn)
                            <p class="text-xs text-gray-400 mt-1">ISBN: {{ $buku->isbn }}</p>
                        @endif
                    </div>
                    <div class="flex gap-2 flex-shrink-0">
                        <a href="{{ route('admin.buku.edit', $buku) }}"
                           class="bg-amber-100 text-amber-700 px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-amber-200 transition">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </a>
                        <form action="{{ route('admin.buku.destroy', $buku) }}" method="POST"
                              onsubmit="return confirm('Yakin hapus buku ini?')">
                            @csrf @method('DELETE')
                            <button class="bg-red-100 text-red-700 px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-red-200 transition">
                                <i class="fas fa-trash mr-1"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>

                <div class="grid grid-cols-4 gap-3 mt-4">
                    <div class="bg-gray-50 rounded-xl p-3 text-center">
                        <p class="text-xs text-gray-500">Tahun</p>
                        <p class="font-bold text-gray-800 mt-1">{{ $buku->tahun }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-3 text-center">
                        <p class="text-xs text-gray-500">Stok</p>
                        <p class="font-bold mt-1 {{ $buku->stok > 0 ? 'text-emerald-600' : 'text-red-600' }}">{{ $buku->stok }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-3 text-center">
                        <p class="text-xs text-gray-500">Kategori</p>
                        <p class="font-bold text-gray-800 mt-1 text-xs">{{ $buku->kategori ?? '—' }}</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-3 text-center">
                        <p class="text-xs text-gray-500">Total Pinjam</p>
                        <p class="font-bold text-gray-800 mt-1">{{ $peminjamans->total() }}x</p>
                    </div>
                </div>

                @if($buku->deskripsi)
                    <p class="text-sm text-gray-600 mt-4 leading-relaxed">{{ $buku->deskripsi }}</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Riwayat -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800"><i class="fas fa-history text-indigo-500 mr-2"></i>Riwayat Peminjaman</h3>
        </div>
        @if($peminjamans->isEmpty())
            <div class="py-10 text-center text-gray-400"><p>Belum pernah dipinjam</p></div>
        @else
            <div class="divide-y divide-gray-50">
                @foreach($peminjamans as $p)
                <div class="px-6 py-4 flex items-center justify-between">
                    <div>
                        <p class="font-medium text-gray-800 text-sm">{{ $p->user->name }}</p>
                        <p class="text-xs text-gray-500">
                            Pinjam: {{ $p->tanggal_pinjam ? $p->tanggal_pinjam->format('d M Y') : 'Belum disetujui' }}
                            @if($p->tanggal_kembali) · Kembali: {{ $p->tanggal_kembali->format('d M Y') }} @endif
                        </p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium border {{ $p->status_color }}">
                        {{ $p->status_label }}
                    </span>
                </div>
                @endforeach
            </div>
            @if($peminjamans->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">{{ $peminjamans->links() }}</div>
            @endif
        @endif
    </div>

    <a href="{{ route('admin.buku.index') }}" class="inline-flex items-center gap-2 text-sm text-indigo-600 hover:underline">
        <i class="fas fa-arrow-left"></i> Kembali ke daftar buku
    </a>
</div>

</x-layouts.admin>
