<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;

// ==========================================================
// 1. PUBLIC ROUTES (Tanpa Login)
// ==========================================================
Route::get('/', function () {
    return view('landing'); 
})->name('landing');

Route::get('/fitur', function () {
    return view('fitur'); 
})->name('fitur');

Route::get('/tentang-kami', function () {
    return view('deskripsi'); 
})->name('deskripsi');


// ==========================================================
// 2. AUTH ROUTES (Logika Login & Register)
// ==========================================================
Route::middleware('guest')->group(function () {
    // Menampilkan Form Login
    Route::get('/login', function () {
        return view('auth.login'); 
    })->name('login');

    // Memproses Login
    Route::post('/login', function () {
        // AMBIL DATA DARI FORM
        $credentials = request()->only('email', 'password');

        // UNTUK TESTING: Jika Anda belum ada database, 
        // Anda bisa mematikan Auth::attempt dan langsung redirect.
        // Tapi jika sudah ada database, gunakan ini:
        if (Auth::attempt($credentials)) {
            request()->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return back()->with('status', 'Email atau Password salah!');
    })->name('login.post');

    Route::get('/register', function () {
        return view('auth.register'); 
    })->name('register');
});


// ==========================================================
// 3. PROTECTED ROUTES (Hanya bisa diakses setelah Login)
// ==========================================================
Route::middleware('auth')->group(function () {

    // Dashboard Utama
    Route::get('/dashboard', function () {
        // Mencari file di: resources/views/dashboard/index.blade.php
        return view('dashboard.index'); 
    })->name('dashboard'); 

    // Laporan
    Route::get('/laporan', function () {
        // Mencari file di: resources/views/laporan.blade.php
        return view('laporan'); 
    })->name('laporan');

    // Pengaturan
    Route::get('/pengaturan', function () {
        // Mencari file di: resources/views/pengaturan.blade.php
        return view('pengaturan'); 
    })->name('pengaturan');

    // Update Nama/Profil dari Pengaturan agar tampil di Dashboard
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Logout
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');
});