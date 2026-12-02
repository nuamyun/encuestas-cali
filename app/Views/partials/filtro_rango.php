<?php
/** Filtro de fechas y punto (dashboard e informes). @var \App\Models\Reglas\RangoFechas $rango @var list<array{id: int, nombre: string}> $puntos @var ?int $puntoId @var string $accion */
?>
<form method="get" action="<?= e($accion) ?>" class="d-flex flex-wrap gap-2 align-items-end">
    <div>
        <label for="desde" class="form-label small mb-1">Radicadas desde</label>
        <input type="date" class="form-control form-control-sm" id="desde" name="desde" value="<?= e($rango->desde->format('Y-m-d')) ?>" max="<?= e(date('Y-m-d')) ?>">
    </div>
    <div>
        <label for="hasta" class="form-label small mb-1">hasta</label>
        <input type="date" class="form-control form-control-sm" id="hasta" name="hasta" value="<?= e($rango->hasta->format('Y-m-d')) ?>" max="<?= e(date('Y-m-d')) ?>">
    </div>
    <div>
        <label for="punto" class="form-label small mb-1">Punto de atención</label>
        <select class="form-select form-select-sm" id="punto" name="punto">
            <option value="">Todos los puntos</option>
            <?php foreach ($puntos as $p): ?>
                <option value="<?= (int) $p['id'] ?>"<?= $puntoId === (int) $p['id'] ? ' selected' : '' ?>><?= e($p['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-sm btn-primary">Consultar</button>
</form>
<?php if ($rango->error): ?>
    <div class="alert alert-warning py-2 mt-2 mb-0 small"><?= e($rango->error) ?></div>
<?php endif; ?>
