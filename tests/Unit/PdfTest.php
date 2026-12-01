<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Core\Pdf;
use PHPUnit\Framework\TestCase;

/**
 * R8: generador de PDF propio.
 */
final class PdfTest extends TestCase
{
    /** Contenido descomprimido de todas las páginas. */
    private static function contenido(string $pdf): string
    {
        preg_match_all("/stream\n(.*?)\nendstream/s", $pdf, $m);

        return implode("\n", array_map(static fn (string $s): string => (string) (@gzuncompress($s) ?: $s), $m[1]));
    }

    public function testGeneraUnPdfValido(): void
    {
        $pdf = new Pdf('Prueba');
        $pdf->agregarPagina();
        $pdf->texto(40, 40, 'Hola');
        $bytes = $pdf->generar();

        self::assertStringStartsWith('%PDF-1.4', $bytes);
        self::assertStringEndsWith("%%EOF\n", $bytes);
        self::assertStringContainsString('/Count 1', $bytes);
        self::assertStringContainsString('/BaseFont /Helvetica', $bytes);

        // La tabla xref apunta al inicio real de cada objeto
        preg_match('/startxref\n(\d+)/', $bytes, $m);
        self::assertSame('xref', substr($bytes, (int) $m[1], 4));
    }

    public function testConvierteTildesYEnesAWindows1252(): void
    {
        $pdf = new Pdf('Tildes');
        $pdf->texto(40, 40, 'Peñalosa Víctor');

        self::assertStringContainsString("(Pe\xF1alosa V\xEDctor)", self::contenido($pdf->generar()));
    }

    public function testEscapaLosParentesis(): void
    {
        $pdf = new Pdf('Escape');
        $pdf->texto(40, 40, 'Oficina principal (Comuna 17)');

        self::assertStringContainsString('(Oficina principal \\(Comuna 17\\))', self::contenido($pdf->generar()));
    }

    public function testReemplazaElTotalDePaginas(): void
    {
        $pdf = new Pdf('Paginas');
        $pdf->alIniciarPagina(static function (Pdf $p, int $n): void {
            $p->texto(40, 800, "Página {$n} de {nb}");
        });
        $pdf->agregarPagina();
        $pdf->agregarPagina();
        $pdf->agregarPagina();
        $contenido = self::contenido($pdf->generar());

        self::assertStringContainsString("(P\xE1gina 3 de 3)", $contenido);
        self::assertStringNotContainsString('{nb}', $contenido);
    }

    public function testPartirRespetaElAncho(): void
    {
        $pdf = new Pdf('Partir');
        $pdf->fuente(false, 10);
        $renglones = $pdf->partir('Calle 5 # 38-25 barrio San Fernando Viejo, comuna 19 de Santiago de Cali', 100);

        self::assertGreaterThan(1, count($renglones));
        foreach ($renglones as $r) {
            self::assertLessThanOrEqual(100, $pdf->medir($r));
        }
    }

    public function testMideConLasMetricasDeHelvetica(): void
    {
        $pdf = new Pdf('Medir');
        $pdf->fuente(false, 10);
        self::assertEqualsWithDelta(22.24, $pdf->medir('0000'), 0.01);  // 556 milésimas por dígito
        self::assertSame($pdf->medir('Nino'), $pdf->medir('Niño'));
    }
}
