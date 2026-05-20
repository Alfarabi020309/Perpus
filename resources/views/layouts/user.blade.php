<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'PerpusApp' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-thumb { background: #c7d2fe; border-radius: 99px; }

        .nav-link {
            padding: 7px 13px; border-radius: 10px;
            font-size: 13.5px; font-weight: 600;
            transition: all 0.2s; display: flex; align-items: center; gap: 6px;
        }
        .nav-link.active { background: #eef2ff; color: #4f46e5; }
        .nav-link:not(.active) { color: #64748b; }
        .nav-link:not(.active):hover { background: #f8fafc; color: #334155; }

        .book-card {
            transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
            position: relative; overflow: hidden;
        }
        .book-card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0,0,0,0.12); }
        .book-card::after {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.5) 0%, transparent 60%);
            opacity: 0; transition: opacity 0.3s;
        }
        .book-card:hover::after { opacity: 1; }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-in { animation: slideIn 0.3s ease forwards; }

        @keyframes pulse-dot {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.5); opacity: 0.6; }
        }
        .pulse-dot { animation: pulse-dot 2s ease-in-out infinite; }
    </style>
</head>
<body class="antialiased pb-20 md:pb-0" style="background: linear-gradient(135deg, #dbeafe 0%, #e0e7ff 25%, #ede9fe 50%, #fce7f3 75%, #fef3c7 100%); min-height: 100vh;">

