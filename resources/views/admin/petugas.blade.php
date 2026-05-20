<x-layouts.admin title="Kelola Petugas" subtitle="Manajemen akun petugas perpustakaan">

<div class="grid lg:grid-cols-3 gap-6">

    {{-- FORM TAMBAH --}}
    <div class="lg:col-span-1">
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sticky top-6">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-2xl flex items-center justify-center shadow-sm"
                     style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
                    <i class="fas fa-user-tie text-white text-sm"></i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-800">Tambah Petugas</h2>
                    <p class="text-xs text-slate-400">Buat akun petugas baru</p>
                </div>
            </div>

            <form action="{{ route('admin.petugas.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full border-2 border-slate-100 rounded-2xl px-4 py-2.5 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium @error('name') border-red-300 @enderror"
                           placeholder="Nama petugas">
                    @error('name')<p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full border-2 border-slate-100 rounded-2xl px-4 py-2.5 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium @error('email') border-red-300 @enderror"
                           placeholder="email@perpus.com">
                    @error('email')<p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">
                        No. Telepon
                    </label>
                    <input type="text" name="telepon" value="{{ old('telepon') }}"
                           class="w-full border-2 border-slate-100 rounded-2xl px-4 py-2.5 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium"
                           placeholder="08xxxxxxxxxx">
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-600 mb-1.5 uppercase tracking-wide">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="password" required
                           class="w-full border-2 border-slate-100 rounded-2xl px-4 py-2.5 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium @error('password') border-red-300 @enderror"
                           placeholder="Minimal 6 karakter">
                    @error('password')<p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>@enderror
                </div>

                <div class="bg-indigo-50 border border-indigo-100 rounded-2xl px-4 py-3 text-xs text-indigo-700">
                    <i class="fas fa-info-circle mr-1.5"></i>
                    Petugas dapat mengelola buku, peminjaman, dan anggota. Tidak dapat mengelola kategori dan akun petugas lain.
                </div>

                <button type="submit"
                        class="w-full flex items-center justify-center gap-2 text-white py-3 rounded-2xl text-sm font-bold transition hover:-translate-y-0.5 hover:shadow-lg"
                        style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
                    <i class="fas fa-user-plus text-xs"></i> Buat Akun Petugas
                </button>
            </form>
        </div>
    </div>

    {{-- DAFTAR PETUGAS --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-50">
                <h2 class="font-bold text-slate-800">Daftar Petugas</h2>
                <p class="text-xs text-slate-400 mt-0.5">{{ $petugas->count() }} akun petugas aktif</p>
            </div>

            @if($petugas->isEmpty())
                <div class="py-20 text-center">
                    <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-user-tie text-slate-300 text-2xl"></i>
                    </div>
                    <p class="text-slate-400 font-medium">Belum ada petugas</p>
                    <p class="text-slate-300 text-sm mt-1">Tambahkan akun petugas di form sebelah</p>
                </div>
            @else
                <div class="divide-y divide-slate-50">
                    @foreach($petugas as $p)
                    <div class="px-6 py-4 flex items-center gap-4 hover:bg-slate-50/60 transition group">
                        <div class="w-11 h-11 rounded-2xl flex items-center justify-center text-white font-black text-sm flex-shrink-0 shadow-sm"
                             style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
                            {{ strtoupper(substr($p->name, 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <p class="font-bold text-slate-800">{{ $p->name }}</p>
                                <span class="px-2 py-0.5 bg-indigo-100 text-indigo-700 text-[10px] font-black rounded-lg uppercase tracking-wide">
                                    Petugas
                                </span>
                            </div>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $p->email }}</p>
                            <div class="flex items-center gap-3 mt-1">
                                <span class="text-xs text-slate-400">
                                    <i class="fas fa-id-badge mr-1 text-indigo-400"></i>{{ $p->no_anggota }}
                                </span>
                                @if($p->telepon)
                                    <span class="text-xs text-slate-400">
                                        <i class="fas fa-phone mr-1 text-indigo-400"></i>{{ $p->telepon }}
                                    </span>
                                @endif
                                <span class="text-xs text-slate-400">
                                    <i class="fas fa-clock mr-1 text-indigo-400"></i>Bergabung {{ $p->created_at->format('d M Y') }}
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition">
                            <form action="{{ route('admin.petugas.destroy', $p) }}" method="POST"
                                  onsubmit="return confirm('Hapus akun petugas {{ $p->name }}?')">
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

        {{-- INFO AKSES --}}
        <div class="mt-5 bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
            <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-shield-alt text-indigo-500"></i> Hak Akses Petugas
            </h3>
            <div class="grid grid-cols-2 gap-3">
                @foreach([
                    ['icon'=>'fa-check','color'=>'text-emerald-500','label'=>'Lihat & kelola buku'],
                    ['icon'=>'fa-check','color'=>'text-emerald-500','label'=>'Kelola peminjaman'],
                    ['icon'=>'fa-check','color'=>'text-emerald-500','label'=>'Setujui/tolak pengajuan'],
                    ['icon'=>'fa-check','color'=>'text-emerald-500','label'=>'Konfirmasi pengembalian'],
                    ['icon'=>'fa-check','color'=>'text-emerald-500','label'=>'Lihat data anggota'],
                    ['icon'=>'fa-times','color'=>'text-red-400',    'label'=>'Kelola kategori'],
                    ['icon'=>'fa-times','color'=>'text-red-400',    'label'=>'Tambah/hapus petugas'],
                    ['icon'=>'fa-times','color'=>'text-red-400',    'label'=>'Hapus akun anggota'],
                ] as $a)
                <div class="flex items-center gap-2 text-sm text-slate-600">
                    <i class="fas {{ $a['icon'] }} {{ $a['color'] }} text-xs w-4 text-center"></i>
                    {{ $a['label'] }}
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

</x-layouts.admin>
