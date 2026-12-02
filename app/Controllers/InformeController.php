<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\CatalogoModel;
use App\Models\HojaRutaModel;
use App\Models\Reglas\Indicadores;
use App\Models\Reglas\RangoFechas;
use App\Models\ReporteModel;
use App\Views\Pdf\InformeSolicitudesPdf;
use DateTimeImmutable;

/**
 * R8: informe de solicitudes en PDF para el administrador, por rango de
 * fechas de radicación y, si se quiere, por punto de atención.
 */
final class InformeController
{
    /** GET /informes: formulario y resumen de lo que saldrá en el PDF. */
    public function index(): void
    {
        [$rango, $puntoId, $puntos] = $this->filtros();
        $filas = (new ReporteModel())->solicitudes($rango->desdeSql(), $rango->hastaSql(), $puntoId);

        View::render('informes/index', [
            'title'   => 'Informes',
            'rango'   => $rango,
            'puntos'  => $puntos,
            'puntoId' => $puntoId,
            'ind'     => Indicadores::calcular($filas, date('Y-m-d')),
        ]);
    }

    /** GET /informes/solicitudes.pdf */
    public function solicitudes(): void
    {
        [$rango, $puntoId, $puntos] = $this->filtros();
        $filas = (new ReporteModel())->solicitudes($rango->desdeSql(), $rango->hastaSql(), $puntoId);
        $hojas = (new HojaRutaModel())->listar([
            'desde' => $rango->desde->format('Y-m-d'),
            'hasta' => $rango->hasta->format('Y-m-d'),
            'punto' => $puntoId,
        ], 1000);

        $puntoNombre = null;
        foreach ($puntos as $p) {
            if ((int) $p['id'] === $puntoId) {
                $puntoNombre = $p['nombre'];
            }
        }
        $usuario = Auth::user();

        (new InformeSolicitudesPdf(
            $rango,
            $puntoNombre,
            Indicadores::calcular($filas, date('Y-m-d')),
            Indicadores::porEncuestador($hojas),
            $filas,
            $usuario['nombres'] . ' ' . ($usuario['apellidos'] ?? '')
        ))->construir()->enviar('informe-solicitudes-' . $rango->desde->format('Ymd') . '-' . $rango->hasta->format('Ymd') . '.pdf');
    }

    /**
     * Por defecto: los últimos 30 días.
     *
     * @return array{0: RangoFechas, 1: ?int, 2: list<array{id: int, nombre: string}>}
     */
    private function filtros(): array
    {
        $rango = RangoFechas::desde($_GET, new DateTimeImmutable('today'));

        $puntos = (new CatalogoModel())->puntosAtencion();
        $puntoId = (int) ($_GET['punto'] ?? 0);
        $puntoId = in_array($puntoId, array_map('intval', array_column($puntos, 'id')), true) ? $puntoId : null;

        return [$rango, $puntoId, $puntos];
    }
}
