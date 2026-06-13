<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ProductController;


Route::get('/', function () {
    return view('welcome');
});





Route::get('/catalog/{slug}', [ShopController::class, 'show'])->name('shop.show');
Route::get('/catalog/{slug}/menu', [ShopController::class, 'catalog'])->name('shop.catalog');





Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/dashboard', [ShopController::class, 'index'])->name('dashboard');
    
    
    Route::post('/shop/store', [ShopController::class, 'store'])->name('shop.store');
    
    
    Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
    
    
    Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('product.edit');
    Route::patch('/product/{id}', [ProductController::class, 'update'])->name('product.update');
    Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('product.destroy');
    
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';