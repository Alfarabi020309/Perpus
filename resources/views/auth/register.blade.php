<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — PerpusApp</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .input-field { transition: all 0.2s ease; }
        .input-field:focus { transform: translateY(-1px); box-shadow: 0 4px 20px rgba(99,102,241,0.15); }
        .btn-primary { background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); transition: all 0.2s ease; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(99,102,241,0.4); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4"
      style="background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%)">

    <!-- Glow orbs -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-1/3 left-1/4 w-96 h-96 rounded-full opacity-20 blur-3xl" style="background: radial-gradient(circle, #6366f1, transparent)"></div>
        <div class="absolute bottom-1/3 right-1/4 w-80 h-80 rounded-full opacity-15 blur-3xl" style="background: radial-gradient(circle, #8b5cf6, transparent)"></div>
    </div>

    <div class="w-full max-w-md relative z-10">

        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="{{ route('login') }}" class="inline-flex items-center gap-3 group">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition"
                     style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
                    <i class="fas fa-book-open text-white text-xl"></i>
                </div>
                <div class="text-left">
                    <div class="text-white font-bold text-xl">PerpusApp</div>
                    <div class="text-indigo-300 text-xs">Digital Library</div>
                </div>
            </a>
        </div>

        <!-- Card -->
        <div class="rounded-3xl p-8 shadow-2xl" style="background: rgba(255,255,255,0.97)">
            <div class="mb-7">
                <h2 class="text-2xl font-bold text-gray-900">Buat Akun Baru</h2>
                <p class="text-gray-500 text-sm mt-1">Bergabung dan nikmati akses perpustakaan digital</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4"
                  x-data="{ showPass: false, showConfirm: false }">
                @csrf

                <!-- Nama -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Lengkap</label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 rounded-md bg-indigo-100 flex items-center justify-center">
                            <i class="fas fa-user text-indigo-500 text-xs"></i>
                        </div>
                        <input type="text" name="name" value="{{ old('name') }}" required autofocus
                               class="input-field w-full pl-12 pr-4 py-3 border-2 border-gray-100 rounded-xl text-sm bg-gray-50 focus:outline-none focus:border-indigo-400 focus:bg-white @error('name') border-red-300 bg-red-50 @enderror"
                               placeholder="Nama lengkap kamu">
                    </div>
                    @error('name')<p class="text-red-500 text-xs mt-1 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>@enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 rounded-md bg-indigo-100 flex items-center justify-center">
                            <i class="fas fa-envelope text-indigo-500 text-xs"></i>
                        </div>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="input-field w-full pl-12 pr-4 py-3 border-2 border-gray-100 rounded-xl text-sm bg-gray-50 focus:outline-none focus:border-indigo-400 focus:bg-white @error('email') border-red-300 bg-red-50 @enderror"
                               placeholder="email@contoh.com">
                    </div>
                    @error('email')<p class="text-red-500 text-xs mt-1 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>@enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 rounded-md bg-indigo-100 flex items-center justify-center">
                            <i class="fas fa-lock text-indigo-500 text-xs"></i>
                        </div>
                        <input :type="showPass ? 'text' : 'password'" name="password" required
                               class="input-field w-full pl-12 pr-12 py-3 border-2 border-gray-100 rounded-xl text-sm bg-gray-50 focus:outline-none focus:border-indigo-400 focus:bg-white @error('password') border-red-300 bg-red-50 @enderror"
                               placeholder="Minimal 8 karakter">
                        <button type="button" @click="showPass = !showPass"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-indigo-500 transition">
                            <i :class="showPass ? 'fas fa-eye-slash' : 'fas fa-eye'" class="text-sm"></i>
                        </button>
                    </div>
                    @error('password')<p class="text-red-500 text-xs mt-1 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>@enderror
                </div>

                <!-- Konfirmasi -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Konfirmasi Password</label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 rounded-md bg-indigo-100 flex items-center justify-center">
                            <i class="fas fa-lock text-indigo-500 text-xs"></i>
                        </div>
                        <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation" required
                               class="input-field w-full pl-12 pr-12 py-3 border-2 border-gray-100 rounded-xl text-sm bg-gray-50 focus:outline-none focus:border-indigo-400 focus:bg-white"
                               placeholder="Ulangi password">
                        <button type="button" @click="showConfirm = !showConfirm"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-indigo-500 transition">
                            <i :class="showConfirm ? 'fas fa-eye-slash' : 'fas fa-eye'" class="text-sm"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full text-white py-3.5 rounded-xl font-bold text-sm tracking-wide mt-2">
                    <i class="fas fa-user-plus mr-2"></i> Daftar Sekarang
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-5">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-indigo-600 hover:text-indigo-800 transition">Masuk di sini →</a>
            </p>
        </div>
    </div>

</body>
</html>
