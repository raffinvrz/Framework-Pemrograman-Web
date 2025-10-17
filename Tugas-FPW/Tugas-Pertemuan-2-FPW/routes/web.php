<?php

use Illuminate\Support\Facades\Route;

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
    return view('home');
})->name('home');
/*
|--------------------------------------------------------------------------
| Route dengan Nama (Named Route)
|--------------------------------------------------------------------------
*/
Route::get('/about', function () {
    return view('about');
})->name('about');

/*
|--------------------------------------------------------------------------
| Grouping Route
|--------------------------------------------------------------------------
*/
Route::prefix('profile')->group(function () {
    Route::get('/', function () {
        return view('profile', ['name' => 'Raffi']);
    })->name('profile.index');

    Route::get('/edit', function () {
        return "Halaman edit profile";
    })->name('profile.edit');
});

/*
|--------------------------------------------------------------------------
| Route dengan Parameter
|--------------------------------------------------------------------------
*/
Route::get('/products/{id}', function ($id) {
    return view('products.detail', compact('id'));
})->name('products.detail');
