<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Reglas\Indicadores;
use App\Models\Reglas\RangoFechas;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

/**
 * R8 y R9: indicadores del dashboard y del informe en PDF.
 */
final class IndicadoresTest extends TestCase
{
    /** @return list<array<string, mixed>> */
    private static function filas(): array
    {
        $f = static fn (string $estado, string $tipo, ?string $hojaEntrega, string $limite, ?float $lat = 3.4, string $punto = 'A', string $radicada = '2026-11-20 09:00:00'): array => [
            'estado' => $estado, 'tipo' => $tipo, 'punto' => $punto, 'latitud' => $lat, 'fecha_limite' => $limite,
            'hoja_id' => $hojaEntrega === null ? null : 1, 'hoja_fecha_entrega' => $hojaEntrega, 'fecha_radicacion' => $radicada,
        ];

        return [
            $f('pendiente', 'comuna', null, '2026-12-05', null),
            $f('lista', 'comuna', null, '2026-11-28'),                          // vencida sin hoja
            $f('lista', 'corregimiento', '2026-11-25', '2026-11-30', 3.4, 'B'), // a tiempo
            $f('lista', 'comuna', '2026-12-02', '2026-12-01', 3.4, 'B', '2026-11-22 10:00:00'),  // tarde
            $f('rechazada', 'comuna', null, '2026-11-20', 3.4, 'B'),            // vencida, pero rechazada
        ];
    }

    public function testCalculaLosTotales(): void
    {
        $i = Indicadores::calcular(self::filas(), '2026-12-01');

        self::assertSame(5, $i['total']);
        self::assertSame(['pendiente' => 1, 'lista' => 3, 'rechazada' => 1], $i['porEstado']);
        self::assertSame(2, $i['enHoja']);
        self::assertSame(1, $i['listasSinHoja']);
        self::assertSame(1, $i['vencidasSinHoja']);
        self::assertSame(4, $i['urbanas']);
        self::assertSame(1, $i['rurales']);
        self::assertSame(50.0, $i['cumplimiento']);
        self::assertSame(80.0, $i['pctGeorref']);
        self::assertSame(['total' => 3, 'pendiente' => 0, 'lista' => 2, 'rechazada' => 1, 'enHoja' => 2], $i['porPunto']['B']);
    }

    public function testSinDatosNoDivideEntreCero(): void
    {
        $i = Indicadores::calcular([], '2026-12-01');

        self::assertSame(0, $i['total']);
        self::assertNull($i['cumplimiento']);
    }

    public function testPorDiaIncluyeLosDiasSinRadicaciones(): void
    {
        $dias = Indicadores::porDia(self::filas(), new DateTimeImmutable('2026-11-20'), new DateTimeImmutable('2026-11-23'));

        self::assertSame(['2026-11-20' => 4, '2026-11-21' => 0, '2026-11-22' => 1, '2026-11-23' => 0], $dias);
    }

    public function testCargaPorEncuestador(): void
    {
        $hojas = [
            ['encuestador_nombres' => 'Ana', 'encuestador_apellidos' => 'Ruiz', 'total' => 20, 'estado' => 'entregada'],
            ['encuestador_nombres' => 'Luis', 'encuestador_apellidos' => 'Gil', 'total' => 5, 'estado' => 'generada'],
            ['encuestador_nombres' => 'Luis', 'encuestador_apellidos' => 'Gil', 'total' => 18, 'estado' => 'entregada'],
        ];

        $r = Indicadores::porEncuestador($hojas);

        self::assertSame(['Luis Gil', 'Ana Ruiz'], array_keys($r));
        self::assertSame(['hojas' => 2, 'solicitudes' => 23, 'entregadas' => 1], $r['Luis Gil']);
    }

    public function testRangoPorDefectoSonLosUltimos30Dias(): void
    {
        $r = RangoFechas::desde([], new DateTimeImmutable('2026-12-01'));

        self::assertSame('2026-11-02', $r->desde->format('Y-m-d'));
        self::assertSame(30, $r->dias());
        self::assertSame('2026-12-02 00:00:00', $r->hastaSql());
        self::assertNull($r->error);
    }

    public function testRangoInvalidoUsaElPorDefectoYAvisa(): void
    {
        $hoy = new DateTimeImmutable('2026-12-01');

        self::assertNotNull(RangoFechas::desde(['desde' => '2026-11-30', 'hasta' => '2026-11-01'], $hoy)->error);
        self::assertNotNull(RangoFechas::desde(['desde' => '30/11/2026', 'hasta' => '2026-12-01'], $hoy)->error);
        self::assertNotNull(RangoFechas::desde(['desde' => '2024-01-01', 'hasta' => '2026-12-01'], $hoy)->error);
    }

    public function testRangoNoPasaDeHoy(): void
    {
        $r = RangoFechas::desde(['desde' => '2026-11-15', 'hasta' => '2026-12-31'], new DateTimeImmutable('2026-12-01'));

        self::assertNull($r->error);
        self::assertSame('2026-12-01', $r->hasta->format('Y-m-d'));
    }
}
