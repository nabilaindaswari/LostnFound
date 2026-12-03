<?php

use App\Http\Controllers\FoundItemController;
use App\Http\Controllers\LostItemController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\PostinganController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*
$brand (nilainya = LostnFound) dibuat globnal dan di atur di app/Providers/AppServiceProvider.php:23:
View::share('brand', 'LostnFound');

View::share membuat $brand tersedia di semua view, 
termasuk komponen nav. Jadi {{$brand}} di nav.blade.php:8 aman dan tidak error.

*/

//////// AUTH

// login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware(['banned','guest']);
Route::post('/login', [AuthController::class, 'login'])->name('postLogin')->middleware('banned','guest');

// register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('postRegister')->middleware('guest');

// logout
Route::post('/logout', [AuthController::class, 'logout'])->name('postLogout')->middleware(['auth']);


// //// DISPLAY

// temuan
Route::get('/temuan', [FoundItemController::class, 'showCatalog'])->name('temuan.index')->middleware('banned');
Route::get('/temuan/create', [FoundItemController::class, 'showCreate'])->name('temuan.create')->middleware(['auth', 'banned']);
Route::get('/temuan/{id}', [FoundItemController::class, 'showid'])->name('temuan.show')->middleware(['auth', 'banned']);
Route::post('/temuan', [FoundItemController::class, 'createTemuan'])->name('temuan.post')->middleware(['auth', 'banned']);

Route::post('/claim/{item}', [ClaimController::class, 'store'])->name('claim.store')->middleware(['auth', 'banned']);

// hilang
Route::get('/hilang', [LostItemController::class, 'showCatalog'])->name('hilang.index')->middleware('banned');
Route::get('/hilang/create', [LostItemController::class, 'showCreate'])->name('hilang.create')->middleware(['auth', 'banned']);
Route::get('/hilang/{id}', [LostItemController::class, 'showid'])->name('hilang.show')->middleware(['auth', 'banned']);
Route::post('/hilang', [LostItemController::class, 'createHilang'])->name('hilang.post')->middleware(['auth', 'banned']);


// // Postingan
Route::get('/postingan', [PostinganController::class, 'index'])->name('postingan.index')->middleware(['auth', 'banned']);
Route::get('/postingan/{item}/claimers', [PostinganController::class, 'claimers'])->name('postingan.claimers')->middleware(['auth', 'banned']);
Route::post('/postingan/{item}/status', [PostinganController::class, 'updateStatus'])->name('postingan.status')->middleware(['auth', 'banned']);

// // Laporan
Route::get('/lapor/{item}', [ReportController::class, 'create'])->name('reports.create')->middleware(['auth', 'banned']);
Route::post('/lapor/{item}', [ReportController::class, 'store'])->name('reports.store')->middleware(['auth', 'banned']);

// // Notifikasi
Route::prefix('notifications')->name('notifications.')->middleware(['auth', 'banned'])->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::post('/read-all', [NotificationController::class, 'readAll'])->name('readAll');
    Route::get('/{notification}', [NotificationController::class, 'read'])->name('read');
});

// // Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'banned', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/{user}', [AdminController::class, 'user'])->name('user');
    Route::post('/users/{user}/ban', [AdminController::class, 'ban'])->name('users.ban');
    Route::post('/users/{user}/unban', [AdminController::class, 'unban'])->name('users.unban');
    Route::get('/items', [AdminController::class, 'items'])->name('items');
    Route::post('/items/{item}/delete', [AdminController::class, 'deleteItem'])->name('items.delete');
    Route::post('/items/{id}/reopen', [AdminController::class, 'reopenItem'])->name('items.reopen');
    Route::get('/suspicious', [AdminController::class, 'suspicious'])->name('suspicious');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::post('/reports/{report}/status', [AdminController::class, 'updateReport'])->name('reports.status');
});

Route::get('/', function () {
    return view('home', ['title'=> 'Home']);
    // masih sementara
})->name('home')->middleware('banned');


Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});


