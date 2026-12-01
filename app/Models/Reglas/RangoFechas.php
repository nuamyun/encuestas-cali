<?php

declare(strict_types=1);

namespace App\Models\Reglas;

use DateTimeImmutable;

/**
 * Rango de fechas de los informes (R8) y del dashboard (R9).
 * Ambas fechas se incluyen. Máximo un año, sin fechas futuras.
 */
final class RangoFechas
{
    public const MAX_DIAS = 366;

    private function __construct(
        public readonly DateTimeImmutable $desde,
        public readonly DateTimeImmutable $hasta,
        public readonly ?string $error
    ) {
    }

    /**
     * @param array<string, mixed> $entrada  $_GET con 'desde' y 'hasta' (AAAA-MM-DD)
     */
    public static function desde(array $entrada, DateTimeImmutable $hoy, int $diasPorDefecto = 30): self
    {
        $hoy = $hoy->setTime(0, 0);
        $porDefecto = new self($hoy->modify('-' . ($diasPorDefecto - 1) . ' day'), $hoy, null);

        $desdeTxt = trim((string) ($entrada['desde'] ?? ''));
        $hastaTxt = trim((string) ($entrada['hasta'] ?? ''));
        if ($desdeTxt === '' && $hastaTxt === '') {
            return $porDefecto;
        }

        $desde = self::fecha($desdeTxt);
        $hasta = self::fecha($hastaTxt);
        if ($desde === null || $hasta === null) {
            return new self($porDefecto->desde, $porDefecto->hasta, 'Las fechas no son válidas. Se muestran los últimos ' . $diasPorDefecto . ' días.');
        }
        if ($desde > $hasta) {
            return new self($porDefecto->desde, $porDefecto->hasta, 'La fecha inicial es posterior a la final. Se muestran los últimos ' . $diasPorDefecto . ' días.');
        }
        if ($hasta > $hoy) {
            $hasta = $hoy;
        }
        if ($desde > $hoy || $desde->diff($hasta)->days + 1 > self::MAX_DIAS) {
            return new self($porDefecto->desde, $porDefecto->hasta, 'El rango debe ser de máximo un año y no puede estar en el futuro.');
        }

        return new self($desde, $hasta, null);
    }

    /** Inicio del rango para SQL: 'AAAA-MM-DD 00:00:00'. */
    public function desdeSql(): string
    {
        return $this->desde->format('Y-m-d 00:00:00');
    }

    /** Fin del rango para SQL (excluido): el día siguiente a "hasta" a las 00:00. */
    public function hastaSql(): string
    {
        return $this->hasta->modify('+1 day')->format('Y-m-d 00:00:00');
    }

    public function dias(): int
    {
        return $this->desde->diff($this->hasta)->days + 1;
    }

    public function texto(): string
    {
        return $this->desde->format('d/m/Y') . ' al ' . $this->hasta->format('d/m/Y');
    }

    private static function fecha(string $texto): ?DateTimeImmutable
    {
        $f = DateTimeImmutable::createFromFormat('!Y-m-d', $texto);

        return $f !== false && $f->format('Y-m-d') === $texto ? $f : null;
    }
}
