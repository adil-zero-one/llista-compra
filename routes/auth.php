<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
/*
auth + las rutas del dashboard + perfil

los pondre aqui en vez de web.php para evitar conflictos con la rama de ramon

CARGAMOS ESTE FITXERO CON UNA LINEA AL PRINCIPIO DEL ROUTES WEB.PHP

    require __DIR__.'/auth.php';

middlewares usado abajo: guest y auth uno para gente no logeada y para gente que si
*/

// barra home / -> enviar gente a la ruta correcta segon logeados o no ? dashboard : login

/* 
YA ESTA DEFINIDA EN WEB.PHP
Route::get('/', fn() => Auth::check() ? redirect()->route('dashboard') : redirect()->route('login'));
 */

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

// para los usuarios logeados unicamente (con sesion)!
Route::middleware('auth')->group(function () {
    // normal, logeado muestra el dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // rutas nuevas: modificar el perfil, tambien pasan por el middleware
    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/perfil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('perfil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Logout es POST (no GET) asi un enlace no te puede sacar del login
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
