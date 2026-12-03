<?php

// Habilita el tipado estricto en PHP.
declare(strict_types=1);

// Namespace correspondiente a la carpeta src/Modelos/.
namespace App\Modelos;

// Excepcion estandar utilizada cuando algun dato incumple una regla de negocio.
use InvalidArgumentException;

/**
 * ============================================================================
 * CLASE Tarea
 * ============================================================================
 * Representa una tarea del proyecto con codigo, titulo, responsable,
 * horas estimadas y estado.
 *
 * PILAR DE POO APLICADO -> ENCAPSULAMIENTO:
 * Todos los atributos son privados y se protegen dos reglas clave del enunciado:
 *   1. Las horas estimadas siempre deben ser mayores a cero.
 *   2. El estado solo puede ser "Pendiente", "En progreso" o "Completada".
 */
class Tarea
{
    // Constantes publicas para evitar errores de escritura al asignar estados.
    public const ESTADO_PENDIENTE = 'Pendiente';
    public const ESTADO_EN_PROGRESO = 'En progreso';
    public const ESTADO_COMPLETADA = 'Completada';

    // Lista privada con todos los estados validos que acepta una tarea.
    private const ESTADOS_VALIDOS = [
        self::ESTADO_PENDIENTE,
        self::ESTADO_EN_PROGRESO,
        self::ESTADO_COMPLETADA,
    ];

    // Atributos privados encapsulados.
    private string $codigo;
    private string $titulo;
    private Integrante $responsable;
    private float $horasEstimadas;
    private string $estado;

    /**
     * Constructor de Tarea.
     * Si no se pasa estado al crearla, inicia por defecto en "Pendiente".
     */
    public function __construct(
        string $codigo,
        string $titulo,
        Integrante $responsable,
        float $horasEstimadas,
        string $estado = self::ESTADO_PENDIENTE
    ) {
        // Limpiamos espacios innecesarios antes de validar codigo y titulo.
        $codigoLimpio = trim($codigo);
        $tituloLimpio = trim($titulo);

        if ($codigoLimpio === '') {
            throw new InvalidArgumentException('El codigo de la tarea no puede estar vacio.');
        }
        if ($tituloLimpio === '') {
            throw new InvalidArgumentException('El titulo de la tarea no puede estar vacio.');
        }

        // Asignamos datos basicos y delegamos horas y estado a sus metodos con validacion.
        $this->codigo = $codigoLimpio;
        $this->titulo = $tituloLimpio;
        $this->responsable = $responsable;
        $this->setHorasEstimadas($horasEstimadas);
        $this->cambiarEstado($estado);
    }

    /**
     * Devuelve el codigo identificador de la tarea (ej. "T-01").
     */
    public function getCodigo(): string
    {
        return $this->codigo;
    }

    /**
     * Devuelve el titulo descriptivo de la tarea.
     */
    public function getTitulo(): string
    {
        return $this->titulo;
    }

    /**
     * Devuelve el objeto Integrante asignado como responsable de la tarea.
     */
    public function getResponsable(): Integrante
    {
        return $this->responsable;
    }

    /**
     * Devuelve las horas estimadas para completar la tarea.
     */
    public function getHorasEstimadas(): float
    {
        return $this->horasEstimadas;
    }

    /**
     * Setter de horas estimadas: valida la regla de negocio "mayores a cero".
     */
    public function setHorasEstimadas(float $horasEstimadas): void
    {
        if ($horasEstimadas <= 0) {
            throw new InvalidArgumentException('Las horas estimadas deben ser mayores a cero.');
        }
        $this->horasEstimadas = $horasEstimadas;
    }

    /**
     * Devuelve el estado actual de la tarea.
     */
    public function getEstado(): string
    {
        return $this->estado;
    }

    /**
     * Cambia el estado de la tarea solo si pertenece a la lista de estados permitidos.
     * El tercer parametro "true" en in_array exige comparacion estricta de valor y tipo.
     */
    public function cambiarEstado(string $nuevoEstado): void
    {
        if (!in_array($nuevoEstado, self::ESTADOS_VALIDOS, true)) {
            throw new InvalidArgumentException(
                "Estado invalido '{$nuevoEstado}'. Estados permitidos: " . implode(', ', self::ESTADOS_VALIDOS) . '.'
            );
        }
        $this->estado = $nuevoEstado;
    }

    /**
     * Metodo auxiliar que indica si la tarea ya se encuentra en estado "Completada".
     * Se usa desde Proyecto para calcular el porcentaje de avance.
     */
    public function estaCompletada(): bool
    {
        return $this->estado === self::ESTADO_COMPLETADA;
    }
}
