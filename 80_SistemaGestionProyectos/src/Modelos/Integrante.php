<?php

// Habilita tipado estricto en parametros y valores de retorno.
declare(strict_types=1);

// Espacio de nombres (namespace) que organiza los modelos del dominio dentro de src/Modelos/.
namespace App\Modelos;

// Importamos la excepcion estandar de PHP para reportar argumentos invalidos.
use InvalidArgumentException;

/**
 * ============================================================================
 * CLASE Integrante
 * ============================================================================
 * Representa a un miembro del equipo de trabajo con id, nombre y rol.
 *
 * PILAR DE POO APLICADO -> ENCAPSULAMIENTO:
 * Sus propiedades son "private" para impedir modificaciones directas sin control
 * y garantizar que siempre tengan valores validos mediante el constructor y setters.
 */
class Integrante
{
    // Propiedades privadas: solo accesibles desde dentro de esta misma clase.
    private int $id;
    private string $nombre;
    private string $rol;

    /**
     * Constructor: se ejecuta automaticamente al hacer "new Integrante(...)".
     * Valida el ID y delega la validacion de nombre y rol a los setters.
     */
    public function __construct(int $id, string $nombre, string $rol)
    {
        // Regla de validacion: el identificador debe ser un entero positivo.
        if ($id <= 0) {
            throw new InvalidArgumentException('El ID del integrante debe ser mayor a cero.');
        }

        // Guardamos el ID y usamos los setters para validar y asignar nombre y rol.
        $this->id = $id;
        $this->setNombre($nombre);
        $this->setRol($rol);
    }

    /**
     * Getter del ID: permite leer el identificador sin poder modificarlo desde fuera.
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Getter del nombre: devuelve el nombre actual del integrante.
     */
    public function getNombre(): string
    {
        return $this->nombre;
    }

    /**
     * Setter del nombre: limpia espacios al inicio/final y valida que no quede vacio.
     */
    public function setNombre(string $nombre): void
    {
        $nombreLimpio = trim($nombre);
        if ($nombreLimpio === '') {
            throw new InvalidArgumentException('El nombre del integrante no puede estar vacio.');
        }
        $this->nombre = $nombreLimpio;
    }

    /**
     * Getter del rol: devuelve el rol asignado al integrante dentro del equipo.
     */
    public function getRol(): string
    {
        return $this->rol;
    }

    /**
     * Setter del rol: limpia espacios sobrantes y verifica que el rol no este vacio.
     */
    public function setRol(string $rol): void
    {
        $rolLimpio = trim($rol);
        if ($rolLimpio === '') {
            throw new InvalidArgumentException('El rol del integrante no puede estar vacio.');
        }
        $this->rol = $rolLimpio;
    }

    /**
     * Devuelve una cadena formateada con la informacion resumida del integrante,
     * util para mostrarlo en los reportes de consola o HTML.
     */
    public function obtenerResumen(): string
    {
        return "[ID {$this->id}] {$this->nombre} ({$this->rol})";
    }
}
