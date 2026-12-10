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
    Route::get('peticiones/index', 'index')->name('petitions.index');
    Route::get('peticiones/{id}', 'show')->name('petitions.show');

    // Solo con sesión iniciada
    Route::middleware('auth')->group(function () {
        Route::get('mispeticiones', 'listMine')->name('petitions.mine');
        Route::get('peticionesfirmadas', 'peticionesFirmadas')->name('petitions.peticionesfirmadas');
        Route::get('peticion/add', 'create')->name('petitions.create');
        Route::post('peticion', 'store')->name('petitions.store');
        Route::get('peticiones/edit/{id}', 'edit')->name('petitions.edit');
        Route::put('peticiones/{id}', 'update')->name('petitions.update');
        Route::delete('peticiones/{id}', 'delete')->name('petitions.delete');
        Route::post('peticiones/firmar/{id}', 'firmar')->name('petitions.firmar');
    });
});

// ===== PANEL DE ADMINISTRACIÓN (solo role_id = 2) =====
Route::middleware('admin')->controller(AdminPetitionsController::class)->group(function () {
    Route::get('admin', 'index')->name('admin.home');
    Route::get('admin/petitions/index', 'index')->name('adminpetitions.index');
    Route::get('admin/petitions/add', 'create')->name('adminpetitions.create');
    Route::post('admin/petitions', 'store')->name('adminpetitions.store');
    Route::get('admin/petitions/edit/{id}', 'edit')->name('adminpetitions.edit');
    Route::put('admin/petitions/status/{id}', 'changeStatus')->name('adminpetitions.status');
    Route::get('admin/petitions/{id}', 'show')->name('adminpetitions.show');
    Route::put('admin/petitions/{id}', 'update')->name('adminpetitions.update');
    Route::delete('admin/petitions/{id}', 'delete')->name('adminpetitions.delete');
});

Route::middleware('admin')->controller(AdminCategoriesController::class)->group(function () {
    Route::get('admin/categories/index', 'index')->name('admincategories.index');
    Route::get('admin/categories/add', 'create')->name('admincategories.create');
    Route::post('admin/categories', 'store')->name('admincategories.store');
    Route::get('admin/categories/edit/{id}', 'edit')->name('admincategories.edit');
    Route::put('admin/categories/{id}', 'update')->name('admincategories.update');
    Route::delete('admin/categories/{id}', 'delete')->name('admincategories.delete');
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
