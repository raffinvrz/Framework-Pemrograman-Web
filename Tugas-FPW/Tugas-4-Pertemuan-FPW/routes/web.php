<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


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
Route::get('/register', [AuthController::class,'showRegister'])->name('register');
Route::post('/register', [AuthController::class,'register']);

Route::get('/login', [AuthController::class,'showLogin'])->name('login');
Route::post('/login', [AuthController::class,'login']);

Route::middleware('auth')->group(function(){
    Route::get('/dashboard', function(){ return view('dashboard'); })->name('dashboard');
    Route::get('/dashboard-admin', function(){ return view('dashboard-admin'); })->middleware('role:admin');
    Route::get('/dashboard-owner', function(){ return view('dashboard-owner'); })->middleware('role:owner');
    Route::post('/logout', [AuthController::class,'logout'])->name('logout');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:admin,owner'])->group(function () {
    Route::get('/product/{angka}', [ProductController::class, 'index'])->where('angka', '[0-9]+');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

    // Route ini hanya bisa diakses oleh user dengan role 'admin' atau 'owner'
    Route::get('/products/{angka}', [ProductController::class, 'index'])
        ->where('angka', '[0-9]+') // Memastikan parameter adalah angka
        ->middleware('role:admin,owner') // Menggunakan middleware role kita
        ->name('products.index');

Route::group(['prefix' => 'admin'], function() {
    Route::get('/langsung', function() {
        echo "Ini ditampilkan dari function routes langsung";
    });

    Route::get('/group_route_satu', function() {
        echo "Ini ditampilkan dari function routes langsung";
    });

});
Route::middleware(['auth', 'role:admin,owner'])->group(function () {

Route::get('/product/{angka}', [ProductController::class, 'index']);


require __DIR__.'/auth.php';
});


