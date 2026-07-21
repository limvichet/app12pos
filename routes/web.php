<?php

use App\Http\Controllers\CashierController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () { return redirect()->route('login');});

// Route::get('/login', function () {
//     return view('login');
// })->name('login');

Route::get('/', function () {
    return view('home');
})->name('home');

Auth::routes();

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');




Route::resource('users', UserController::class);

Route::resource('cashiers', CashierController::class);
Route::get('/cashiers-scan-create',[CashierController::class, 'scanCreate'])->name('cashiers.scanCreate');
Route::get('/cashiers-receipt/{orderid}',[CashierController::class, 'receipt'])->name('cashiers.receipt');

Route::resource('products', ProductController::class);
Route::get('/products/barcode/{barcode}',[ProductController::class, 'barcode'])->name('products.barcode');
