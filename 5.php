<?php
/**
 * Ejercicio 5: Sobrescritura de metodos (Polimorfismo por herencia).
 */

// Clase base Ave con un comportamiento generico para moverse().
class Ave {
    public string $especie;

    // Comportamiento por defecto para la mayoria de las aves.
    public function moverse(): string {
        return "El ave ({$this->especie}) está volando.";
    }
}

// Subclase Pinguino que hereda de Ave pero redefine (sobrescribe) moverse().
class Pinguino extends Ave {
    // Sobrescritura: adapta el metodo al comportamiento real de un pinguino.
    public function moverse(): string {
        return "El pingüino ({$this->especie}) está nadando.";
    }
}

// Bloque de uso: la misma llamada moverse() produce resultados distintos segun la clase.
$aguila = new Ave();
$aguila->especie = "Águila";
echo $aguila->moverse() . "\n";

$pinguino = new Pinguino();
$pinguino->especie = "Emperador";
echo $pinguino->moverse();
