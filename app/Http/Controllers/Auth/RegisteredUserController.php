<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Generate nomor anggota otomatis
        $lastUser  = User::whereNotNull('no_anggota')->orderByDesc('id')->first();
        $lastNum   = $lastUser ? (int) substr($lastUser->no_anggota, 3) : 0;
        $noAnggota = 'AGT' . str_pad($lastNum + 1, 4, '0', STR_PAD_LEFT);

        $user = User::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => 'user',
            'no_anggota' => $noAnggota,
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('user.dashboard');
    }
}
