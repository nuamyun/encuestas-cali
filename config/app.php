<?php

declare(strict_types=1);

/**
 * Configuración general de la aplicación.
 *
 * Las versiones de las librerías del navegador se definen solo aquí; el
 * layout (app/Views/layouts/main.php) arma con ellas las direcciones del CDN.
 */

return [
    'nombre'     => 'Encuestas Cali',
    'version'    => '2.0.0',
    'zona_horaria' => 'America/Bogota',

    'frontend' => [
        'bootstrap' => '5.3.3',
        'leaflet'   => '1.9.4',
        'chartjs'   => '4.4.1',   // gráficos del dashboard (R9)
    ],
];
