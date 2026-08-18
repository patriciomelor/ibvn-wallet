<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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

    Route::get('/wallet', [\App\Http\Controllers\BankAccountController::class, 'index'])->name('wallet.index');
    Route::get('/wallet/create', [\App\Http\Controllers\BankAccountController::class, 'create'])->name('wallet.create');
    Route::post('/wallet', [\App\Http\Controllers\BankAccountController::class, 'store'])->name('wallet.store');
    Route::get('/wallet/{bankAccount:slug}/edit', [\App\Http\Controllers\BankAccountController::class, 'edit'])->name('wallet.edit');
    Route::patch('/wallet/{bankAccount:slug}', [\App\Http\Controllers\BankAccountController::class, 'update'])->name('wallet.update');
    Route::delete('/wallet/{bankAccount:slug}', [\App\Http\Controllers\BankAccountController::class, 'destroy'])->name('wallet.destroy');
});

// Public route to view account via QR
Route::get('/wallet/{bankAccount:slug}', [\App\Http\Controllers\BankAccountController::class, 'show'])->name('wallet.show');

require __DIR__.'/auth.php';
