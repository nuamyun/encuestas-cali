<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;
use App\Core\View;
use App\Models\CatalogoModel;
use App\Models\HojaRutaModel;
use App\Models\Reglas\HojaRutaPlanificador;
use App\Models\Reglas\Ubicacion;
use App\Views\Pdf\HojaRutaPdf;
use DateTimeImmutable;
use Throwable;

/**
 * R6: el enrutador arma hojas de ruta de máximo 20 solicitudes para cada
 * encuestador, con los datos de control (orden, día estimado de visita,
 * fecha límite y riesgo de vencimiento).
 * R7: el encuestador consulta sus hojas; la hoja se imprime en PDF.
 */
final class HojaRutaController
{
    private HojaRutaModel $hojas;
    private CatalogoModel $catalogo;

    public function __construct()
    {
        $this->hojas    = new HojaRutaModel();
        $this->catalogo = new CatalogoModel();
    }

    /** GET /hojas-ruta  (enrutador) */
    public function index(): void
    {
        $desde = $this->fechaGet('desde') ?? (new DateTimeImmutable('today'))->modify('-14 day')->format('Y-m-d');
        $hasta = $this->fechaGet('hasta');

        View::render('hojas_ruta/index', [
            'title'  => 'Hojas de ruta',
            'hojas'  => $this->hojas->listar(['desde' => $desde, 'hasta' => $hasta]),
            'desde'  => $desde,
            'hasta'  => $hasta,
            'titulo' => 'Hojas de ruta',
            'esEnrutador' => true,
        ]);
    }

    /** GET /mis-hojas  (encuestador) */
    public function mias(): void
    {
        View::render('hojas_ruta/index', [
            'title'  => 'Mis hojas de ruta',
            'hojas'  => $this->hojas->listar(['encuestador' => Auth::user()['id']]),
            'desde'  => null,
            'hasta'  => null,
            'titulo' => 'Mis hojas de ruta',
            'esEnrutador' => false,
        ]);
    }

    /**
     * GET /hojas-ruta/nueva
     * Formulario. Con ?vista=1 muestra la vista previa de la hoja antes de guardarla.
     */
    public function create(): void
    {
        $hoy = new DateTimeImmutable('today');
        $entrada = $_GET + [
            'zona'          => 'urbana',
            'fecha_entrega' => $hoy->modify('+1 day')->format('Y-m-d'),  // R7: se entrega al día siguiente
            'punto_entrega_id' => (string) ($this->catalogo->puntosAtencion()[0]['id'] ?? ''),
        ];

        $plan = null;
        $resumen = null;
        $errores = [];
        $aviso = null;

        if (isset($_GET['vista'])) {
            $validacion = $this->validar($entrada, $hoy);
            $errores = $validacion['errores'];
            if ($errores === []) {
                $d = $validacion['datos'];
                $plan = HojaRutaPlanificador::planificar(
                    $this->hojas->candidatas($d['zona'], $d['division_id']),
                    $d['zona'],
                    new DateTimeImmutable($d['fecha_entrega'])
                );
                $resumen = HojaRutaPlanificador::resumen($plan, $d['zona']);
                if ($this->hojas->encuestadorTieneHoja($d['encuestador_id'], $d['fecha_entrega'])) {
                    $aviso = 'Este encuestador ya tiene una hoja de ruta para esa fecha. Elige otra fecha u otro encuestador.';
                }
            }
        }

        $this->renderForm($entrada, $errores, $plan, $resumen, $aviso);
    }

    /** POST /hojas-ruta */
    public function store(): void
    {
        $hoy = new DateTimeImmutable('today');
        $validacion = $this->validar($_POST, $hoy);

        if ($validacion['errores'] !== []) {
            http_response_code(422);
            $this->renderForm($_POST, $validacion['errores'], null, null, null);

            return;
        }

        $d = $validacion['datos'];
        $volver = '/hojas-ruta/nueva?' . http_build_query(array_filter([
            'encuestador_id' => $d['encuestador_id'], 'zona' => $d['zona'], 'punto_entrega_id' => $d['punto_entrega_id'],
            'fecha_entrega' => $d['fecha_entrega'], 'division_id' => $d['division_id'], 'vista' => 1,
        ], static fn ($v) => $v !== null));

        if ($this->hojas->encuestadorTieneHoja($d['encuestador_id'], $d['fecha_entrega'])) {
            Session::flash('danger', 'Este encuestador ya tiene una hoja de ruta para esa fecha.');
            redirect($volver);
        }

        $plan = HojaRutaPlanificador::planificar(
            $this->hojas->candidatas($d['zona'], $d['division_id']),
            $d['zona'],
            new DateTimeImmutable($d['fecha_entrega'])
        );
        if ($plan === []) {
            Session::flash('warning', 'No hay solicitudes listas sin hoja de ruta para esa zona.');
            redirect($volver);
        }

        try {
            $hoja = $this->hojas->crear([
                'encuestador_id'   => $d['encuestador_id'],
                'enrutador_id'     => Auth::user()['id'],
                'punto_entrega_id' => $d['punto_entrega_id'],
                'zona'             => $d['zona'],
                'fecha_entrega'    => $d['fecha_entrega'],
            ], array_map('intval', array_column($plan, 'id')));
        } catch (Throwable) {
            Session::flash('danger', 'Otra persona modificó estas solicitudes al mismo tiempo. Revisa la vista previa e inténtalo de nuevo.');
            redirect($volver);
        }

        Session::flash('success', sprintf('Hoja de ruta %s generada con %d solicitudes.', $hoja['codigo'], count($plan)));
        redirect('/hojas-ruta/' . $hoja['id']);
    }

