<?php

declare(strict_types=1);

namespace App\Models\Reglas;

/**
 * Cálculo de los indicadores del dashboard (R9) y del informe en PDF (R8)
 * a partir de las filas que entrega ReporteModel. Sin SQL: así se prueba
 * con datos de ejemplo y las mismas cifras salen en pantalla y en el PDF.
 *
 * Definiciones:
 * - En hoja de ruta: la solicitud ya fue asignada a un encuestador.
 * - Lista sin hoja: lista, esperando que el enrutador la asigne.
 * - Vencida sin hoja: no rechazada, sin hoja y con la fecha límite pasada.
 * - Cumplimiento: de las que están en hoja, porcentaje cuya hoja se
 *   entrega a más tardar en la fecha límite de la solicitud.
 */
final class Indicadores
{
    /**
     * @param list<array<string, mixed>> $filas  solicitudes con estado, tipo, punto, latitud, fecha_limite, hoja_id, hoja_fecha_entrega
     * @return array<string, mixed>
     */
    public static function calcular(array $filas, string $hoy): array
    {
        $r = [
            'total' => 0, 'porEstado' => ['pendiente' => 0, 'lista' => 0, 'rechazada' => 0],
            'enHoja' => 0, 'listasSinHoja' => 0, 'vencidasSinHoja' => 0, 'aTiempo' => 0,
            'urbanas' => 0, 'rurales' => 0, 'georreferenciadas' => 0, 'porPunto' => [],
        ];

        foreach ($filas as $f) {
            $estado = (string) $f['estado'];
            $enHoja = $f['hoja_id'] !== null;
            $limite = substr((string) $f['fecha_limite'], 0, 10);

            $r['total']++;
            $r['porEstado'][$estado] = ($r['porEstado'][$estado] ?? 0) + 1;
            $r[$f['tipo'] === 'comuna' ? 'urbanas' : 'rurales']++;
            if ($f['latitud'] !== null) {
                $r['georreferenciadas']++;
            }
            if ($enHoja) {
                $r['enHoja']++;
                if (substr((string) $f['hoja_fecha_entrega'], 0, 10) <= $limite) {
                    $r['aTiempo']++;
                }
            } elseif ($estado === 'lista') {
                $r['listasSinHoja']++;
            }
            if (!$enHoja && $estado !== 'rechazada' && $limite < $hoy) {
                $r['vencidasSinHoja']++;
            }

            $punto = (string) $f['punto'];
            $r['porPunto'][$punto] ??= ['total' => 0, 'pendiente' => 0, 'lista' => 0, 'rechazada' => 0, 'enHoja' => 0];
            $r['porPunto'][$punto]['total']++;
            $r['porPunto'][$punto][$estado]++;
            if ($enHoja) {
                $r['porPunto'][$punto]['enHoja']++;
            }
        }

        $r['cumplimiento']   = self::porcentaje($r['aTiempo'], $r['enHoja']);
        $r['pctGeorref']     = self::porcentaje($r['georreferenciadas'], $r['total']);
        $r['pctRechazadas']  = self::porcentaje($r['porEstado']['rechazada'], $r['total']);

        return $r;
    }

    /**
     * Solicitudes radicadas por día, incluyendo los días sin radicaciones.
     *
     * @param list<array<string, mixed>> $filas
     * @return array<string, int>  'AAAA-MM-DD' => cantidad
     */
    public static function porDia(array $filas, \DateTimeImmutable $desde, \DateTimeImmutable $hasta): array
    {
        $dias = [];
        for ($d = $desde; $d <= $hasta; $d = $d->modify('+1 day')) {
            $dias[$d->format('Y-m-d')] = 0;
        }
        foreach ($filas as $f) {
            $dia = substr((string) $f['fecha_radicacion'], 0, 10);
            if (isset($dias[$dia])) {
                $dias[$dia]++;
            }
        }

        return $dias;
    }

    /**
     * Carga de trabajo por encuestador según sus hojas de ruta.
     *
     * @param list<array<string, mixed>> $hojas  de HojaRutaModel::listar()
     * @return array<string, array{hojas: int, solicitudes: int, entregadas: int}>
     */
    public static function porEncuestador(array $hojas): array
    {
        $r = [];
        foreach ($hojas as $h) {
            $nombre = $h['encuestador_nombres'] . ' ' . $h['encuestador_apellidos'];
            $r[$nombre] ??= ['hojas' => 0, 'solicitudes' => 0, 'entregadas' => 0];
            $r[$nombre]['hojas']++;
            $r[$nombre]['solicitudes'] += (int) $h['total'];
            if ($h['estado'] === 'entregada') {
                $r[$nombre]['entregadas']++;
            }
        }
        uasort($r, static fn (array $a, array $b): int => $b['solicitudes'] <=> $a['solicitudes']);

        return $r;
    }

    public static function porcentaje(int $parte, int $total): ?float
    {
        return $total === 0 ? null : round(100 * $parte / $total, 1);
    }
}
