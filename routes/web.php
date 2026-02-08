<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\UserSessionController;
use App\Http\Controllers\Auth\AdminSessionController;
use App\Http\Controllers\Auth\UserRegisteredController;
use App\Http\Controllers\Auth\AdminRegisteredController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('home');
    }

    return view('auth.landing');
})->name('landing');

// User auth routes
Route::get('/login/user', [UserSessionController::class, 'create'])->name('login.user');
Route::post('/login/user', [UserSessionController::class, 'store'])->name('login.user.store');
Route::get('/register/user', [UserRegisteredController::class, 'create'])->name('register.user');
Route::post('/register/user', [UserRegisteredController::class, 'store'])->name('register.user.store');

// Admin auth routes
Route::get('/login/admin', [AdminSessionController::class, 'create'])->name('login.admin');
Route::post('/login/admin', [AdminSessionController::class, 'store'])->name('login.admin.store');
Route::get('/register/admin', [AdminRegisteredController::class, 'create'])->name('register.admin');
Route::post('/register/admin', [AdminRegisteredController::class, 'store'])->name('register.admin.store');

Route::get('/home', [ProductController::class, 'index'])->name('home');

Route::get('/test', function () {
    $secret = env('ADMIN_SECRET', 'not set');
    return '<h1>Admin Secret Code: <code>' . htmlspecialchars($secret) . '</code></h1>' .
           '<p>Use this code when registering with the "Register as admin" checkbox checked.</p>' .
           '<p><a href="' . route('register.admin') . '">Go to Admin Register</a></p>';
})->name('test');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Balance (user self-service)
    Route::get('/balance/add', [ProfileController::class, 'addFundsForm'])->name('balance.add');
    Route::post('/balance/add', [ProfileController::class, 'addFunds'])->name('balance.add.post');

    // Product routes
    Route::resource('products', ProductController::class)->except(['index']);
    Route::post('products/{product}/buy', [ProductController::class, 'buy'])->name('products.buy');

    // Cart routes (session-based)
    Route::get('cart', [\App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
    Route::post('cart/add/{product}', [\App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
    Route::post('cart/remove/{product}', [\App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
    Route::post('cart/checkout', [\App\Http\Controllers\CartController::class, 'checkout'])->name('cart.checkout');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/admin/users/{user}/add-funds', [AdminController::class, 'addFunds'])->name('admin.add-funds');
});

require __DIR__.'/auth.php';
