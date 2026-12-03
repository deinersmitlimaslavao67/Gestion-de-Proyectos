<?php
class Animal {
    public string $nombre;

    public function comer(): string {
        return "{$this->nombre} está comiendo.";
    }
}

class Perro extends Animal {
    public function ladrar(): string {
        return "{$this->nombre} dice: ¡Guau!";
    }
}

$miPerro = new Perro();
$miPerro->nombre = "Firulais";
echo $miPerro->comer() . "\n";
echo $miPerro->ladrar();