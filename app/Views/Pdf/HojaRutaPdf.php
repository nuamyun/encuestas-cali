<?php

declare(strict_types=1);

namespace App\Views\Pdf;

use App\Core\Pdf;
use App\Models\Reglas\HojaRutaPlanificador;

/**
 * Vista en PDF de una hoja de ruta (R6, R7, R8). Hoja horizontal con:
 * - encabezado: código, encuestador, zona, punto y fecha de entrega;
 * - datos de control: total, días de trabajo, visitas en riesgo;
 * - tabla de solicitudes en orden de visita, con casillas para que el
 *   encuestador marque la llamada de confirmación y la visita;
 * - firmas de entrega (ventanilla) y recibido (encuestador).
 */
final class HojaRutaPdf
{
    private const MARGEN = 28;
    private const AZUL = [15, 95, 140];
    private const GRIS = [90, 98, 110];
    private const NARANJA = [200, 100, 0];

    /** Columnas: título y ancho en puntos (suman 786). */
    private const COLUMNAS = [
        ['#', 22], ['Día / visita', 58], ['Solicitante', 128], ['Celular', 60], ['Dirección', 150],
        ['Barrio · comuna', 118], ['Fecha límite', 58], ['Llamada confirmada', 56], ['Visitada', 44], ['Observaciones', 92],
    ];

    private Pdf $pdf;
    private float $y = 0;

    /**
     * @param array<string, mixed>       $hoja
     * @param list<array<string, mixed>> $plan
     * @param array<string, mixed>       $resumen
     */
    public function __construct(private array $hoja, private array $plan, private array $resumen)
    {
        $this->pdf = new Pdf('Hoja de ruta ' . $hoja['codigo'], true);
    }

    public function construir(): Pdf
    {
        $pdf = $this->pdf;
        $pdf->alIniciarPagina(function (Pdf $pdf, int $pagina): void {
            $this->pie($pagina);
            $this->y = self::MARGEN;
            if ($pagina > 1) {
                $pdf->fuente(true, 11);
                $pdf->colorTexto(self::AZUL);
                $pdf->texto(self::MARGEN, $this->y + 10, 'Hoja de ruta ' . $this->hoja['codigo'] . ' (continuación)');
                $this->y += 22;
                $this->encabezadoTabla();
            }
        });

        $pdf->agregarPagina();
        $this->encabezado();
        $this->control();
        $this->encabezadoTabla();
        foreach ($this->plan as $i => $s) {
            $this->fila($s, $i % 2 === 1);
        }
        $this->firmas();

        return $pdf;
    }

    private function encabezado(): void
    {
        $pdf = $this->pdf;
        $m = self::MARGEN;
        $derecha = $pdf->ancho() - $m;

        $pdf->colorRelleno(self::AZUL);
        $pdf->rect($m, $this->y, $pdf->ancho() - 2 * $m, 4, 'F');
        $this->y += 22;

        $pdf->fuente(true, 17);
        $pdf->colorTexto([22, 32, 46]);
        $pdf->texto($m, $this->y, 'Hoja de ruta');
        $pdf->fuente(true, 15);
        $pdf->colorTexto(self::AZUL);
        $pdf->textoDerecha($derecha, $this->y, (string) $this->hoja['codigo']);

        $this->y += 14;
        $pdf->fuente(false, 9);
        $pdf->colorTexto(self::GRIS);
        $pdf->texto($m, $this->y, 'Encuestas Cali · Solicitudes de encuesta en Santiago de Cali');
        $pdf->textoDerecha($derecha, $this->y, 'Zona ' . $this->hoja['zona']);

        $this->y += 18;
        $datos = [
            ['Encuestador', $this->hoja['encuestador_nombres'] . ' ' . $this->hoja['encuestador_apellidos'] . ' · Doc. ' . $this->hoja['encuestador_documento']],
            ['Recoger en', (string) $this->hoja['punto']],
            ['Fecha de entrega', self::fecha((string) $this->hoja['fecha_entrega']) . ', en la mañana'],
            ['Generada por', $this->hoja['enrutador_nombres'] . ' ' . $this->hoja['enrutador_apellidos'] . ' el ' . date('d/m/Y H:i', strtotime((string) $this->hoja['fecha_generacion']))],
        ];
        $anchoCol = ($pdf->ancho() - 2 * $m) / 2;
        foreach ($datos as $i => [$etiqueta, $valor]) {
            $x = $m + ($i % 2) * $anchoCol;
            $yy = $this->y + intdiv($i, 2) * 14;
            $pdf->fuente(true, 9);
            $pdf->colorTexto(self::GRIS);
            $pdf->texto($x, $yy, $etiqueta . ':');
            $pdf->fuente(false, 9.5);
            $pdf->colorTexto([22, 32, 46]);
            $pdf->texto($x + 82, $yy, $valor);
        }
        $this->y += 34;
    }

