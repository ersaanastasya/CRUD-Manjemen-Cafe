<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;

// Tambahkan rute ini agar root / diarahkan ke /menu
Route::get('/', function () {
    return redirect()->route('menu.index');
});

// Route CRUD Anda tetap di bawahnya
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::post('/menu', [MenuController::class, 'store'])->name('menu.store');
Route::get('/menu/{id}/edit', [MenuController::class, 'edit'])->name('menu.edit');
Route::put('/menu/{id}', [MenuController::class, 'update'])->name('menu.update');
Route::delete('/menu/{id}', [MenuController::class, 'destroy'])->name('menu.destroy');