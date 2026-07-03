<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * Centraliza la lógica de transición automática del estado operativo
 * de la maquinaria en función de sus mantenimientos preventivos.
 *
 * Reglas de negocio:
 *  - Un equipo debe estar "En Reparación" únicamente mientras tenga al menos
 *    un mantenimiento ACTIVO: fecha_programada <= hoy y fecha_finalizacion nula.
 *  - Justo antes de entrar a "En Reparación" se guarda su estado_operativo
 *    actual (Disponible o Dañada) en la columna estado_previo.
 *  - Un equipo que está "En Reparación" pero YA NO tiene ningún mantenimiento
 *    activo vuelve automáticamente al estado guardado en estado_previo
 *    (o "Disponible" si no hay uno registrado). Esto cubre los tres casos
 *    en que un mantenimiento deja de estar activo:
 *      1) Llegó a su fecha_finalizacion (se completó normalmente).
 *      2) Fue eliminado/cancelado antes de finalizar.
 *      3) Fue reprogramado a una fecha_programada futura (aún sin finalizar,
 *         pero ya no le corresponde estar "en curso" hoy).
 *
 * Este método debe llamarse al inicio de cualquier acción que liste equipos o
 * mantenimientos, para que la información mostrada siempre esté al día. También
 * se ejecuta de forma programada (ver App\Console\Commands\ActualizarEstadosMantenimiento)
 * para que la transición ocurra aunque nadie abra el panel administrativo ese día.
 */
trait SincronizaEstadosEquipo
{
    protected function actualizarEstadosEquipos(): void
    {
        $hoy = Carbon::today();

        // IDs de equipos que en este momento SÍ deben estar "En Reparación":
        // tienen al menos un mantenimiento activo (ya llegó su fecha y no ha finalizado).
        $idsDebenEstarEnReparacion = DB::table('mantenimientos_preventivos')
            ->where('fecha_programada', '<=', $hoy)
            ->whereNull('fecha_finalizacion')
            ->pluck('id_equipo')
            ->unique()
            ->values();

        // 1. Entran a "En Reparación" los equipos que corresponde y que aún no
        //    están en ese estado. Se procesan uno por uno para preservar el
        //    estado_operativo real (Disponible o Dañada) que tenían antes.
        $equiposPorEntrar = DB::table('herramientas_maquinaria')
            ->whereIn('id_equipo', $idsDebenEstarEnReparacion)
            ->where('estado_operativo', '!=', 'En Reparación')
            ->get(['id_equipo', 'estado_operativo']);

        foreach ($equiposPorEntrar as $equipo) {
            DB::table('herramientas_maquinaria')
                ->where('id_equipo', $equipo->id_equipo)
                ->update([
                    'estado_operativo' => 'En Reparación',
                    'estado_previo' => $equipo->estado_operativo,
                ]);
        }

        // 2. Salen de "En Reparación" los equipos que están en ese estado pero
        //    YA NO tienen ningún mantenimiento activo (finalizado, eliminado,
        //    o reprogramado a futuro) -> vuelven al estado que tenían antes.
        $queryPorSalir = DB::table('herramientas_maquinaria')
            ->where('estado_operativo', 'En Reparación');

        if ($idsDebenEstarEnReparacion->isNotEmpty()) {
            $queryPorSalir->whereNotIn('id_equipo', $idsDebenEstarEnReparacion);
        }

        $equiposPorSalir = $queryPorSalir->get(['id_equipo', 'estado_previo']);

        foreach ($equiposPorSalir as $equipo) {
            DB::table('herramientas_maquinaria')
                ->where('id_equipo', $equipo->id_equipo)
                ->update([
                    // Si por algún motivo no hay estado_previo guardado, se
                    // usa "Disponible" como respaldo razonable.
                    'estado_operativo' => $equipo->estado_previo ?: 'Disponible',
                    'estado_previo' => null,
                ]);
        }
    }
}