    private function control(): void
    {
        $pdf = $this->pdf;
        $m = self::MARGEN;
        $r = $this->resumen;
        $cajas = [
            ['Solicitudes', $r['total'] . ' de ' . HojaRutaPlanificador::MAX_SOLICITUDES],
            ['Días de trabajo', $r['dias'] . ' (' . $r['capacidad'] . ' visitas/día)'],
            ['Última visita estimada', $r['ultimaVisita'] ? self::fecha((string) $r['ultimaVisita']) : '-'],
            ['Comunas / corregimientos', (string) $r['divisiones']],
            ['En riesgo de vencerse', (string) $r['enRiesgo']],
        ];
        $ancho = ($pdf->ancho() - 2 * $m) / count($cajas);
        foreach ($cajas as $i => [$etiqueta, $valor]) {
            $x = $m + $i * $ancho;
            $pdf->colorRelleno([236, 242, 248]);
            $pdf->rect($x + 2, $this->y, $ancho - 4, 34, 'F');
            $pdf->fuente(false, 7.5);
            $pdf->colorTexto(self::GRIS);
            $pdf->texto($x + 9, $this->y + 12, mb_strtoupper($etiqueta));
            $pdf->fuente(true, 11);
            $pdf->colorTexto($i === 4 && $r['enRiesgo'] > 0 ? self::NARANJA : [22, 32, 46]);
            $pdf->texto($x + 9, $this->y + 27, $valor);
        }
        $this->y += 44;

        $pdf->fuente(false, 7.5);
        $pdf->colorTexto(self::GRIS);
        $pdf->texto($m, $this->y, 'Antes de cada visita, llame al solicitante para confirmarla y marque la casilla. Las filas con "!" tienen la visita estimada después de su fecha límite: atiéndalas primero si es posible.');
        $this->y += 10;
    }

    private function encabezadoTabla(): void
    {
        $pdf = $this->pdf;
        $x = self::MARGEN;
        $pdf->colorRelleno(self::AZUL);
        $pdf->rect($x, $this->y, $pdf->ancho() - 2 * self::MARGEN, 22, 'F');
        $pdf->fuente(true, 7.5);
        $pdf->colorTexto([255, 255, 255]);
        foreach (self::COLUMNAS as [$titulo, $ancho]) {
            $renglones = $pdf->partir($titulo, $ancho - 6);
            foreach ($renglones as $k => $renglon) {
                $pdf->texto($x + 3, $this->y + (count($renglones) === 1 ? 14 : 9 + $k * 9), $renglon);
            }
            $x += $ancho;
        }
        $this->y += 22;
    }

