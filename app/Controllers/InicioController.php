<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Menu;
use App\Core\View;
use App\Models\CatalogoModel;
use App\Models\Reglas\Ubicacion;

/**
 * Panel de inicio: muestra solo los módulos del perfil del usuario y el
 * mapa de los puntos de atención (R5).
 */
final class InicioController
{
    public function index(): void
    {
        $usuario = Auth::user();

        View::render('inicio/index', [
            'title'   => 'Inicio',
            'usuario' => $usuario,
            'modulos' => Menu::para($usuario['perfil'] ?? ''),
            // R5: mapa con los puntos de atención fijos, para todos los perfiles
            'mapa'       => Ubicacion::config(),
            'conMapa'    => true,
            'puntosMapa' => (new CatalogoModel())->puntosMapa(),
        ]);
    }
}
