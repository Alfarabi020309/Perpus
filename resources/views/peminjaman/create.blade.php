<x-layouts.sidebar title="Catat Peminjaman">

    <div class="max-w-2xl">
        <div class="bg-white rounded-2xl shadow p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-6">📝 Form Peminjaman Buku</h2>

            <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Peminjam (otomatis user login) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Peminjam</label>
                    <div class="w-full border border-gray-200 bg-gray-50 rounded-lg px-4 py-2.5 text-sm text-gray-600">
                        {{ Auth::user()->name }} <span class="text-gray-400">({{ Auth::user()->email }})</span>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Peminjaman dicatat atas nama akun yang sedang login</p>
                </div>

                <!-- Pilih Buku -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Buku <span class="text-red-500">*</span></label>
                    <select name="buku_id"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
                                   @error('buku_id') border-red-400 @enderror">
                        <option value="">— Pilih Buku —</option>
                        @foreach($bukus as $b)
                            <option value="{{ $b->id }}" {{ old('buku_id') == $b->id ? 'selected' : '' }}>
                                {{ $b->judul }} — {{ $b->penulis }} (Stok: {{ $b->stok }})
                            </option>
                        @endforeach
                    </select>
                    @error('buku_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    @if($bukus->isEmpty())
                        <p class="text-yellow-600 text-xs mt-1">⚠️ Semua buku sedang habis stok.</p>
                    @endif
                </div>

                <!-- Tanggal Pinjam -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pinjam <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_pinjam"
                           value="{{ old('tanggal_pinjam', date('Y-m-d')) }}"
                           max="{{ date('Y-m-d') }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
                                  @error('tanggal_pinjam') border-red-400 @enderror">
                    @error('tanggal_pinjam')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Info -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 text-sm text-blue-700">
                    ℹ️ Stok buku akan otomatis berkurang saat peminjaman dicatat, dan bertambah kembali saat dikembalikan.
                </div>

                <!-- Buttons -->
                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                            class="bg-green-600 text-white px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-green-700 transition">
                        📝 Catat Peminjaman
                    </button>
                    <a href="{{ route('peminjaman.index') }}"
                       class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-gray-200 transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</x-layouts.sidebar>
