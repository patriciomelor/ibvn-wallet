<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::prefix('Wallet')->group(function () {
    Route::get('/', function () {
        return redirect()->route('wallet.index');
    });



    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        Route::get('/cuentas', [\App\Http\Controllers\BankAccountController::class, 'index'])->name('wallet.index');
        Route::get('/cuentas/create', [\App\Http\Controllers\BankAccountController::class, 'create'])->name('wallet.create');
        Route::post('/cuentas', [\App\Http\Controllers\BankAccountController::class, 'store'])->name('wallet.store');
        Route::get('/cuentas/{bankAccount:slug}/edit', [\App\Http\Controllers\BankAccountController::class, 'edit'])->name('wallet.edit');
        Route::patch('/cuentas/{bankAccount:slug}', [\App\Http\Controllers\BankAccountController::class, 'update'])->name('wallet.update');
        Route::delete('/cuentas/{bankAccount:slug}', [\App\Http\Controllers\BankAccountController::class, 'destroy'])->name('wallet.destroy');
    });

    require __DIR__.'/auth.php';

    // Public route to view account via QR
    Route::get('/{bankAccount:slug}', [\App\Http\Controllers\BankAccountController::class, 'show'])->name('wallet.show');
});
