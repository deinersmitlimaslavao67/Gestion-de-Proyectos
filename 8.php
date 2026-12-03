<?php
/**
 * Ejercicio 8: Metodos estaticos (static).
 */

// Clase utilitaria que agrupa funciones de conversion sin requerir crear objetos.
class Conversor {
    // Metodo estatico: se llama directamente con NombreClase::metodo() sin usar "new".
    public static function celsiusAFahrenheit(float $celsius): float {
        return ($celsius * 9 / 5) + 32;
    }
}

// Bloque de uso: invocacion directa del metodo estatico usando el operador "::".
echo "25°C son " . Conversor::celsiusAFahrenheit(25) . "°F";