    /** @param array<string, mixed> $s */
    private function fila(array $s, bool $sombreada): void
    {
        $pdf = $this->pdf;
        $pdf->fuente(false, 8);

        $celdas = [
            (string) $s['orden'],
            'Día ' . $s['dia'] . "\n" . date('d/m', strtotime((string) $s['fecha_visita'])),
            $s['nombres'] . ' ' . $s['apellidos'] . "\nDoc. " . $s['documento'] . ' · #' . $s['id'],
            (string) $s['celular'],
            $s['direccion'] . ($s['latitud'] === null ? "\n(sin georreferenciar)" : ''),
            $s['barrio'] . "\n" . $s['comuna'],
            self::fecha((string) $s['fecha_limite']) . ($s['en_riesgo'] ? ' !' : ''),
            '', '', '',
        ];

        $renglones = [];
        foreach ($celdas as $i => $texto) {
            $renglones[$i] = $texto === '' ? [] : $pdf->partir($texto, self::COLUMNAS[$i][1] - 6);
        }
        $alto = max(28, 8 + 10 * max(array_map('count', $renglones)));

        if ($this->y + $alto > $pdf->alto() - 40) {
            $pdf->agregarPagina();
            $pdf->fuente(false, 8);
        }

        if ($sombreada || $s['en_riesgo']) {
            $pdf->colorRelleno($s['en_riesgo'] ? [253, 243, 225] : [246, 248, 250]);
            $pdf->rect(self::MARGEN, $this->y, $pdf->ancho() - 2 * self::MARGEN, $alto, 'F');
        }

        $x = self::MARGEN;
        foreach (self::COLUMNAS as $i => [, $ancho]) {
            $pdf->fuente($i === 0, $i === 0 ? 10 : 8);
            $pdf->colorTexto($i === 6 && $s['en_riesgo'] ? self::NARANJA : [22, 32, 46]);
            foreach ($renglones[$i] as $k => $renglon) {
                if ($k > 0) {
                    $pdf->colorTexto(self::GRIS);
                }
                $pdf->texto($x + 3, $this->y + 12 + $k * 10, $renglon);
            }
            // Casillas de control para marcar a mano
            if ($i === 7 || $i === 8) {
                $pdf->colorLinea([60, 60, 60], 0.8);
                $pdf->rect($x + ($ancho - 11) / 2, $this->y + ($alto - 11) / 2, 11, 11);
            }
            $x += $ancho;
        }

        $pdf->colorLinea([205, 212, 220], 0.4);
        $pdf->linea(self::MARGEN, $this->y + $alto, $pdf->ancho() - self::MARGEN, $this->y + $alto);
        $this->y += $alto;
    }

    private function firmas(): void
    {
        $pdf = $this->pdf;
        if ($this->y + 70 > $pdf->alto() - 40) {
            $pdf->agregarPagina();
        }
        $this->y += 44;
        $m = self::MARGEN;
        $ancho = ($pdf->ancho() - 2 * $m) / 3;
        $firmas = ['Entregó (ventanilla del punto)', 'Recibió (encuestador)', 'Fecha y hora de entrega'];
        $pdf->colorLinea([60, 60, 60], 0.6);
        $pdf->fuente(false, 8.5);
        $pdf->colorTexto(self::GRIS);
        foreach ($firmas as $i => $texto) {
            $x = $m + $i * $ancho;
            $pdf->linea($x + 10, $this->y, $x + $ancho - 20, $this->y);
            $pdf->texto($x + 10, $this->y + 12, $texto);
        }
    }

    private function pie(int $pagina): void
    {
        $pdf = $this->pdf;
        $pdf->fuente(false, 7.5);
        $pdf->colorTexto(self::GRIS);
        $y = $pdf->alto() - 18;
        $pdf->texto(self::MARGEN, $y, 'Hoja de ruta ' . $this->hoja['codigo'] . ' · Impresa el ' . date('d/m/Y H:i'));
        $pdf->textoDerecha($pdf->ancho() - self::MARGEN, $y, "Página {$pagina} de {nb}");
    }

    private static function fecha(string $fecha): string
    {
        return date('d/m/Y', strtotime($fecha));
    }
}
