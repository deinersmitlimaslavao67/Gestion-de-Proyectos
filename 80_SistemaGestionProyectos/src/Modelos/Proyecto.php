<?php

declare(strict_types=1);

namespace App\Modelos;

use InvalidArgumentException;

/**
 * PILAR: ENCAPSULAMIENTO.
 * Agrupa integrantes de equipo y tareas.
 * - Si el responsable de una tarea no pertenece al equipo, se incorpora automaticamente.
 * - Calcula el porcentaje de avance segun las tareas completadas.
 */
class Proyecto
{
    private string $codigo;
    private string $nombre;
    private string $fechaEntrega;

    /** @var array<int, Integrante> */
    private array $equipo = [];

    /** @var Tarea[] */
    private array $tareas = [];

    public function __construct(string $codigo, string $nombre, string $fechaEntrega)
    {
        $codigoLimpio = trim($codigo);
        $nombreLimpio = trim($nombre);
        $fechaLimpia = trim($fechaEntrega);

        if ($codigoLimpio === '' || $nombreLimpio === '' || $fechaLimpia === '') {
            throw new InvalidArgumentException('Codigo, nombre y fecha de entrega son obligatorios.');
        }

        $this->codigo = $codigoLimpio;
        $this->nombre = $nombreLimpio;
        $this->fechaEntrega = $fechaLimpia;
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getFechaEntrega(): string
    {
        return $this->fechaEntrega;
    }

    public function perteneceAlEquipo(int $idIntegrante): bool
    {
        return isset($this->equipo[$idIntegrante]);
    }

    public function agregarIntegrante(Integrante $integrante): void
    {
        if (!$this->perteneceAlEquipo($integrante->getId())) {
            $this->equipo[$integrante->getId()] = $integrante;
        }
    }

    /**
     * Agrega una tarea al proyecto.
     * Si su responsable aun no pertenece al equipo, se incorpora automaticamente.
     */
    public function agregarTarea(Tarea $tarea): void
    {
        $responsable = $tarea->getResponsable();

        if (!$this->perteneceAlEquipo($responsable->getId())) {
            $this->agregarIntegrante($responsable);
        }

        $this->tareas[] = $tarea;
    }

    /**
     * @return Integrante[]
     */
    public function getEquipo(): array
    {
        return array_values($this->equipo);
    }

    /**
     * @return Tarea[]
     */
    public function getTareas(): array
    {
        return $this->tareas;
    }

    public function contarTareasCompletadas(): int
    {
        $completadas = 0;
        foreach ($this->tareas as $tarea) {
            if ($tarea->estaCompletada()) {
                $completadas++;
            }
        }
        return $completadas;
    }

    public function getTotalHorasEstimadas(): float
    {
        $total = 0.0;
        foreach ($this->tareas as $tarea) {
            $total += $tarea->getHorasEstimadas();
        }
        return $total;
    }

    /**
     * Calcula el porcentaje de avance segun las tareas completadas.
     */
    public function calcularPorcentajeAvance(): float
    {
        $totalTareas = count($this->tareas);
        if ($totalTareas === 0) {
            return 0.0;
        }

        return round(($this->contarTareasCompletadas() / $totalTareas) * 100, 2);
    }
}

