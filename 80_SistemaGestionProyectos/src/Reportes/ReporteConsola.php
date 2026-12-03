<?php

declare(strict_types=1);

namespace App\Reportes;

use App\Modelos\Proyecto;

/**
 * PILAR: POLIMORFISMO.
 * Implementacion de ReporteInterface para salida en consola (texto plano).
 */
class ReporteConsola implements ReporteInterface
{
    public function generar(Proyecto $proyecto): string
    {
        $linea = str_repeat('=', 60);
        $sublinea = str_repeat('-', 60);

        $salida = [];
        $salida[] = $linea;
        $salida[] = 'REPORTE DE PROYECTO (CONSOLA)';
        $salida[] = $linea;
        $salida[] = "Codigo:           {$proyecto->getCodigo()}";
        $salida[] = "Nombre:           {$proyecto->getNombre()}";
        $salida[] = "Fecha de entrega: {$proyecto->getFechaEntrega()}";
        $salida[] = "Tareas:           {$proyecto->contarTareasCompletadas()}/" . count($proyecto->getTareas()) . ' completadas';
        $salida[] = "Horas estimadas:  {$proyecto->getTotalHorasEstimadas()} h";
        $salida[] = "Avance total:     {$proyecto->calcularPorcentajeAvance()}%";
        $salida[] = $sublinea;

        $salida[] = 'EQUIPO DE TRABAJO (' . count($proyecto->getEquipo()) . ' integrantes):';
        if (empty($proyecto->getEquipo())) {
            $salida[] = '  (Sin integrantes registrados)';
        } else {
            foreach ($proyecto->getEquipo() as $integrante) {
                $salida[] = '  - ' . $integrante->obtenerResumen();
            }
        }

        $salida[] = $sublinea;
        $salida[] = 'LISTADO DE TAREAS:';
        if (empty($proyecto->getTareas())) {
            $salida[] = '  (Sin tareas registradas)';
        } else {
            foreach ($proyecto->getTareas() as $tarea) {
                $salida[] = sprintf(
                    '  * [%s] %s | Responsable: %s | Horas: %.1f h | Estado: %s',
                    $tarea->getCodigo(),
                    $tarea->getTitulo(),
                    $tarea->getResponsable()->getNombre(),
                    $tarea->getHorasEstimadas(),
                    $tarea->getEstado()
                );
            }
        }

        $salida[] = $linea;

        return implode(PHP_EOL, $salida) . PHP_EOL;
    }
}

