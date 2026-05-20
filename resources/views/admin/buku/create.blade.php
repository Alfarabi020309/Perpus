<x-layouts.admin title="Tambah Buku">

<div class="max-w-2xl">
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-7">
        <div class="flex items-center gap-3 mb-7">
            <div class="w-10 h-10 rounded-2xl flex items-center justify-center shadow-sm"
                 style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
                <i class="fas fa-plus text-white text-sm"></i>
            </div>
            <div>
                <h2 class="font-bold text-slate-800">Form Tambah Buku</h2>
                <p class="text-xs text-slate-400">Isi data buku dengan lengkap</p>
            </div>
        </div>

        <form action="{{ route('admin.buku.store') }}" method="POST"
              enctype="multipart/form-data" class="space-y-5">
            @csrf

            {{-- COVER UPLOAD --}}
            <div>
                <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wide">
                    Cover Buku
                </label>
                <div class="flex items-start gap-5">
                    {{-- Preview --}}
                    <div id="cover-preview-wrap"
                         class="w-24 h-32 rounded-2xl bg-gradient-to-br from-slate-200 to-slate-300 flex items-center justify-center flex-shrink-0 overflow-hidden border-2 border-dashed border-slate-200 relative">
                        <img id="cover-preview" src="" alt="" class="w-full h-full object-cover hidden absolute inset-0">
                        <div id="cover-placeholder" class="text-center">
                            <i class="fas fa-image text-slate-400 text-2xl mb-1 block"></i>
                            <p class="text-[10px] text-slate-400 font-semibold">Preview</p>
                        </div>
                    </div>
                    {{-- Upload area --}}
                    <div class="flex-1">
                        <label for="cover-input"
                               class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-slate-200 rounded-2xl cursor-pointer hover:border-indigo-400 hover:bg-indigo-50/50 transition group">
                            <i class="fas fa-cloud-upload-alt text-slate-300 text-2xl mb-2 group-hover:text-indigo-400 transition"></i>
                            <p class="text-sm font-semibold text-slate-500 group-hover:text-indigo-600 transition">Klik untuk upload gambar</p>
                            <p class="text-xs text-slate-400 mt-1">JPG, PNG, WEBP · Maks 2MB</p>
                        </label>
                        <input id="cover-input" type="file" name="cover" accept="image/*" class="hidden"
                               onchange="previewCover(this)">
                        <p class="text-xs text-slate-400 mt-2 font-medium">
                            <i class="fas fa-info-circle text-indigo-400 mr-1"></i>
                            Jika tidak diupload, cover otomatis diambil dari ISBN via Open Library
                        </p>
                    </div>
                </div>
                @error('cover')<p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>@enderror
            </div>

            <div class="border-t border-dashed border-slate-100 pt-5">
                {{-- Judul --}}
                <div class="mb-4">
                    <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">
                        Judul Buku <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="judul" value="{{ old('judul') }}"
                           class="w-full border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium @error('judul') border-red-300 @enderror"
                           placeholder="Judul buku">
                    @error('judul')<p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>@enderror
                </div>

                {{-- Penulis & Penerbit --}}
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">
                            Penulis <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="penulis" value="{{ old('penulis') }}"
                               class="w-full border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium @error('penulis') border-red-300 @enderror"
                               placeholder="Nama penulis">
                        @error('penulis')<p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">Penerbit</label>
                        <input type="text" name="penerbit" value="{{ old('penerbit') }}"
                               class="w-full border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium"
                               placeholder="Nama penerbit">
                    </div>
                </div>

                {{-- Tahun, Stok, ISBN --}}
                <div class="grid grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">
                            Tahun <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="tahun" value="{{ old('tahun') }}"
                               min="1900" max="{{ date('Y') }}"
                               class="w-full border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium @error('tahun') border-red-300 @enderror"
                               placeholder="{{ date('Y') }}">
                        @error('tahun')<p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">
                            Stok <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="stok" value="{{ old('stok', 1) }}" min="0"
                               class="w-full border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium @error('stok') border-red-300 @enderror">
                        @error('stok')<p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">
                            ISBN
                            <span class="text-indigo-400 normal-case font-medium">(untuk auto-cover)</span>
                        </label>
                        <input type="text" name="isbn" value="{{ old('isbn') }}"
                               class="w-full border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium"
                               placeholder="978-xxx-xxx">
                    </div>
                </div>

                {{-- Kategori --}}
                <div class="mb-4">
                    <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">Kategori</label>
                    <div class="flex items-center gap-2">
                        <select name="kategori"
                                class="flex-1 border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-semibold text-slate-600">
                            <option value="">— Pilih Kategori —</option>
                            @foreach($kategoris as $k)
                                <option value="{{ $k }}" {{ old('kategori') === $k ? 'selected' : '' }}>{{ $k }}</option>
                            @endforeach
                        </select>
                        <a href="{{ route('admin.kategori.index') }}"
                           class="flex-shrink-0 w-10 h-10 rounded-2xl bg-indigo-100 hover:bg-indigo-200 flex items-center justify-center transition" title="Kelola Kategori">
                            <i class="fas fa-plus text-indigo-600 text-sm"></i>
                        </a>
                    </div>
                    <p class="text-xs text-slate-400 mt-1">
                        Belum ada kategori yang sesuai?
                        <a href="{{ route('admin.kategori.index') }}" class="text-indigo-500 hover:underline font-semibold">Tambah kategori baru →</a>
                    </p>
                </div>

                {{-- Deskripsi --}}
                <div class="mb-5">
                    <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">Deskripsi</label>
                    <textarea name="deskripsi" rows="3"
                              class="w-full border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition resize-none font-medium"
                              placeholder="Sinopsis singkat buku...">{{ old('deskripsi') }}</textarea>
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="flex items-center gap-2 text-white px-6 py-3 rounded-2xl text-sm font-bold transition hover:-translate-y-0.5 hover:shadow-lg"
                        style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
                    <i class="fas fa-save"></i> Simpan Buku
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
function previewCover(input) {
    const preview = document.getElementById('cover-preview');
    const placeholder = document.getElementById('cover-placeholder');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

</x-layouts.admin>
