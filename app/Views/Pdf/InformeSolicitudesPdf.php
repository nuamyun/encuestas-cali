<?php

declare(strict_types=1);

namespace App\Views\Pdf;

use App\Core\Pdf;
use App\Models\Reglas\RangoFechas;

/**
 * R8: informe de solicitudes del administrador, en PDF vertical.
 *   1. Resumen general (totales e indicadores).
 *   2. Solicitudes por punto de atención, con barras.
 *   3. Hojas de ruta por encuestador.
 *   4. Detalle de las solicitudes del periodo.
 */
final class InformeSolicitudesPdf
{
    private const M = 40;
    private const AZUL = [15, 95, 140];
    private const GRIS = [90, 98, 110];
    private const TINTA = [22, 32, 46];
    private const ESTADOS = [
        'pendiente' => ['Pendiente', [138, 143, 152]],
        'lista'     => ['Lista', [0, 138, 23]],
        'rechazada' => ['Rechazada', [236, 70, 71]],
    ];

    private Pdf $pdf;
    private float $y = 0;

    /**
     * @param array<string, mixed>                                              $ind
     * @param array<string, array{hojas: int, solicitudes: int, entregadas: int}> $encuestadores
     * @param list<array<string, mixed>>                                         $filas
     */
    public function __construct(
        private RangoFechas $rango,
        private ?string $punto,
        private array $ind,
        private array $encuestadores,
        private array $filas,
        private string $generadoPor
    ) {
        $this->pdf = new Pdf('Informe de solicitudes de encuesta');
    }

    public function construir(): Pdf
    {
        $this->pdf->alIniciarPagina(function (Pdf $pdf, int $pagina): void {
            $pdf->fuente(false, 7.5);
            $pdf->colorTexto(self::GRIS);
            $pdf->texto(self::M, $pdf->alto() - 22, 'Encuestas Cali · Informe de solicitudes · ' . $this->rango->texto());
            $pdf->textoDerecha($pdf->ancho() - self::M, $pdf->alto() - 22, "Página {$pagina} de {nb}");
            $this->y = self::M;
        });
        $this->pdf->agregarPagina();

        $this->portada();
        $this->resumen();
        $this->porPunto();
        $this->porEncuestador();
        $this->detalle();

        return $this->pdf;
    }

    private function portada(): void
    {
        $pdf = $this->pdf;
        $pdf->colorRelleno(self::AZUL);
        $pdf->rect(self::M, $this->y, $pdf->ancho() - 2 * self::M, 4, 'F');
        $this->y += 26;
        $pdf->fuente(true, 18);
        $pdf->colorTexto(self::TINTA);
        $pdf->texto(self::M, $this->y, 'Informe de solicitudes de encuesta');
        $this->y += 18;
        $pdf->fuente(false, 10);
        $pdf->colorTexto(self::GRIS);
        $pdf->texto(self::M, $this->y, 'Periodo de radicación: ' . $this->rango->texto() . ' (' . $this->rango->dias() . ' días)');
        $this->y += 14;
        $pdf->texto(self::M, $this->y, 'Punto de atención: ' . ($this->punto ?? 'todos los puntos'));
        $this->y += 14;
        $pdf->texto(self::M, $this->y, 'Generado por ' . trim($this->generadoPor) . ' (administrador) el ' . date('d/m/Y H:i'));
        $this->y += 24;
    }

    private function titulo(string $texto): void
    {
        $this->espacio(60);
        $pdf = $this->pdf;
        $pdf->fuente(true, 12);
        $pdf->colorTexto(self::AZUL);
        $pdf->texto(self::M, $this->y, $texto);
        $pdf->colorLinea([200, 210, 222], 0.6);
        $pdf->linea(self::M, $this->y + 5, $pdf->ancho() - self::M, $this->y + 5);
        $this->y += 20;
    }

