<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\InventarioController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProveedorController;
use App\Http\Controllers\Admin\AlertaStockController;
use App\Http\Controllers\Admin\EquipoController;
use App\Http\Controllers\Admin\EntradaController;
use App\Http\Controllers\Admin\MantenimientoController;
use App\Http\Controllers\Admin\ClienteController;
use App\Http\Controllers\Admin\AuditoriaController;
use App\Http\Controllers\Admin\OrdenController;
use App\Http\Controllers\Admin\AbonoController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Admin\ComprobanteController;
use App\Http\Controllers\Admin\ReportesController;
use App\Http\Controllers\Admin\SalidaController;
use App\Http\Controllers\Auth\ForgotPasswordController; // O el controlador de Auth que maneje el restablecimiento
use App\Http\Controllers\Operario\OperarioDashboardController;
use App\Http\Controllers\Operario\OperarioOrdenController;
use App\Http\Controllers\Operario\OperarioSalidaController;
use App\Http\Controllers\Operario\OperarioEquiposController;
/*
|--------------------------------------------------------------------------
| Rutas Públicas (Invitados)
|--------------------------------------------------------------------------
*/
Route::middleware(['guest'])->group(function () {
    Route::middleware(['guest'])->group(function () {
        Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
        Route::get('/login', [LoginController::class, 'showLoginForm']);
        Route::post('/login', [LoginController::class, 'login'])->name('login.post');

        // RUTAS PARA RECUPERAR CONTRASEÑA
        Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
        Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

        // 👇 AGREGA ESTAS DOS NUEVAS RUTAS AQUÍ 👇
        // Muestra el formulario para escribir la nueva contraseña (lleva el token en la URL)
        Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
        // Procesa el cambio de contraseña en la base de datos
        Route::post('/reset-password', [ForgotPasswordController::class, 'updatePassword'])->name('password.update');
    });
});

/*
|--------------------------------------------------------------------------
| Rutas Protegidas (Usuarios Autenticados)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    /* ==========================================
       GRUPO ADMINISTRADOR
       ========================================== */
    Route::prefix('admin')->name('admin.')->group(function () {
        
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Módulo Inventario / Materias Primas
        Route::get('/inventario', [InventarioController::class, 'index'])->name('inventario.index');
        Route::get('/inventario/crear', [InventarioController::class, 'create'])->name('inventario.create');
        Route::post('/inventario', [InventarioController::class, 'store'])->name('inventario.store');
        Route::get('/inventario/alertas', [AlertaStockController::class, 'index'])->name('inventario.alertas');
        Route::get('/inventario/{id}/editar', [InventarioController::class, 'edit'])->name('inventario.edit');
        Route::put('/inventario/{id}', [InventarioController::class, 'update'])->name('inventario.update');
        Route::delete('/inventario/{id}', [InventarioController::class, 'destroy'])->name('inventario.destroy');

        // Módulo Proveedores
        Route::get('/proveedores', [ProveedorController::class, 'index'])->name('proveedores');
        Route::post('/proveedores', [ProveedorController::class, 'store'])->name('proveedores.store');
        Route::put('/proveedores/{id}', [ProveedorController::class, 'update'])->name('proveedores.update');
        Route::delete('/proveedores/{id}', [ProveedorController::class, 'destroy'])->name('proveedores.destroy');

        // Módulo Equipos (Maquinaria y Herramientas)
        Route::get('/equipos', [EquipoController::class, 'index'])->name('equipos.index');
        Route::post('/equipos', [EquipoController::class, 'store'])->name('equipos.store');
        Route::put('/equipos/{id}', [EquipoController::class, 'update'])->name('equipos.update'); // <-- Asegúrate de que esta línea esté idéntica
            
        // Módulo Entradas de Inventario
        Route::get('/entradas', [EntradaController::class, 'index'])->name('entradas');
        Route::post('/entradas', [EntradaController::class, 'store'])->name('entradas.store');
        Route::put('/entradas/{id}', [EntradaController::class, 'update'])->name('entradas.update');

        // Módulo Mantenimientos Preventivos (Idéntico a la estructura de Inventario y Equipos)
        Route::get('/mantenimientos', [MantenimientoController::class, 'index'])->name('mantenimientos.index');
        Route::post('/mantenimientos', [MantenimientoController::class, 'store'])->name('mantenimientos.store');
        Route::put('/mantenimientos/{id}', [MantenimientoController::class, 'update'])->name('mantenimientos.update');
        Route::delete('/mantenimientos/{id}', [MantenimientoController::class, 'destroy'])->name('mantenimientos.destroy');

        // Módulo Clientes
        Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes');
        Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');
        Route::put('/clientes/{id}', [ClienteController::class, 'update'])->name('clientes.update');
        

        // Módulo Auditoría
        Route::get('/auditoria', [AuditoriaController::class, 'index'])->name('auditoria');

        // Módulo Órdenes de Producción
        Route::get('/ordenes', [OrdenController::class, 'index'])->name('ordenes');
        Route::post('/ordenes', [OrdenController::class, 'store'])->name('ordenes.store');
        Route::put('/ordenes/{id}', [OrdenController::class, 'update'])->name('ordenes.update');

        // Módulo Pagos y Abonos
        Route::get('pagos-abonos', [AbonoController::class, 'index'])->name('abonos');
        Route::post('pagos-abonos', [AbonoController::class, 'store'])->name('abonos.store');

        // Módulo Usuarios 
        Route::get('/usuarios', [\App\Http\Controllers\Admin\UsuarioController::class, 'index'])->name('usuarios.index');
        Route::post('/usuarios', [\App\Http\Controllers\Admin\UsuarioController::class, 'store'])->name('usuarios.store');
        Route::put('/usuarios/{id}', [UsuarioController::class, 'update'])->name('usuarios.update');
    
        // Módulo Comprobantes de Salida
        Route::get('comprobantes', [ComprobanteController::class, 'index'])->name('comprobantes');
        Route::post('comprobantes', [ComprobanteController::class, 'store'])->name('comprobantes.store');
        Route::get('comprobantes/{id}/imprimir', [ComprobanteController::class, 'imprimir'])->name('comprobantes.imprimir');

        // Módulo Salidas de Inventario
        Route::get('/salidas', [SalidaController::class, 'index'])->name('salidas.index');
        Route::post('/salidas/store', [SalidaController::class, 'store'])->name('salidas.store');
        Route::get('/salidas/exportar', [SalidaController::class, 'exportarExcel'])->name('salidas.exportar');

        // Modulo Reportes
        Route::get('/reportes', [ReportesController::class, 'index'])->name('reportes.index');
        Route::get('/reportes/generar', [ReportesController::class, 'generarReporte'])->name('reportes.generar');
        });
        
        
        Route::middleware(['auth'])->prefix('operario')->name('operario.')->group(function () {
            // Asegúrate de que aquí diga OperarioDashboardController
            Route::get('/dashboard', [OperarioDashboardController::class, 'index'])->name('dashboard');

            Route::get('/ordenes', [OperarioOrdenController::class, 'index'])->name('ordenes');

            Route::get('/salidas', [OperarioSalidaController::class, 'index'])->name('salidas.index');
            Route::post('/salidas', [OperarioSalidaController::class, 'store'])->name('salidas.store');

            Route::get('/equipos', [OperarioEquiposController::class, 'index'])->name('equipos.index');
            Route::put('/equipos/{id}/estado', [OperarioEquiposController::class, 'updateEstado'])->name('equipos.updateEstado');
        });
});