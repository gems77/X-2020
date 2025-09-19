<?php

use App\Http\Controllers\ProjetController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProjetController::class, 'index'])->name('home');

Route::get('/projets', [ProjetController::class, 'index'])->name('projets.index');
Route::post('/projets', [ProjetController::class, 'store'])->name('projets.store');
Route::get('/form', [ProjetController::class, 'show'])->name('projets.form');
Route::get('/projets/{projet}/edit', [ProjetController::class, 'edit'])->name('projets.edit');
Route::put('/projets/{projet}', [ProjetController::class, 'update'])->name('projets.update');
Route::delete('/projets/{projet}', [ProjetController::class, 'destroy'])->name('projets.destroy');

// Si vous voulez garder la ressource mais avec des modifications
// Route::resource('projets', ProjetController::class)->except(['create', 'show', 'destroy']);