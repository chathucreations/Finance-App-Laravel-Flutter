<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Register users inside dashboard
    // Register & manage users inside dashboard
    Route::get('/users', [UserController::class, 'index'])->name('users.index');      // list
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create'); // create form
    Route::post('/users', [UserController::class, 'store'])->name('users.store');         // save new
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit'); // edit form
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');  // update
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy'); // delete


    // Categories
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Transactions
    Route::resource('transactions', TransactionController::class)->except(['show']);
});
