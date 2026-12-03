<?php

// Habilita tipado estricto.
declare(strict_types=1);

// Namespace que ubica la clase en src/Modelos/.
namespace App\Modelos;

use InvalidArgumentException;

/**
 * ============================================================================
 * CLASE Proyecto
 * ============================================================================
 * Representa un proyecto con codigo, nombre, fecha de entrega, equipo y tareas.
 *
 * PILAR DE POO APLICADO -> ENCAPSULAMIENTO:
 * Mantiene privadas las colecciones de equipo y tareas para asegurar que todas
 * las inserciones respeten las reglas de negocio:
 *   - No duplicar integrantes en el equipo.
 *   - Incorporar automaticamente al responsable de una tarea si aun no es miembro.
 *   - Calcular correctamente el porcentaje de avance segun tareas completadas.
 */
class Proyecto
{
    // Datos basicos del proyecto.
    private string $codigo;
    private string $nombre;
    private string $fechaEntrega;

    // Arreglo asociativo indexado por el ID del integrante para evitar duplicados facilmente.
    /** @var array<int, Integrante> */
    private array $equipo = [];

    // Lista secuencial de todas las tareas registradas en el proyecto.
    /** @var Tarea[] */
    private array $tareas = [];

    /**
     * Constructor: recibe y valida los datos obligatorios del proyecto.
     */
    public function __construct(string $codigo, string $nombre, string $fechaEntrega)
    {
        $codigoLimpio = trim($codigo);
        $nombreLimpio = trim($nombre);
        $fechaLimpia = trim($fechaEntrega);

        // Ninguno de los tres campos principales puede quedar vacio.
        if ($codigoLimpio === '' || $nombreLimpio === '' || $fechaLimpia === '') {
            throw new InvalidArgumentException('Codigo, nombre y fecha de entrega son obligatorios.');
        }

        $this->codigo = $codigoLimpio;
        $this->nombre = $nombreLimpio;
        $this->fechaEntrega = $fechaLimpia;
    }

    /**
     * Devuelve el codigo del proyecto.
     */
    public function getCodigo(): string
    {
        return $this->codigo;
    }

    /**
     * Devuelve el nombre del proyecto.
     */
    public function getNombre(): string
    {
        return $this->nombre;
    }

    /**
     * Devuelve la fecha de entrega configurada para el proyecto.
     */
    public function getFechaEntrega(): string
    {
        return $this->fechaEntrega;
    }

    /**
     * Verifica en tiempo constante si un integrante ya forma parte del equipo
     * consultando si su ID existe como clave en el arreglo $this->equipo.
     */
    public function perteneceAlEquipo(int $idIntegrante): bool
    {
        return isset($this->equipo[$idIntegrante]);
    }

    /**
     * Agrega un integrante al equipo solo si todavia no esta registrado.
     */
    public function agregarIntegrante(Integrante $integrante): void
    {
        if (!$this->perteneceAlEquipo($integrante->getId())) {
            $this->equipo[$integrante->getId()] = $integrante;
        }
    }

    /**
     * Agrega una nueva tarea al proyecto.
     * Regla del enunciado: si el responsable de la tarea no pertenece aun al equipo,
     * se incorpora automaticamente antes de guardar la tarea.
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
     * Devuelve la lista de integrantes del equipo reindexada numericamente (0, 1, 2...).
     *
     * @return Integrante[]
     */
    public function getEquipo(): array
    {
        return array_values($this->equipo);
    }

    /**
     * Devuelve todas las tareas asociadas al proyecto.
     *
     * @return Tarea[]
     */
    public function getTareas(): array
    {
        return $this->tareas;
    }

    /**
     * Recorre todas las tareas y cuenta cuantas tienen estado "Completada".
     */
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

    /**
     * Suma las horas estimadas de todas las tareas del proyecto.
     */
    public function getTotalHorasEstimadas(): float
    {
        $total = 0.0;
        foreach ($this->tareas as $tarea) {
            $total += $tarea->getHorasEstimadas();
        }
        return $total;
    }

    /**
     * Calcula el porcentaje de avance del proyecto segun las tareas completadas.
     * Formula: (tareas completadas / total de tareas) * 100, redondeado a 2 decimales.
     * Si aun no hay tareas, devuelve 0.0 para evitar division por cero.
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
