<?php

declare(strict_types=1);

/**
 * Genera database/demo.sql: datos de DEMOSTRACIÓN para la sustentación.
 *
 *   - 6 usuarios de ventanilla más, uno por cada punto de atención que no
 *     tenía (así todos los puntos radican solicitudes).
 *   - 84 solicitudes de los últimos 18 días, en los 8 puntos, urbanas y
 *     rurales, con estados pendiente, lista y rechazada.
 *   - 2 hojas de ruta ya entregadas (una urbana y una rural), para que el
 *     dashboard y los informes tengan datos. Las demás listas quedan libres
 *     para generar hojas en la demostración.
 *
 * Las fechas son relativas al día en que se crea la base (CURDATE()), para
 * que la bitácora y el dashboard siempre muestren datos recientes.
 * Los datos son inventados. Para no cargarlos, quitar la línea de
 * 04-demo.sql en docker-compose.yml.
 *
 * Uso:  php database/tools/generar_demo.php > database/demo.sql
 */

$base = __DIR__ . '/../fuentes/';

/** @return list<array<string, string>> */
function leer(string $ruta): array
{
    $f = fopen($ruta, 'r');
    $cab = fgetcsv($f, null, ',', '"', '');
    $filas = [];
    while (($r = fgetcsv($f, null, ',', '"', '')) !== false) {
        $filas[] = array_combine($cab, $r);
    }
    fclose($f);

    return $filas;
}

function q(string $v): string
{
    return "'" . str_replace("'", "''", $v) . "'";
}

mt_srand(2026);

$urbanos = [];
foreach (leer($base . 'barrios_urbanos.csv') as $b) {
    $urbanos[(int) preg_replace('/\D/', '', $b['comuna'])][] = $b['codigo'];
}
$rurales = array_column(leer($base . 'veredas_rurales.csv'), 'codigo');

// Puntos de atención: número de comuna => [lat, lon, correo de la ventanilla]
$puntos = [
    1  => [3.460000, -76.564000, 'ventanilla.c1@encuestas.test'],
    6  => [3.488000, -76.505000, 'ventanilla.c6@encuestas.test'],
    7  => [3.472000, -76.487000, 'ventanilla.c7@encuestas.test'],
    13 => [3.429000, -76.492000, 'ventanilla.c13@encuestas.test'],
    14 => [3.422000, -76.476000, 'ventanilla.c14@encuestas.test'],
    17 => [3.385000, -76.531000, 'ventanilla@encuestas.test'],
    20 => [3.428000, -76.556000, 'ventanilla.c20@encuestas.test'],
    21 => [3.408000, -76.471000, 'ventanilla.c21@encuestas.test'],
];

$nombres   = ['Luz Mery', 'Carlos', 'Yolanda', 'Andrés', 'María Fernanda', 'Jhon Fredy', 'Ana Lucía', 'Wilson', 'Leidy', 'Héctor', 'Paola', 'Julián'];
$apellidos = ['Ocampo', 'Rentería', 'Gómez Valencia', 'Mosquera', 'Castillo', 'Arboleda', 'Muñoz', 'Caicedo', 'Riascos', 'Londoño', 'Angulo', 'Peña'];
$vias      = ['Calle', 'Carrera', 'Diagonal', 'Transversal'];
$motivos   = ['Dirección inexistente según la llamada de verificación', 'El solicitante desistió de la encuesta', 'Solicitud duplicada en otro punto'];

$sql = [
    '-- =====================================================================',
    '-- DATOS DE DEMOSTRACIÓN (inventados). Generado por',
    '-- database/tools/generar_demo.php. No usar en producción.',
    '-- =====================================================================',
    'SET NAMES utf8mb4;',
    'USE encuestas_cali;',
    '',
    "SET @hash = '\$2y\$10\$yM7h.BKuVGYsecQmO6IXrO2jLPo8OhTC1/HVbq6TnjbU28tK/kIrq';",
    '',
    '-- Una ventanilla por cada punto que no tenía (contraseña Cali2026*)',
];

$doc = 1000000100;
foreach ([6, 7, 13, 14, 20, 21] as $c) {
    $sql[] = sprintf(
        "INSERT INTO usuarios (documento, nombres, apellidos, correo, password_hash, perfil_id, punto_atencion_id)\n"
        . "SELECT %s, 'Ventanilla', %s, %s, @hash,\n"
        . "       (SELECT id FROM perfiles WHERE nombre = 'ventanilla'),\n"
        . "       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = %d);",
        q((string) $doc++),
        q("Comuna {$c}"),
        q($puntos[$c][2]),
        $c
    );
}

$sql[] = '';
$sql[] = '-- 84 solicitudes de los últimos 18 días';