    private function resumen(): void
    {
        $this->titulo('1. Resumen');
        $i = $this->ind;
        $pct = static fn (?float $v): string => $v === null ? 'sin datos' : number_format($v, 1, ',', '.') . ' %';
        $cajas = [
            ['Radicadas', (string) $i['total']],
            ['Pendientes', (string) $i['porEstado']['pendiente']],
            ['Listas', (string) $i['porEstado']['lista']],
            ['Rechazadas', (string) $i['porEstado']['rechazada']],
            ['En hoja de ruta', (string) $i['enHoja']],
            ['Listas sin hoja', (string) $i['listasSinHoja']],
            ['Vencidas sin hoja', (string) $i['vencidasSinHoja']],
            ['Cumplimiento', $pct($i['cumplimiento'])],
        ];
        $pdf = $this->pdf;
        $ancho = ($pdf->ancho() - 2 * self::M) / 4;
        foreach ($cajas as $k => [$etiqueta, $valor]) {
            $x = self::M + ($k % 4) * $ancho;
            $yy = $this->y + intdiv($k, 4) * 46;
            $pdf->colorRelleno([236, 242, 248]);
            $pdf->rect($x + 2, $yy, $ancho - 4, 40, 'F');
            $pdf->fuente(false, 7.5);
            $pdf->colorTexto(self::GRIS);
            $pdf->texto($x + 10, $yy + 13, mb_strtoupper($etiqueta));
            $pdf->fuente(true, 15);
            $pdf->colorTexto(self::TINTA);
            $pdf->texto($x + 10, $yy + 32, $valor);
        }
        $this->y += 98;

        $pdf->fuente(false, 9);
        $pdf->colorTexto(self::TINTA);
        $texto = sprintf(
            'Zona urbana: %d · zona rural: %d · georreferenciadas: %d (%s) · rechazadas: %s del total. '
            . 'Cumplimiento: de las %d solicitudes en hoja de ruta, %d tienen la hoja entregada a más tardar en su fecha límite (15 días desde la radicación). '
            . 'Vencidas sin hoja: no rechazadas, sin hoja de ruta y con la fecha límite ya cumplida.',
            $i['urbanas'], $i['rurales'], $i['georreferenciadas'], $pct($i['pctGeorref']), $pct($i['pctRechazadas']),
            $i['enHoja'], $i['aTiempo']
        );
        $this->y += $pdf->parrafo(self::M, $this->y, $pdf->ancho() - 2 * self::M, $texto) + 12;
    }

    private function porPunto(): void
    {
        $this->titulo('2. Solicitudes por punto de atención');
        $pdf = $this->pdf;
        $porPunto = $this->ind['porPunto'];
        if ($porPunto === []) {
            $this->sinDatos();

            return;
        }
        uasort($porPunto, static fn (array $a, array $b): int => $b['total'] <=> $a['total']);

        $cols = [['Punto de atención', 170], ['Total', 40], ['Pend.', 40], ['Listas', 40], ['Rech.', 40], ['En hoja', 45], ['', 140]];
        $this->cabecera($cols);
        $max = max(array_column($porPunto, 'total'));
        foreach ($porPunto as $nombre => $d) {
            $this->espacio(18);
            $x = self::M;
            $pdf->fuente(false, 8.5);
            $pdf->colorTexto(self::TINTA);
            $valores = [$nombre, $d['total'], $d['pendiente'], $d['lista'], $d['rechazada'], $d['enHoja']];
            foreach ($valores as $k => $v) {
                $k === 0 ? $pdf->texto($x + 3, $this->y + 12, (string) $v) : $pdf->textoDerecha($x + $cols[$k][1] - 6, $this->y + 12, (string) $v);
                $x += $cols[$k][1];
            }
            // Barra apilada por estado, con un espacio de 1 pt entre tramos
            $anchoBarra = 130;
            foreach (self::ESTADOS as $estado => [, $color]) {
                if ($d[$estado] === 0) {
                    continue;
                }
                $w = $anchoBarra * $d[$estado] / $max;
                $pdf->colorRelleno($color);
                $pdf->rect($x + 4, $this->y + 5, max(0.8, $w - 1), 9, 'F');
                $x += $w;
            }
            $pdf->colorLinea([225, 230, 236], 0.4);
            $pdf->linea(self::M, $this->y + 18, $pdf->ancho() - self::M, $this->y + 18);
            $this->y += 18;
        }
        $this->y += 8;
        $x = self::M + 375;
        $pdf->fuente(false, 7.5);
        foreach (self::ESTADOS as [$etiqueta, $color]) {
            $pdf->colorRelleno($color);
            $pdf->rect($x, $this->y - 7, 8, 8, 'F');
            $pdf->colorTexto(self::GRIS);
            $pdf->texto($x + 11, $this->y, $etiqueta);
            $x += $pdf->medir($etiqueta) + 24;
        }
        $this->y += 18;
    }

