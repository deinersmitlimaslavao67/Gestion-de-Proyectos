<?php
class CuentaBancaria {
    private float $saldo = 0;

    public function depositar(float $cantidad): void {
        if ($cantidad > 0) {
            $this->saldo += $cantidad;
        }
    }

    public function consultarSaldo(): float {
        return $this->saldo;
    }
}

$cuenta = new CuentaBancaria();
$cuenta->depositar(500);
$cuenta->depositar(-100); // Ignorado por la validación
echo "Saldo actual: $" . $cuenta->consultarSaldo();