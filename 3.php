<?php
/**
 * Ejercicio 3: Encapsulamiento y validacion de datos.
 */

// Clase CuentaBancaria que protege el saldo impidiendo su modificacion directa.
class CuentaBancaria {
    // Propiedad privada: solo los metodos de CuentaBancaria pueden leerla o modificarla.
    private float $saldo = 0;

    // Metodo controlado para sumar dinero solo cuando la cantidad es positiva.
    public function depositar(float $cantidad): void {
        if ($cantidad > 0) {
            $this->saldo += $cantidad;
        }
    }

    // Metodo getter que permite consultar el saldo actual de forma segura.
    public function consultarSaldo(): float {
        return $this->saldo;
    }
}

// Bloque de pruebas: se intenta un deposito valido y uno negativo (rechazado).
$cuenta = new CuentaBancaria();
$cuenta->depositar(500);
$cuenta->depositar(-100); // Ignorado por la validación

// Muestra el saldo final protegido por encapsulamiento.
echo "Saldo actual: $" . $cuenta->consultarSaldo();
