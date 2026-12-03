<?php
class Documento {
    public string $contenido;
}

class Impresora {
    public function imprimir(Documento $doc): void {
        echo "Imprimiendo: {$doc->contenido}";
    }
}

$archivo = new Documento();
$archivo->contenido = "Reporte mensual de ventas";

$impresora = new Impresora();
$impresora->imprimir($archivo);