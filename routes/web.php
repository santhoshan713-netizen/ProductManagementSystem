<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Keep "create" above "show", or /products/create opens the wrong page.
    Route::resource('products', ProductController::class)
        ->only(['create', 'store'])->middleware('permission:create products');

    Route::resource('products', ProductController::class)
        ->only(['edit', 'update'])->middleware('permission:edit products');

    Route::resource('products', ProductController::class)
        ->only(['destroy'])->middleware('permission:delete products');

    Route::resource('products', ProductController::class)
        ->only(['index', 'show'])->middleware('permission:view products');
});

require __DIR__.'/auth.php';