<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;

// Importación de Eventos Nativos de Sesión
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use App\Listeners\RegistrarInicioSesion;
use App\Listeners\RegistrarCierreSesion;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('panel-admin', function ($usuario) {
            return $usuario->rol === 'Administrador';
        });

        Gate::define('panel-operario', function ($usuario) {
            return $usuario->rol === 'Operario';
        });
        // 1. REGISTRO DE LISTENERS DE SESIÓN (LOGIN Y LOGOUT)
        // Los listeners de Login/Logout se registran en EventServiceProvider
        // para evitar doble suscripción. Evitar duplicados aquí.

        // 2. AUDITORÍA GLOBAL A NIVEL DE CONSULTAS SQL (Captura DB::table y Modelos)
        // 2. AUDITORÍA GLOBAL REFINADA (Ignora ruidos y duplicados al eliminar)
        // 2. AUDITORÍA GLOBAL FILTRADA (Captura solo acciones principales del CRUD)
        DB::listen(function ($query) {
            $sql = strtolower($query->sql);

            // 1. Filtrar solo operaciones de escritura reales
            if (str_contains($sql, 'insert into') || str_contains($sql, 'update') || str_contains($sql, 'delete from')) {
                
                // IGNORES CRUCIALES: Evitar bucles e ignorar tablas de control interno
                if (str_contains($sql, 'bitacora_auditoria') || str_contains($sql, 'sessions')) {
                    return;
                }

                // --- FILTRO ANTI-RUIDO PARA INSERT Y DELETE ---
                // Omitir actualizaciones automáticas de llaves, contadores o limpiezas previas comunes en los formularios
                if (str_contains($sql, 'update') && (
                    str_contains($sql, 'null') || 
                    str_contains($sql, 'deleted_at') || 
                    str_contains($sql, 'intentos_fallidos') ||
                    str_contains($sql, 'increment')
                )) {
                    return;
                }

                // Detectar qué tabla fue afectada automáticamente
                $tablaAfectada = 'desconocida';
                $tablasDelSistema = ['clientes', 'herramientas_maquinaria', 'mantenimientos_preventivos', 'materias_primas', 'ordenes_produccion', 'proveedores', 'transacciones_abonos', 'usuarios'];

                foreach ($tablasDelSistema as $tabla) {
                    if (str_contains($sql, $tabla)) {
                        $tablaAfectada = $tabla;
                        break;
                    }
                }

                // Si la consulta altera una tabla que no rastreamos, la ignoramos
                if ($tablaAfectada === 'desconocida') {
                    return;
                }

                // Determinar el tipo de acción y estructurar un mensaje limpio
                if (str_contains($sql, 'insert into')) {
                    $tipoAccion = 'INSERT';
                    $accionTexto = "Se creó un nuevo registro en la tabla: " . strtoupper($tablaAfectada);
                } elseif (str_contains($sql, 'delete from')) {
                    $tipoAccion = 'DELETE';
                    $accionTexto = "Se eliminó permanentemente un registro de la tabla: " . strtoupper($tablaAfectada);
                } else {
                    $tipoAccion = 'UPDATE';
                    $accionTexto = "Se modificaron datos en la tabla: " . strtoupper($tablaAfectada);
                }

                try {
                    $idUsuario = Auth::id() ?? 1;

                    // Insertar la bitácora final unificada
                    DB::connection()->table('bitacora_auditoria')->insert([
                        'fecha' => now()->toDateString(),
                        'hora' => now()->toTimeString(),
                        'id_usuario' => $idUsuario,
                        'tipo_accion' => $tipoAccion,
                        'tabla_afectada' => $tablaAfectada,
                        'accion_realizada' => $accionTexto
                    ]);
                } catch (\Exception $e) {
                    logger("Error escribiendo bitácora: " . $e->getMessage());
                }
            }
        });

        // 3. LÓGICA OPTIMIZADA: CAMPANITA DE NOTIFICACIONES (ADMIN VS OPERARIO)
        // Escuchamos a las vistas 'layouts.admin' y 'layouts.operario' directamente
        // (nombres reales de vista, ya que ambos blades viven en resources/views/layouts/)
        View::composer(['layouts.admin', 'layouts.operario'], function ($view) {
            $notificaciones = collect();
            $user = Auth::user(); // Obtenemos el usuario autenticado

            try {
                // --- 1. NOTIFICACIONES DE INVENTARIO (Solo para Administradores) ---
                if ($user && $user->rol === 'Administrador') {
                    if (DB::getSchemaBuilder()->hasTable('materias_primas')) {
                        $notifInventario = DB::table('materias_primas')
                            ->whereRaw('stock_actual <= stock_minimo')
                            ->select('nombre_material', 'stock_actual', 'unidad_medida')
                            ->get()
                            ->map(function ($item) {
                                $esAgotado = $item->stock_actual <= 0;
                                return [
                                    'tipo'  => $esAgotado ? 'critica' : 'advertencia',
                                    'texto' => $item->nombre_material . " (" . number_format($item->stock_actual, 0) . " " . $item->unidad_medida . " restantes)",
                                    'icono' => $esAgotado ? 'package-x' : 'package-search'
                                ];
                            });
                        $notificaciones = $notificaciones->concat($notifInventario);
                    }
                }

                // --- 2. NOTIFICACIONES DE ÓRDENES (Para Ambos: Administrador y Operario) ---
                // Solo alertamos órdenes activas en taller: 'En Espera' o 'En Fabricación'.
                // Se usa whereIn explícito (en vez de whereNotIn Terminado/Cancelado) para que
                // la regla quede clara y no dependa de que el enum no cambie en el futuro.
                if (DB::getSchemaBuilder()->hasTable('ordenes_produccion')) {
                    $notifOrdenes = DB::table('ordenes_produccion')
                        ->whereIn('estado_pedido', ['En Espera', 'En Fabricación'])
                        ->select('id_orden', 'fecha_entrega')
                        ->get()
                        ->filter(function ($item) {
                            $fechaEntrega = Carbon::parse($item->fecha_entrega);
                            // Retorna verdadero si ya está vencida o si faltan 3 días o menos para el límite
                            return $fechaEntrega->isPast() || now()->startOfDay()->diffInDays($fechaEntrega, false) <= 3;
                        })
                        ->map(function ($item) {
                            $fechaEntrega = Carbon::parse($item->fecha_entrega)->startOfDay();
                            $hoy = now()->startOfDay();
                            $esVencido = $fechaEntrega->lt($hoy);
                            $esHoy     = $fechaEntrega->eq($hoy);
                            return [
                                'tipo'  => $esVencido ? 'critica' : 'advertencia',
                                'texto' => $esVencido
                                    ? "La Orden #" . $item->id_orden . " está vencida desde el " . $fechaEntrega->format('d/m/Y')
                                    : ($esHoy
                                        ? "La Orden #" . $item->id_orden . " vence HOY (" . $fechaEntrega->format('d/m/Y') . ")"
                                        : "La Orden #" . $item->id_orden . " vence pronto (" . $fechaEntrega->format('d/m/Y') . ")"),
                                'icono' => ($esVencido || $esHoy) ? 'calendar-x' : 'calendar-clock'
                            ];
                        });
                    $notificaciones = $notificaciones->concat($notifOrdenes);
                }

                // --- 3. NOTIFICACIONES DE MAQUINARIA (Solo para Administradores) ---
                if ($user && $user->rol === 'Administrador') {
                    if (DB::getSchemaBuilder()->hasTable('herramientas_maquinaria')) {
                        $notifHerramientas = DB::table('herramientas_maquinaria')
                            ->where('categoria', 'Maquinaria')
                            ->where('estado_operativo', 'Dañada')
                            ->whereNotExists(function ($query) {
                                $query->select(DB::raw(1))
                                    ->from('mantenimientos_preventivos')
                                    ->whereColumn('mantenimientos_preventivos.id_equipo', 'herramientas_maquinaria.id_equipo');
                            })
                            ->select('nombre')
                            ->get()
                            ->map(function ($item) {
                                return [
                                    'tipo'  => 'critica',
                                    'texto' => $item->nombre . " está dañada y requiere programar mantenimiento urgente",
                                    'icono' => 'alert-triangle'
                                ];
                            });
                        $notificaciones = $notificaciones->concat($notifHerramientas);
                    }
                }
            } catch (\Exception $e) {
                logger("Error cargando notificaciones de la campanita: " . $e->getMessage());
            }

            // Inyectar colecciones limpias filtradas por rol
            $view->with([
                'listaNotificaciones' => $notificaciones,
                'totalNotificaciones' => $notificaciones->count()
            ]);
        });
    }
}