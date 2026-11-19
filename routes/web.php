<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Adoptante;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Público (invitados y autenticados)
Route::get('/', [HomeController::class, 'welcome'])->name('welcome');

// Solo invitados
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

// Cualquier usuario autenticado
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
});

// Módulo ADMINISTRADOR (solo role = admin; otro tipo => 403)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/mascotas', [Admin\MascotaController::class, 'index'])->name('mascotas.index');
    Route::get('/mascotas/crear', [Admin\MascotaController::class, 'create'])->name('mascotas.create');
    Route::post('/mascotas', [Admin\MascotaController::class, 'store'])->name('mascotas.store');
    Route::get('/mascotas/{mascota}/editar', [Admin\MascotaController::class, 'edit'])->name('mascotas.edit');
    Route::put('/mascotas/{mascota}', [Admin\MascotaController::class, 'update'])->name('mascotas.update');
    Route::delete('/mascotas/{mascota}', [Admin\MascotaController::class, 'destroy'])->name('mascotas.destroy');

    Route::get('/solicitudes', [Admin\SolicitudController::class, 'index'])->name('solicitudes.index');
    Route::get('/solicitudes/{solicitud}', [Admin\SolicitudController::class, 'show'])->name('solicitudes.show');
    Route::patch('/solicitudes/{solicitud}/aceptar', [Admin\SolicitudController::class, 'aceptar'])->name('solicitudes.aceptar');
    Route::patch('/solicitudes/{solicitud}/rechazar', [Admin\SolicitudController::class, 'rechazar'])->name('solicitudes.rechazar');

    Route::get('/entrevistas', [Admin\EntrevistaController::class, 'index'])->name('entrevistas.index');
    Route::get('/entrevistas/programar', [Admin\EntrevistaController::class, 'create'])->name('entrevistas.create');
    Route::post('/entrevistas', [Admin\EntrevistaController::class, 'store'])->name('entrevistas.store');
    Route::delete('/entrevistas/{entrevista}', [Admin\EntrevistaController::class, 'destroy'])->name('entrevistas.destroy');
});

// Módulo ADOPTANTE (solo role = adoptante; otro tipo => 403)
Route::middleware(['auth', 'role:adoptante'])->prefix('adoptante')->name('adoptante.')->group(function () {
    Route::get('/', [Adoptante\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/catalogo', [Adoptante\CatalogoController::class, 'index'])->name('catalogo.index');
    Route::get('/catalogo/{mascota}', [Adoptante\CatalogoController::class, 'show'])->name('catalogo.show');

    Route::get('/solicitudes', [Adoptante\SolicitudController::class, 'index'])->name('solicitudes.index');
    Route::get('/solicitudes/nueva', [Adoptante\SolicitudController::class, 'create'])->name('solicitudes.create');
    Route::post('/solicitudes', [Adoptante\SolicitudController::class, 'store'])->name('solicitudes.store');

    Route::get('/perfil', [Adoptante\PerfilController::class, 'edit'])->name('perfil.edit');
    Route::put('/perfil', [Adoptante\PerfilController::class, 'update'])->name('perfil.update');
});
