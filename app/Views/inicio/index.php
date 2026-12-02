<?php
/** @var array{nombres: string, perfil: string, punto_nombre: ?string} $usuario */
/** @var list<array{titulo: string, ruta: string, descripcion: string}> $modulos */
/** @var array<string, float> $mapa */
/** @var list<array<string, mixed>> $puntosMapa */
?>
<div class="mb-4">
    <h1 class="h3 mb-1">Hola, <?= e($usuario['nombres']) ?></h1>
    <p class="text-secondary mb-0">
        Perfil: <strong><?= e($usuario['perfil']) ?></strong>
        <?php if ($usuario['punto_nombre']): ?>
            · Punto de atención: <strong><?= e($usuario['punto_nombre']) ?></strong>
        <?php endif; ?>
    </p>
</div>

<?php if ($modulos === []): ?>
    <div class="alert alert-info">Tu perfil todavía no tiene módulos habilitados en esta etapa del sistema.</div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($modulos as $modulo): ?>
            <div class="col-sm-6 col-lg-4">
                <a class="card app-card app-card-link h-100" href="<?= e($modulo['ruta']) ?>">
                    <div class="card-body">
                        <h2 class="h5"><?= e($modulo['titulo']) ?></h2>
                        <p class="text-secondary mb-0"><?= e($modulo['descripcion']) ?></p>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="card app-card mt-4">
    <div class="card-body">
        <h2 class="h6 mb-1">Puntos de atención</h2>
        <p class="small text-secondary">La oficina principal y los 7 puntos de atención de la empresa en Cali.</p>
        <div id="mapa-puntos" class="app-mapa"></div>
        <?php require __DIR__ . '/../partials/leyenda_mapa.php'; ?>
        <ul class="list-inline small text-secondary mt-2 mb-0">
            <?php foreach ($puntosMapa as $p): ?>
                <li class="list-inline-item"><?= e($p['nombre']) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<script>
MapaCali.vista({ contenedor: 'mapa-puntos', config: <?= json_encode($mapa, JSON_THROW_ON_ERROR) ?> });
</script>
