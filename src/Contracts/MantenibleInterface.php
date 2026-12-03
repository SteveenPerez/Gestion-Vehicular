<?php

declare(strict_types=1);

namespace GestionVehicular\Contracts;

use GestionVehicular\Models\RegistroMantenimiento;

interface MantenibleInterface
{
    public function obtenerTipo(): string;

    public function calcularCostoEstandar(): float;

    /**
     * @return string[]
     */
    public function obtenerChecklistMantenimiento(): array;

    public function registrarMantenimiento(RegistroMantenimiento $registro): void;
}