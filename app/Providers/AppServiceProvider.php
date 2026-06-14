<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Inyecta datos automáticamente a la plantilla maestra de administración
        View::composer('layouts.admin', function ($view) {
            $notificaciones = collect();

            try {
                // 1. INVENTARIO: Materias primas por debajo o igual al stock mínimo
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

                // 2. MANTENIMIENTO: Próximos a vencer (7 días) o vencidos en la BD real
            if (DB::getSchemaBuilder()->hasTable('mantenimientos_preventivos')) {
                $hoy = Carbon::now()->toDateString();
                $enSieteDias = Carbon::now()->addDays(7)->toDateString();

                $notifMantenimiento = DB::table('mantenimientos_preventivos')
                    ->join('herramientas_maquinaria', 'mantenimientos_preventivos.id_equipo', '=', 'herramientas_maquinaria.id_equipo')
                    ->where('mantenimientos_preventivos.fecha_programada', '<=', $enSieteDias)
                    ->select('herramientas_maquinaria.nombre', 'mantenimientos_preventivos.fecha_programada')
                    ->get()
                    ->map(function ($item) use ($hoy) {
                        $esVencido = $item->fecha_programada < $hoy;
                        $formatoFecha = Carbon::parse($item->fecha_programada)->format('d/m/Y');
                        
                        return [
                            'tipo'  => $esVencido ? 'critica' : 'advertencia',
                            'texto' => $item->nombre . " - mantenimiento " . ($esVencido ? "VENCIDO ($formatoFecha)" : "programado para el $formatoFecha"),
                            'icono' => 'wrench'
                        ];
                    });
                $notificaciones = $notificaciones->concat($notifMantenimiento);
            }

            // 3. EQUIPOS DAÑADOS: Reportados y sin orden de mantenimiento preventivo agendada
            if (DB::getSchemaBuilder()->hasTable('herramientas_maquinaria')) {
                $notifHerramientas = DB::table('herramientas_maquinaria')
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

            } catch (\Exception $e) {
                // Previene caídas del sistema si las tablas no están completamente listas
                logger("Error cargando notificaciones de la campanita: " . $e->getMessage());
            }

            // Enviamos el total y la lista limpia a la vista
            $view->with([
                'listaNotificaciones' => $notificaciones,
                'totalNotificaciones' => $notificaciones->count()
            ]);
        });
    }
}
