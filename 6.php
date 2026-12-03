<?php
abstract class Electrodomestico {
    public string $marca;

    abstract public function encender(): string;
}

class Televisor extends Electrodomestico {
    public function encender(): string {
        return "El televisor {$this->marca} muestra imagen en pantalla.";
    }
}

$tv = new Televisor();
$tv->marca = "Samsung";
echo $tv->encender();