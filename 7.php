<?php
/**
 * Ejercicio 7: Interfaces y polimorfismo.
 */

// Interfaz que define el contrato que todo metodo de pago debe cumplir.
interface MetodoPago {
    public function procesar(float $monto): string;
}

// Primera implementacion concreta del contrato MetodoPago: tarjeta de credito.
class TarjetaCredito implements MetodoPago {
    public function procesar(float $monto): string {
        return "Pagando \${$monto} con Tarjeta de Crédito.";
    }
}

// Segunda implementacion concreta del contrato MetodoPago: PayPal.
class PayPal implements MetodoPago {
    public function procesar(float $monto): string {
        return "Pagando \${$monto} vía PayPal.";
    }
}

// Funcion polimorfica: acepta cualquier objeto que implemente MetodoPago
// sin necesidad de saber cual clase concreta se le paso.
function ejecutarCobro(MetodoPago $metodo, float $monto): void {
    echo $metodo->procesar($monto) . "\n";
}

// Bloque de ejecucion: se cobra usando dos implementaciones distintas con la misma funcion.
ejecutarCobro(new TarjetaCredito(), 100);
ejecutarCobro(new PayPal(), 250);
