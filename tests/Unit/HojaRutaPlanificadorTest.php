<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Reglas\HojaRutaPlanificador;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

/**
 * R6: armado de la hoja de ruta (selección, recorrido y datos de control).
 */
final class HojaRutaPlanificadorTest extends TestCase
{
    /** @return array<string, mixed> */
    private static function solicitud(int $id, string $limite, int $division = 1, string $barrio = 'Centro'): array
    {
        return ['id' => $id, 'fecha_limite' => $limite, 'comuna_corregimiento_id' => $division, 'barrio' => $barrio];
    }

    public function testSeleccionaMaximoVeinteLasMasUrgentes(): void
    {
        $candidatas = [];
        for ($i = 1; $i <= 30; $i++) {
            // id 30 es la más urgente, id 1 la menos
            $candidatas[] = self::solicitud($i, (new DateTimeImmutable('2026-12-01'))->modify('+' . (31 - $i) . ' day')->format('Y-m-d'));
        }

        $sel = HojaRutaPlanificador::seleccionar($candidatas);

        self::assertCount(HojaRutaPlanificador::MAX_SOLICITUDES, $sel);
        self::assertSame(30, $sel[0]['id']);
        self::assertNotContains(1, array_column($sel, 'id'));
    }

    public function testElRecorridoAgrupaPorComunaEmpezandoPorLaMasUrgente(): void
    {
        $ordenadas = HojaRutaPlanificador::ordenarRecorrido([
            self::solicitud(1, '2026-12-10', 7, 'Alfonso López'),
            self::solicitud(2, '2026-12-05', 3, 'San Pedro'),
            self::solicitud(3, '2026-12-08', 7, 'Siete de Agosto'),
            self::solicitud(4, '2026-12-09', 3, 'El Calvario'),
        ]);

        // Comuna 3 (vence el 05/12) primero, ordenada por barrio; luego comuna 7
        self::assertSame([4, 2, 1, 3], array_column($ordenadas, 'id'));
    }

    public function testProgramaDiezVisitasPorDiaEnZonaUrbana(): void
    {
        $sol = [];
        for ($i = 1; $i <= 20; $i++) {
            $sol[] = self::solicitud($i, '2026-12-31');
        }

        $plan = HojaRutaPlanificador::programar($sol, 'urbana', new DateTimeImmutable('2026-12-02'));

        self::assertSame(1, $plan[0]['orden']);
        self::assertSame(1, $plan[9]['dia']);
        self::assertSame(2, $plan[10]['dia']);
        self::assertSame('2026-12-03', $plan[19]['fecha_visita']);
        self::assertSame(2, HojaRutaPlanificador::resumen($plan, 'urbana')['dias']);
    }

    public function testProgramaCincoVisitasPorDiaEnZonaRural(): void
    {
        $sol = [];
        for ($i = 1; $i <= 12; $i++) {
            $sol[] = self::solicitud($i, '2026-12-31');
        }

        $plan = HojaRutaPlanificador::programar($sol, 'rural', new DateTimeImmutable('2026-12-02'));

        self::assertSame(3, $plan[11]['dia']);
        self::assertSame('2026-12-04', $plan[11]['fecha_visita']);
    }

    public function testMarcaEnRiesgoLaVisitaDespuesDeLaFechaLimite(): void
    {
        $sol = [];
        for ($i = 1; $i <= 11; $i++) {
            $sol[] = self::solicitud($i, '2026-12-02');
        }

        $plan = HojaRutaPlanificador::programar($sol, 'urbana', new DateTimeImmutable('2026-12-02'));

        self::assertFalse($plan[9]['en_riesgo']);   // día 1 = fecha límite: a tiempo
        self::assertTrue($plan[10]['en_riesgo']);   // día 2: se pasa
        self::assertSame(1, HojaRutaPlanificador::resumen($plan, 'urbana')['enRiesgo']);
    }

    public function testValidaElFormulario(): void
    {
        $hoy = new DateTimeImmutable('2026-12-01');
        $ok = HojaRutaPlanificador::validar(
            ['encuestador_id' => '3', 'zona' => 'urbana', 'punto_entrega_id' => '1', 'fecha_entrega' => '2026-12-02', 'division_id' => ''],
            [3, 7],
            [1, 2],
            [1, 2, 23],
            $hoy
        );
        self::assertSame([], $ok['errores']);
        self::assertNull($ok['datos']['division_id']);

        $mal = HojaRutaPlanificador::validar(
            ['encuestador_id' => '5', 'zona' => 'aerea', 'punto_entrega_id' => '9', 'fecha_entrega' => '2026-11-30', 'division_id' => '99'],
            [3, 7],
            [1, 2],
            [1, 2, 23],
            $hoy
        );
        self::assertSame(['encuestador_id', 'zona', 'punto_entrega_id', 'fecha_entrega', 'division_id'], array_keys($mal['errores']));
    }

    public function testNoPermiteEntregarMasDeSieteDiasDespues(): void
    {
        $r = HojaRutaPlanificador::validar(
            ['encuestador_id' => '3', 'zona' => 'rural', 'punto_entrega_id' => '1', 'fecha_entrega' => '2026-12-09'],
            [3],
            [1],
            [],
            new DateTimeImmutable('2026-12-01')
        );

        self::assertArrayHasKey('fecha_entrega', $r['errores']);
    }

    public function testCodigoDeLaHoja(): void
    {
        self::assertSame('HR-20261202-03', HojaRutaPlanificador::codigo(new DateTimeImmutable('2026-12-02'), 3));
    }
}
