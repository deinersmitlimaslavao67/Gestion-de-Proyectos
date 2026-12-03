<?php

declare(strict_types=1);

/**
 * Autoloader PSR-4 basico.
 * Mapea el namespace raiz "App\" a la carpeta "src/".
 */
spl_autoload_register(function (string $clase): void {
    $prefijo = 'App\\';
    $directorioBase = __DIR__ . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR;

    // Verificar si la clase pertenece al namespace "App\"
    $longitudPrefijo = strlen($prefijo);
    if (strncmp($prefijo, $clase, $longitudPrefijo) !== 0) {
        return;
    }

    // Obtener el nombre relativo de la clase y convertir "\" en separador de carpetas
    $claseRelativa = substr($clase, $longitudPrefijo);
    $archivo = $directorioBase . str_replace('\\', DIRECTORY_SEPARATOR, $claseRelativa) . '.php';

    if (file_exists($archivo)) {
        require_once $archivo;
    }
});

