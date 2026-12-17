<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\DashboardController;

Route::get('/', [FrontController::class, 'index'])->name('home');
Route::get('/products', [FrontController::class, 'index'])->name('products.index');
Route::get('/categories', [FrontController::class, 'categories'])->name('products.categories');
Route::get('/products/category/{category}', [FrontController::class, 'category'])->name('products.category');
Route::get('/product/{product}', [FrontController::class, 'show'])->name('product.show');

Auth::routes(['reset' => false, 'confirm' => false, 'verify' => false]);

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('products', ProductController::class)->except(['show']);
});
