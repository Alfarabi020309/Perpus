<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin' }} — PerpusApp</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"></noscript>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
        ::-webkit-scrollbar { width: 4px; height: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(99,102,241,0.3); border-radius: 99px; }

        .sidebar-bg {
            background: linear-gradient(180deg, #0f0c29 0%, #1a1744 40%, #1e1b4b 100%);
        }
        .sidebar-link {
            display: flex; align-items: center; gap: 11px;
            padding: 10px 12px; border-radius: 12px;
            font-size: 13.5px; font-weight: 500;
            transition: all 0.25s cubic-bezier(0.4,0,0.2,1);
            position: relative; overflow: hidden;
        }
        .sidebar-link::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(99,102,241,0.3), rgba(139,92,246,0.2));
            opacity: 0; transition: opacity 0.25s; border-radius: 12px;
        }
        .sidebar-link.active::before { opacity: 1; }
        .sidebar-link.active { color: #fff; box-shadow: 0 4px 20px rgba(99,102,241,0.25); }
        .sidebar-link.active .s-icon { background: rgba(255,255,255,0.2); }
        .sidebar-link:not(.active) { color: rgba(255,255,255,0.55); }
        .sidebar-link:not(.active):hover { color: rgba(255,255,255,0.9); background: rgba(255,255,255,0.06); }
        .s-icon {
            width: 32px; height: 32px; border-radius: 9px;
            display: flex; align-items: center; justify-center: center;
            justify-content: center;
            background: rgba(255,255,255,0.07);
            font-size: 12px; flex-shrink: 0; transition: all 0.25s;
        }
        .sidebar-link:not(.active):hover .s-icon { background: rgba(255,255,255,0.12); }

        .stat-card {
            position: relative; overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
        }
        .stat-card:hover { transform: translateY(-4px); }
        .stat-card::after {
            content: ''; position: absolute;
            top: -30px; right: -30px;
            width: 100px; height: 100px;
            border-radius: 50%;
            background: currentColor;
            opacity: 0.06;
        }

        .glass-card {
            background: rgba(255,255,255,0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.8);
        }

        .btn-gradient {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            transition: all 0.25s; position: relative; overflow: hidden;
        }
        .btn-gradient::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            opacity: 0; transition: opacity 0.25s;
        }
        .btn-gradient:hover::before { opacity: 1; }
        .btn-gradient:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(99,102,241,0.4); }
        .btn-gradient span { position: relative; z-index: 1; }

        .table-row { transition: all 0.15s; }
        .table-row:hover { background: rgba(99,102,241,0.03); }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-slide-in { animation: slideIn 0.3s ease forwards; }

        @keyframes pulse-dot {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.4); opacity: 0.7; }
        }
        .pulse-dot { animation: pulse-dot 2s ease-in-out infinite; }
    </style>
</head>
<body class="antialiased" style="background: linear-gradient(135deg, #e0e7ff 0%, #ede9fe 30%, #fce7f3 60%, #dbeafe 100%); min-height: 100vh;" x-data>

