<x-layouts.admin title="Edit Buku">

<div class="max-w-2xl">
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-7">
        <div class="flex items-center gap-3 mb-7">
            <div class="w-10 h-10 rounded-2xl flex items-center justify-center shadow-sm"
                 style="background: linear-gradient(135deg, #f59e0b, #f97316)">
                <i class="fas fa-edit text-white text-sm"></i>
            </div>
            <div>
                <h2 class="font-bold text-slate-800">Edit Buku</h2>
                <p class="text-xs text-slate-400 truncate max-w-xs">{{ $buku->judul }}</p>
            </div>
        </div>

        <form action="{{ route('admin.buku.update', $buku) }}" method="POST"
              enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')

            {{-- COVER --}}
            <div>
                <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wide">Cover Buku</label>
                <div class="flex items-start gap-5">
                    {{-- Preview cover saat ini --}}
                    <div class="flex-shrink-0 text-center">
                        <div class="w-24 h-32 rounded-2xl overflow-hidden border-2 border-slate-200 relative shadow-md" id="cover-wrap">
                            <img id="cover-preview"
                                 src="{{ $buku->cover_image }}"
                                 alt="Cover"
                                 class="w-full h-full object-cover absolute inset-0"
                                 onerror="this.style.display='none'; document.getElementById('cover-fallback').style.display='flex'">
                            <div id="cover-fallback"
                                 class="w-full h-full bg-gradient-to-br {{ $buku->cover_gradient }} absolute inset-0 items-center justify-center"
                                 style="display:none">
                                <i class="fas fa-book text-white/60 text-2xl"></i>
                            </div>
                        </div>
                        <p class="text-[10px] text-slate-400 font-semibold mt-1.5">Cover saat ini</p>
                    </div>

                    {{-- Upload baru --}}
                    <div class="flex-1 space-y-3">
                        <label for="cover-input"
                               class="flex flex-col items-center justify-center w-full h-28 border-2 border-dashed border-slate-200 rounded-2xl cursor-pointer hover:border-indigo-400 hover:bg-indigo-50/50 transition group">
                            <i class="fas fa-cloud-upload-alt text-slate-300 text-xl mb-1.5 group-hover:text-indigo-400 transition"></i>
                            <p class="text-sm font-semibold text-slate-500 group-hover:text-indigo-600 transition">Upload cover baru</p>
                            <p class="text-xs text-slate-400 mt-0.5">JPG, PNG, WEBP · Maks 2MB</p>
                        </label>
                        <input id="cover-input" type="file" name="cover" accept="image/*" class="hidden"
                               onchange="previewNewCover(this)">

                        @if($buku->cover)
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input type="checkbox" name="hapus_cover" value="1"
                                   class="w-4 h-4 rounded border-slate-300 text-red-500 focus:ring-red-400">
                            <span class="text-xs text-red-500 font-semibold group-hover:text-red-700 transition">
                                <i class="fas fa-trash mr-1"></i> Hapus cover yang diupload (gunakan auto-cover dari ISBN)
                            </span>
                        </label>
                        @endif

                        <p class="text-xs text-slate-400 font-medium">
                            <i class="fas fa-info-circle text-indigo-400 mr-1"></i>
                            Kosongkan untuk tetap pakai cover saat ini
                        </p>
                    </div>
                </div>
                @error('cover')<p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>@enderror
            </div>

            <div class="border-t border-dashed border-slate-100 pt-5 space-y-4">
                <div>
                    <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">Judul Buku <span class="text-red-500">*</span></label>
                    <input type="text" name="judul" value="{{ old('judul', $buku->judul) }}"
                           class="w-full border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium @error('judul') border-red-300 @enderror">
                    @error('judul')<p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">Penulis <span class="text-red-500">*</span></label>
                        <input type="text" name="penulis" value="{{ old('penulis', $buku->penulis) }}"
                               class="w-full border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium @error('penulis') border-red-300 @enderror">
                        @error('penulis')<p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">Penerbit</label>
                        <input type="text" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}"
                               class="w-full border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">Tahun <span class="text-red-500">*</span></label>
                        <input type="number" name="tahun" value="{{ old('tahun', $buku->tahun) }}"
                               min="1900" max="{{ date('Y') }}"
                               class="w-full border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium @error('tahun') border-red-300 @enderror">
                        @error('tahun')<p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">Stok <span class="text-red-500">*</span></label>
                        <input type="number" name="stok" value="{{ old('stok', $buku->stok) }}" min="0"
                               class="w-full border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium @error('stok') border-red-300 @enderror">
                        @error('stok')<p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">
                            ISBN <span class="text-indigo-400 normal-case font-medium">(auto-cover)</span>
                        </label>
                        <input type="text" name="isbn" value="{{ old('isbn', $buku->isbn) }}"
                               class="w-full border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium"
                               placeholder="978-xxx">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">Kategori</label>
                    <div class="flex items-center gap-2">
                        <select name="kategori"
                                class="flex-1 border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-semibold text-slate-600">
                            <option value="">— Pilih Kategori —</option>
                            @foreach($kategoris as $k)
                                <option value="{{ $k }}" {{ old('kategori', $buku->kategori) === $k ? 'selected' : '' }}>{{ $k }}</option>
                            @endforeach
                        </select>
                        <a href="{{ route('admin.kategori.index') }}"
                           class="flex-shrink-0 w-10 h-10 rounded-2xl bg-indigo-100 hover:bg-indigo-200 flex items-center justify-center transition" title="Kelola Kategori">
                            <i class="fas fa-tags text-indigo-600 text-sm"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">Deskripsi</label>
                    <textarea name="deskripsi" rows="3"
                              class="w-full border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition resize-none font-medium">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="flex items-center gap-2 text-white px-6 py-3 rounded-2xl text-sm font-bold transition hover:-translate-y-0.5 hover:shadow-lg"
                        style="background: linear-gradient(135deg, #f59e0b, #f97316)">
                    <i class="fas fa-save"></i> Update Buku
                </button>
                <a href="{{ route('admin.buku.index') }}"
                   class="flex items-center gap-2 bg-slate-100 text-slate-700 px-6 py-3 rounded-2xl text-sm font-bold hover:bg-slate-200 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function previewNewCover(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const preview = document.getElementById('cover-preview');
            const fallback = document.getElementById('cover-fallback');
            preview.src = e.target.result;
            preview.style.display = 'block';
            fallback.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

</x-layouts.admin>
