<?php
class Ave {
    public string $especie;

    public function moverse(): string {
        return "El ave ({$this->especie}) está volando.";
    }
}

class Pinguino extends Ave {
    public function moverse(): string {
        return "El pingüino ({$this->especie}) está nadando.";
    }
}

$aguila = new Ave();
$aguila->especie = "Águila";
echo $aguila->moverse() . "\n";

$pinguino = new Pinguino();
$pinguino->especie = "Emperador";
echo $pinguino->moverse();