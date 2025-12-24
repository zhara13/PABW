<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==========================================================
// 1. GUEST ROUTES (Bisa diakses tanpa login)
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

// --- AUTHENTICATION ---
Route::middleware('guest')->group(function () {
    // Tampilan Login
    Route::get('/login', function () {
        return view('auth.login'); 
    })->name('login');

    // Proses Login (Sederhana untuk keperluan testing/operasional)
    Route::post('/login', function () {
        // Jika Anda belum setup Database Auth, ganti sementara ke redirect:
        return redirect()->route('dashboard'); 
        
        /* Logika aslinya jika sudah ada user di DB:
        $credentials = request()->only('email', 'password');
        if (Auth::attempt($credentials)) {
            return redirect()->intended('dashboard');
        }
        return back()->withErrors(['email' => 'Login gagal!']);
        */
    })->name('login.post');

    // Registrasi
    Route::get('/register', function () {
        return view('auth.register'); 
    })->name('register');
});


// ==========================================================
// 2. PROTECTED ROUTES (Hanya bisa diakses setelah login)
// ==========================================================
// Jika login masih bermasalah, hapus sementara ->middleware('auth') 
// untuk memastikan dashboard terbuka.
Route::middleware('auth')->group(function () {

    // DASHBOARD UTAMA
    Route::get('/dashboard', function () {
        return view('dashboard.index'); // Menuju resources/views/dashboard/index.blade.php
    })->name('dashboard'); 

    // LAPORAN
    Route::get('/laporan', function () {
        return view('laporan'); // Menuju resources/views/laporan.blade.php
    })->name('laporan');

    // PENGATURAN
    Route::get('/pengaturan', function () {
        return view('pengaturan'); // Menuju resources/views/pengaturan.blade.php
    })->name('pengaturan');

    // UPDATE PROFIL (Koneksi dari Pengaturan ke Dashboard)
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // LOGOUT
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');
});