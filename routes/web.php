<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\InventarioController;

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
        
        // Genera: route('admin.dashboard')
        Route::get('/dashboard', function () {
            return view('admin.dashboard'); // Asegúrate de tener esta vista creada o vacía
        })->name('dashboard');
        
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
    });
});