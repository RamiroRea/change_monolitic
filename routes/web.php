<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\PetitionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminPetitionsController;
use App\Http\Controllers\Admin\AdminCategoriesController;
use App\Http\Controllers\Admin\AdminUsersController;

// ===== PÁGINA DE INICIO =====
Route::get('/', [PagesController::class, 'home'])->name('home');

// ===== RUTAS DE PETICIONES =====
Route::controller(PetitionController::class)->group(function () {
    // Públicas
    Route::get('petitions/index', 'index')->name('petitions.index');
    Route::get('petitions/{id}', 'show')->name('petitions.show');

    // Solo con sesión iniciada
    Route::middleware('auth')->group(function () {
        Route::get('mispeticiones', 'listMine')->name('petitions.mine');
        Route::get('peticionesfirmadas', 'peticionesFirmadas')->name('petitions.peticionesfirmadas');
        Route::get('peticion/add', 'create')->name('petitions.create');
        Route::post('petition', 'store')->name('petitions.store');
        Route::get('petitions/edit/{id}', 'edit')->name('petitions.edit');
        Route::put('petitions/{id}', 'update')->name('petitions.update');
        Route::delete('petitions/{id}', 'delete')->name('petitions.delete');
        Route::post('petitions/firmar/{id}', 'firmar')->name('petitions.firmar');
    });
});

// ===== PANEL DE ADMINISTRACIÓN (solo role_id = 2) =====
Route::middleware('admin')->controller(AdminPetitionsController::class)->group(function () {
    Route::get('admin', 'index')->name('admin.home');
    Route::get('admin/petitions/index', 'index')->name('admin.petitions.index');
    Route::get('admin/petition/add', 'create')->name('admin.petitions.create');
    Route::post('admin/petitions', 'store')->name('admin.petitions.store');
    Route::get('admin/petitions/edit/{id}', 'edit')->name('admin.petitions.edit');
    Route::put('admin/petitions/estado/{id}', 'cambiarEstado')->name('admin.petitions.estado');
    Route::get('admin/petitions/{id}', 'show')->name('admin.petitions.show');
    Route::put('admin/petitions/{id}', 'update')->name('admin.petitions.update');
    Route::delete('admin/petitions/{id}', 'delete')->name('admin.petitions.delete');
});

Route::middleware('admin')->controller(AdminCategoriesController::class)->group(function () {
    Route::get('admin/categories/index', 'index')->name('admincategorias.index');
    Route::get('admin/categoria/add', 'create')->name('admincategorias.create');
    Route::post('admin/categories', 'store')->name('admincategorias.store');
    Route::get('admin/categories/edit/{id}', 'edit')->name('admincategorias.edit');
    Route::put('admin/categories/{id}', 'update')->name('admincategorias.update');
    Route::delete('admin/categories/{id}', 'delete')->name('admincategorias.delete');
});

Route::middleware('admin')->controller(AdminUsersController::class)->group(function () {
    Route::get('admin/users/index', 'index')->name('adminusers.index');
    Route::get('admin/users/edit/{id}', 'edit')->name('adminusers.edit');
    Route::put('admin/users/{id}', 'update')->name('adminusers.update');
    Route::delete('admin/users/{id}', 'delete')->name('adminusers.delete');
});

// ===== BREEZE (no tocar) =====
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