    /** GET /hojas-ruta/{id}  (enrutador, encuestador dueño, ventanilla del punto de entrega) */
    public function show(string $id): void
    {
        $hoja = $this->hojaPermitida((int) $id);
        $plan = $this->planDe($hoja);

        $marcadores = [];
        foreach ($plan as $s) {
            if ($s['latitud'] !== null) {
                $marcadores[] = [
                    'lat'    => (float) $s['latitud'],
                    'lon'    => (float) $s['longitud'],
                    'orden'  => $s['orden'],
                    'riesgo' => $s['en_riesgo'],
                    'titulo' => $s['orden'] . '. ' . $s['nombres'] . ' ' . $s['apellidos'],
                    'detalle' => $s['direccion'] . ' · ' . $s['barrio'] . ' · Día ' . $s['dia'],
                ];
            }
        }

        View::render('hojas_ruta/show', [
            'title'      => 'Hoja de ruta ' . $hoja['codigo'],
            'hoja'       => $hoja,
            'plan'       => $plan,
            'resumen'    => HojaRutaPlanificador::resumen($plan, $hoja['zona']),
            'marcadores' => $marcadores,
            'perfil'     => Auth::user()['perfil'],
            'mapa'       => Ubicacion::config(),
            'conMapa'    => true,
            'puntosMapa' => $this->catalogo->puntosMapa(),
        ]);
    }

    /** GET /hojas-ruta/{id}/pdf  (R8) */
    public function pdf(string $id): void
    {
        $hoja = $this->hojaPermitida((int) $id);
        $plan = $this->planDe($hoja);

        (new HojaRutaPdf($hoja, $plan, HojaRutaPlanificador::resumen($plan, $hoja['zona'])))
            ->construir()
            ->enviar($hoja['codigo'] . '.pdf');
    }

    /**
     * @param array<string, mixed> $hoja
     * @return list<array<string, mixed>>
     */
    private function planDe(array $hoja): array
    {
        return HojaRutaPlanificador::programar(
            $this->hojas->solicitudes((int) $hoja['id']),
            (string) $hoja['zona'],
            new DateTimeImmutable((string) $hoja['fecha_entrega'])
        );
    }

    /**
     * El enrutador y el administrador ven todas las hojas; el encuestador,
     * solo las suyas; la ventanilla, las que se entregan en su punto.
     *
     * @return array<string, mixed>
     */
    private function hojaPermitida(int $id): array
    {
        $hoja = $this->hojas->find($id);
        $usuario = Auth::user();

        $permitida = $hoja !== null && match ($usuario['perfil']) {
            'enrutador', 'administrador' => true,
            'encuestador' => (int) $hoja['encuestador_id'] === (int) $usuario['id'],
            'ventanilla'  => (int) $hoja['punto_entrega_id'] === (int) $usuario['punto_atencion_id'],
            default       => false,
        };

        if (!$permitida) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Hoja de ruta no encontrada']);
            exit;
        }

        return $hoja;
    }

    /**
     * @param array<string, mixed> $entrada
     * @return array{datos: array{encuestador_id: int, zona: string, punto_entrega_id: int, fecha_entrega: string, division_id: ?int}, errores: array<string, string>}
     */
    private function validar(array $entrada, DateTimeImmutable $hoy): array
    {
        return HojaRutaPlanificador::validar(
            $entrada,
            array_map('intval', array_column($this->catalogo->encuestadores(), 'id')),
            array_map('intval', array_column($this->catalogo->puntosAtencion(), 'id')),
            array_map('intval', array_column($this->catalogo->comunasCorregimientos(), 'id')),
            $hoy
        );
    }

    /**
     * @param array<string, mixed>            $entrada
     * @param array<string, string>           $errores
     * @param list<array<string, mixed>>|null $plan
     * @param array<string, mixed>|null       $resumen
     */
    private function renderForm(array $entrada, array $errores, ?array $plan, ?array $resumen, ?string $aviso): void
    {
        View::render('hojas_ruta/create', [
            'title'         => 'Nueva hoja de ruta',
            'entrada'       => $entrada,
            'errores'       => $errores,
            'plan'          => $plan,
            'resumen'       => $resumen,
            'aviso'         => $aviso,
            'encuestadores' => $this->catalogo->encuestadores(),
            'puntos'        => $this->catalogo->puntosAtencion(),
            'disponibles'   => $this->hojas->disponiblesPorDivision(),
            'hoy'           => (new DateTimeImmutable('today'))->format('Y-m-d'),
            'maxima'        => (new DateTimeImmutable('today'))->modify('+' . HojaRutaPlanificador::DIAS_ANTICIPACION_MAX . ' day')->format('Y-m-d'),
        ]);
    }

    private function fechaGet(string $campo): ?string
    {
        $valor = (string) ($_GET[$campo] ?? '');

        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $valor) ? $valor : null;
    }
}
