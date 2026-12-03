<?php

// Habilita tipado estricto.
declare(strict_types=1);

// Namespace de la carpeta src/Reportes/.
namespace App\Reportes;

// Importamos Proyecto (para leer la informacion) y Tarea (para comparar constantes de estado).
use App\Modelos\Proyecto;
use App\Modelos\Tarea;

/**
 * ============================================================================
 * CLASE ReporteHtml
 * ============================================================================
 * PILAR DE POO APLICADO -> POLIMORFISMO:
 * Implementa ReporteInterface generando un documento HTML completo con estilos
 * y barra de progreso, pensado para visualizarse en el navegador web.
 */
class ReporteHtml implements ReporteInterface
{
    /**
     * Construye y devuelve el reporte del proyecto como documento HTML seguro.
     */
    public function generar(Proyecto $proyecto): string
    {
        // Bloque 1: Calculamos metricas principales del proyecto.
        $avance = $proyecto->calcularPorcentajeAvance();
        $completadas = $proyecto->contarTareasCompletadas();
        $totalTareas = count($proyecto->getTareas());

        // Bloque 2: Generamos los elementos <li> con cada integrante del equipo.
        $filasEquipo = '';
        foreach ($proyecto->getEquipo() as $integrante) {
            $filasEquipo .= '<li>' . $this->escapar($integrante->obtenerResumen()) . '</li>';
        }
        if ($filasEquipo === '') {
            $filasEquipo = '<li>Sin integrantes registrados</li>';
        }

        // Bloque 3: Generamos las filas <tr> de la tabla de tareas con badge segun su estado.
        $filasTareas = '';
        foreach ($proyecto->getTareas() as $tarea) {
            $claseEstado = $this->obtenerClaseEstado($tarea->getEstado());
            $filasTareas .= sprintf(
                '<tr>
                    <td><strong>%s</strong></td>
                    <td>%s</td>
                    <td>%s</td>
                    <td>%.1f h</td>
                    <td><span class="badge %s">%s</span></td>
                </tr>',
                $this->escapar($tarea->getCodigo()),
                $this->escapar($tarea->getTitulo()),
                $this->escapar($tarea->getResponsable()->getNombre()),
                $tarea->getHorasEstimadas(),
                $claseEstado,
                $this->escapar($tarea->getEstado())
            );
        }
        if ($filasTareas === '') {
            $filasTareas = '<tr><td colspan="5">Sin tareas registradas</td></tr>';
        }

        // Bloque 4: Escapamos los textos del proyecto para prevenir inyeccion HTML/XSS.
        $codigo = $this->escapar($proyecto->getCodigo());
        $nombre = $this->escapar($proyecto->getNombre());
        $fecha = $this->escapar($proyecto->getFechaEntrega());
        $horas = $proyecto->getTotalHorasEstimadas();
        $totalEquipo = count($proyecto->getEquipo());

        // Bloque 5: Retornamos la plantilla HTML completa usando sintaxis Heredoc (<<<HTML).
        return <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte - {$nombre}</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; color: #222; margin: 24px; }
        .card { max-width: 860px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        h1 { margin-top: 0; color: #1a3c7c; }
        h2 { color: #2b4c8c; border-bottom: 2px solid #e5eaf2; padding-bottom: 6px; margin-top: 24px; }
        .meta { display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 16px; }
        .meta div { background: #f0f4fa; padding: 10px 14px; border-radius: 6px; }
        .barra-fondo { background: #e2e8f0; border-radius: 8px; height: 22px; overflow: hidden; margin: 8px 0 18px; }
        .barra-progreso { background: #2563eb; color: #fff; height: 100%; line-height: 22px; text-align: center; font-size: 13px; font-weight: bold; width: {$avance}%; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #dde3ec; padding: 10px; text-align: left; }
        th { background: #eef3fb; }
        .badge { padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .pendiente { background: #fef3c7; color: #92400e; }
        .en-progreso { background: #dbeafe; color: #1e40af; }
        .completada { background: #dcfce7; color: #166534; }
    </style>
</head>
<body>
    <div class="card">
        <h1>{$nombre} ({$codigo})</h1>
        <div class="meta">
            <div><strong>Fecha de entrega:</strong> {$fecha}</div>
            <div><strong>Tareas completadas:</strong> {$completadas} / {$totalTareas}</div>
            <div><strong>Horas estimadas:</strong> {$horas} h</div>
            <div><strong>Integrantes:</strong> {$totalEquipo}</div>
        </div>

        <strong>Avance del proyecto: {$avance}%</strong>
        <div class="barra-fondo">
            <div class="barra-progreso">{$avance}%</div>
        </div>

        <h2>Equipo de trabajo</h2>
        <ul>{$filasEquipo}</ul>

        <h2>Tareas del proyecto</h2>
        <table>
            <thead>
                <tr>
                    <th>Codigo</th>
                    <th>Titulo</th>
                    <th>Responsable</th>
                    <th>Horas</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                {$filasTareas}
            </tbody>
        </table>
    </div>
</body>
</html>
HTML;
    }

    /**
     * Metodo auxiliar privado: traduce el estado de una tarea a una clase CSS
     * para mostrar la etiqueta de color correspondiente.
     */
    private function obtenerClaseEstado(string $estado): string
    {
        if ($estado === Tarea::ESTADO_COMPLETADA) {
            return 'completada';
        }
        if ($estado === Tarea::ESTADO_EN_PROGRESO) {
            return 'en-progreso';
        }
        return 'pendiente';
    }

    /**
     * Metodo auxiliar privado: convierte caracteres especiales (<, >, ", ', &)
     * en entidades HTML seguras para evitar problemas de renderizado o seguridad.
     */
    private function escapar(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
}
