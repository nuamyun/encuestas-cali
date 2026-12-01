<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Opciones de menú por perfil. Cada paso del desarrollo agrega aquí los
 * módulos que implementa, junto con su ruta en config/routes.php.
 */
final class Menu
{
    /** @var array<string, list<array{titulo: string, ruta: string, descripcion: string}>> */
    private const OPCIONES = [
        'administrador' => [
            ['titulo' => 'Usuarios', 'ruta' => '/usuarios', 'descripcion' => 'Crear usuarios y asignar perfiles.'],
            ['titulo' => 'Dashboard', 'ruta' => '/dashboard', 'descripcion' => 'Indicadores y gráficos de las solicitudes y las hojas de ruta.'],
            ['titulo' => 'Informes', 'ruta' => '/informes', 'descripcion' => 'Informe de solicitudes en PDF por rango de fechas y punto de atención.'],
        ],
        'ventanilla'  => [
            ['titulo' => 'Nueva solicitud', 'ruta' => '/solicitudes/nueva', 'descripcion' => 'Atender a un usuario y radicar su solicitud de encuesta.'],
            ['titulo' => 'Solicitudes', 'ruta' => '/solicitudes', 'descripcion' => 'Ver las solicitudes del punto y georreferenciar las pendientes.'],
            ['titulo' => 'Entrega de hojas', 'ruta' => '/entregas', 'descripcion' => 'Imprimir y entregar las hojas de ruta a los encuestadores en la mañana.'],
        ],
        'encuestador' => [
            ['titulo' => 'Mis hojas de ruta', 'ruta' => '/mis-hojas', 'descripcion' => 'Consultar y descargar las hojas de ruta asignadas.'],
        ],
        'calidad'     => [],
        'enrutador'   => [
            ['titulo' => 'Bitácora', 'ruta' => '/bitacora', 'descripcion' => 'Solicitudes del día de todos los puntos: revisarlas y marcarlas listas o rechazadas.'],
            ['titulo' => 'Hojas de ruta', 'ruta' => '/hojas-ruta', 'descripcion' => 'Asignar hasta 20 solicitudes listas a cada encuestador.'],
            ['titulo' => 'Dashboard', 'ruta' => '/dashboard', 'descripcion' => 'Indicadores y gráficos de las solicitudes y las hojas de ruta.'],
        ],
    ];

    /**
     * @return list<array{titulo: string, ruta: string, descripcion: string}>
     */
    public static function para(string $perfil): array
    {
        return self::OPCIONES[$perfil] ?? [];
    }
}
