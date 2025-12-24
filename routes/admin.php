<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\OwnerController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Admin\StaffController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/menu', [MenuController::class, 'index'])->name('admin.menu');
    Route::post('/admin/kategori', [KategoriController::class, 'store'])->name('admin.kategori.store');
    Route::post('/admin/menu', [MenuController::class, 'store'])->name('admin.menu.store');
    Route::put('/admin/menu/{id}', [MenuController::class, 'update'])->name('admin.menu.update');
    Route::delete('/admin/menu/{id}', [MenuController::class, 'destroy'])->name('admin.menu.destroy');

    Route::get('/admin/pesanan', [PesananController::class, 'index'])->name('admin.pesanan');

    Route::get('/admin/staff', [StaffController::class, 'index'])->name('admin.staff');
    Route::post('/admin/staff', [StaffController::class, 'store'])->name('admin.staff.store');
    Route::put('/admin/staff/{id}', [StaffController::class, 'update'])->name('admin.staff.update');
    Route::delete('/admin/staff/{id}', [StaffController::class, 'destroy'])->name('admin.staff.destroy');

    Route::put('/admin/owner', [OwnerController::class, 'update'])->name('admin.owner.update');
});
