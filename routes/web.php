<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\AuthCustom;
use App\Http\Controllers\ProductController;

// Route untuk Laporan (Nanti kita pakai)
Route::get('/products/report', [ProductController::class, 'report'])->name('products.report');

// Route utama CRUD (Create, Read, Update, Delete)
Route::resource('products', ProductController::class);
// --- 1. HALAMAN UTAMA ---
Route::get('/', function () {
    // JANGAN langsung return view('dashboard').
    // Redirect ke login agar user dipaksa masuk dulu.
    return redirect()->route('login');
});

// --- 2. RUTE GUEST (Belum Login) ---
Route::middleware('guest')->group(function () {
    // Register
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Login
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// --- 3. RUTE AUTH (Sudah Login) ---
// Middleware AuthCustom menjaga agar hanya user login yang bisa masuk sini
Route::middleware([AuthCustom::class])->group(function () {

    // Dashboard aman di sini karena sudah dilindungi middleware
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Logout
    // PERHATIAN: Saya ubah jadi 'get' agar cocok dengan <a href> di view Anda
    // Kalau mau pakai 'post', Anda harus pakai <form> di tombol logoutnya.
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});
