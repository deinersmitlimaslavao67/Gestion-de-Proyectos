<?php
/**
 * Ejercicio 4: Herencia basica entre clases (extends).
 */

// Clase padre (superclase) con atributos y comportamientos comunes a cualquier animal.
class Animal {
    public string $nombre;

    // Metodo heredable por todas las subclases de Animal.
    public function comer(): string {
        return "{$this->nombre} está comiendo.";
    }
}

// Clase hija (subclase) que hereda $nombre y comer() de Animal, y agrega ladrar().
class Perro extends Animal {
    // Metodo exclusivo de Perro.
    public function ladrar(): string {
        return "{$this->nombre} dice: ¡Guau!";
    }
}

// Bloque de uso: el objeto Perro usa tanto metodos heredados como propios.
$miPerro = new Perro();
$miPerro->nombre = "Firulais";
echo $miPerro->comer() . "\n";
echo $miPerro->ladrar();
