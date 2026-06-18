<?php

namespace App\Providers;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

// Importación de tus Modelos Reales con sus nombres exactos de archivo
use App\Models\Cliente;
use App\Models\HerramientaMaquinaria;
use App\Models\MateriaPrima;
use App\Models\OrdenProduccion;
use App\Models\TransaccionAbono;
use App\Models\Usuario; // Tu modelo se llama User.php en vez de Usuario
use App\Models\Proveedor;
use App\Models\MantenimientoPreventivo;

// Importación del Observador y Listeners de Sesión
use App\Observers\AuditoriaObserver;
use App\Listeners\RegistrarInicioSesion;
use App\Listeners\RegistrarCierreSesion;

class EventServiceProvider extends ServiceProvider
{
    /**
     * El mapeo de los escuchas de eventos (Listeners) para la aplicación.
     */
    protected $listen = [
        Login::class => [
            RegistrarInicioSesion::class,
        ],
        Logout::class => [
            RegistrarCierreSesion::class,
        ],
    ];

    /**
     * Registra los observadores de modelos de Muebles Quinto.
     */
    public function boot(): void
    {
        parent::boot();

            Cliente::observe(AuditoriaObserver::class);
            HerramientaMaquinaria::observe(AuditoriaObserver::class);
            MateriaPrima::observe(AuditoriaObserver::class);
            OrdenProduccion::observe(AuditoriaObserver::class);
            TransaccionAbono::observe(AuditoriaObserver::class);
            Proveedor::observe(AuditoriaObserver::class);
            MantenimientoPreventivo::observe(AuditoriaObserver::class);
            
            // ❌ COMENTA O ELIMINA ESTA LÍNEA PARA EVITAR EL DUPLICADO:
            // User::observe(AuditoriaObserver::class); 
        }

    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}