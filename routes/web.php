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

    Route::get('/', [\App\Http\Controllers\BankAccountController::class, 'index'])->name('wallet.index');
    Route::get('/create', [\App\Http\Controllers\BankAccountController::class, 'create'])->name('wallet.create');
    Route::post('/', [\App\Http\Controllers\BankAccountController::class, 'store'])->name('wallet.store');
    Route::get('/{bankAccount:slug}/edit', [\App\Http\Controllers\BankAccountController::class, 'edit'])->name('wallet.edit');
    Route::patch('/{bankAccount:slug}', [\App\Http\Controllers\BankAccountController::class, 'update'])->name('wallet.update');
    Route::delete('/{bankAccount:slug}', [\App\Http\Controllers\BankAccountController::class, 'destroy'])->name('wallet.destroy');
});

// Public route to view account via QR
Route::get('/{bankAccount:slug}', [\App\Http\Controllers\BankAccountController::class, 'show'])->name('wallet.show');

// RUTAS TEMPORALES PARA INSTALACIÓN EN CPANEL SIN TERMINAL
Route::any('/{any?}/install-db', function() {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        
        // Crear usuario administrador si no existe
        if (\App\Models\User::where('email', 'admin@iglesiavidanueva.cl')->count() == 0) {
            \App\Models\User::create([
                'name' => 'Administrador',
                'email' => 'admin@iglesiavidanueva.cl',
                'password' => bcrypt('password'), // Te recomiendo cambiar esto una vez entres
                'role' => 'admin'
            ]);
        }
        
        return '¡Éxito! Base de datos migrada y usuario administrador creado correctamente. Por favor elimina esta ruta de web.php por seguridad.';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
})->where('any', '.*');

require __DIR__.'/auth.php';
