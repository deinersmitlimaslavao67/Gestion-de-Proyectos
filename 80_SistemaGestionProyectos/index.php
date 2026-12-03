<?php

declare(strict_types=1);

require_once __DIR__ . '/autoload.php';

use App\Modelos\Integrante;
use App\Modelos\Proyecto;
use App\Modelos\Tarea;
use App\Reportes\ReporteConsola;
use App\Reportes\ReporteHtml;
use App\Reportes\ReporteInterface;

/**
 * Funcion desacoplada que recibe cualquier implementacion de ReporteInterface (Polimorfismo).
 */
function generarReporte(Proyecto $proyecto, ReporteInterface $servicioReporte): string
{
    return $servicioReporte->generar($proyecto);
}

// 1. Crear el proyecto
$proyecto = new Proyecto('PRJ-080', 'Sistema de Gestion de Proyectos', '2026-12-20');

// 2. Crear integrantes
$ana = new Integrante(1, 'Ana Gomez', 'Lider Tecnica');
$luis = new Integrante(2, 'Luis Perez', 'Desarrollador Backend');
$sofia = new Integrante(3, 'Sofia Ruiz', 'QA Tester');

// Solo agregamos manualmente a Ana; Luis y Sofia se incorporaran automaticamente al asignarles tareas
$proyecto->agregarIntegrante($ana);

// 3. Crear tareas (horas estimadas > 0 y estados validos)
$tarea1 = new Tarea('T-01', 'Configurar autoloader PSR-4', $ana, 4.0, Tarea::ESTADO_COMPLETADA);
$tarea2 = new Tarea('T-02', 'Implementar modelos de proyecto y tareas', $luis, 8.5, Tarea::ESTADO_COMPLETADA);
$tarea3 = new Tarea('T-03', 'Desarrollar servicios de reporte', $luis, 6.0, Tarea::ESTADO_EN_PROGRESO);
$tarea4 = new Tarea('T-04', 'Ejecutar pruebas de validacion', $sofia, 3.5, Tarea::ESTADO_PENDIENTE);

// 4. Agregar tareas al proyecto (incorpora automaticamente a Luis y Sofia al equipo)
$proyecto->agregarTarea($tarea1);
$proyecto->agregarTarea($tarea2);
$proyecto->agregarTarea($tarea3);
$proyecto->agregarTarea($tarea4);

// Ejemplo de validacion (encapsulamiento): horas estimadas deben ser mayores a cero
$mensajeValidacion = '';
try {
    new Tarea('T-99', 'Tarea invalida', $ana, 0);
} catch (InvalidArgumentException $e) {
    $mensajeValidacion = $e->getMessage();
}

// 5. Generar reporte desacoplado mediante ReporteInterface
$esConsola = PHP_SAPI === 'cli';
$formatoSolicitado = $_GET['formato'] ?? ($esConsola ? 'consola' : 'html');

if ($formatoSolicitado === 'consola') {
    $servicioReporte = new ReporteConsola();
    $resultado = generarReporte($proyecto, $servicioReporte);

    if ($esConsola) {
        echo $resultado;
        echo "Validacion probada: {$mensajeValidacion}" . PHP_EOL;
    } else {
        header('Content-Type: text/plain; charset=UTF-8');
        echo $resultado;
        echo "Validacion probada: {$mensajeValidacion}\n";
    }
} else {
    $servicioReporte = new ReporteHtml();
    echo generarReporte($proyecto, $servicioReporte);
}
