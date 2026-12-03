<?php

// Busca cada clase dentro de sus carpetas y carga su archivo.
spl_autoload_register(function ($nombreClase) {
    $carpetas = [
        'Enums',
        'Contratos',
        'Modelos',
        'Servicios',
        'Excepciones',
    ];

    foreach ($carpetas as $carpeta) {
        $archivo = __DIR__ . '/src/' . $carpeta . '/' . $nombreClase . '.php';

        if (file_exists($archivo)) {
            require_once $archivo;
            return;
        }
    }
});
