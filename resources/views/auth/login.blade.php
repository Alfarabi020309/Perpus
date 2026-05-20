<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — PerpusApp</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255,255,255,0.08); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.15); }
        .input-field { transition: all 0.2s ease; }
        .input-field:focus { transform: translateY(-1px); box-shadow: 0 4px 20px rgba(99,102,241,0.15); }
        .btn-primary { background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); transition: all 0.2s ease; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(99,102,241,0.4); }
        .btn-primary:active { transform: translateY(0); }
        .floating { animation: floating 3s ease-in-out infinite; }
        @keyframes floating { 0%,100% { transform: translateY(0px); } 50% { transform: translateY(-10px); } }
        .particle { position: absolute; border-radius: 50%; animation: particle-float linear infinite; }
        @keyframes particle-float { 0% { transform: translateY(100vh) rotate(0deg); opacity: 0; } 10% { opacity: 1; } 90% { opacity: 1; } 100% { transform: translateY(-100px) rotate(720deg); opacity: 0; } }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 relative overflow-hidden"
      style="background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%)">

    <!-- Animated particles -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        @for($i = 0; $i < 15; $i++)
        <div class="particle"
             style="width:{{ rand(4,12) }}px; height:{{ rand(4,12) }}px;
                    background: rgba({{ rand(150,255) }},{{ rand(100,200) }},255,0.3);
                    left: {{ rand(0,100) }}%;
                    animation-duration: {{ rand(8,20) }}s;
                    animation-delay: {{ rand(0,10) }}s;"></div>
        @endfor
        <!-- Glow orbs -->
        <div class="absolute top-1/4 left-1/4 w-96 h-96 rounded-full opacity-20 blur-3xl"
             style="background: radial-gradient(circle, #6366f1, transparent)"></div>
        <div class="absolute bottom-1/4 right-1/4 w-80 h-80 rounded-full opacity-15 blur-3xl"
             style="background: radial-gradient(circle, #8b5cf6, transparent)"></div>
    </div>

    <div class="w-full max-w-5xl grid lg:grid-cols-2 gap-0 relative z-10">

        <!-- LEFT: Branding -->
        <div class="hidden lg:flex flex-col justify-between p-12 rounded-l-3xl"
             style="background: linear-gradient(135deg, rgba(99,102,241,0.3) 0%, rgba(139,92,246,0.2) 100%); backdrop-filter: blur(30px); border: 1px solid rgba(255,255,255,0.1); border-right: none;">

            <div>
                <div class="flex items-center gap-3 mb-12">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center"
                         style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
                        <i class="fas fa-book-open text-white text-xl"></i>
                    </div>
                    <div>
                        <div class="text-white font-bold text-2xl">PerpusApp</div>
                        <div class="text-indigo-300 text-xs tracking-widest uppercase">Digital Library</div>
                    </div>
                </div>

                <div class="floating mb-8">
                    <div class="text-6xl mb-6">📚</div>
                </div>

                <h2 class="text-4xl font-bold text-white leading-tight mb-4">
                    Perpustakaan<br>
                    <span style="background: linear-gradient(135deg, #a78bfa, #60a5fa); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Digital Modern</span>
                </h2>
                <p class="text-indigo-200 leading-relaxed text-sm">
                    Akses ribuan koleksi buku, kelola peminjaman dengan mudah, dan nikmati pengalaman membaca yang lebih menyenangkan.
                </p>
            </div>

            <div class="space-y-3">
                @foreach([['fa-book','Koleksi buku lengkap & terupdate'],['fa-bolt','Peminjaman instan & mudah'],['fa-shield-alt','Sistem aman & terpercaya']] as $f)
                <div class="flex items-center gap-3 glass rounded-xl px-4 py-3">
                    <div class="w-8 h-8 rounded-lg bg-indigo-500/30 flex items-center justify-center">
                        <i class="fas {{ $f[0] }} text-indigo-300 text-sm"></i>
                    </div>
                    <span class="text-indigo-100 text-sm">{{ $f[1] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- RIGHT: Form -->
        <div class="p-8 lg:p-12 rounded-3xl lg:rounded-l-none"
             style="background: rgba(255,255,255,0.95); backdrop-filter: blur(30px);">

            <div class="lg:hidden flex items-center gap-2 mb-8">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
                    <i class="fas fa-book-open text-white text-sm"></i>
                </div>
                <span class="text-xl font-bold text-gray-800">PerpusApp</span>
            </div>

            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-900">Selamat Datang</h2>
                <p class="text-gray-500 mt-1">Masuk untuk melanjutkan</p>
            </div>

            @if(session('status'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-5 text-sm flex items-center gap-2">
                    <i class="fas fa-check-circle"></i> {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5" x-data="{ showPass: false }">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 rounded-md bg-indigo-100 flex items-center justify-center">
                            <i class="fas fa-envelope text-indigo-500 text-xs"></i>
                        </div>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                               class="input-field w-full pl-12 pr-4 py-3.5 border-2 border-gray-100 rounded-xl text-sm bg-gray-50 focus:outline-none focus:border-indigo-400 focus:bg-white
                                      @error('email') border-red-300 bg-red-50 @enderror"
                               placeholder="Email">
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 rounded-md bg-indigo-100 flex items-center justify-center">
                            <i class="fas fa-lock text-indigo-500 text-xs"></i>
                        </div>
                        <input :type="showPass ? 'text' : 'password'" name="password" required
                               class="input-field w-full pl-12 pr-12 py-3.5 border-2 border-gray-100 rounded-xl text-sm bg-gray-50 focus:outline-none focus:border-indigo-400 focus:bg-white
                                      @error('password') border-red-300 bg-red-50 @enderror"
                               placeholder="••••••••">
                        <button type="button" @click="showPass = !showPass"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-indigo-500 transition">
                            <i :class="showPass ? 'fas fa-eye-slash' : 'fas fa-eye'" class="text-sm"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <div class="relative">
                            <input type="checkbox" name="remember" class="sr-only peer">
                            <div class="w-10 h-5 bg-gray-200 rounded-full peer-checked:bg-indigo-500 transition-colors"></div>
                            <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition-transform peer-checked:translate-x-5"></div>
                        </div>
                        <span class="text-sm text-gray-600">Ingat saya</span>
                    </label>
                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition">
                            Lupa password?
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn-primary w-full text-white py-3.5 rounded-xl font-bold text-sm tracking-wide">
                    <i class="fas fa-sign-in-alt mr-2"></i> Masuk Sekarang
                </button>
            </form>

            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-100"></div></div>
                <div class="relative flex justify-center"><span class="bg-white px-4 text-xs text-gray-400 font-medium">ATAU</span></div>
            </div>

            <p class="text-center text-sm text-gray-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-indigo-600 hover:text-indigo-800 transition">Daftar Gratis →</a>
            </p>


        </div>
    </div>

</body>
</html>
