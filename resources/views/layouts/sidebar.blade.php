<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'PerpusApp' }} — Perpustakaan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased">

<div class="flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-gray-900 text-white flex flex-col flex-shrink-0">
        <!-- Logo -->
        <div class="p-5 border-b border-gray-700">
            <div class="flex items-center gap-3">
                <span class="text-2xl">📚</span>
                <div>
                    <div class="text-lg font-bold leading-tight">PerpusApp</div>
                    <div class="text-xs text-gray-400">Perpustakaan Digital</div>
                </div>
            </div>
        </div>

        <!-- Nav -->
        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
            <p class="text-xs text-gray-500 uppercase tracking-wider px-2 mb-2">Menu Utama</p>

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition
                      {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                <span>🏠</span> Dashboard
            </a>

            <p class="text-xs text-gray-500 uppercase tracking-wider px-2 mt-4 mb-2">Koleksi</p>

            <a href="{{ route('buku.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition
                      {{ request()->routeIs('buku.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                <span>📖</span> Data Buku
            </a>

            <a href="{{ route('buku.create') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition
                      {{ request()->routeIs('buku.create') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                <span>➕</span> Tambah Buku
            </a>

            <p class="text-xs text-gray-500 uppercase tracking-wider px-2 mt-4 mb-2">Transaksi</p>

            <a href="{{ route('peminjaman.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition
                      {{ request()->routeIs('peminjaman.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                <span>📋</span> Peminjaman
            </a>

            <a href="{{ route('peminjaman.create') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition
                      {{ request()->routeIs('peminjaman.create') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                <span>📝</span> Catat Pinjam
            </a>
        </nav>

        <!-- User & Logout -->
        <div class="p-4 border-t border-gray-700">
            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-gray-300 hover:bg-gray-700 transition mb-2">
                <span class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-xs flex-shrink-0">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </span>
                <div class="overflow-hidden">
                    <div class="font-medium text-white truncate">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-gray-400 truncate">{{ Auth::user()->email }}</div>
                </div>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-red-400 hover:bg-red-900/30 transition">
                    <span>🚪</span> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN AREA -->
    <div class="flex-1 flex flex-col overflow-hidden">

        <!-- TOP BAR -->
        <header class="bg-white shadow-sm px-6 py-4 flex items-center justify-between flex-shrink-0">
            <h1 class="text-xl font-semibold text-gray-800">{{ $title ?? 'Dashboard' }}</h1>
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <span>📅</span>
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>
        </header>

        <!-- FLASH MESSAGES -->
        <div class="px-6 pt-4">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     class="flex items-center gap-2 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg mb-0">
                    <span>✅</span>
                    <span>{{ session('success') }}</span>
                    <button @click="show = false" class="ml-auto text-green-600 hover:text-green-800">✕</button>
                </div>
            @endif
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     class="flex items-center gap-2 bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg mb-0">
                    <span>❌</span>
                    <span>{{ session('error') }}</span>
                    <button @click="show = false" class="ml-auto text-red-600 hover:text-red-800">✕</button>
                </div>
            @endif
        </div>

        <!-- PAGE CONTENT -->
        <main class="flex-1 overflow-y-auto p-6">
            {{ $slot }}
        </main>
    </div>
</div>

</body>
</html>
