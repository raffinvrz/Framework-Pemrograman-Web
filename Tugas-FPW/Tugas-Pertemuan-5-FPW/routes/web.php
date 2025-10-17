<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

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
Route::get('/barang/{id}', [ProductController::class, 'show']);

Route::get('/produk', [ProductController::class, 'index']);

Route::get('/product/create', [ProductController::class, 'create'])->name('product-create');
Route::post('/product', [ProductController::class, 'store'])->name('product-store');

// Menampilkan semua produk (Read) - Mengarah ke method dashboardProduct
Route::get('/products', [ProductController::class, 'dashboardProduct'])->name('products.index');
// Menampilkan form untuk membuat produk baru (Create)
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
// Menyimpan produk baru ke database (Create)
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
// Menampilkan form untuk mengedit produk (Update)
Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
// Memperbarui data produk di database (Update)
Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
// Menghapus produk dari database (Delete)
Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
require __DIR__.'/auth.php';
