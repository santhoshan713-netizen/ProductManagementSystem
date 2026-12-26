<?php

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
});

// Sample data for the design. Replaced by the controller later.
Route::get('/products', function () {
    $products = collect([
        (object) ['id' => 1, 'title' => 'Wireless Headphones', 'description' => 'Comfortable headphones with clear sound.', 'price' => 12500, 'image_path' => null],
        (object) ['id' => 2, 'title' => 'Laptop Stand', 'description' => 'Adjustable aluminium stand for your desk.', 'price' => 4800, 'image_path' => null],
        (object) ['id' => 3, 'title' => 'USB Keyboard', 'description' => 'Full-size keyboard with quiet keys.', 'price' => 3200, 'image_path' => null],
    ]);

    return view('products.index', compact('products'));
})->middleware('auth')->name('products.index');

Route::view('/products/create', 'products.create')->middleware('auth')->name('products.create');

Route::get('/products/{id}/edit', function ($id) {
    $product = (object) ['id' => $id, 'title' => 'Wireless Headphones', 'description' => 'Comfortable headphones with clear sound.', 'price' => 12500, 'image_path' => null];

    return view('products.edit', compact('product'));
})->middleware('auth')->name('products.edit');

Route::get('/products/{id}', function ($id) {
    $product = (object) ['id' => $id, 'title' => 'Wireless Headphones', 'description' => 'Comfortable headphones with clear sound.', 'price' => 12500, 'image_path' => null];

    return view('products.show', compact('product'));
})->middleware('auth')->name('products.show');

require __DIR__.'/auth.php';
