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

                // 2. MANTENIMIENTO: Próximos a vencer (7 días) o vencidos
                // (Nota: Ajusta los nombres de tablas/columnas si en tu BD varían)
                if (DB::getSchemaBuilder()->hasTable('mantenimientos')) {
                    $hoy = Carbon::now()->toDateString();
                    $enSieteDias = Carbon::now()->addDays(7)->toDateString();

                    $notifMantenimiento = DB::table('mantenimientos')
                        ->join('equipos', 'mantenimientos.id_equipo', '=', 'equipos.id_equipo')
                        ->whereIn('mantenimientos.estado', ['Pendiente', 'Programado'])
                        ->where('mantenimientos.fecha_mantenimiento', '<=', $enSieteDias)
                        ->select('equipos.nombre_equipo', 'mantenimientos.fecha_mantenimiento')
                        ->get()
                        ->map(function ($item) use ($hoy) {
                            $esVencido = $item->fecha_mantenimiento < $hoy;
                            $formatoFecha = Carbon::parse($item->fecha_mantenimiento)->format('d/m/Y');
                            
                            return [
                                'tipo'  => $esVencido ? 'critica' : 'advertencia',
                                'texto' => $item->nombre_equipo . " - mantenimiento " . ($esVencido ? "VENCIDO ($formatoFecha)" : "vence el $formatoFecha"),
                                'icono' => 'wrench'
                            ];
                        });
                    $notificaciones = $notificaciones->concat($notifMantenimiento);
                }

                // 3. HERRAMIENTAS: Marcadas como Dañadas o En reparación
                // (Nota: Ajusta los nombres de tablas/columnas si en tu BD varían)
                if (DB::getSchemaBuilder()->hasTable('herramientas')) {
                    $notifHerramientas = DB::table('herramientas')
                        ->whereIn('estado', ['Dañada', 'En reparación'])
                        ->select('nombre_herramienta', 'estado')
                        ->get()
                        ->map(function ($item) {
                            $esDañada = $item->estado === 'Dañada';
                            return [
                                'tipo'  => $esDañada ? 'critica' : 'advertencia',
                                'texto' => $item->nombre_herramienta . " reportada como " . strtolower($item->estado),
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
