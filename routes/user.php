<?php

use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\MenuController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/menu', [MenuController::class, 'index'])->name('menu');
Route::get('/menu/{id}', [MenuController::class, 'show'])->name('menu.detail');

Route::view('/cart', 'user.cart')->name('cart');
Route::view('/pesanan', 'user.pesanan')->name('pesanan');
Route::post('/pesanan/simpan', [OrderController::class, 'store'])->name('pesanan.store');
Route::get('/pesanan/detail/{id}', [OrderController::class, 'detail'])->name('pesanan.detail');
Route::get('/pembayaran/{id}', [PaymentController::class, 'show'])->name('pembayaran');
