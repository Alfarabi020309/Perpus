<x-layouts.admin title="Data Anggota" subtitle="Kelola anggota perpustakaan">

<div class="flex flex-col sm:flex-row gap-4 mb-6">
    <form method="GET" class="flex gap-2 flex-1">
        <div class="relative flex-1 max-w-sm">
            <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama, email, no. anggota..."
                   class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
        </div>
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2.5 rounded-xl text-sm hover:bg-indigo-700 transition">Cari</button>
        @if(request('search'))
            <a href="{{ route('admin.anggota') }}" class="bg-gray-100 text-gray-600 px-4 py-2.5 rounded-xl text-sm hover:bg-gray-200 transition">Reset</a>
        @endif
    </form>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    @if($anggota->isEmpty())
        <div class="py-20 text-center text-gray-400">
            <i class="fas fa-users text-5xl mb-4 block text-gray-200"></i>
            <p class="text-lg font-medium text-gray-500">Belum ada anggota</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Anggota</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No. Anggota</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Telepon</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Pinjam</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aktif</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($anggota as $u)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-sm flex-shrink-0">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $u->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $u->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded-full text-xs font-medium">{{ $u->no_anggota }}</span>
                        </td>
                        <td class="px-5 py-4 text-gray-600">{{ $u->telepon ?? '—' }}</td>
                        <td class="px-5 py-4 text-gray-600">{{ $u->peminjamans_count }}x</td>
                        <td class="px-5 py-4">
                            @if($u->active_count > 0)
                                <span class="px-2.5 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-medium">{{ $u->active_count }} buku</span>
                            @else
                                <span class="text-gray-400 text-xs">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <form action="{{ route('admin.anggota.destroy', $u) }}" method="POST"
                                  onsubmit="return confirm('Yakin hapus anggota {{ $u->name }}?')">
                                @csrf @method('DELETE')
                                <button class="w-8 h-8 rounded-lg bg-gray-100 hover:bg-red-100 hover:text-red-700 flex items-center justify-center transition">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($anggota->hasPages())
            <div class="px-5 py-4 border-t border-gray-100">{{ $anggota->withQueryString()->links() }}</div>
        @endif
    @endif
</div>

</x-layouts.admin>
