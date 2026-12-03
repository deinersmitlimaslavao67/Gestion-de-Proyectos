<?php

// Habilita tipado estricto.
declare(strict_types=1);

// Namespace de la carpeta src/Reportes/.
namespace App\Reportes;

// Importamos Proyecto para leer sus datos y construir el reporte.
use App\Modelos\Proyecto;

/**
 * ============================================================================
 * CLASE ReporteConsola
 * ============================================================================
 * PILAR DE POO APLICADO -> POLIMORFISMO:
 * Implementa ReporteInterface generando una representacion en texto plano
 * ideal para visualizarse en terminal (CLI) o salida text/plain.
 */
class ReporteConsola implements ReporteInterface
{
    /**
     * Construye y devuelve el reporte completo del proyecto en formato consola.
     */
    public function generar(Proyecto $proyecto): string
    {
        // Separadores visuales para organizar las secciones del reporte en texto plano.
        $linea = str_repeat('=', 60);
        $sublinea = str_repeat('-', 60);

        // Acumulamos cada linea en un arreglo para unirlas al final con saltos de linea.
        $salida = [];

        // Bloque 1: Encabezado y resumen general del proyecto.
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

        // Bloque 2: Listado de integrantes pertenecientes al equipo del proyecto.
        $salida[] = 'EQUIPO DE TRABAJO (' . count($proyecto->getEquipo()) . ' integrantes):';
        if (empty($proyecto->getEquipo())) {
            $salida[] = '  (Sin integrantes registrados)';
        } else {
            foreach ($proyecto->getEquipo() as $integrante) {
                $salida[] = '  - ' . $integrante->obtenerResumen();
            }
        }

        // Bloque 3: Listado detallado de tareas con responsable, horas y estado.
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

        // Une todas las lineas usando PHP_EOL (salto de linea nativo del sistema operativo).
        return implode(PHP_EOL, $salida) . PHP_EOL;
    }
}
