<?php

use App\Http\Controllers\EmpleadoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EmpleadoController::class, 'index'])->name('home');
Route::get('/dashboard', [EmpleadoController::class, 'index'])->name('dashboard');
Route::post('/empleados', [EmpleadoController::class, 'store'])->name('empleados.store');
Route::post('/empleados', [EmpleadoController::class, 'store'])->name('empleados.store');
Route::post('/empleados/{id}', [EmpleadoController::class, 'update'])->name('empleados.update');
Route::delete('/empleados/{id}', [EmpleadoController::class, 'destroy'])->name('empleados.destroy');

if (file_exists(__DIR__.'/settings.php')) {
    require __DIR__.'/settings.php';
}

if (file_exists(__DIR__.'/auth.php')) {
    require __DIR__.'/auth.php';
}









