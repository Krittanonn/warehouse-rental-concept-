<?php

use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\AdminWarehouseController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [WarehouseController::class, 'index']);
Route::get('/warehouse/{id}', [WarehouseController::class, 'show']);
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

/*
|--------------------------------------------------------------------------
| Admin Auth Routes
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login']);
Route::get('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Admin Panel Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware('auth:admin')->group(function () {
    Route::get('/', [AdminWarehouseController::class, 'index']);
    Route::get('/warehouse/create', [AdminWarehouseController::class, 'create']);
    Route::post('/warehouse', [AdminWarehouseController::class, 'store']);
    Route::get('/warehouse/{id}/edit', [AdminWarehouseController::class, 'edit']);
    Route::put('/warehouse/{id}', [AdminWarehouseController::class, 'update']);
    Route::delete('/warehouse/{id}', [AdminWarehouseController::class, 'destroy']);
});
