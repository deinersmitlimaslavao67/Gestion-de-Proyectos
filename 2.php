<?php
class Libro {
    public string $titulo;
    public string $autor;
    public bool $leido = false;

    public function marcarComoLeido(): void {
        $this->leido = true;
    }

    public function mostrarEstado(): string {
        $estado = $this->leido ? "Leído" : "Pendiente";
        return "{$this->titulo} de {$this->autor} - Estado: {$estado}";
    }
}

$libro = new Libro();
$libro->titulo = "Cien años de soledad";
$libro->autor = "Gabriel García Márquez";
$libro->marcarComoLeido();
echo $libro->mostrarEstado();