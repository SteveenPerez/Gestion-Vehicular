<?php

declare(strict_types=1);

namespace GestionVehicular\Models;

use InvalidArgumentException;

class Propietario
{
    private string $documento;
    private string $nombre;
    private string $telefono;

    public function __construct(string $documento, string $nombre, string $telefono)
    {
        if (trim($documento) === '') {
            throw new InvalidArgumentException('El documento del propietario no puede estar vacío.');
        }
        if (trim($nombre) === '') {
            throw new InvalidArgumentException('El nombre del propietario no puede estar vacío.');
        }
        if (trim($telefono) === '') {
            throw new InvalidArgumentException('El teléfono del propietario no puede estar vacío.');
        }

        $this->documento = trim($documento);
        $this->nombre = trim($nombre);
        $this->telefono = trim($telefono);
    }

    public function getDocumento(): string
    {
        return $this->documento;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getTelefono(): string
    {
        return $this->telefono;
    }

    public function obtenerResumen(): string
    {
        return "{$this->nombre} (Doc: {$this->documento} | Tel: {$this->telefono})";
    }
}