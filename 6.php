<?php
/**
 * Ejercicio 6: Abstraccion mediante clases y metodos abstractos.
 */

// Clase abstracta: no puede instanciarse directamente, solo heredarse.
abstract class Electrodomestico {
    public string $marca;

    // Metodo abstracto: obliga a toda clase hija a definir su propia forma de encenderse.
    abstract public function encender(): string;
}

// Clase concreta que hereda de Electrodomestico e implementa el metodo obligatorio encender().
class Televisor extends Electrodomestico {
    public function encender(): string {
        return "El televisor {$this->marca} muestra imagen en pantalla.";
    }
}

// Bloque de uso: se instancia la clase concreta Televisor y se invoca encender().
$tv = new Televisor();
$tv->marca = "Samsung";
echo $tv->encender();
