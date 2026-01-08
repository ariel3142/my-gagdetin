<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PaymentController;


// Auth
Route::get('/login', [AuthController::class,'loginView'])->name('login');
Route::post('/login', [AuthController::class,'login']);

Route::get('/register', [AuthController::class,'registerView'])->name('register');
Route::post('/register', [AuthController::class,'register']);

Route::get('/logout', [AuthController::class,'logout'])->name('logout');


Route::get('/', [HomeController::class, 'index'])->name('landing');

// ================================
// ROUTES UNTUK USER LOGIN
// ================================
// Tambahkan route ini di dalam middleware auth
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [PaymentController::class,'checkout'])->name('landing.checkout');
    Route::post('/checkout', [PaymentController::class,'process'])->name('checkout.process');
    Route::get('/invoice/{orderNumber}', [PaymentController::class,'invoice'])->name('payment.invoice'); // ✅ Tambah ini
    
    // Cart routes
    Route::get('/cart', [CartController::class, 'index'])->name('landing.cart');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
});

// ================================
// ROUTES UNTUK ADMIN
// ================================
Route::middleware(['auth','role:admin'])->group(function() {
    // Dashboard
    Route::get('/admin', function () {
        return view('admin.index');
    })->name('admin.dashboard');
    
    // Products
    Route::resource('/admin/products', ProductController::class)->names('admin.products');
    Route::get('/admin/products/{id}', [ProductController::class,'show'])->name('admin.products.show');
    
    // Payments
    Route::get('/admin/payments', [PaymentController::class,'index'])->name('admin.payments.index');
    Route::post('/admin/payments/{payment}/verify', [PaymentController::class,'verify'])->name('admin.payments.verify');
    Route::delete('/admin/payments/{payment}', [PaymentController::class,'destroy'])->name('admin.payments.delete');
});