<?php

declare(strict_types=1);

spl_autoload_register(function (string $clase): void {
    $prefijo = 'GestionVehicular\\';
    $directorioBase = __DIR__ . '/src/';

    $longitud = strlen($prefijo);
    if (strncmp($prefijo, $clase, $longitud) !== 0) {
        return;
    }

    $claseRelativa = substr($clase, $longitud);
    $archivo = $directorioBase . str_replace('\\', '/', $claseRelativa) . '.php';

    if (file_exists($archivo)) {
        require_once $archivo;
    }
});