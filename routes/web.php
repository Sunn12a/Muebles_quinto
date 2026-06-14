<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\InventarioController;
use App\Http\Controllers\Admin\DashboardController;// <-- 1. IMPORTANTE: Añade esta importación
use App\Http\Controllers\Admin\ProveedorController;

/*
|--------------------------------------------------------------------------
| Rutas Públicas (Invitados)
|--------------------------------------------------------------------------
*/
Route::middleware(['guest'])->group(function () {
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
    Route::get('/login', [LoginController::class, 'showLoginForm']);
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

/*
|--------------------------------------------------------------------------
| Rutas Protegidas (Usuarios Autenticados)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    
    // Esta ruta genera: route('logout')
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    /* ==========================================
       GRUPO ADMINISTRADOR
       Nota: ->name('admin.') hace que todo lo de adentro 
       lleve "admin." al principio de su nombre.
       ========================================== */
    Route::prefix('admin')->name('admin.')->group(function () {
        
        // 2. MODIFICADO: Cambiamos la función anónima por el método index del DashboardController
        // Genera: route('admin.dashboard')
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Genera: route('admin.inventario.index')
        Route::get('/inventario', [InventarioController::class, 'index'])->name('inventario.index');
        
        // Genera: route('admin.inventario.create')
        Route::get('/inventario/crear', [InventarioController::class, 'create'])->name('inventario.create');
        
        // Genera: route('admin.inventario.store')
        Route::post('/inventario', [InventarioController::class, 'store'])->name('inventario.store');
        
        // Genera: route('admin.inventario.edit')
        Route::get('/inventario/{id}/editar', [InventarioController::class, 'edit'])->name('inventario.edit');
        
        // Genera: route('admin.inventario.update')
        Route::put('/inventario/{id}', [InventarioController::class, 'update'])->name('inventario.update');
        
        // Genera: route('admin.inventario.destroy')
        Route::delete('/inventario/{id}', [InventarioController::class, 'destroy'])->name('inventario.destroy');

        // Rutas del módulo Proveedores alineadas a tu estructura plana
        Route::get('/proveedores', [ProveedorController::class, 'index'])->name('proveedores');
        Route::post('/proveedores', [ProveedorController::class, 'store'])->name('proveedores.store');
        Route::put('/proveedores/{id}', [ProveedorController::class, 'update'])->name('proveedores.update');
        Route::delete('/proveedores/{id}', [ProveedorController::class, 'destroy'])->name('proveedores.destroy');
    });
});