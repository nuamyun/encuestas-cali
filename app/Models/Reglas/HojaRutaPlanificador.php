<?php

declare(strict_types=1);

namespace App\Models\Reglas;

use DateTimeImmutable;

/**
 * R6: reglas para armar una hoja de ruta (sin SQL).
 *
 * 1. Seleccionar: de las solicitudes "listas" que aún no están en una hoja,
 *    se toman las 20 con la fecha límite más cercana (las más urgentes).
 * 2. Ordenar el recorrido: se agrupan por comuna o corregimiento para que el
 *    encuestador no cruce la ciudad; los grupos van del más urgente al menos
 *    urgente y, dentro de cada grupo, por barrio.
 * 3. Programar: con la capacidad diaria de visitas (10 urbanas, 5 rurales)
 *    se calcula el día estimado de cada visita y se marca "en riesgo" la que
 *    quedaría después de su fecha límite (15 días desde la radicación).
 */
final class HojaRutaPlanificador
{
    /** Máximo de solicitudes por hoja de ruta (R6). */
    public const MAX_SOLICITUDES = 20;

    /** Visitas que un encuestador alcanza a hacer en un día. */
    public const CAPACIDAD_DIARIA = ['urbana' => 10, 'rural' => 5];

    public const ZONAS = ['urbana' => 'Urbana', 'rural' => 'Rural'];

    /** La hoja se entrega desde hoy hasta 7 días después (por defecto, mañana). */
    public const DIAS_ANTICIPACION_MAX = 7;

    /**
     * @param list<array<string, mixed>> $candidatas  con id y fecha_limite (Y-m-d)
     * @return list<array<string, mixed>>
     */
    public static function seleccionar(array $candidatas, int $max = self::MAX_SOLICITUDES): array
    {
        usort($candidatas, static fn (array $a, array $b): int =>
            [(string) $a['fecha_limite'], (int) $a['id']] <=> [(string) $b['fecha_limite'], (int) $b['id']]);

        return array_slice($candidatas, 0, $max);
    }

    /**
     * Agrupa por comuna/corregimiento (grupo más urgente primero) y ordena
     * cada grupo por barrio y fecha límite.
     *
     * @param list<array<string, mixed>> $solicitudes  con comuna_corregimiento_id, barrio, fecha_limite, id
     * @return list<array<string, mixed>>
     */
    public static function ordenarRecorrido(array $solicitudes): array
    {
        $urgenciaGrupo = [];
        foreach ($solicitudes as $s) {
            $g = (int) $s['comuna_corregimiento_id'];
            $f = (string) $s['fecha_limite'];
            $urgenciaGrupo[$g] = isset($urgenciaGrupo[$g]) ? min($urgenciaGrupo[$g], $f) : $f;
        }

        usort($solicitudes, static function (array $a, array $b) use ($urgenciaGrupo): int {
            $ga = (int) $a['comuna_corregimiento_id'];
            $gb = (int) $b['comuna_corregimiento_id'];

            return [$urgenciaGrupo[$ga], $ga, self::normalizar((string) $a['barrio']), (string) $a['fecha_limite'], (int) $a['id']]
               <=> [$urgenciaGrupo[$gb], $gb, self::normalizar((string) $b['barrio']), (string) $b['fecha_limite'], (int) $b['id']];
        });

        return $solicitudes;
    }

    /**
     * Agrega a cada solicitud: orden, día de trabajo, fecha estimada de visita
     * y si está en riesgo de vencerse.
     *
     * @param list<array<string, mixed>> $ordenadas
     * @return list<array<string, mixed>>
     */
    public static function programar(array $ordenadas, string $zona, DateTimeImmutable $fechaEntrega): array
    {
        $capacidad = self::CAPACIDAD_DIARIA[$zona] ?? self::CAPACIDAD_DIARIA['urbana'];
        $plan = [];

        foreach (array_values($ordenadas) as $i => $s) {
            $dia   = intdiv($i, $capacidad) + 1;
            $visita = $fechaEntrega->modify('+' . ($dia - 1) . ' day')->format('Y-m-d');

            $plan[] = $s + [
                'orden'        => $i + 1,
                'dia'          => $dia,
                'fecha_visita' => $visita,
                'en_riesgo'    => $visita > substr((string) $s['fecha_limite'], 0, 10),
            ];
        }

        return $plan;
    }

