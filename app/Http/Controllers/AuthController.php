<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        // If already logged in, redirect
        if (session()->has('role')) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        // Hardcoded users for prototype
        $users = [
            'admin@toko.com' => ['password' => 'admin', 'role' => 'admin', 'name' => 'Admin Utama'],
            'user@toko.com' => ['password' => 'user', 'role' => 'user', 'name' => 'Budi Santoso'],
        ];

        if (array_key_exists($email, $users) && $users[$email]['password'] === $password) {
            session(['role' => $users[$email]['role'], 'user_name' => $users[$email]['name']]);
            return redirect()->route('dashboard');
        }

        return redirect()->route('login')->with('error', 'Email atau Password salah.');
    }

    public function logout()
    {
        session()->forget(['role', 'user_name']);
        return redirect()->route('login');
    }
}