<div class="flex h-screen overflow-hidden">

    <!-- ═══ SIDEBAR ═══ -->
    <aside class="sidebar-bg w-64 flex-shrink-0 flex flex-col shadow-2xl relative">
        <!-- Decorative top glow -->
        <div class="absolute top-0 left-0 right-0 h-32 opacity-30 pointer-events-none"
             style="background: radial-gradient(ellipse at 50% 0%, #6366f1, transparent)"></div>

        <!-- Logo -->
        <div class="relative px-5 pt-7 pb-5 border-b border-white/[0.07]">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl flex items-center justify-center shadow-lg relative"
                     style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
                    <i class="fas fa-book-open text-white text-lg"></i>
                    <div class="absolute -top-0.5 -right-0.5 w-3 h-3 bg-emerald-400 rounded-full border-2 border-[#1a1744] pulse-dot"></div>
                </div>
                <div>
                    <div class="text-white font-extrabold text-lg leading-none tracking-tight">PerpusApp</div>
                    <div class="text-indigo-400 text-[10px] mt-0.5 tracking-[0.15em] uppercase font-medium">Admin Panel</div>
                </div>
            </div>
        </div>

        <!-- Nav -->
        <nav class="flex-1 px-3 py-5 space-y-0.5 overflow-y-auto">
            <p class="text-[10px] text-indigo-500/60 font-bold uppercase tracking-[0.18em] px-3 mb-3">Menu Utama</p>

            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <div class="s-icon"><i class="fas fa-chart-pie"></i></div>
                <span>Dashboard</span>
                @if(request()->routeIs('admin.dashboard'))
                    <div class="ml-auto flex items-center gap-1">
                        <div class="w-1.5 h-1.5 rounded-full bg-indigo-400 pulse-dot"></div>
                    </div>
                @endif
            </a>

            <a href="{{ route('admin.buku.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.buku.*') ? 'active' : '' }}">
                <div class="s-icon"><i class="fas fa-book"></i></div>
                <span>Kelola Buku</span>
                <span class="ml-auto text-[10px] bg-white/10 text-white/60 px-2 py-0.5 rounded-full font-semibold">{{ $sidebarTotalBuku }}</span>
            </a>

            <a href="{{ route('admin.peminjaman.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
                <div class="s-icon"><i class="fas fa-clipboard-list"></i></div>
                <span>Peminjaman</span>
                @if($sidebarActivePinjam > 0)
                    <span class="ml-auto text-[10px] bg-amber-400 text-amber-900 px-2 py-0.5 rounded-full font-bold">{{ $sidebarActivePinjam }}</span>
                @endif
            </a>

            <a href="{{ route('admin.anggota') }}"
               class="sidebar-link {{ request()->routeIs('admin.anggota*') ? 'active' : '' }}">
                <div class="s-icon"><i class="fas fa-users"></i></div>
                <span>Anggota</span>
            </a>

            <a href="{{ route('admin.laporan.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
                <div class="s-icon"><i class="fas fa-chart-bar"></i></div>
                <span>Laporan</span>
            </a>

            <a href="{{ route('admin.kategori.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.kategori*') ? 'active' : '' }}">
                <div class="s-icon"><i class="fas fa-tags"></i></div>
                <span>Kategori</span>
                <span class="ml-auto text-[10px] bg-white/10 text-white/60 px-2 py-0.5 rounded-full font-semibold">{{ $sidebarKatCount }}</span>
            </a>

            @if(Auth::user()->isAdmin())
            <a href="{{ route('admin.petugas.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.petugas*') ? 'active' : '' }}">
                <div class="s-icon"><i class="fas fa-user-tie"></i></div>
                <span>Petugas</span>
            </a>
            @endif
        </nav>

        <!-- User -->
        <div class="px-3 pb-5 pt-3 border-t border-white/[0.07]">
            <div class="flex items-center gap-3 px-3 py-2.5 rounded-2xl mb-2"
                 style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08)">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white font-bold text-sm flex-shrink-0 shadow"
                     style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="overflow-hidden flex-1 min-w-0">
                    <div class="text-white text-sm font-semibold truncate leading-none">{{ Auth::user()->name }}</div>
                    <div class="text-indigo-400 text-[11px] mt-0.5">
                        {{ Auth::user()->isAdmin() ? 'Administrator' : 'Petugas' }}
                    </div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="sidebar-link w-full" style="color: rgba(252,165,165,0.7)">
                    <div class="s-icon" style="background: rgba(239,68,68,0.12)">
                        <i class="fas fa-sign-out-alt text-red-400"></i>
                    </div>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- ═══ MAIN ═══ -->
    <div class="flex-1 flex flex-col overflow-hidden">

        <!-- TOPBAR -->
        <header class="bg-white/80 backdrop-blur-xl border-b border-slate-100/80 px-6 py-3.5 flex items-center justify-between flex-shrink-0 shadow-sm">
            <div>
                <h1 class="text-lg font-bold text-slate-800 leading-none">{{ $title ?? 'Dashboard' }}</h1>
                @isset($subtitle)
                    <p class="text-xs text-slate-400 mt-0.5">{{ $subtitle }}</p>
                @endisset
            </div>
            <div class="flex items-center gap-3">
                <div class="hidden sm:flex items-center gap-2 text-xs text-slate-500 bg-slate-50 px-3.5 py-2 rounded-xl border border-slate-100">
                    <i class="fas fa-calendar-alt text-indigo-400"></i>
                    <span class="font-medium">{{ now()->translatedFormat('d F Y') }}</span>
                </div>
                <div class="w-9 h-9 rounded-xl flex items-center justify-center text-white font-bold text-sm shadow-sm"
                     style="background: linear-gradient(135deg, #6366f1, #8b5cf6)">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <!-- FLASH -->
        @if(session('success') || session('error'))
        <div class="px-6 pt-4 space-y-2">
            @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 -translate-y-3 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="animate-slide-in flex items-center gap-3 bg-emerald-50 border border-emerald-200/80 text-emerald-800 px-4 py-3 rounded-2xl text-sm shadow-sm">
                <div class="w-7 h-7 rounded-xl bg-emerald-500 flex items-center justify-center flex-shrink-0 shadow-sm">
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
                <div class="w-7 h-7 rounded-xl bg-red-500 flex items-center justify-center flex-shrink-0 shadow-sm">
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
        <main class="flex-1 overflow-y-auto p-6">
            {{ $slot }}
        </main>
    </div>
</div>

</body>
</html>
