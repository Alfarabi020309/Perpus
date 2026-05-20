<x-layouts.user title="Profil Saya">

<div class="max-w-2xl mx-auto space-y-5">

    {{-- HEADER CARD --}}
    <div class="relative rounded-3xl overflow-hidden shadow-xl"
         style="background: linear-gradient(135deg, #1e1b4b 0%, #3730a3 50%, #4f46e5 100%)">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-10 -right-10 w-48 h-48 rounded-full opacity-10"
                 style="background: radial-gradient(circle, #fff, transparent)"></div>
            <svg class="absolute inset-0 w-full h-full opacity-[0.04]" xmlns="http://www.w3.org/2000/svg">
                <defs><pattern id="p" width="24" height="24" patternUnits="userSpaceOnUse">
                    <path d="M 24 0 L 0 0 0 24" fill="none" stroke="white" stroke-width="0.5"/>
                </pattern></defs>
                <rect width="100%" height="100%" fill="url(#p)"/>
            </svg>
        </div>
        <div class="relative px-7 py-7 flex items-center gap-5">
            <div class="w-20 h-20 rounded-3xl flex items-center justify-center text-4xl font-black text-white shadow-xl flex-shrink-0"
                 style="background: rgba(255,255,255,0.15); border: 2px solid rgba(255,255,255,0.2)">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h2 class="text-2xl font-extrabold text-white leading-tight">{{ $user->name }}</h2>
                <p class="text-indigo-200 text-sm mt-0.5">{{ $user->email }}</p>
                <div class="flex items-center gap-2 mt-2">
                    <span class="bg-white/20 text-white text-xs font-bold px-3 py-1 rounded-xl">
                        {{ $user->no_anggota }}
                    </span>
                    <span class="bg-emerald-400/20 text-emerald-300 text-xs font-bold px-3 py-1 rounded-xl">
                        Anggota Aktif
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- EDIT FORM --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-7">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-2xl flex items-center justify-center shadow-sm"
                 style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
                <i class="fas fa-user-edit text-white text-sm"></i>
            </div>
            <div>
                <h3 class="font-bold text-slate-800">Edit Profil</h3>
                <p class="text-xs text-slate-400">Perbarui informasi akun kamu</p>
            </div>
        </div>

        <form action="{{ route('user.profile.update') }}" method="POST" class="space-y-4">
            @csrf @method('PATCH')

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wide">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="w-full border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium @error('name') border-red-300 @enderror">
                @error('name')<p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wide">Email</label>
                <input type="email" value="{{ $user->email }}" disabled
                       class="w-full border-2 border-slate-100 bg-slate-100 rounded-2xl px-4 py-3 text-sm text-slate-400 cursor-not-allowed font-medium">
                <p class="text-xs text-slate-400 mt-1 font-medium">Email tidak dapat diubah</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wide">No. Telepon</label>
                    <input type="text" name="telepon" value="{{ old('telepon', $user->telepon) }}"
                           class="w-full border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition font-medium"
                           placeholder="08xxxxxxxxxx">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wide">No. Anggota</label>
                    <input type="text" value="{{ $user->no_anggota }}" disabled
                           class="w-full border-2 border-slate-100 bg-slate-100 rounded-2xl px-4 py-3 text-sm text-slate-400 cursor-not-allowed font-bold">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wide">Alamat</label>
                <textarea name="alamat" rows="2"
                          class="w-full border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition resize-none font-medium"
                          placeholder="Alamat lengkap">{{ old('alamat', $user->alamat) }}</textarea>
            </div>

            <div class="border-t-2 border-dashed border-slate-100 pt-5">
                <div class="flex items-center gap-2 mb-4">
                    <i class="fas fa-lock text-slate-400 text-sm"></i>
                    <h4 class="text-sm font-bold text-slate-700">Ganti Password</h4>
                    <span class="text-xs text-slate-400 font-medium">(kosongkan jika tidak ingin mengubah)</span>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wide">Password Baru</label>
                        <input type="password" name="password"
                               class="w-full border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition @error('password') border-red-300 @enderror"
                               placeholder="Min. 8 karakter">
                        @error('password')<p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wide">Konfirmasi</label>
                        <input type="password" name="password_confirmation"
                               class="w-full border-2 border-slate-100 rounded-2xl px-4 py-3 text-sm bg-slate-50 focus:outline-none focus:border-indigo-400 focus:bg-white transition"
                               placeholder="Ulangi password">
                    </div>
                </div>
            </div>

            <button type="submit"
                    class="w-full py-3.5 rounded-2xl font-extrabold text-white text-sm tracking-wide transition hover:-translate-y-0.5 hover:shadow-xl"
                    style="background: linear-gradient(135deg, #6366f1, #8b5cf6); box-shadow: 0 6px 20px rgba(99,102,241,0.3)">
                <i class="fas fa-save mr-2"></i> Simpan Perubahan
            </button>
        </form>
    </div>

    {{-- KARTU ANGGOTA --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-7">
        <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-2xl flex items-center justify-center shadow-sm"
                 style="background: linear-gradient(135deg, #f59e0b, #f97316)">
                <i class="fas fa-id-card text-white text-sm"></i>
            </div>
            <div>
                <h3 class="font-bold text-slate-800">Kartu Anggota Digital</h3>
                <p class="text-xs text-slate-400">Identitas keanggotaan perpustakaan</p>
            </div>
        </div>

        <div class="relative rounded-3xl overflow-hidden shadow-xl"
             style="background: linear-gradient(135deg, #1e1b4b 0%, #3730a3 50%, #6366f1 100%)">
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="absolute -top-8 -right-8 w-40 h-40 rounded-full opacity-10"
                     style="background: radial-gradient(circle, #fff, transparent)"></div>
                <div class="absolute -bottom-8 -left-8 w-32 h-32 rounded-full opacity-10"
                     style="background: radial-gradient(circle, #a78bfa, transparent)"></div>
            </div>
            <div class="relative p-6">
                <div class="flex items-center justify-between mb-5">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-xl bg-white/20 flex items-center justify-center">
                            <i class="fas fa-book-open text-white text-sm"></i>
                        </div>
                        <span class="text-white font-extrabold text-lg tracking-tight">PerpusApp</span>
                    </div>
                    <span class="bg-white/20 text-white text-[10px] font-bold px-2.5 py-1 rounded-xl tracking-wider uppercase">
                        Anggota
                    </span>
                </div>
                <p class="text-indigo-200 text-xs font-semibold uppercase tracking-widest mb-1">Nomor Anggota</p>
                <p class="text-3xl font-black text-white tracking-widest mb-4">{{ $user->no_anggota }}</p>
                <div class="flex items-end justify-between">
                    <div>
                        <p class="text-indigo-300 text-xs font-semibold uppercase tracking-wide mb-0.5">Nama</p>
                        <p class="text-white font-bold">{{ $user->name }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-indigo-300 text-xs font-semibold uppercase tracking-wide mb-0.5">Bergabung</p>
                        <p class="text-white font-bold">{{ $user->created_at->format('M Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

</x-layouts.user>
