<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;
use App\Core\View;
use App\Models\HojaRutaModel;
use DateTimeImmutable;

/**
 * R7: la ventanilla de cada punto de atención entrega las hojas de ruta a
 * los encuestadores en la mañana de la fecha de entrega y lo registra.
 */
final class EntregaController
{
    private HojaRutaModel $hojas;

    public function __construct()
    {
        $this->hojas = new HojaRutaModel();
    }

    /** GET /entregas */
    public function index(): void
    {
        $hoy = new DateTimeImmutable('today');
        $hojas = $this->hojas->listar([
            'punto' => $this->puntoActual(),
            'desde' => $hoy->modify('-7 day')->format('Y-m-d'),
            'hasta' => $hoy->modify('+7 day')->format('Y-m-d'),
        ]);

        $grupos = ['hoy' => [], 'proximas' => [], 'entregadas' => []];
        foreach ($hojas as $h) {
            if ($h['estado'] === 'entregada') {
                $grupos['entregadas'][] = $h;
            } elseif ((string) $h['fecha_entrega'] <= $hoy->format('Y-m-d')) {
                $grupos['hoy'][] = $h;          // hoy o atrasadas
            } else {
                $grupos['proximas'][] = $h;
            }
        }
        $grupos['proximas'] = array_reverse($grupos['proximas']);

        View::render('entregas/index', [
            'title'   => 'Entrega de hojas de ruta',
            'usuario' => Auth::user(),
            'grupos'  => $grupos,
            'hoy'     => $hoy->format('Y-m-d'),
        ]);
    }

    /** POST /entregas/{id}: registra que la hoja se entregó al encuestador. */
    public function entregar(string $id): void
    {
        $hoja = $this->hojas->find((int) $id);

        if ($hoja === null || (int) $hoja['punto_entrega_id'] !== $this->puntoActual()) {
            Session::flash('danger', 'La hoja de ruta no existe o no se entrega en este punto.');
            redirect('/entregas');
        }
        if ((string) $hoja['fecha_entrega'] > date('Y-m-d')) {
            Session::flash('warning', "La hoja {$hoja['codigo']} se entrega el " . date('d/m/Y', strtotime((string) $hoja['fecha_entrega'])) . '.');
            redirect('/entregas');
        }
        if (!$this->hojas->marcarEntregada((int) $id, (int) Auth::user()['id'])) {
            Session::flash('info', "La hoja {$hoja['codigo']} ya estaba entregada.");
            redirect('/entregas');
        }

        Session::flash('success', sprintf(
            'Hoja %s entregada a %s %s.',
            $hoja['codigo'],
            $hoja['encuestador_nombres'],
            $hoja['encuestador_apellidos']
        ));
        redirect('/entregas');
    }

    private function puntoActual(): int
    {
        $punto = Auth::user()['punto_atencion_id'] ?? null;
        if ($punto === null) {
            http_response_code(403);
            View::render('errors/403', ['title' => 'Acceso denegado']);
            exit;
        }

        return (int) $punto;
    }
}
