<x-layouts.admin title="Catat Peminjaman">

<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-base font-semibold text-gray-800 mb-6 flex items-center gap-2">
            <i class="fas fa-clipboard-check text-emerald-500"></i> Form Catat Peminjaman
        </h2>

        <form action="{{ route('admin.peminjaman.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Anggota <span class="text-red-500">*</span></label>
                <select name="user_id" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('user_id') border-red-400 @enderror">
                    <option value="">— Pilih Anggota —</option>
                    @foreach($anggota as $u)
                        <option value="{{ $u->id }}" {{ old('user_id') == $u->id ? 'selected' : '' }}>
                            {{ $u->name }} ({{ $u->no_anggota }})
                        </option>
                    @endforeach
                </select>
                @error('user_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Buku <span class="text-red-500">*</span></label>
                <select name="buku_id" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('buku_id') border-red-400 @enderror">
                    <option value="">— Pilih Buku —</option>
                    @foreach($bukus as $b)
                        <option value="{{ $b->id }}" {{ old('buku_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->judul }} — {{ $b->penulis }} (Stok: {{ $b->stok }})
                        </option>
                    @endforeach
                </select>
                @error('buku_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                @if($bukus->isEmpty())
                    <p class="text-amber-600 text-xs mt-1"><i class="fas fa-exclamation-triangle mr-1"></i>Semua buku habis stok.</p>
                @endif
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal Pinjam <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('tanggal_pinjam') border-red-400 @enderror">
                @error('tanggal_pinjam')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="bg-blue-50 border border-blue-100 rounded-xl px-4 py-3 text-sm text-blue-700 flex items-start gap-2">
                <i class="fas fa-info-circle mt-0.5 flex-shrink-0"></i>
                <span>Stok buku akan otomatis berkurang saat peminjaman dicatat.</span>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="bg-emerald-600 text-white px-6 py-2.5 rounded-xl text-sm font-medium hover:bg-emerald-700 transition shadow-lg shadow-emerald-200">
                    <i class="fas fa-save mr-2"></i> Catat Peminjaman
                </button>
                <a href="{{ route('admin.peminjaman.index') }}"
                   class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-xl text-sm font-medium hover:bg-gray-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

</x-layouts.admin>
