<?php
/** @var \App\Models\Reglas\RangoFechas $rango */
/** @var list<array{id: int, nombre: string}> $puntos */
/** @var ?int $puntoId */
/** @var array<string, mixed> $ind */
$accion = '/informes';
$pdfUrl = '/informes/solicitudes.pdf?' . http_build_query(array_filter([
    'desde' => $rango->desde->format('Y-m-d'),
    'hasta' => $rango->hasta->format('Y-m-d'),
    'punto' => $puntoId,
]));
?>
<div class="mb-3">
    <h1 class="h3 mb-0">Informes</h1>
    <p class="text-secondary mb-0">Informe de solicitudes en PDF por periodo de radicación y punto de atención.</p>
</div>

<div class="card app-card mb-4">
    <div class="card-body">
        <?php require __DIR__ . '/../partials/filtro_rango.php'; ?>
    </div>
</div>

<div class="card app-card">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <h2 class="h5 mb-1">Informe de solicitudes de encuesta</h2>
                <p class="text-secondary mb-3"><?= e($rango->texto()) ?> · <?= $ind['total'] ?> solicitudes radicadas</p>
            </div>
            <a class="btn btn-primary" href="<?= e($pdfUrl) ?>" target="_blank" rel="noopener">Descargar PDF</a>
        </div>
        <p class="mb-2">El PDF incluye:</p>
        <ol class="mb-3">
            <li>Resumen: radicadas, pendientes, listas, rechazadas, en hoja de ruta, vencidas sin hoja y cumplimiento.</li>
            <li>Solicitudes por punto de atención, con una barra por estado.</li>
            <li>Hojas de ruta por encuestador: hojas, solicitudes y entregadas.</li>
            <li>Detalle de cada solicitud del periodo.</li>
        </ol>
        <div class="d-flex flex-wrap gap-4 small text-secondary">
            <span>Pendientes: <strong class="text-body"><?= $ind['porEstado']['pendiente'] ?></strong></span>
            <span>Listas: <strong class="text-body"><?= $ind['porEstado']['lista'] ?></strong></span>
            <span>Rechazadas: <strong class="text-body"><?= $ind['porEstado']['rechazada'] ?></strong></span>
            <span>En hoja de ruta: <strong class="text-body"><?= $ind['enHoja'] ?></strong></span>
            <span>Vencidas sin hoja: <strong class="text-body"><?= $ind['vencidasSinHoja'] ?></strong></span>
        </div>
    </div>
</div>
