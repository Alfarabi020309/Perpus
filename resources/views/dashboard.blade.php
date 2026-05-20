{{-- File ini tidak dipakai lagi. Redirect ditangani oleh routes/web.php --}}
@php
    if (auth()->check()) {
        if (auth()->user()->isAdmin()) {
            header('Location: ' . route('admin.dashboard'));
        } else {
            header('Location: ' . route('user.dashboard'));
        }
        exit;
    }
@endphp
