<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use App\Models\User; // Pastikan Anda menggunakan model User

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            // 'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:4|same:password_confirmation',
        ]);
        // Membuat pengguna baru
        $user = new User();
        $user->name = $request->name;
        // $user->password = $request->password;
        $user->password = Hash::make($request->password);
        $user->save();
        // Mengalihkan ke halaman login dengan pesan sukses
        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }
}