$numeros = array_keys($puntos);
$listas = [];
for ($n = 1; $n <= 84; $n++) {
    $comunaPunto = $numeros[$n % 8];
    [$plat, $plon, $correo] = $puntos[$comunaPunto];
    $rural  = $n % 7 === 0;
    $dias   = $n % 18;                       // hace cuántos días se radicó
    $minuto = 8 * 60 + ($n * 37) % (9 * 60); // entre 8:00 a. m. y 5:00 p. m.

    if ($rural) {
        $barrio = $rurales[($n * 13) % count($rurales)];
        $lat = $n % 2 === 0 ? null : round(3.43 + (mt_rand(-80, 80) / 1000), 6);
        $lon = $lat === null ? null : round(-76.62 + (mt_rand(-60, 60) / 1000), 6);
    } else {
        $lista  = $urbanos[$comunaPunto];
        $barrio = $lista[($n * 7) % count($lista)];
        $sinUbicacion = $n % 9 === 0;
        $lat = $sinUbicacion ? null : round($plat + mt_rand(-120, 120) / 10000, 6);
        $lon = $sinUbicacion ? null : round($plon + mt_rand(-120, 120) / 10000, 6);
    }

    if ($n % 11 === 0) {
        $estado = 'rechazada';
    } elseif ($dias >= 3) {
        $estado = 'lista';
    } else {
        $estado = 'pendiente';
    }
    if ($estado === 'lista') {
        $listas[] = ['doc' => (string) (30000000 + $n * 7), 'dias' => $dias, 'rural' => $rural,
                     'grupo' => $rural ? $barrio : sprintf('%02d', $comunaPunto), 'barrio' => $barrio];
    }
    $motivo = $estado === 'rechazada' ? q($motivos[$n % count($motivos)]) : 'NULL';

    $fecha    = "CURDATE() - INTERVAL {$dias} DAY + INTERVAL {$minuto} MINUTE";
    $revisado = $estado === 'pendiente' ? 'NULL' : 'CURDATE() - INTERVAL ' . max(0, $dias - 1) . ' DAY + INTERVAL 840 MINUTE';
    $revisor  = $estado === 'pendiente' ? 'NULL' : "(SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test')";

    $sql[] = sprintf(
        "INSERT INTO solicitudes (nombres, apellidos, documento, celular, direccion, barrio_id, latitud, longitud, punto_atencion_id, usuario_id, fecha_radicacion, estado, motivo_rechazo, revisado_por, revisado_en)\n"
        . "SELECT %s, %s, %s, %s, %s,\n"
        . "       (SELECT id FROM barrios WHERE codigo = %s LIMIT 1), %s, %s,\n"
        . "       (SELECT p.id FROM puntos_atencion p JOIN comunas_corregimientos c ON c.id = p.comuna_id WHERE c.numero = %d),\n"
        . "       (SELECT id FROM usuarios WHERE correo = %s),\n"
        . "       %s, %s, %s, %s, %s;",
        q($nombres[$n % count($nombres)]),
        q($apellidos[($n * 5) % count($apellidos)]),
        q((string) (30000000 + $n * 7)),
        q('3' . str_pad((string) ((100000000 + $n * 7919) % 1000000000), 9, '0', STR_PAD_LEFT)),
        q(sprintf('%s %d # %d-%d', $vias[$n % 4], ($n * 3) % 90 + 1, ($n * 7) % 80 + 1, ($n * 11) % 90 + 10)),
        q($barrio),
        $lat === null ? 'NULL' : number_format($lat, 6, '.', ''),
        $lon === null ? 'NULL' : number_format($lon, 6, '.', ''),
        $comunaPunto,
        q($correo),
        $fecha,
        q($estado),
        $motivo,
        $revisor,
        $revisado
    );
}

// Hojas de ruta ya entregadas: [encuestador, rural?, días mínimos desde la radicación,
// hace cuántos días se entregó, correo de la ventanilla que la entregó]
$hojas = [
    ['encuestador@encuestas.test', false, 10, 3, 'ventanilla@encuestas.test'],
    ['encuestador.rural@encuestas.test', true, 4, 1, 'ventanilla.c1@encuestas.test'],
];
$sql[] = '';
$sql[] = '-- 2 hojas de ruta ya entregadas (R6, R7)';
foreach ($hojas as [$encuestador, $rural, $minDias, $hace, $ventanilla]) {
    $elegidas = array_values(array_filter($listas, static fn (array $l): bool => $l['rural'] === $rural && $l['dias'] >= $minDias));
    usort($elegidas, static fn (array $a, array $b): int => $b['dias'] <=> $a['dias']);     // más urgentes
    $elegidas = array_slice($elegidas, 0, 20);
    usort($elegidas, static fn (array $a, array $b): int => [$a['grupo'], $a['barrio']] <=> [$b['grupo'], $b['barrio']]); // recorrido

    $sql[] = sprintf(
        "INSERT INTO hojas_ruta (codigo, encuestador_id, enrutador_id, punto_entrega_id, zona, fecha_generacion, fecha_entrega, estado, entregada_por, entregada_en)\n"
        . "SELECT CONCAT('HR-', DATE_FORMAT(CURDATE() - INTERVAL %d DAY, '%%Y%%m%%d'), '-01'),\n"
        . "       (SELECT id FROM usuarios WHERE correo = %s),\n"
        . "       (SELECT id FROM usuarios WHERE correo = 'enrutador@encuestas.test'),\n"
        . "       (SELECT punto_atencion_id FROM usuarios WHERE correo = %s),\n"
        . "       %s, CURDATE() - INTERVAL %d DAY + INTERVAL 960 MINUTE, CURDATE() - INTERVAL %d DAY,\n"
        . "       'entregada', (SELECT id FROM usuarios WHERE correo = %s), CURDATE() - INTERVAL %d DAY + INTERVAL 450 MINUTE;",
        $hace, q($encuestador), q($ventanilla), q($rural ? 'rural' : 'urbana'), $hace + 1, $hace, q($ventanilla), $hace
    );
    foreach ($elegidas as $i => $l) {
        $sql[] = sprintf(
            "INSERT INTO hoja_ruta_solicitudes (hoja_ruta_id, solicitud_id, orden) SELECT (SELECT MAX(id) FROM hojas_ruta), (SELECT id FROM solicitudes WHERE documento = %s), %d;",
            q($l['doc']),
            $i + 1
        );
    }
}

echo implode("\n", $sql), "\n";
