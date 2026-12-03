<?php

declare(strict_types=1);

namespace GestionVehicular\Models;

use GestionVehicular\Contracts\MantenibleInterface;
use InvalidArgumentException;

abstract class Vehiculo implements MantenibleInterface
{
    protected string $placa;
    protected string $marca;
    protected int $anio;
    protected int $kilometraje;
    protected Propietario $propietario;

    /**
     * @var RegistroMantenimiento[]
     */
    protected array $historialMantenimiento = [];

    public function __construct(
        string $placa,
        string $marca,
        int $anio,
        int $kilometraje,
        Propietario $propietario
    ) {
        if (trim($placa) === '') {
            throw new InvalidArgumentException('La placa del vehículo es obligatoria.');
        }
        if (trim($marca) === '') {
            throw new InvalidArgumentException('La marca del vehículo es obligatoria.');
        }
        if ($anio < 1900 || $anio > ((int) date('Y') + 1)) {
            throw new InvalidArgumentException('El año del vehículo no es válido.');
        }
        if ($kilometraje < 0) {
            throw new InvalidArgumentException('El kilometraje inicial no puede ser negativo.');
        }

        $this->placa = strtoupper(trim($placa));
        $this->marca = trim($marca);
        $this->anio = $anio;
        $this->kilometraje = $kilometraje;
        $this->propietario = $propietario;
    }

    public function registrarMantenimiento(RegistroMantenimiento $registro): void
    {
        $this->historialMantenimiento[] = $registro;

        if ($registro->getKilometraje() > $this->kilometraje) {
            $this->kilometraje = $registro->getKilometraje();
        }
    }

    public function getPlaca(): string
    {
        return $this->placa;
    }

    public function getMarca(): string
    {
        return $this->marca;
    }

    public function getAnio(): int
    {
        return $this->anio;
    }

    public function getKilometraje(): int
    {
        return $this->kilometraje;
    }

    public function getPropietario(): Propietario
    {
        return $this->propietario;
    }

    /**
     * @return RegistroMantenimiento[]
     */
    public function getHistorialMantenimiento(): array
    {
        return $this->historialMantenimiento;
    }

    public function calcularCostoTotalHistorial(): float
    {
        $total = 0.0;
        foreach ($this->historialMantenimiento as $registro) {
            $total += $registro->getCosto();
        }
        return $total;
    }

    abstract public function obtenerTipo(): string;

    abstract public function calcularCostoEstandar(): float;

    abstract public function obtenerChecklistMantenimiento(): array;
}