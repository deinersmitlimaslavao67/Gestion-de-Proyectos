<?php
/**
 * Ejercicio 1: Clases, propiedades y metodos basicos en PHP POO.
 */

// Definicion de la clase Coche que sirve como molde para crear objetos coche.
class Coche {
    // Propiedades publicas del objeto: marca y velocidad inicial en 0.
    public string $marca;
    public int $velocidad = 0;

    // Metodo que incrementa la velocidad actual sumando el valor recibido.
    public function acelerar(int $incremento): void {
        $this->velocidad += $incremento;
    }
}

// Bloque de uso: se crea una instancia de Coche, se asigna su marca y se acelera.
$miCoche = new Coche();
$miCoche->marca = "Toyota";
$miCoche->acelerar(50);

// Muestra en pantalla el estado resultante del objeto.
echo "{$miCoche->marca} va a {$miCoche->velocidad} km/h.";
