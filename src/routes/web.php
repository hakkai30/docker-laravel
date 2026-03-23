<?php

use App\Http\Controllers\TascaController;
use App\Http\Controllers\CategoriaController; // <-- Añadido el controlador de categorías
use Illuminate\Support\Facades\Route;

// Tus rutas de tasques (las dejamos igual)
Route::get('/', [TascaController::class, 'index'])->name('tasques.index');
Route::get('/create', [TascaController::class, 'create'])->name('tasques.create');
Route::post('/store', [TascaController::class, 'store'])->name('tasques.store');
Route::get('/edit/{tasca}', [TascaController::class, 'edit'])->name('tasques.edit');
Route::post('/update/{tasca}', [TascaController::class, 'update'])->name('tasques.update');
Route::get('/delete/{tasca}', [TascaController::class, 'destroy'])->name('tasques.destroy');

// La nueva ruta para TODO el CRUD de categorías
Route::resource('categories', CategoriaController::class);
