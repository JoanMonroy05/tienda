<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    // Redirigir según rol después del login
    Route::get('/dashboard', function () {
        if (auth()->user()->hasRole('administrador')) {
            return redirect()->route('admin.dashboard');
        } elseif (auth()->user()->hasRole('vendedor')) {
            return redirect()->route('vendedor.dashboard');
        } elseif (auth()->user()->hasRole('cliente')) {
            return redirect()->route('cliente.dashboard');
        }
        return redirect('/');
    })->name('dashboard');

    // Rutas de Administrador
    Route::middleware(['role:administrador'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    });

    // Rutas de Vendedor
    Route::middleware(['role:vendedor'])->prefix('vendedor')->name('vendedor.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Vendedor\DashboardController::class, 'index'])->name('dashboard');
    });

    // Rutas de Cliente
    Route::middleware(['role:cliente'])->prefix('cliente')->name('cliente.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Cliente\DashboardController::class, 'index'])->name('dashboard');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';