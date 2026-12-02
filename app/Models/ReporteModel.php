<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

/**
 * Consultas para el informe en PDF (R8) y el dashboard (R9).
 * Solo trae las filas; los totales los calcula Reglas\Indicadores.
 */
final class ReporteModel
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }

    /**
     * Solicitudes radicadas en [desde, hasta), con su punto, zona y hoja de ruta.
     *
     * @return list<array<string, mixed>>
     */
    public function solicitudes(string $desde, string $hasta, ?int $puntoId = null): array
    {
        $sql = "SELECT s.id, s.nombres, s.apellidos, s.documento, s.fecha_radicacion, s.fecha_limite,
                       s.estado, s.latitud, s.punto_atencion_id, pa.nombre AS punto,
                       c.tipo, c.nombre AS comuna, b.nombre AS barrio,
                       h.id AS hoja_id, h.codigo AS hoja_codigo, h.fecha_entrega AS hoja_fecha_entrega,
                       e.nombres AS encuestador_nombres, e.apellidos AS encuestador_apellidos
                  FROM solicitudes s
                  JOIN barrios b                ON b.id = s.barrio_id
                  JOIN comunas_corregimientos c ON c.id = b.comuna_corregimiento_id
                  JOIN puntos_atencion pa       ON pa.id = s.punto_atencion_id
             LEFT JOIN hoja_ruta_solicitudes hrs ON hrs.solicitud_id = s.id
             LEFT JOIN hojas_ruta h             ON h.id = hrs.hoja_ruta_id
             LEFT JOIN usuarios e               ON e.id = h.encuestador_id
                 WHERE s.fecha_radicacion >= :desde AND s.fecha_radicacion < :hasta"
            . ($puntoId !== null ? ' AND s.punto_atencion_id = :punto' : '')
            . ' ORDER BY s.fecha_radicacion, s.id';

        $params = ['desde' => $desde, 'hasta' => $hasta];
        if ($puntoId !== null) {
            $params['punto'] = $puntoId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}
