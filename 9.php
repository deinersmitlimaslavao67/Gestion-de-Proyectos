<?php
trait Registrable {
    public function log(string $mensaje): void {
        echo "[LOG " . date('H:i:s') . "]: {$mensaje}\n";
    }
}

class Pedido {
    use Registrable;

    public function crear(): void {
        $this->log("Pedido creado correctamente.");
    }
}

class Factura {
    use Registrable;

    public function emitir(): void {
        $this->log("Factura emitida.");
    }
}

(new Pedido())->crear();
(new Factura())->emitir();