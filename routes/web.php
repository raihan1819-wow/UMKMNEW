<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UmkmController as AdminUmkmController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\UmkmController as OwnerUmkmController;
use App\Http\Controllers\Owner\ProductController as OwnerProductController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/product/{product}', [SearchController::class, 'show'])->name('product.show');

// Auth routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout route (auth only)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin routes
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // UMKM management
    Route::resource('umkm', AdminUmkmController::class);
    
    // Product management
    Route::resource('products', AdminProductController::class);
    Route::delete('/products/photo/{photo}', [AdminProductController::class, 'deletePhoto'])->name('products.photo.delete');
    Route::post('/products/photo/{photo}/primary', [AdminProductController::class, 'setPrimaryPhoto'])->name('products.photo.primary');
    
    // Category management
    Route::resource('categories', AdminCategoryController::class)->except(['show']);
});

// Owner routes
Route::prefix('owner')->middleware(['auth', 'umkm_owner'])->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
    
    // UMKM management (own UMKM only)
    Route::get('/umkm/create', [OwnerUmkmController::class, 'create'])->name('umkm.create');
    Route::post('/umkm', [OwnerUmkmController::class, 'store'])->name('umkm.store');
    Route::get('/umkm/edit', [OwnerUmkmController::class, 'edit'])->name('umkm.edit');
    Route::put('/umkm', [OwnerUmkmController::class, 'update'])->name('umkm.update');
    
    // Product management (own products only)
    Route::resource('products', OwnerProductController::class)->except(['show']);
    Route::delete('/products/photo/{photo}', [OwnerProductController::class, 'deletePhoto'])->name('products.photo.delete');
    Route::post('/products/photo/{photo}/primary', [OwnerProductController::class, 'setPrimaryPhoto'])->name('products.photo.primary');
});
