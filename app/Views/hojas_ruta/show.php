<?php
/** @var array<string, mixed> $hoja */
/** @var list<array<string, mixed>> $plan */
/** @var array<string, mixed> $resumen */
/** @var list<array<string, mixed>> $marcadores */
/** @var string $perfil */
/** @var array<string, float> $mapa */
$volver = match ($perfil) {
    'encuestador' => ['/mis-hojas', 'Mis hojas de ruta'],
    'ventanilla'  => ['/entregas', 'Entrega de hojas'],
    default       => ['/hojas-ruta', 'Hojas de ruta'],
};
$leyendaOrden = true;
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= e($volver[0]) ?>"><?= e($volver[1]) ?></a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= e($hoja['codigo']) ?></li>
    </ol>
</nav>

<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
    <div>
        <h1 class="h3 mb-1">Hoja de ruta <?= e($hoja['codigo']) ?></h1>
        <p class="text-secondary mb-0">
            Encuestador: <strong><?= e($hoja['encuestador_nombres'] . ' ' . $hoja['encuestador_apellidos']) ?></strong>
            · Zona <?= e($hoja['zona']) ?>
            · Entrega: <strong><?= e(date('d/m/Y', strtotime((string) $hoja['fecha_entrega']))) ?></strong> en <?= e($hoja['punto']) ?>
        </p>
        <p class="small text-secondary mb-0">
            Generada por <?= e($hoja['enrutador_nombres'] . ' ' . $hoja['enrutador_apellidos']) ?>
            el <?= e(date('d/m/Y H:i', strtotime((string) $hoja['fecha_generacion']))) ?> ·
            <?php if ($hoja['estado'] === 'entregada'): ?>
                <span class="badge text-bg-success">Entregada</span>
                por <?= e($hoja['entregada_por_nombres'] . ' ' . $hoja['entregada_por_apellidos']) ?>
                el <?= e(date('d/m/Y H:i', strtotime((string) $hoja['entregada_en']))) ?>
            <?php else: ?>
                <span class="badge text-bg-secondary">Por entregar</span>
            <?php endif; ?>
        </p>
    </div>
    <a class="btn btn-primary" href="/hojas-ruta/<?= (int) $hoja['id'] ?>/pdf" target="_blank" rel="noopener">Descargar PDF</a>
</div>

<?php require __DIR__ . '/_resumen.php'; ?>

<div class="card app-card mb-4">
    <div class="card-body">
        <h2 class="h6 mb-3">Recorrido (<?= count($marcadores) ?> de <?= count($plan) ?> georreferenciadas)</h2>
        <div id="mapa-hoja" class="app-mapa"></div>
        <?php require __DIR__ . '/../partials/leyenda_mapa.php'; ?>
    </div>
</div>

<div class="card app-card"><?php require __DIR__ . '/_tabla_plan.php'; ?></div>

<script>
MapaCali.vista({
    contenedor: 'mapa-hoja',
    config: <?= json_encode($mapa, JSON_THROW_ON_ERROR) ?>,
    marcadores: <?= json_encode($marcadores, JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) ?>,
    numerados: true
});
</script>