    /**
     * Los tres pasos juntos: seleccionar, ordenar y programar.
     *
     * @param list<array<string, mixed>> $candidatas
     * @return list<array<string, mixed>>
     */
    public static function planificar(array $candidatas, string $zona, DateTimeImmutable $fechaEntrega): array
    {
        return self::programar(self::ordenarRecorrido(self::seleccionar($candidatas)), $zona, $fechaEntrega);
    }

    /**
     * Datos de control de la hoja.
     *
     * @param list<array<string, mixed>> $plan
     * @return array{total: int, dias: int, enRiesgo: int, capacidad: int, ultimaVisita: ?string, divisiones: int}
     */
    public static function resumen(array $plan, string $zona): array
    {
        return [
            'total'        => count($plan),
            'dias'         => $plan === [] ? 0 : max(array_column($plan, 'dia')),
            'enRiesgo'     => count(array_filter($plan, static fn (array $s): bool => (bool) $s['en_riesgo'])),
            'capacidad'    => self::CAPACIDAD_DIARIA[$zona] ?? self::CAPACIDAD_DIARIA['urbana'],
            'ultimaVisita' => $plan === [] ? null : max(array_column($plan, 'fecha_visita')),
            'divisiones'   => count(array_unique(array_column($plan, 'comuna_corregimiento_id'))),
        ];
    }

    /**
     * Valida el formulario de una nueva hoja de ruta.
     *
     * @param array<string, mixed> $entrada         $_POST o $_GET
     * @param list<int>            $encuestadores   ids válidos
     * @param list<int>            $puntos          ids de puntos de atención
     * @param list<int>            $divisiones      ids de comunas/corregimientos
     * @return array{datos: array{encuestador_id: int, zona: string, punto_entrega_id: int, fecha_entrega: string, division_id: ?int}, errores: array<string, string>}
     */
    public static function validar(array $entrada, array $encuestadores, array $puntos, array $divisiones, DateTimeImmutable $hoy): array
    {
        $errores = [];

        $encuestador = (int) ($entrada['encuestador_id'] ?? 0);
        if (!in_array($encuestador, $encuestadores, true)) {
            $errores['encuestador_id'] = 'Elige el encuestador.';
        }

        $zona = (string) ($entrada['zona'] ?? '');
        if (!isset(self::ZONAS[$zona])) {
            $errores['zona'] = 'Elige la zona: urbana o rural.';
        }

        $punto = (int) ($entrada['punto_entrega_id'] ?? 0);
        if (!in_array($punto, $puntos, true)) {
            $errores['punto_entrega_id'] = 'Elige el punto de atención donde se entregará la hoja.';
        }

        $fecha = (string) ($entrada['fecha_entrega'] ?? '');
        $fechaObj = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
        $maxima = $hoy->modify('+' . self::DIAS_ANTICIPACION_MAX . ' day')->format('Y-m-d');
        if ($fechaObj === false || $fechaObj->format('Y-m-d') !== $fecha) {
            $errores['fecha_entrega'] = 'La fecha de entrega no es válida.';
        } elseif ($fecha < $hoy->format('Y-m-d') || $fecha > $maxima) {
            $errores['fecha_entrega'] = 'La fecha de entrega debe estar entre hoy y los próximos ' . self::DIAS_ANTICIPACION_MAX . ' días.';
        }

        $division = trim((string) ($entrada['division_id'] ?? ''));
        $divisionId = null;
        if ($division !== '') {
            $divisionId = ctype_digit($division) ? (int) $division : 0;
            if (!in_array($divisionId, $divisiones, true)) {
                $errores['division_id'] = 'La comuna o corregimiento elegido no es válido.';
            }
        }

        return [
            'datos' => [
                'encuestador_id'   => $encuestador,
                'zona'             => $zona,
                'punto_entrega_id' => $punto,
                'fecha_entrega'    => $fecha,
                'division_id'      => $divisionId,
            ],
            'errores' => $errores,
        ];
    }

    /** Código legible de la hoja: HR-AAAAMMDD-NN (fecha de entrega y consecutivo del día). */
    public static function codigo(DateTimeImmutable $fechaEntrega, int $consecutivo): string
    {
        return sprintf('HR-%s-%02d', $fechaEntrega->format('Ymd'), $consecutivo);
    }

    private static function normalizar(string $texto): string
    {
        $sinTildes = strtr(mb_strtolower($texto), ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n~']);

        return $sinTildes;
    }
}
