<?php

declare(strict_types=1);

namespace App\Modelos;

use InvalidArgumentException;

/**
 * PILAR: ENCAPSULAMIENTO.
 * Protege sus atributos con visibilidad private y valida las reglas de negocio:
 * - Las horas estimadas deben ser mayores a cero.
 * - El estado solo puede ser Pendiente, En progreso o Completada.
 */
class Tarea
{
    public const ESTADO_PENDIENTE = 'Pendiente';
    public const ESTADO_EN_PROGRESO = 'En progreso';
    public const ESTADO_COMPLETADA = 'Completada';

    private const ESTADOS_VALIDOS = [
        self::ESTADO_PENDIENTE,
        self::ESTADO_EN_PROGRESO,
        self::ESTADO_COMPLETADA,
    ];

    private string $codigo;
    private string $titulo;
    private Integrante $responsable;
    private float $horasEstimadas;
    private string $estado;

    public function __construct(
        string $codigo,
        string $titulo,
        Integrante $responsable,
        float $horasEstimadas,
        string $estado = self::ESTADO_PENDIENTE
    ) {
        $codigoLimpio = trim($codigo);
        $tituloLimpio = trim($titulo);

        if ($codigoLimpio === '') {
            throw new InvalidArgumentException('El codigo de la tarea no puede estar vacio.');
        }
        if ($tituloLimpio === '') {
            throw new InvalidArgumentException('El titulo de la tarea no puede estar vacio.');
        }

        $this->codigo = $codigoLimpio;
        $this->titulo = $tituloLimpio;
        $this->responsable = $responsable;
        $this->setHorasEstimadas($horasEstimadas);
        $this->cambiarEstado($estado);
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getResponsable(): Integrante
    {
        return $this->responsable;
    }

    public function getHorasEstimadas(): float
    {
        return $this->horasEstimadas;
    }

    public function setHorasEstimadas(float $horasEstimadas): void
    {
        if ($horasEstimadas <= 0) {
            throw new InvalidArgumentException('Las horas estimadas deben ser mayores a cero.');
        }
        $this->horasEstimadas = $horasEstimadas;
    }

    public function getEstado(): string
    {
        return $this->estado;
    }

    public function cambiarEstado(string $nuevoEstado): void
    {
        if (!in_array($nuevoEstado, self::ESTADOS_VALIDOS, true)) {
            throw new InvalidArgumentException(
                "Estado invalido '{$nuevoEstado}'. Estados permitidos: " . implode(', ', self::ESTADOS_VALIDOS) . '.'
            );
        }
        $this->estado = $nuevoEstado;
    }

    public function estaCompletada(): bool
    {
        return $this->estado === self::ESTADO_COMPLETADA;
    }
}

