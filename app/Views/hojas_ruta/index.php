<?php
/** @var list<array<string, mixed>> $hojas */
/** @var string|null $desde */
/** @var string|null $hasta */
/** @var string $titulo */
/** @var bool $esEnrutador */
$hoy = date('Y-m-d');
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <div>
        <h1 class="h3 mb-0"><?= e($titulo) ?></h1>
        <p class="text-secondary mb-0">
            <?= $esEnrutador
                ? 'Cada hoja tiene hasta 20 solicitudes listas y se entrega al encuestador en el punto de atención elegido.'
                : 'Recoge cada hoja en el punto de atención indicado, en la mañana de la fecha de entrega.' ?>
        </p>
    </div>
    <?php if ($esEnrutador): ?>
        <div class="d-flex flex-wrap gap-2 align-items-end">
            <form method="get" action="/hojas-ruta" class="d-flex flex-wrap gap-2 align-items-end">
                <div>
                    <label for="desde" class="form-label small mb-1">Entrega desde</label>
                    <input type="date" class="form-control form-control-sm" id="desde" name="desde" value="<?= e($desde) ?>">
                </div>
                <div>
                    <label for="hasta" class="form-label small mb-1">hasta</label>
                    <input type="date" class="form-control form-control-sm" id="hasta" name="hasta" value="<?= e($hasta) ?>">
                </div>
                <button type="submit" class="btn btn-sm btn-outline-primary">Filtrar</button>
            </form>
            <a class="btn btn-primary" href="/hojas-ruta/nueva">Nueva hoja de ruta</a>
        </div>
    <?php endif; ?>
</div>

<div class="card app-card">
    <?php if ($hojas === []): ?>
        <div class="card-body text-secondary">No hay hojas de ruta para mostrar.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                <tr>
                    <th>Código</th>
                    <th>Fecha de entrega</th>
                    <?php if ($esEnrutador): ?><th>Encuestador</th><?php endif; ?>
                    <th>Zona</th>
                    <th>Punto de entrega</th>
                    <th class="text-end">Solicitudes</th>
                    <th>Estado</th>
                    <th class="text-end"></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($hojas as $h): ?>
                    <tr>
                        <td class="fw-semibold text-nowrap"><?= e($h['codigo']) ?></td>
                        <td class="text-nowrap">
                            <?= e(date('d/m/Y', strtotime((string) $h['fecha_entrega']))) ?>
                            <?php if ((string) $h['fecha_entrega'] === $hoy): ?><span class="badge text-bg-info ms-1">Hoy</span><?php endif; ?>
                        </td>
                        <?php if ($esEnrutador): ?>
                            <td><?= e($h['encuestador_nombres'] . ' ' . $h['encuestador_apellidos']) ?></td>
                        <?php endif; ?>
                        <td><?= e(ucfirst((string) $h['zona'])) ?></td>
                        <td><?= e($h['punto']) ?></td>
                        <td class="text-end"><?= (int) $h['total'] ?></td>
                        <td>
                            <?php if ($h['estado'] === 'entregada'): ?>
                                <span class="badge text-bg-success">Entregada</span>
                                <div class="small text-secondary"><?= e(date('d/m H:i', strtotime((string) $h['entregada_en']))) ?></div>
                            <?php else: ?>
                                <span class="badge text-bg-secondary">Por entregar</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="/hojas-ruta/<?= (int) $h['id'] ?>">Ver</a>
                            <a class="btn btn-sm btn-outline-secondary" href="/hojas-ruta/<?= (int) $h['id'] ?>/pdf" target="_blank" rel="noopener">PDF</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
