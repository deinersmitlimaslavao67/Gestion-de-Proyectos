<?php

// Habilita tipado estricto.
declare(strict_types=1);

// Carga el autoloader PSR-4 para que PHP importe automaticamente cada clase cuando se use.
require_once __DIR__ . '/autoload.php';

// Importacion de clases e interfaz mediante sus namespaces.
use App\Modelos\Integrante;
use App\Modelos\Proyecto;
use App\Modelos\Tarea;
use App\Reportes\ReporteConsola;
use App\Reportes\ReporteHtml;
use App\Reportes\ReporteInterface;

/**
 * Funcion desacoplada que demuestra POLIMORFISMO:
 * No depende de una clase concreta (ReporteConsola o ReporteHtml), sino de la interfaz
 * ReporteInterface. Asi puede generar cualquier formato llamando al mismo metodo generar().
 */
function generarReporte(Proyecto $proyecto, ReporteInterface $servicioReporte): string
{
    return $servicioReporte->generar($proyecto);
}

// ============================================================================
// 1. CREACION DEL PROYECTO
// ============================================================================
$proyecto = new Proyecto('PRJ-080', 'Sistema de Gestion de Proyectos', '2026-12-20');

// ============================================================================
// 2. CREACION DE INTEGRANTES Y EQUIPO INICIAL
// ============================================================================
$ana = new Integrante(1, 'Ana Gomez', 'Lider Tecnica');
$luis = new Integrante(2, 'Luis Perez', 'Desarrollador Backend');
$sofia = new Integrante(3, 'Sofia Ruiz', 'QA Tester');

// Solo agregamos manualmente a Ana al equipo.
// Luis y Sofia NO estan aun en el equipo; se incorporaran automaticamente en el paso 4.
$proyecto->agregarIntegrante($ana);

// ============================================================================
// 3. CREACION DE TAREAS (CON HORAS > 0 Y ESTADOS VALIDOS)
// ============================================================================
$tarea1 = new Tarea('T-01', 'Configurar autoloader PSR-4', $ana, 4.0, Tarea::ESTADO_COMPLETADA);
$tarea2 = new Tarea('T-02', 'Implementar modelos de proyecto y tareas', $luis, 8.5, Tarea::ESTADO_COMPLETADA);
$tarea3 = new Tarea('T-03', 'Desarrollar servicios de reporte', $luis, 6.0, Tarea::ESTADO_EN_PROGRESO);
$tarea4 = new Tarea('T-04', 'Ejecutar pruebas de validacion', $sofia, 3.5, Tarea::ESTADO_PENDIENTE);

// ============================================================================
// 4. ASIGNACION DE TAREAS AL PROYECTO
// ============================================================================
// Al agregar tarea2 y tarea4, Proyecto detecta que Luis y Sofia no estan en el equipo
// y los incorpora automaticamente sin crear duplicados (aunque Luis tenga 2 tareas).
$proyecto->agregarTarea($tarea1);
$proyecto->agregarTarea($tarea2);
$proyecto->agregarTarea($tarea3);
$proyecto->agregarTarea($tarea4);

// ============================================================================
// 5. PRUEBA DE VALIDACION (ENCAPSULAMIENTO)
// ============================================================================
// Intentamos crear una tarea con 0 horas para comprobar que Tarea lanza una excepcion.
$mensajeValidacion = '';
try {
    new Tarea('T-99', 'Tarea invalida', $ana, 0);
} catch (InvalidArgumentException $e) {
    $mensajeValidacion = $e->getMessage();
}

// ============================================================================
// 6. GENERACION DEL REPORTE SEGUN EL ENTORNO (CONSOLA O NAVEGADOR)
// ============================================================================
// PHP_SAPI === 'cli' detecta si el script se esta ejecutando desde la terminal.
// Si se ejecuta desde navegador, por defecto usa HTML, salvo que se pase ?formato=consola.
$esConsola = PHP_SAPI === 'cli';
$formatoSolicitado = $_GET['formato'] ?? ($esConsola ? 'consola' : 'html');

if ($formatoSolicitado === 'consola') {
    // Instanciamos el servicio de reporte para consola y lo pasamos a generarReporte().
    $servicioReporte = new ReporteConsola();
    $resultado = generarReporte($proyecto, $servicioReporte);

    if ($esConsola) {
        // Impresion directa en terminal.
        echo $resultado;
        echo "Validacion probada: {$mensajeValidacion}" . PHP_EOL;
    } else {
        // En navegador, indicamos Content-Type text/plain para respetar saltos de linea.
        header('Content-Type: text/plain; charset=UTF-8');
        echo $resultado;
        echo "Validacion probada: {$mensajeValidacion}\n";
    }
} else {
    // Instanciamos el servicio de reporte HTML y lo pasamos a la misma funcion generarReporte().
    $servicioReporte = new ReporteHtml();
    echo generarReporte($proyecto, $servicioReporte);
}
