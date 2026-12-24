<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;

Route::get('/', [FrontController::class, 'index'])->name('home');
Route::get('/products', [FrontController::class, 'index'])->name('products.index');
Route::get('/categories', [FrontController::class, 'categories'])->name('products.categories');
Route::get('/products/category/{category}', [FrontController::class, 'category'])->name('products.category');
Route::get('/product/{product}', [FrontController::class, 'show'])->name('product.show');

Route::redirect('/login', '/admin/login')->name('login');

Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('home');
})->middleware('auth')->name('logout');
