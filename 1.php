<?php
class Coche {
    public string $marca;
    public int $velocidad = 0;

    public function acelerar(int $incremento): void {
        $this->velocidad += $incremento;
    }
}

$miCoche = new Coche();
$miCoche->marca = "Toyota";
$miCoche->acelerar(50);
echo "{$miCoche->marca} va a {$miCoche->velocidad} km/h.";