<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// Halaman utama (katalog produk)
Route::get('/', [ProductController::class, 'index'])->name('products.index');

Auth::routes();

// Rute yang dilindungi (hanya bisa diakses setelah login)
Route::middleware(['auth'])->group(function () {
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
});

// Redirect /home ke halaman utama
Route::get('/home', function () {
    return redirect()->route('products.index');
})->name('home');