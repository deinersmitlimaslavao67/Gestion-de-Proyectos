<?php
/**
 * Ejercicio 2: Manejo de estado interno y metodos que retornan informacion.
 */

// Clase Libro que agrupa datos del libro y controla si ya fue leido o no.
class Libro {
    // Propiedades del libro; por defecto todo libro inicia como no leido (false).
    public string $titulo;
    public string $autor;
    public bool $leido = false;

    // Metodo que cambia el estado interno del libro a leido.
    public function marcarComoLeido(): void {
        $this->leido = true;
    }

    // Metodo que traduce el booleano $leido a texto legible y devuelve un resumen.
    public function mostrarEstado(): string {
        $estado = $this->leido ? "Leído" : "Pendiente";
        return "{$this->titulo} de {$this->autor} - Estado: {$estado}";
    }
}

// Bloque de uso: instanciacion del libro, asignacion de datos y cambio de estado.
$libro = new Libro();
$libro->titulo = "Cien años de soledad";
$libro->autor = "Gabriel García Márquez";
$libro->marcarComoLeido();

// Imprime el estado actual del libro usando su metodo de consulta.
echo $libro->mostrarEstado();
