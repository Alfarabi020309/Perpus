<x-layouts.sidebar title="Detail Buku">

    <div class="max-w-3xl space-y-6">

        <!-- Info Buku -->
        <div class="bg-white rounded-2xl shadow p-6">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">{{ $buku->judul }}</h2>
                    <p class="text-gray-500 mt-1">oleh {{ $buku->penulis }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('buku.edit', $buku) }}"
                       class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-yellow-200 transition">
                        ✏️ Edit
                    </a>
                    <form action="{{ route('buku.destroy', $buku) }}" method="POST"
                          onsubmit="return confirm('Yakin hapus buku ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-100 text-red-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-200 transition">
                            🗑️ Hapus
                        </button>
                    </form>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-4">
                <div class="bg-gray-50 rounded-xl p-3 text-center">
                    <p class="text-xs text-gray-500">Tahun</p>
                    <p class="font-semibold text-gray-800 mt-1">{{ $buku->tahun }}</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-3 text-center">
                    <p class="text-xs text-gray-500">Stok</p>
                    <p class="font-semibold mt-1 {{ $buku->stok > 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $buku->stok }} buku
                    </p>
                </div>
                <div class="bg-gray-50 rounded-xl p-3 text-center">
                    <p class="text-xs text-gray-500">Kategori</p>
                    <p class="font-semibold text-gray-800 mt-1">{{ $buku->kategori ?? '—' }}</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-3 text-center">
                    <p class="text-xs text-gray-500">Total Dipinjam</p>
                    <p class="font-semibold text-gray-800 mt-1">{{ $peminjamans->count() }}x</p>
                </div>
            </div>

            @if($buku->deskripsi)
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-sm text-gray-500 mb-1">Deskripsi</p>
                    <p class="text-gray-700 text-sm leading-relaxed">{{ $buku->deskripsi }}</p>
                </div>
            @endif
        </div>

        <!-- Riwayat Peminjaman -->
        <div class="bg-white rounded-2xl shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-800">📋 Riwayat Peminjaman</h3>
            </div>

            @if($peminjamans->isEmpty())
                <div class="py-10 text-center text-gray-400">
                    <p>Belum pernah dipinjam</p>
                </div>
            @else
                <div class="divide-y divide-gray-50">
                    @foreach($peminjamans as $p)
                        <div class="px-6 py-4 flex items-center justify-between">
                            <div>
                                <p class="font-medium text-gray-800">{{ $p->user->name }}</p>
                                <p class="text-sm text-gray-500">
                                    Pinjam: {{ $p->tanggal_pinjam->format('d M Y') }}
                                    @if($p->tanggal_kembali)
                                        · Kembali: {{ $p->tanggal_kembali->format('d M Y') }}
                                    @endif
                                </p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                {{ $p->status === 'dipinjam' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                                {{ $p->status === 'dipinjam' ? 'Dipinjam' : 'Dikembalikan' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <a href="{{ route('buku.index') }}" class="inline-block text-sm text-blue-600 hover:underline">
            ← Kembali ke daftar buku
        </a>
    </div>

</x-layouts.sidebar>
