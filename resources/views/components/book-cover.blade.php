@props([
    'buku',
    'class'   => '',
    'size'    => 'md',   // sm | md | lg | xl
    'rounded' => '2xl',
])

@php
$sizes = [
    'sm' => 'w-10 h-14',
    'md' => 'w-14 h-20',
    'lg' => 'w-24 h-32',
    'xl' => 'w-40 h-56',
];
$iconSizes = [
    'sm' => 'text-xs',
    'md' => 'text-sm',
    'lg' => 'text-2xl',
    'xl' => 'text-4xl',
];
$sizeClass    = $sizes[$size]    ?? $sizes['md'];
$iconSizeClass = $iconSizes[$size] ?? $iconSizes['md'];
$coverUrl     = $buku->cover_image;
$gradient     = $buku->cover_gradient;
$uniqueId     = 'cover-' . $buku->id . '-' . $size . '-' . uniqid();
@endphp

<div class="{{ $sizeClass }} {{ $class }} rounded-{{ $rounded }} overflow-hidden flex-shrink-0 relative shadow-md"
     id="{{ $uniqueId }}">

    {{-- Gambar nyata --}}
    <img src="{{ $coverUrl }}"
         alt="Cover {{ $buku->judul }}"
         class="w-full h-full object-cover absolute inset-0"
         loading="lazy"
         onerror="document.getElementById('{{ $uniqueId }}').classList.add('img-failed'); this.style.display='none';">

    {{-- Fallback gradient (tampil kalau gambar gagal) --}}
    <div class="fallback-cover w-full h-full bg-gradient-to-br {{ $gradient }} absolute inset-0 flex flex-col items-center justify-center p-2 opacity-0 transition-opacity duration-300">
        <i class="fas fa-book text-white/60 {{ $iconSizeClass }} mb-1"></i>
        @if($size === 'xl' || $size === 'lg')
            <p class="text-white/80 text-[10px] font-bold text-center leading-tight line-clamp-3 px-1">
                {{ $buku->judul }}
            </p>
        @endif
    </div>
</div>

<style>
    #{{ $uniqueId }}.img-failed .fallback-cover { opacity: 1; }
</style>
