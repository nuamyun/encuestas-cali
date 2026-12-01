<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Models\Reglas\HojaRutaPlanificador;
use DateTimeImmutable;
use PDO;
use Throwable;

/**
 * R6 y R7: consultas de las tablas hojas_ruta y hoja_ruta_solicitudes.
 */
final class HojaRutaModel
{
    /** Datos de cada solicitud que necesita una hoja de ruta. */
    private const SOLICITUD = "
        SELECT s.id, s.nombres, s.apellidos, s.documento, s.celular, s.direccion,
               s.latitud, s.longitud, s.fecha_radicacion, s.fecha_limite,
               b.nombre AS barrio, c.id AS comuna_corregimiento_id, c.tipo,
               c.numero, c.nombre AS comuna, pa.nombre AS punto
          FROM solicitudes s
          JOIN barrios b                ON b.id = s.barrio_id
          JOIN comunas_corregimientos c ON c.id = b.comuna_corregimiento_id
          JOIN puntos_atencion pa       ON pa.id = s.punto_atencion_id";

    /** Cabecera de la hoja con los nombres de las personas y del punto. */
    private const HOJA = "
        SELECT h.id, h.codigo, h.zona, h.fecha_generacion, h.fecha_entrega, h.estado,
               h.entregada_en, h.encuestador_id, h.enrutador_id, h.punto_entrega_id,
               e.nombres AS encuestador_nombres, e.apellidos AS encuestador_apellidos,
               e.documento AS encuestador_documento,
               r.nombres AS enrutador_nombres, r.apellidos AS enrutador_apellidos,
               v.nombres AS entregada_por_nombres, v.apellidos AS entregada_por_apellidos,
               pa.nombre AS punto,
               (SELECT COUNT(*) FROM hoja_ruta_solicitudes x WHERE x.hoja_ruta_id = h.id) AS total
          FROM hojas_ruta h
          JOIN usuarios e        ON e.id = h.encuestador_id
          JOIN usuarios r        ON r.id = h.enrutador_id
          JOIN puntos_atencion pa ON pa.id = h.punto_entrega_id
     LEFT JOIN usuarios v        ON v.id = h.entregada_por";

    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }

    /**
     * Solicitudes que pueden ir a una hoja: listas, sin hoja asignada y de la
     * zona pedida (urbana = comunas, rural = corregimientos).
     *
     * @return list<array<string, mixed>>
     */
    public function candidatas(string $zona, ?int $divisionId = null): array
    {
        $sql = self::SOLICITUD . "
             LEFT JOIN hoja_ruta_solicitudes hrs ON hrs.solicitud_id = s.id
                 WHERE s.estado = 'lista' AND hrs.solicitud_id IS NULL AND c.tipo = :tipo"
            . ($divisionId !== null ? ' AND c.id = :division' : '')
            . ' ORDER BY s.fecha_limite, s.id';

        $params = ['tipo' => $zona === 'rural' ? 'corregimiento' : 'comuna'];
        if ($divisionId !== null) {
            $params['division'] = $divisionId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Cuántas solicitudes listas sin hoja hay en cada comuna/corregimiento,
     * con la fecha límite más cercana. Orienta al enrutador en el formulario.
     *
     * @return list<array{id: int, tipo: string, numero: ?int, nombre: string, cantidad: int, proxima: string}>
     */
    public function disponiblesPorDivision(): array
    {
        return $this->db->query(
            "SELECT c.id, c.tipo, c.numero, c.nombre, COUNT(*) AS cantidad, MIN(s.fecha_limite) AS proxima
               FROM solicitudes s
               JOIN barrios b                ON b.id = s.barrio_id
               JOIN comunas_corregimientos c ON c.id = b.comuna_corregimiento_id
          LEFT JOIN hoja_ruta_solicitudes hrs ON hrs.solicitud_id = s.id
              WHERE s.estado = 'lista' AND hrs.solicitud_id IS NULL
           GROUP BY c.id, c.tipo, c.numero, c.nombre
           ORDER BY MIN(s.fecha_limite), c.id"
        )->fetchAll();
    }

    public function encuestadorTieneHoja(int $encuestadorId, string $fechaEntrega): bool
    {
        $stmt = $this->db->prepare(
            'SELECT 1 FROM hojas_ruta WHERE encuestador_id = :e AND fecha_entrega = :f'
        );
        $stmt->execute(['e' => $encuestadorId, 'f' => $fechaEntrega]);

        return $stmt->fetchColumn() !== false;
    }

    /**
     * Guarda la hoja y sus solicitudes en una sola transacción: o se guarda
     * todo o nada. Si otra persona asignó una de las solicitudes un instante
     * antes, la llave única de hoja_ruta_solicitudes lo impide y se deshace.
     *
     * @param array{encuestador_id: int, enrutador_id: int, punto_entrega_id: int, zona: string, fecha_entrega: string} $hoja
     * @param list<int> $solicitudIds  en el orden de visita
     * @return array{id: int, codigo: string}
     */
    public function crear(array $hoja, array $solicitudIds): array
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare('SELECT COUNT(*) FROM hojas_ruta WHERE fecha_entrega = :f');
            $stmt->execute(['f' => $hoja['fecha_entrega']]);
            $codigo = HojaRutaPlanificador::codigo(
                new DateTimeImmutable($hoja['fecha_entrega']),
                (int) $stmt->fetchColumn() + 1
            );

            $this->db->prepare(
                'INSERT INTO hojas_ruta (codigo, encuestador_id, enrutador_id, punto_entrega_id, zona, fecha_entrega)
                 VALUES (:codigo, :encuestador, :enrutador, :punto, :zona, :fecha)'
            )->execute([
                'codigo'      => $codigo,
                'encuestador' => $hoja['encuestador_id'],
                'enrutador'   => $hoja['enrutador_id'],
                'punto'       => $hoja['punto_entrega_id'],
                'zona'        => $hoja['zona'],
                'fecha'       => $hoja['fecha_entrega'],
            ]);
            $id = (int) $this->db->lastInsertId();

            $insertar = $this->db->prepare(
                'INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) VALUES (:hoja, :solicitud, :orden)'
            );
            foreach (array_values($solicitudIds) as $i => $solicitudId) {
                $insertar->execute(['hoja' => $id, 'solicitud' => $solicitudId, 'orden' => $i + 1]);
            }

            // Ninguna pudo cambiar de estado mientras tanto
            $marcas = implode(',', array_fill(0, count($solicitudIds), '?'));
            $listas = $this->db->prepare("SELECT COUNT(*) FROM solicitudes WHERE estado = 'lista' AND id IN ({$marcas})");
            $listas->execute(array_values($solicitudIds));
            if ((int) $listas->fetchColumn() !== count($solicitudIds)) {
                throw new \RuntimeException('Una de las solicitudes ya no está lista.');
            }

            $this->db->commit();

            return ['id' => $id, 'codigo' => $codigo];
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(self::HOJA . ' WHERE h.id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    /**
     * Hojas de ruta con filtros opcionales, las de entrega más reciente primero.
     *
     * @param array{desde?: ?string, hasta?: ?string, encuestador?: ?int, punto?: ?int} $filtros
     * @return list<array<string, mixed>>
     */
    public function listar(array $filtros = [], int $limite = 200): array
    {
        $donde = [];
        $params = [];
        if (!empty($filtros['desde'])) {
            $donde[] = 'h.fecha_entrega >= :desde';
            $params['desde'] = $filtros['desde'];
        }
        if (!empty($filtros['hasta'])) {
            $donde[] = 'h.fecha_entrega <= :hasta';
            $params['hasta'] = $filtros['hasta'];
        }
        if (!empty($filtros['encuestador'])) {
            $donde[] = 'h.encuestador_id = :encuestador';
            $params['encuestador'] = $filtros['encuestador'];
        }
        if (!empty($filtros['punto'])) {
            $donde[] = 'h.punto_entrega_id = :punto';
            $params['punto'] = $filtros['punto'];
        }

        $sql = self::HOJA . ($donde ? ' WHERE ' . implode(' AND ', $donde) : '')
            . ' ORDER BY h.fecha_entrega DESC, h.codigo LIMIT ' . max(1, $limite);

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Solicitudes de una hoja en el orden de visita.
     *
     * @return list<array<string, mixed>>
     */
    public function solicitudes(int $hojaId): array
    {
        $stmt = $this->db->prepare(
            self::SOLICITUD . ' JOIN hoja_ruta_solicitudes hrs ON hrs.solicitud_id = s.id
             WHERE hrs.hoja_ruta_id = :hoja ORDER BY hrs.orden'
        );
        $stmt->execute(['hoja' => $hojaId]);

        return $stmt->fetchAll();
    }

    /**
     * R7: la ventanilla registra que entregó la hoja al encuestador.
     * Devuelve false si ya estaba entregada.
     */
    public function marcarEntregada(int $id, int $ventanillaId): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE hojas_ruta
                SET estado = 'entregada', entregada_por = :usuario, entregada_en = CURRENT_TIMESTAMP
              WHERE id = :id AND estado = 'generada'"
        );
        $stmt->execute(['usuario' => $ventanillaId, 'id' => $id]);

        return $stmt->rowCount() === 1;
    }
}
