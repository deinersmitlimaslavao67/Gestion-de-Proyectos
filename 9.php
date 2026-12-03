<?php
/**
 * Ejercicio 9: Reutilizacion de codigo con Traits.
 */

// Trait: conjunto de metodos reutilizables que pueden inyectarse en varias clases
// sin necesidad de usar herencia entre ellas.
trait Registrable {
    // Imprime un mensaje de registro acompanado de la hora actual.
    public function log(string $mensaje): void {
        echo "[LOG " . date('H:i:s') . "]: {$mensaje}\n";
    }
}

// Clase Pedido que incorpora el metodo log() del trait Registrable mediante "use".
class Pedido {
    use Registrable;

    public function crear(): void {
        $this->log("Pedido creado correctamente.");
    }
}

// Clase Factura que tambien reutiliza el mismo trait Registrable de forma independiente.
class Factura {
    use Registrable;

    public function emitir(): void {
        $this->log("Factura emitida.");
    }
}

// Bloque de ejecucion: se crean ambos objetos y se invocan sus metodos con registro.
(new Pedido())->crear();
(new Factura())->emitir();
