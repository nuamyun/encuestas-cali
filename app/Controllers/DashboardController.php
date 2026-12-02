<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\CatalogoModel;
use App\Models\HojaRutaModel;
use App\Models\Reglas\Indicadores;
use App\Models\Reglas\RangoFechas;
use App\Models\ReporteModel;
use DateTimeImmutable;

/**
 * R9: dashboard con los indicadores de las solicitudes y las hojas de ruta,
 * para el administrador y el enrutador. Filtra por rango de fechas de
 * radicación y por punto de atención.
 */
final class DashboardController
{
    public function index(): void
    {
        $hoy = new DateTimeImmutable('today');
        $rango = RangoFechas::desde($_GET, $hoy);
        $catalogo = new CatalogoModel();
        $puntos = $catalogo->puntosAtencion();
        $puntoId = (int) ($_GET['punto'] ?? 0);
        $puntoId = in_array($puntoId, array_map('intval', array_column($puntos, 'id')), true) ? $puntoId : null;

        $filas = (new ReporteModel())->solicitudes($rango->desdeSql(), $rango->hastaSql(), $puntoId);
        $hojas = (new HojaRutaModel())->listar([
            'desde' => $rango->desde->format('Y-m-d'),
            'hasta' => $rango->hasta->modify('+7 day')->format('Y-m-d'),  // incluye las de mañana
            'punto' => $puntoId,
        ], 1000);

        View::render('dashboard/index', [
            'title'        => 'Dashboard',
            'rango'        => $rango,
            'puntos'       => $puntos,
            'puntoId'      => $puntoId,
            'ind'          => Indicadores::calcular($filas, $hoy->format('Y-m-d')),
            'porDia'       => Indicadores::porDia($filas, $rango->desde, $rango->hasta),
            'encuestadores' => Indicadores::porEncuestador($hojas),
            'hojas'        => [
                'total'      => count($hojas),
                'entregadas' => count(array_filter($hojas, static fn (array $h): bool => $h['estado'] === 'entregada')),
            ],
            'conGraficos'  => true,
        ]);
    }
}
