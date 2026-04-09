<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController; // Importamos nuestro controlador
use Illuminate\Support\Facades\Route;

// Página de inicio (la que ya trae Laravel)
Route::get('/', function () {
    return view('welcome');
});

// Dashboard (página principal al loguearse)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// --- RUTAS DE RESERVAS (PROTEGIDAS) ---
Route::middleware('auth')->group(function () {
    // Ver mis reservas
    Route::get('/my-bookings', [BookingController::class, 'index'])->name('bookings.index');
    // Ver el formulario para crear reserva
    Route::get('/book', [BookingController::class, 'create'])->name('bookings.create');
    // Guardar la reserva
    Route::post('/book', [BookingController::class, 'store'])->name('bookings.store');
    
    // Rutas del perfil (vienen con Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';