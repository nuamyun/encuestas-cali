<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Generador de PDF mínimo, sin librerías externas (R8).
 *
 * Escribe el formato PDF 1.4 directamente: páginas, texto con las fuentes
 * estándar Helvetica y Helvetica-Bold (que todo lector de PDF trae), líneas
 * y rectángulos. Alcanza para las hojas de ruta y los informes.
 *
 * - Las coordenadas se dan en puntos (1 pt = 1/72 de pulgada) desde la
 *   esquina SUPERIOR izquierda, como en una hoja de papel.
 * - El texto se convierte a Windows-1252 para que salgan bien las tildes y
 *   la ñ.
 * - "{nb}" en un texto se reemplaza por el número total de páginas.
 */
final class Pdf
{
    public const A4 = [595.28, 841.89];

    /** Anchos de Helvetica y Helvetica-Bold (milésimas del tamaño), caracteres 32 a 126. */
    private const ANCHOS = [
        false => [278, 278, 355, 556, 556, 889, 667, 191, 333, 333, 389, 584, 278, 333, 278, 278, 556, 556, 556, 556, 556, 556, 556, 556, 556, 556, 278, 278, 584, 584, 584, 556, 1015, 667, 667, 722, 722, 667, 611, 778, 722, 278, 500, 667, 556, 833, 722, 778, 667, 778, 722, 667, 611, 722, 667, 944, 667, 667, 611, 278, 278, 278, 469, 556, 333, 556, 556, 500, 556, 556, 278, 556, 556, 222, 222, 500, 222, 833, 556, 556, 556, 556, 333, 500, 278, 556, 500, 722, 500, 500, 500, 334, 260, 334, 584],
        true  => [278, 333, 474, 556, 556, 889, 722, 238, 333, 333, 389, 584, 278, 333, 278, 278, 556, 556, 556, 556, 556, 556, 556, 556, 556, 556, 333, 333, 584, 584, 584, 611, 975, 722, 722, 722, 722, 667, 611, 778, 722, 278, 556, 722, 611, 833, 722, 778, 667, 778, 722, 667, 611, 722, 667, 944, 667, 667, 611, 333, 278, 333, 584, 556, 333, 556, 611, 556, 611, 556, 333, 611, 611, 278, 278, 556, 278, 889, 611, 611, 611, 611, 389, 556, 333, 611, 556, 778, 556, 556, 500, 389, 280, 389, 584],
    ];

