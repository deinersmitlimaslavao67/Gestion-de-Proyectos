<?php

// Activa el modo estricto de tipos en PHP para evitar conversiones automaticas inesperadas.
declare(strict_types=1);

/**
 * ============================================================================
 * AUTOLOADER PSR-4 (autoload.php)
 * ============================================================================
 * Registra una funcion que PHP ejecuta automaticamente cada vez que se intenta
 * usar una clase o interfaz que todavia no ha sido cargada con require/include.
 *
 * Convencion PSR-4 usada en este proyecto:
 *   Namespace raiz: "App\"  -->  Carpeta fisica: "src/"
 *   Ejemplo: App\Modelos\Proyecto  -->  src/Modelos/Proyecto.php
 */
spl_autoload_register(function (string $clase): void {
    // 1. Prefijo de namespace que este autoloader sabe resolver.
    $prefijo = 'App\\';

    // 2. Ruta absoluta a la carpeta base donde viven las clases ("src/").
    //    DIRECTORY_SEPARATOR garantiza compatibilidad entre Windows (\) y Linux/Mac (/).
    $directorioBase = __DIR__ . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR;

    // 3. Verificamos si el nombre completo de la clase empieza por "App\".
    //    Si pertenece a otro namespace, salimos para no interferir con otros autoloaders.
    $longitudPrefijo = strlen($prefijo);
    if (strncmp($prefijo, $clase, $longitudPrefijo) !== 0) {
        return;
    }

    // 4. Quitamos el prefijo "App\" para quedarnos con la ruta relativa.
    //    Ejemplo: "App\Modelos\Proyecto" pasa a "Modelos\Proyecto".
    $claseRelativa = substr($clase, $longitudPrefijo);

    // 5. Reemplazamos las barras de namespace (\) por el separador de carpetas del sistema
    //    y agregamos la extension ".php" para obtener la ruta real del archivo.
    $archivo = $directorioBase . str_replace('\\', DIRECTORY_SEPARATOR, $claseRelativa) . '.php';

    // 6. Si el archivo existe en disco, lo cargamos una sola vez con require_once.
    if (file_exists($archivo)) {
        require_once $archivo;
    }
});
