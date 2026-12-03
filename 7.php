<?php
interface MetodoPago {
    public function procesar(float $monto): string;
}

class TarjetaCredito implements MetodoPago {
    public function procesar(float $monto): string {
        return "Pagando \${$monto} con Tarjeta de Crédito.";
    }
}

class PayPal implements MetodoPago {
    public function procesar(float $monto): string {
        return "Pagando \${$monto} vía PayPal.";
    }
}

function ejecutarCobro(MetodoPago $metodo, float $monto): void {
    echo $metodo->procesar($monto) . "\n";
}

ejecutarCobro(new TarjetaCredito(), 100);
ejecutarCobro(new PayPal(), 250);