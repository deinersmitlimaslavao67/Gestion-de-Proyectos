<?php

declare(strict_types=1);

namespace App\Modelos;

use InvalidArgumentException;

/**
 * PILAR: ENCAPSULAMIENTO.
 * Representa a un integrante de equipo (id, nombre, rol) con propiedades privadas y validacion.
 */
class Integrante
{
    private int $id;
    private string $nombre;
    private string $rol;

    public function __construct(int $id, string $nombre, string $rol)
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('El ID del integrante debe ser mayor a cero.');
        }

        $this->id = $id;
        $this->setNombre($nombre);
        $this->setRol($rol);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): void
    {
        $nombreLimpio = trim($nombre);
        if ($nombreLimpio === '') {
            throw new InvalidArgumentException('El nombre del integrante no puede estar vacio.');
        }
        $this->nombre = $nombreLimpio;
    }

    public function getRol(): string
    {
        return $this->rol;
    }

    public function setRol(string $rol): void
    {
        $rolLimpio = trim($rol);
        if ($rolLimpio === '') {
            throw new InvalidArgumentException('El rol del integrante no puede estar vacio.');
        }
        $this->rol = $rolLimpio;
    }

    public function obtenerResumen(): string
    {
        return "[ID {$this->id}] {$this->nombre} ({$this->rol})";
    }
}

