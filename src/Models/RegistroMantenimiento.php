<?php

declare(strict_types=1);

namespace GestionVehicular\Models;

use InvalidArgumentException;

class RegistroMantenimiento
{
    private string $fecha;
    private int $kilometraje;
    private string $descripcion;
    private float $costo;

    public function __construct(string $fecha, int $kilometraje, string $descripcion, float $costo)
    {
        if (trim($fecha) === '') {
            throw new InvalidArgumentException('La fecha del mantenimiento es obligatoria.');
        }
        if ($kilometraje < 0) {
            throw new InvalidArgumentException('El kilometraje del mantenimiento no puede ser negativo.');
        }
        if (trim($descripcion) === '') {
            throw new InvalidArgumentException('La descripción del mantenimiento es obligatoria.');
        }
        if ($costo < 0) {
            throw new InvalidArgumentException('El costo del mantenimiento no puede ser negativo.');
        }

        $this->fecha = trim($fecha);
        $this->kilometraje = $kilometraje;
        $this->descripcion = trim($descripcion);
        $this->costo = $costo;
    }

    public function getFecha(): string
    {
        return $this->fecha;
    }

    public function getKilometraje(): int
    {
        return $this->kilometraje;
    }

    public function getDescripcion(): string
    {
        return $this->descripcion;
    }

    public function getCosto(): float
    {
        return $this->costo;
    }
}