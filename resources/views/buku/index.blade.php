<x-layouts.sidebar title="Data Buku">

    <!-- HEADER ROW -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <!-- Search -->
        <form method="GET" action="{{ route('buku.index') }}" class="flex gap-2 flex-1 max-w-md">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari judul, penulis, kategori..."
                   class="flex-1 border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            <button type="submit"
                    class="bg-blue-500 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-600 transition">
                🔍 Cari
            </button>
            @if(request('search'))
                <a href="{{ route('buku.index') }}"
                   class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-300 transition">
                    ✕
                </a>
            @endif
        </form>

        <a href="{{ route('buku.create') }}"
           class="bg-blue-600 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition flex items-center gap-2 whitespace-nowrap">
            ➕ Tambah Buku
        </a>
    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">
        @if($buku->isEmpty())
            <div class="py-16 text-center text-gray-400">
                <div class="text-5xl mb-3">📭</div>
                <p class="text-lg">Belum ada buku</p>
                <a href="{{ route('buku.create') }}" class="mt-3 inline-block text-blue-600 hover:underline text-sm">
                    + Tambah buku pertama
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Judul</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Penulis</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tahun</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Stok</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($buku as $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-5 py-4 text-gray-400">{{ $loop->iteration + ($buku->currentPage() - 1) * $buku->perPage() }}</td>
                                <td class="px-5 py-4">
                                    <div class="font-medium text-gray-800">{{ $item->judul }}</div>
                                    @if($item->deskripsi)
                                        <div class="text-xs text-gray-400 mt-0.5 truncate max-w-xs">{{ $item->deskripsi }}</div>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-gray-600">{{ $item->penulis }}</td>
                                <td class="px-5 py-4">
                                    @if($item->kategori)
                                        <span class="px-2 py-1 bg-blue-50 text-blue-700 rounded-full text-xs">{{ $item->kategori }}</span>
                                    @else
                                        <span class="text-gray-300">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-gray-600">{{ $item->tahun }}</td>
                                <td class="px-5 py-4">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                        {{ $item->stok > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $item->stok }} buku
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('buku.show', $item) }}"
                                           class="text-gray-500 hover:text-blue-600 transition" title="Detail">
                                            👁
                                        </a>
                                        <a href="{{ route('buku.edit', $item) }}"
                                           class="text-gray-500 hover:text-yellow-600 transition" title="Edit">
                                            ✏️
                                        </a>
                                        <form action="{{ route('buku.destroy', $item) }}" method="POST"
                                              onsubmit="return confirm('Yakin hapus buku ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-gray-500 hover:text-red-600 transition" title="Hapus">
                                                🗑️
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- PAGINATION -->
            @if($buku->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $buku->withQueryString()->links() }}
                </div>
            @endif
        @endif
    </div>

</x-layouts.sidebar>
