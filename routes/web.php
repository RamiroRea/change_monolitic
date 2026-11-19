<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\PetitionController;
use App\Http\Controllers\ProfileController;

// ===== TU PÁGINA DE INICIO =====
Route::get('/', [PagesController::class, 'home'])->name('home');

// ===== TUS RUTAS DE PETICIONES =====
Route::controller(PetitionController::class)->group(function () {
    // Públicas
    Route::get('peticiones/index', 'index')->name('peticiones.index');
    Route::get('peticiones/{id}', 'show')->name('peticiones.show');

    // Solo con sesión iniciada
    Route::middleware('auth')->group(function () {
        Route::get('mispeticiones', 'listMine')->name('peticiones.mine');
        Route::get('peticionesfirmadas', 'peticionesFirmadas')->name('peticiones.peticionesfirmadas');
        Route::get('peticion/add', 'create')->name('peticiones.create');
        Route::post('peticion', 'store')->name('peticiones.store');
        Route::get('peticiones/edit/{id}', 'edit')->name('peticiones.edit');
        Route::put('peticiones/{id}', 'update')->name('peticiones.update');
        Route::delete('peticiones/{id}', 'delete')->name('peticiones.delete');
        Route::post('peticiones/firmar/{id}', 'firmar')->name('peticiones.firmar');
    });
});

// ===== RUTAS DE BREEZE (no tocar) =====
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
