<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::redirect('/', '/store');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    if (session('role') === 'admin') {
        return view('dashboard.admin');
    } elseif (session('role') === 'user') {
        return redirect()->route('store');
    }
    return redirect()->route('login');
})->name('dashboard');

Route::get('/store', function () {
    if (session('role') !== 'user' && session('role') !== 'admin') {
        return redirect()->route('login');
    }
    return view('store.index');
})->name('store');
