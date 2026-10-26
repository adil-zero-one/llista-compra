<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
auth + las rutas del dashboard
los pondre aqui en vez de web.php para evitar conflictos con la rama de ramon

CARGAMOS ESTE FITXERO CON UNA LINEA AL FINAL DEL WEB.PHP

    require __DIR__.'/auth.php';

middlewares usado abajo: guest y auth uno para gente no logeada y para gente que si
*/

// barra home / -> enviar gente a la ruta correcta segon logeados o no ? dashboard : login

Route::get('/', fn() => Auth::check() ? redirect()->route('dashboard') : redirect()->route('login'));

// middleware para visitadores que no estan logeados
// group -> crear un groupo con attributos compartidos
Route::middleware('guest')->group(function () {
    // usare las clases del AuthController por aqui:
    // 1. clases del controlador para email + password
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // 2. google -> llamaremos al controlador de google por aqui
    Route::get('/auth/google', [GoogleController::class ,'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');
});

// para los usuarios logeados unicamente!
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Logout es POST (no GET) asi un enlace no te puede sacar del login
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