<!-- ═══ NAVBAR ═══ -->
<nav class="bg-white/90 backdrop-blur-xl border-b border-slate-100/80 sticky top-0 z-50 shadow-sm">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between h-16">

            <!-- Logo -->
            <a href="{{ route('user.dashboard') }}" class="flex items-center gap-2.5 group">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center shadow-sm group-hover:scale-105 transition"
                     style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
                    <i class="fas fa-book-open text-white text-sm"></i>
                </div>
                <div>
                    <div class="font-extrabold text-slate-800 text-lg leading-none tracking-tight">PerpusApp</div>
                    <div class="text-indigo-400 text-[10px] leading-none tracking-wider">Digital Library</div>
                </div>
            </a>

            <!-- Desktop Nav -->
            <div class="hidden md:flex items-center gap-1">
                <a href="{{ route('user.dashboard') }}"
                   class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home text-xs"></i> Beranda
                </a>
                <a href="{{ route('user.katalog') }}"
                   class="nav-link {{ request()->routeIs('user.katalog*') ? 'active' : '' }}">
                    <i class="fas fa-book text-xs"></i> Katalog
                </a>
                <a href="{{ route('user.peminjaman') }}"
                   class="nav-link {{ request()->routeIs('user.peminjaman*') ? 'active' : '' }}">
                    <i class="fas fa-clipboard-list text-xs"></i> Pinjaman Saya
                    @if(isset($sidebarActivePinjamUser) && $sidebarActivePinjamUser > 0)
                        <span class="bg-amber-400 text-amber-900 text-[10px] font-black px-1.5 py-0.5 rounded-full leading-none">{{ $sidebarActivePinjamUser }}</span>
                    @endif
                </a>
            </div>

            <!-- User Dropdown -->
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open"
                        class="flex items-center gap-2.5 px-3 py-2 rounded-2xl hover:bg-slate-50 transition border border-transparent hover:border-slate-200">
                    <div class="w-8 h-8 rounded-xl flex items-center justify-center text-white font-bold text-sm shadow-sm"
                         style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="hidden md:block text-left">
                        <div class="text-sm font-bold text-slate-700 leading-none">{{ Auth::user()->name }}</div>
                        <div class="text-[11px] text-slate-400 mt-0.5">{{ Auth::user()->no_anggota }}</div>
                    </div>
                    <i class="fas fa-chevron-down text-[10px] text-slate-400 transition-transform duration-200"
                       :class="open ? 'rotate-180' : ''"></i>
                </button>

                <div x-show="open" @click.outside="open = false" x-cloak
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     class="absolute right-0 mt-2 w-60 bg-white rounded-3xl shadow-2xl border border-slate-100 py-2 z-50 overflow-hidden">
                    <div class="px-4 py-3 border-b border-slate-50"
                         style="background: linear-gradient(135deg, #eef2ff, #f5f3ff)">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl flex items-center justify-center text-white font-bold shadow-sm"
                                 style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-800">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-slate-500">{{ Auth::user()->email }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="py-1.5 px-2">
                        <a href="{{ route('user.profile') }}"
                           class="flex items-center gap-3 px-3 py-2.5 text-sm text-slate-600 hover:bg-slate-50 rounded-2xl transition font-medium">
                            <div class="w-8 h-8 rounded-xl bg-indigo-100 flex items-center justify-center">
                                <i class="fas fa-user text-indigo-600 text-xs"></i>
                            </div>
                            Profil Saya
                        </a>
                        <a href="{{ route('user.peminjaman') }}"
                           class="flex items-center gap-3 px-3 py-2.5 text-sm text-slate-600 hover:bg-slate-50 rounded-2xl transition font-medium">
                            <div class="w-8 h-8 rounded-xl bg-amber-100 flex items-center justify-center">
                                <i class="fas fa-clipboard-list text-amber-600 text-xs"></i>
                            </div>
                            Pinjaman Saya
                        </a>
                    </div>
                    <div class="border-t border-slate-50 pt-1 pb-1.5 px-2">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="w-full flex items-center gap-3 px-3 py-2.5 text-sm text-red-500 hover:bg-red-50 rounded-2xl transition font-medium">
                                <div class="w-8 h-8 rounded-xl bg-red-100 flex items-center justify-center">
                                    <i class="fas fa-sign-out-alt text-red-500 text-xs"></i>
                                </div>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- FLASH -->
@if(session('success') || session('error'))
<div class="max-w-6xl mx-auto px-4 sm:px-6 pt-4 space-y-2">
    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-3 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         class="animate-slide-in flex items-center gap-3 bg-emerald-50 border border-emerald-200/80 text-emerald-800 px-4 py-3 rounded-2xl text-sm shadow-sm">
        <div class="w-7 h-7 rounded-xl bg-emerald-500 flex items-center justify-center flex-shrink-0">
            <i class="fas fa-check text-white text-xs"></i>
        </div>
        <span class="font-semibold">{{ session('success') }}</span>
        <button @click="show = false" class="ml-auto w-6 h-6 rounded-lg hover:bg-emerald-100 flex items-center justify-center transition text-emerald-400">
            <i class="fas fa-times text-xs"></i>
        </button>
    </div>
    @endif
    @if(session('error'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-3 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         class="animate-slide-in flex items-center gap-3 bg-red-50 border border-red-200/80 text-red-800 px-4 py-3 rounded-2xl text-sm shadow-sm">
        <div class="w-7 h-7 rounded-xl bg-red-500 flex items-center justify-center flex-shrink-0">
            <i class="fas fa-times text-white text-xs"></i>
        </div>
        <span class="font-semibold">{{ session('error') }}</span>
        <button @click="show = false" class="ml-auto w-6 h-6 rounded-lg hover:bg-red-100 flex items-center justify-center transition text-red-400">
            <i class="fas fa-times text-xs"></i>
        </button>
    </div>
    @endif
</div>
@endif

<!-- CONTENT -->
<main class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
    {{ $slot }}
</main>

<!-- BOTTOM NAV MOBILE -->
<nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white/95 backdrop-blur-xl border-t border-slate-100 shadow-2xl z-50">
    <div class="grid grid-cols-4 max-w-sm mx-auto">
        @foreach([
            ['route'=>'user.dashboard',  'icon'=>'fa-home',           'label'=>'Beranda'],
            ['route'=>'user.katalog',    'icon'=>'fa-book',           'label'=>'Katalog'],
            ['route'=>'user.peminjaman', 'icon'=>'fa-clipboard-list', 'label'=>'Pinjaman'],
            ['route'=>'user.profile',    'icon'=>'fa-user',           'label'=>'Profil'],
        ] as $nav)
        <a href="{{ route($nav['route']) }}"
           class="flex flex-col items-center py-3 gap-1 text-xs font-semibold transition
                  {{ request()->routeIs($nav['route'].'*') ? 'text-indigo-600' : 'text-slate-400' }}">
            <div class="relative">
                <i class="fas {{ $nav['icon'] }} text-lg"></i>
                @if($nav['route'] === 'user.peminjaman' && isset($activePinjam) && $activePinjam > 0)
                    <span class="absolute -top-1.5 -right-2.5 w-4 h-4 bg-amber-400 text-amber-900 text-[9px] font-black rounded-full flex items-center justify-center">{{ $activePinjam }}</span>
                @endif
            </div>
            <span>{{ $nav['label'] }}</span>
            @if(request()->routeIs($nav['route'].'*'))
                <div class="w-1 h-1 rounded-full bg-indigo-600 pulse-dot"></div>
            @endif
        </a>
        @endforeach
    </div>
</nav>

</body>
</html>