    private function porEncuestador(): void
    {
        $this->titulo('3. Hojas de ruta por encuestador (fecha de entrega en el periodo)');
        if ($this->encuestadores === []) {
            $this->sinDatos('No se generaron hojas de ruta en el periodo.');

            return;
        }
        $pdf = $this->pdf;
        $cols = [['Encuestador', 220], ['Hojas', 70], ['Solicitudes', 80], ['Entregadas', 80]];
        $this->cabecera($cols);
        foreach ($this->encuestadores as $nombre => $d) {
            $this->espacio(18);
            $x = self::M;
            $pdf->fuente(false, 8.5);
            $pdf->colorTexto(self::TINTA);
            foreach ([$nombre, $d['hojas'], $d['solicitudes'], $d['entregadas']] as $k => $v) {
                $k === 0 ? $pdf->texto($x + 3, $this->y + 12, (string) $v) : $pdf->textoDerecha($x + $cols[$k][1] - 6, $this->y + 12, (string) $v);
                $x += $cols[$k][1];
            }
            $pdf->colorLinea([225, 230, 236], 0.4);
            $pdf->linea(self::M, $this->y + 18, $pdf->ancho() - self::M, $this->y + 18);
            $this->y += 18;
        }
        $this->y += 16;
    }

    private function detalle(): void
    {
        $this->titulo('4. Detalle de las solicitudes (' . count($this->filas) . ')');
        if ($this->filas === []) {
            $this->sinDatos();

            return;
        }
        $pdf = $this->pdf;
        $cols = [['#', 28], ['Radicada', 56], ['Solicitante', 110], ['Punto', 80], ['Barrio · comuna', 112], ['Estado', 52], ['Hoja de ruta', 77]];
        $this->cabecera($cols);
        foreach ($this->filas as $f) {
            $celdas = [
                (string) $f['id'],
                date('d/m/Y', strtotime((string) $f['fecha_radicacion'])),
                $f['nombres'] . ' ' . $f['apellidos'],
                str_replace(['Punto de atención ', 'Oficina principal '], ['', 'Principal '], (string) $f['punto']),
                $f['barrio'] . ' · ' . $f['comuna'],
                self::ESTADOS[$f['estado']][0] ?? (string) $f['estado'],
                (string) ($f['hoja_codigo'] ?? '-'),
            ];
            $pdf->fuente(false, 7.5);
            $renglones = [];
            foreach ($celdas as $k => $t) {
                $renglones[$k] = $pdf->partir($t, $cols[$k][1] - 6);
            }
            $alto = 6 + 9 * max(array_map('count', $renglones));
            if ($this->espacio($alto)) {
                $this->cabecera($cols);
                $pdf->fuente(false, 7.5);
            }
            $x = self::M;
            foreach ($renglones as $k => $lineas) {
                $pdf->colorTexto($k === 5 ? self::ESTADOS[$f['estado']][1] ?? self::TINTA : self::TINTA);
                foreach ($lineas as $n => $linea) {
                    $pdf->texto($x + 3, $this->y + 10 + $n * 9, $linea);
                }
                $x += $cols[$k][1];
            }
            $pdf->colorLinea([232, 236, 241], 0.4);
            $pdf->linea(self::M, $this->y + $alto, $pdf->ancho() - self::M, $this->y + $alto);
            $this->y += $alto;
        }
    }

    /** @param list<array{0: string, 1: int|float}> $cols */
    private function cabecera(array $cols): void
    {
        $pdf = $this->pdf;
        $pdf->colorRelleno([228, 236, 244]);
        $pdf->rect(self::M, $this->y, $pdf->ancho() - 2 * self::M, 16, 'F');
        $pdf->fuente(true, 7.5);
        $pdf->colorTexto(self::TINTA);
        $x = self::M;
        foreach ($cols as $k => [$titulo, $ancho]) {
            $k === 0 || $titulo === '' || in_array($titulo, ['Radicada', 'Solicitante', 'Punto', 'Barrio · comuna', 'Estado', 'Hoja de ruta', 'Encuestador'], true)
                ? $pdf->texto($x + 3, $this->y + 11, $titulo)
                : $pdf->textoDerecha($x + $ancho - 6, $this->y + 11, $titulo);
            $x += $ancho;
        }
        $this->y += 16;
    }

    /** Pasa a otra página si no cabe $alto. Devuelve true si cambió de página. */
    private function espacio(float $alto): bool
    {
        if ($this->y + $alto > $this->pdf->alto() - 40) {
            $this->pdf->agregarPagina();

            return true;
        }

        return false;
    }

    private function sinDatos(string $texto = 'No hay solicitudes radicadas en el periodo.'): void
    {
        $this->pdf->fuente(false, 9);
        $this->pdf->colorTexto(self::GRIS);
        $this->pdf->texto(self::M, $this->y, $texto);
        $this->y += 22;
    }
}
