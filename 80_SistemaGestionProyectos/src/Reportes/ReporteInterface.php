<?php

declare(strict_types=1);

namespace App\Reportes;

use App\Modelos\Proyecto;

/**
 * PILAR: ABSTRACCION y POLIMORFISMO.
 * Interfaz que desacopla la generacion de reportes del proyecto.
 * Cualquier servicio de reporte (Consola, HTML, etc.) debe implementar este contrato.
 */
interface ReporteInterface
{
    public function generar(Proyecto $proyecto): string;
}

