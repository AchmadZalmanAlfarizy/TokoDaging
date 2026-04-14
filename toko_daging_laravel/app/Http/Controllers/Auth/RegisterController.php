<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class RegisterController extends Controller
{
    // Tampilkan form register
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Proses register
    public function register(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'name'                  => ['required', 'string', 'max:100'],
            'email'                 => ['required', 'email', 'max:100', 'unique:users,email'],
            'password'              => ['required', 'min:6'],
            'password_confirmation' => ['required', 'same:password'],
        ]);

        // Buat user baru
        $user = User::create([
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'password'  => Hash::make($validated['password']),
            'user_type' => 'user', // sesuaikan dengan kolom di tabel users
        ]);

        // Auto login setelah register
        Auth::login($user);

        // Regen session
        $request->session()->regenerate();

        return redirect()->route('home')->with('message', 'Registrasi berhasil, selamat datang!');
    }
}
