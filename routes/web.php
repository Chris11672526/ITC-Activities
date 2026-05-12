<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\BayubayController;
use App\Http\Controllers\AccountsController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\CustomerController;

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

    Route::get('/bayubay', [BayubayController::class, 'display'])->name('bayubay.display');

    Route::get('/accounts', [AccountsController::class, 'account'])->name('accounts');

    Route::get('/bank', [BankController::class, 'banklist'])->name('banks');

  // LIST
Route::get('/customerlist', [CustomerController::class, 'list'])
    ->name('customerlist.list');

// CREATE
Route::get('/account/create', [CustomerController::class, 'create'])
    ->name('customerlist.create');

Route::post('/account/create', [CustomerController::class, 'create_account'])
    ->name('customerlist.store');

// EDIT
Route::get('/account/edit/{account_id}', [CustomerController::class, 'edit'])
    ->name('customerlist.edit');

// UPDATE
Route::put('/account/update/{account_id}', [CustomerController::class, 'update'])
    ->name('customerlist.update');

// DELETE
Route::delete('/account/delete/{account_id}', [CustomerController::class, 'destroy'])
    ->name('customerlist.destroy');
});

require __DIR__.'/auth.php';
