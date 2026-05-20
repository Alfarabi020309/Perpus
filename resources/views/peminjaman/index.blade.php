<x-layouts.sidebar title="Data Peminjaman">

    <!-- FILTER ROW -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <form method="GET" action="{{ route('peminjaman.index') }}" class="flex gap-2 flex-wrap">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama / judul buku..."
                   class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 w-56">

            <select name="status"
                    class="border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="">Semua Status</option>
                <option value="dipinjam" {{ request('status') === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                <option value="dikembalikan" {{ request('status') === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
            </select>

            <button type="submit"
                    class="bg-blue-500 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-600 transition">
                🔍 Filter
            </button>

            @if(request('search') || request('status'))
                <a href="{{ route('peminjaman.index') }}"
                   class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-300 transition">
                    ✕ Reset
                </a>
            @endif
        </form>

        <a href="{{ route('peminjaman.create') }}"
           class="bg-green-600 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-green-700 transition flex items-center gap-2 whitespace-nowrap">
            📝 Catat Peminjaman
        </a>
    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">
        @if($peminjamans->isEmpty())
            <div class="py-16 text-center text-gray-400">
                <div class="text-5xl mb-3">📭</div>
                <p class="text-lg">Belum ada data peminjaman</p>
                <a href="{{ route('peminjaman.create') }}" class="mt-3 inline-block text-blue-600 hover:underline text-sm">
                    + Catat peminjaman pertama
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Peminjam</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Buku</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tgl Pinjam</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tgl Kembali</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($peminjamans as $p)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-5 py-4 text-gray-400">{{ $loop->iteration + ($peminjamans->currentPage() - 1) * $peminjamans->perPage() }}</td>
                                <td class="px-5 py-4">
                                    <div class="font-medium text-gray-800">{{ $p->user->name }}</div>
                                    <div class="text-xs text-gray-400">{{ $p->user->email }}</div>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="font-medium text-gray-800">{{ $p->buku->judul }}</div>
                                    <div class="text-xs text-gray-400">{{ $p->buku->penulis }}</div>
                                </td>
                                <td class="px-5 py-4 text-gray-600">{{ $p->tanggal_pinjam->format('d M Y') }}</td>
                                <td class="px-5 py-4 text-gray-600">
                                    {{ $p->tanggal_kembali ? $p->tanggal_kembali->format('d M Y') : '—' }}
                                </td>
                                <td class="px-5 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-medium
                                        {{ $p->status === 'dipinjam' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                                        {{ $p->status === 'dipinjam' ? '📤 Dipinjam' : '✅ Dikembalikan' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        @if($p->status === 'dipinjam')
                                            <form action="{{ route('peminjaman.kembalikan', $p) }}" method="POST"
                                                  onsubmit="return confirm('Konfirmasi pengembalian buku ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="text-xs bg-green-100 text-green-700 px-3 py-1.5 rounded-lg hover:bg-green-200 transition font-medium">
                                                    ✅ Kembalikan
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('peminjaman.destroy', $p) }}" method="POST"
                                              onsubmit="return confirm('Yakin hapus data peminjaman ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-gray-400 hover:text-red-600 transition" title="Hapus">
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
            @if($peminjamans->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $peminjamans->withQueryString()->links() }}
                </div>
            @endif
        @endif
    </div>

</x-layouts.sidebar>
