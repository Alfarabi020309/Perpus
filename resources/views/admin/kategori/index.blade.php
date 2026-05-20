<x-layouts.admin title="Kelola Kategori" subtitle="Manajemen kategori buku perpustakaan">

<div class="grid lg:grid-cols-3 gap-6">

    {{-- FORM TAMBAH --}}
    <div class="lg:col-span-1">
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sticky top-6"
             x-data="{ editMode: false, editId: null, nama: '', warna: 'from-slate-500 to-slate-700', ikon: 'fa-book', deskripsi: '' }">

            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-2xl flex items-center justify-center shadow-sm"
                     style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
                    <i class="fas fa-tags text-white text-sm"></i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-800" x-text="editMode ? 'Edit Kategori' : 'Tambah Kategori'"></h2>
                    <p class="text-xs text-slate-400">Isi data kategori buku</p>
                </div>
            </div>

            {{-- Form Tambah --}}
            <form :action="editMode ? '/admin/kategori/' + editId + '?_method=PUT' : '{{ route('admin.kategori.store') }}'"
                  method="POST" class="space-y-4" id="kategori-form">
                @csrf
                <input type="hidden" name="_method" x-bind:value="editMode ? 'PUT' : 'POST'">

                {{-- Nama --}}
                <div>
                    <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">
                        Nama Kategori <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama" x-model="nama" required
                           class="w-full border-2 border-slate-100 rounded-2xl px-4 py-2.5 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium @error('nama') border-red-300 @enderror"
                           placeholder="Contoh: Fiksi, Sains...">
                    @error('nama')<p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>@enderror
                </div>

                {{-- Ikon --}}
                <div>
                    <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">
                        Ikon <span class="text-slate-400 font-normal normal-case">(Font Awesome)</span>
                    </label>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                             :class="'bg-gradient-to-br ' + warna">
                            <i :class="'fas ' + ikon + ' text-white text-sm'"></i>
                        </div>
                        <input type="text" name="ikon" x-model="ikon"
                               class="flex-1 border-2 border-slate-100 rounded-2xl px-4 py-2.5 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium"
                               placeholder="fa-book">
                    </div>
                    <p class="text-xs text-slate-400 mt-1">
                        Cari ikon di <a href="https://fontawesome.com/icons" target="_blank" class="text-indigo-500 hover:underline">fontawesome.com</a>
                    </p>
                </div>

                {{-- Warna --}}
                <div>
                    <label class="block text-xs font-black text-slate-600 mb-2 uppercase tracking-wide">Warna</label>
                    <div class="grid grid-cols-5 gap-2">
                        @foreach([
                            ['from-purple-500 to-indigo-600',  'bg-purple-500'],
                            ['from-blue-500 to-cyan-600',      'bg-blue-500'],
                            ['from-green-500 to-teal-600',     'bg-green-500'],
                            ['from-gray-600 to-gray-800',      'bg-gray-600'],
                            ['from-yellow-600 to-orange-600',  'bg-yellow-500'],
                            ['from-pink-500 to-rose-600',      'bg-pink-500'],
                            ['from-indigo-500 to-blue-600',    'bg-indigo-500'],
                            ['from-emerald-500 to-green-700',  'bg-emerald-500'],
                            ['from-orange-400 to-yellow-500',  'bg-orange-400'],
                            ['from-slate-500 to-slate-700',    'bg-slate-500'],
                        ] as [$grad, $bg])
                        <button type="button"
                                @click="warna = '{{ $grad }}'"
                                :class="warna === '{{ $grad }}' ? 'ring-2 ring-offset-2 ring-indigo-500 scale-110' : ''"
                                class="w-8 h-8 rounded-xl {{ $bg }} transition-transform hover:scale-110 shadow-sm">
                        </button>
                        @endforeach
                    </div>
                    <input type="hidden" name="warna" x-model="warna">
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">Deskripsi</label>
                    <textarea name="deskripsi" x-model="deskripsi" rows="2"
                              class="w-full border-2 border-slate-100 rounded-2xl px-4 py-2.5 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition resize-none font-medium"
                              placeholder="Deskripsi singkat kategori..."></textarea>
                </div>

                {{-- Buttons --}}
                <div class="flex gap-2 pt-1">
                    <button type="submit"
                            class="flex-1 flex items-center justify-center gap-2 text-white py-2.5 rounded-2xl text-sm font-bold transition hover:-translate-y-0.5 hover:shadow-lg"
                            style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
                        <i class="fas fa-save text-xs"></i>
                        <span x-text="editMode ? 'Update' : 'Simpan'"></span>
                    </button>
                    <button type="button" x-show="editMode"
                            @click="editMode=false; editId=null; nama=''; warna='from-slate-500 to-slate-700'; ikon='fa-book'; deskripsi=''"
                            class="px-4 py-2.5 rounded-2xl text-sm font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- DAFTAR KATEGORI --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-50 flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-slate-800">Daftar Kategori</h2>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $kategoris->count() }} kategori terdaftar</p>
                </div>
            </div>

            @if($kategoris->isEmpty())
                <div class="py-20 text-center">
                    <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-tags text-slate-300 text-2xl"></i>
                    </div>
                    <p class="text-slate-400 font-medium">Belum ada kategori</p>
                    <p class="text-slate-300 text-sm mt-1">Tambahkan kategori pertama di form sebelah</p>
                </div>
            @else
                <div class="divide-y divide-slate-50"
                     x-data="{ editMode: false, editId: null, nama: '', warna: '', ikon: '', deskripsi: '' }">
                    @foreach($kategoris as $k)
                    <div class="px-6 py-4 flex items-center gap-4 hover:bg-slate-50/60 transition group">

                        {{-- Icon preview --}}
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-md bg-gradient-to-br {{ $k->warna }}">
                            <i class="fas {{ $k->ikon }} text-white text-lg"></i>
                        </div>

                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <p class="font-bold text-slate-800">{{ $k->nama }}</p>
                                <span class="px-2 py-0.5 bg-indigo-50 text-indigo-600 text-xs font-bold rounded-lg">
                                    {{ $k->bukus_count }} buku
                                </span>
                            </div>
                            @if($k->deskripsi)
                                <p class="text-xs text-slate-400 mt-0.5 truncate">{{ $k->deskripsi }}</p>
                            @endif
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-1.5 opacity-0 group-hover:opacity-100 transition">
                            {{-- Edit --}}
                            <button type="button"
                                    onclick="editKategori({{ $k->id }}, '{{ addslashes($k->nama) }}', '{{ $k->warna }}', '{{ $k->ikon }}', '{{ addslashes($k->deskripsi ?? '') }}')"
                                    class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-amber-100 hover:text-amber-700 flex items-center justify-center transition">
                                <i class="fas fa-edit text-xs"></i>
                            </button>

                            {{-- Hapus --}}
                            <form action="{{ route('admin.kategori.destroy', $k) }}" method="POST"
                                  onsubmit="return confirm('Hapus kategori \'{{ $k->nama }}\'?\n{{ $k->bukus_count > 0 ? $k->bukus_count . ' buku akan dikosongkan kategorinya.' : '' }}')">
                                @csrf @method('DELETE')
                                <button class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-red-100 hover:text-red-700 flex items-center justify-center transition">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function editKategori(id, nama, warna, ikon, deskripsi) {
    // Isi form dengan data yang akan diedit
    const form = document.getElementById('kategori-form');
    form.action = '/admin/kategori/' + id;

    // Set nilai input
    document.querySelector('[name="nama"]').value = nama;
    document.querySelector('[name="ikon"]').value = ikon;
    document.querySelector('[name="deskripsi"]').value = deskripsi;
    document.querySelector('[name="_method"]').value = 'PUT';
    document.querySelector('[name="warna"]').value = warna;

    // Update Alpine x-model (trigger input event)
    const namaInput = document.querySelector('[name="nama"]');
    namaInput.dispatchEvent(new Event('input'));

    // Scroll ke form
    form.scrollIntoView({ behavior: 'smooth', block: 'start' });

    // Update judul form
    document.querySelector('[x-text="editMode ? \'Edit Kategori\' : \'Tambah Kategori\'"]')
        ?.closest('[x-data]')?.__x?.$data && null;

    // Highlight form
    form.closest('.bg-white').style.boxShadow = '0 0 0 3px rgba(99,102,241,0.3)';
    setTimeout(() => form.closest('.bg-white').style.boxShadow = '', 2000);
}
</script>

</x-layouts.admin>
