<?php

// Habilita tipado estricto.
declare(strict_types=1);

// Namespace correspondiente a la carpeta src/Reportes/.
namespace App\Reportes;

// Importamos la clase Proyecto para usarla como tipo en la firma del metodo.
use App\Modelos\Proyecto;

/**
 * ============================================================================
 * INTERFAZ ReporteInterface
 * ============================================================================
 * PILARES DE POO APLICADOS -> ABSTRACCION y POLIMORFISMO:
 * Define un contrato comun que obliga a cualquier servicio de reportes
 * (Consola, HTML, PDF, etc.) a implementar el metodo generar().
 *
 * Esto desacopla la clase Proyecto de la forma en que se muestra la informacion:
 * Proyecto solo maneja datos y reglas de negocio, mientras que las clases que
 * implementan esta interfaz se encargan exclusivamente de dar formato a la salida.
 */
interface ReporteInterface
{
    /**
     * Recibe un Proyecto y devuelve el reporte formateado como cadena de texto.
     */
    public function generar(Proyecto $proyecto): string;
}
