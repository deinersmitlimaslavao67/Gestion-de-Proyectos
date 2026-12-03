<?php
/**
 * Ejercicio 10: Colaboracion entre objetos (paso de objetos como parametro).
 */

// Clase simple que encapsula el contenido de un documento.
class Documento {
    public string $contenido;
}

// Clase Impresora que colabora con objetos de tipo Documento.
class Impresora {
    // Recibe una instancia de Documento y accede a su propiedad $contenido para imprimirla.
    public function imprimir(Documento $doc): void {
        echo "Imprimiendo: {$doc->contenido}";
    }
}

// Bloque de uso: se crea un Documento, se rellena su texto y se entrega a la Impresora.
$archivo = new Documento();
$archivo->contenido = "Reporte mensual de ventas";

$impresora = new Impresora();
$impresora->imprimir($archivo);