    /** Letras con tilde: miden lo mismo que la letra sin tilde. */
    private const BASE = ['Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U', 'Ü' => 'U', 'Ñ' => 'N',
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n'];

    /** @var list<string> contenido (operadores PDF) de cada página */
    private array $paginas = [];
    private float $ancho;
    private float $alto;
    private bool $negrita = false;
    private float $tamano = 10;
    private string $titulo;

    /** @var (callable(Pdf, int): void)|null */
    private $alIniciarPagina = null;

    public function __construct(string $titulo, bool $horizontal = false)
    {
        [$a, $b] = self::A4;
        [$this->ancho, $this->alto] = $horizontal ? [$b, $a] : [$a, $b];
        $this->titulo = $titulo;
    }

    public function ancho(): float
    {
        return $this->ancho;
    }

    public function alto(): float
    {
        return $this->alto;
    }

    /** Función que dibuja el encabezado/pie de cada página nueva. */
    public function alIniciarPagina(callable $fn): void
    {
        $this->alIniciarPagina = $fn;
    }

    public function agregarPagina(): void
    {
        $this->paginas[] = '';
        if ($this->alIniciarPagina !== null) {
            // El encabezado no debe cambiar la fuente ni los colores del contenido
            [$negrita, $tamano] = [$this->negrita, $this->tamano];
            ($this->alIniciarPagina)($this, count($this->paginas));
            [$this->negrita, $this->tamano] = [$negrita, $tamano];
            $this->escribir('0 g 0 G 0.5 w');
        }
    }

    public function numeroPaginas(): int
    {
        return count($this->paginas);
    }

    public function fuente(bool $negrita, float $tamano): void
    {
        $this->negrita = $negrita;
        $this->tamano = $tamano;
    }

    /** @param array{0: int, 1: int, 2: int} $rgb  de 0 a 255 */
    public function colorTexto(array $rgb): void
    {
        $this->escribir(sprintf('%.3F %.3F %.3F rg', $rgb[0] / 255, $rgb[1] / 255, $rgb[2] / 255));
    }

    /** @param array{0: int, 1: int, 2: int} $rgb */
    public function colorRelleno(array $rgb): void
    {
        $this->colorTexto($rgb);
    }

    /** @param array{0: int, 1: int, 2: int} $rgb */
    public function colorLinea(array $rgb, float $grosor = 0.5): void
    {
        $this->escribir(sprintf('%.3F %.3F %.3F RG %.2F w', $rgb[0] / 255, $rgb[1] / 255, $rgb[2] / 255, $grosor));
    }

    /** Escribe una línea de texto; $y es la línea base medida desde arriba. */
    public function texto(float $x, float $y, string $texto): void
    {
        $this->escribir(sprintf(
            'BT /%s %.2F Tf %.2F %.2F Td (%s) Tj ET',
            $this->negrita ? 'F2' : 'F1',
            $this->tamano,
            $x,
            $this->alto - $y,
            self::escapar(self::aWinAnsi($texto))
        ));
    }

    /** Texto alineado a la derecha de $xDerecha. */
    public function textoDerecha(float $xDerecha, float $y, string $texto): void
    {
        $this->texto($xDerecha - $this->medir($texto), $y, $texto);
    }

    public function textoCentrado(float $xCentro, float $y, string $texto): void
    {
        $this->texto($xCentro - $this->medir($texto) / 2, $y, $texto);
    }

    public function linea(float $x1, float $y1, float $x2, float $y2): void
    {
        $this->escribir(sprintf('%.2F %.2F m %.2F %.2F l S', $x1, $this->alto - $y1, $x2, $this->alto - $y2));
    }

    /** Rectángulo; $modo: 'S' borde, 'F' relleno, 'B' ambos. */
    public function rect(float $x, float $y, float $w, float $h, string $modo = 'S'): void
    {
        $this->escribir(sprintf('%.2F %.2F %.2F %.2F re %s', $x, $this->alto - $y - $h, $w, $h, $modo));
    }

    /** Ancho del texto en puntos con la fuente actual. */
    public function medir(string $texto): float
    {
        $anchos = self::ANCHOS[$this->negrita];
        $total = 0;
        foreach (mb_str_split($texto) as $c) {
            $c = self::BASE[$c] ?? $c;
            $o = strlen($c) === 1 ? ord($c) : 0;
            $total += ($o >= 32 && $o <= 126) ? $anchos[$o - 32] : 556;
        }

        return $total * $this->tamano / 1000;
    }

    /**
     * Parte un texto en renglones que caben en $ancho.
     *
     * @return list<string>
     */
    public function partir(string $texto, float $ancho): array
    {
        $renglones = [];
        foreach (preg_split('/\R/u', $texto) ?: [''] as $parrafo) {
            $actual = '';
            foreach (preg_split('/\s+/u', trim($parrafo)) ?: [] as $palabra) {
                $prueba = $actual === '' ? $palabra : $actual . ' ' . $palabra;
                if ($actual !== '' && $this->medir($prueba) > $ancho) {
                    $renglones[] = $actual;
                    $actual = $palabra;
                } else {
                    $actual = $prueba;
                }
                // Palabra más larga que el ancho: se corta
                while ($this->medir($actual) > $ancho && mb_strlen($actual) > 1) {
                    $corte = mb_strlen($actual) - 1;
                    while ($corte > 1 && $this->medir(mb_substr($actual, 0, $corte)) > $ancho) {
                        $corte--;
                    }
                    $renglones[] = mb_substr($actual, 0, $corte);
                    $actual = mb_substr($actual, $corte);
                }
            }
            $renglones[] = $actual;
        }

        return $renglones;
    }

    /** Escribe un texto con saltos de línea automáticos; devuelve la altura usada. */
    public function parrafo(float $x, float $y, float $ancho, string $texto, float $interlineado = 1.25): float
    {
        $alto = $this->tamano * $interlineado;
        foreach ($this->partir($texto, $ancho) as $i => $renglon) {
            $this->texto($x, $y + $i * $alto, $renglon);
        }

        return count($this->partir($texto, $ancho)) * $alto;
    }

    /** Documento PDF completo, listo para enviar al navegador. */
    public function generar(): string
    {
        if ($this->paginas === []) {
            $this->agregarPagina();
        }

        $objetos = [];
        $n = count($this->paginas);
        // 1 catálogo, 2 árbol de páginas, 3 y 4 fuentes, 5 información, luego página + contenido
        $objetos[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $hijos = [];
        foreach ($this->paginas as $i => $contenido) {
            $pag = 6 + $i * 2;
            $hijos[] = "{$pag} 0 R";
            $contenido = str_replace('{nb}', (string) $n, $contenido);
            $comprimido = function_exists('gzcompress');
            $datos = $comprimido ? gzcompress($contenido) : $contenido;
            $objetos[$pag] = sprintf(
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2F %.2F] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents %d 0 R >>',
                $this->ancho,
                $this->alto,
                $pag + 1
            );
            $objetos[$pag + 1] = '<< /Length ' . strlen($datos) . ($comprimido ? ' /Filter /FlateDecode' : '') . " >>\nstream\n" . $datos . "\nendstream";
        }
        $objetos[2] = '<< /Type /Pages /Kids [' . implode(' ', $hijos) . "] /Count {$n} >>";
        $objetos[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objetos[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';
        $objetos[5] = sprintf(
            '<< /Title (%s) /Producer (Encuestas Cali) /CreationDate (D:%s) >>',
            self::escapar(self::aWinAnsi($this->titulo)),
            date('YmdHis')
        );
        ksort($objetos);

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $posiciones = [];
        foreach ($objetos as $num => $obj) {
            $posiciones[$num] = strlen($pdf);
            $pdf .= "{$num} 0 obj\n{$obj}\nendobj\n";
        }
        $xref = strlen($pdf);
        $total = count($objetos) + 1;
        $pdf .= "xref\n0 {$total}\n0000000000 65535 f \n";
        foreach ($posiciones as $pos) {
            $pdf .= sprintf("%010d 00000 n \n", $pos);
        }
        $pdf .= "trailer\n<< /Size {$total} /Root 1 0 R /Info 5 0 R >>\nstartxref\n{$xref}\n%%EOF\n";

        return $pdf;
    }

    /** Envía el PDF al navegador para verlo o descargarlo. */
    public function enviar(string $nombreArchivo): void
    {
        $pdf = $this->generar();
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . preg_replace('/[^A-Za-z0-9._-]/', '_', $nombreArchivo) . '"');
        header('Content-Length: ' . strlen($pdf));
        header('Cache-Control: private, no-store');
        echo $pdf;
    }

    private function escribir(string $operador): void
    {
        if ($this->paginas === []) {
            $this->agregarPagina();
        }
        $this->paginas[array_key_last($this->paginas)] .= $operador . "\n";
    }

    private static function aWinAnsi(string $texto): string
    {
        $convertido = @iconv('UTF-8', 'Windows-1252//TRANSLIT', $texto);

        return $convertido === false ? (string) preg_replace('/[^\x20-\x7E]/', '?', $texto) : $convertido;
    }

    private static function escapar(string $texto): string
    {
        return strtr($texto, ['\\' => '\\\\', '(' => '\\(', ')' => '\\)', "\r" => '', "\n" => ' ']);
    }
}
