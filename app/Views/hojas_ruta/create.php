<?php
/** @var array<string, mixed> $entrada */
/** @var array<string, string> $errores */
/** @var list<array<string, mixed>>|null $plan */
/** @var array<string, mixed>|null $resumen */
/** @var string|null $aviso */
/** @var list<array{id: int, nombres: string, apellidos: string}> $encuestadores */
/** @var list<array{id: int, nombre: string}> $puntos */
/** @var list<array{id: int, tipo: string, numero: ?int, nombre: string, cantidad: int, proxima: string}> $disponibles */
/** @var string $hoy */
/** @var string $maxima */
use App\Core\Csrf;
use App\Models\Reglas\HojaRutaPlanificador;

$invalido = static fn (string $campo): string => isset($errores[$campo]) ? ' is-invalid' : '';
$error    = static fn (string $campo): string => isset($errores[$campo])
    ? '<div class="invalid-feedback">' . e($errores[$campo]) . '</div>' : '';
$sel = static fn (string $campo, mixed $valor): string => (string) ($entrada[$campo] ?? '') === (string) $valor ? ' selected' : '';
$zona = (string) ($entrada['zona'] ?? 'urbana');

$totalZona = ['comuna' => 0, 'corregimiento' => 0];
foreach ($disponibles as $d) {
    $totalZona[$d['tipo']] += (int) $d['cantidad'];
}
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/hojas-ruta">Hojas de ruta</a></li>
        <li class="breadcrumb-item active" aria-current="page">Nueva</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card app-card">
            <div class="card-body p-4">
                <h1 class="h4 mb-1">Nueva hoja de ruta</h1>
                <p class="text-secondary">
                    El sistema toma hasta <?= HojaRutaPlanificador::MAX_SOLICITUDES ?> solicitudes <strong>listas</strong>
                    sin hoja, empezando por la fecha límite más cercana, y las ordena por comuna y barrio.
                </p>
                <form method="get" action="/hojas-ruta/nueva" novalidate>
                    <input type="hidden" name="vista" value="1">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="encuestador_id" class="form-label">Encuestador</label>
                            <select class="form-select<?= $invalido('encuestador_id') ?>" id="encuestador_id" name="encuestador_id" required>
                                <option value="">Selecciona…</option>
                                <?php foreach ($encuestadores as $u): ?>
                                    <option value="<?= (int) $u['id'] ?>"<?= $sel('encuestador_id', $u['id']) ?>><?= e($u['nombres'] . ' ' . $u['apellidos']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?= $error('encuestador_id') ?>
                        </div>
                        <div class="col-md-6">
                            <label for="zona" class="form-label">Zona</label>
                            <select class="form-select<?= $invalido('zona') ?>" id="zona" name="zona">
                                <option value="urbana"<?= $sel('zona', 'urbana') ?>>Urbana (comunas) · <?= $totalZona['comuna'] ?> listas</option>
                                <option value="rural"<?= $sel('zona', 'rural') ?>>Rural (corregimientos) · <?= $totalZona['corregimiento'] ?> listas</option>
                            </select>
                            <?= $error('zona') ?>
                            <div class="form-text">Capacidad: <?= HojaRutaPlanificador::CAPACIDAD_DIARIA['urbana'] ?> visitas por día en zona urbana y <?= HojaRutaPlanificador::CAPACIDAD_DIARIA['rural'] ?> en zona rural.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="division_id" class="form-label">Comuna o corregimiento <span class="text-secondary">(opcional)</span></label>
                            <select class="form-select<?= $invalido('division_id') ?>" id="division_id" name="division_id">
                                <option value="">Todas las de la zona</option>
                                <?php foreach ($disponibles as $d): ?>
                                    <option value="<?= (int) $d['id'] ?>" data-tipo="<?= e($d['tipo']) ?>"<?= $sel('division_id', $d['id']) ?>>
                                        <?= e($d['nombre']) ?> · <?= (int) $d['cantidad'] ?> listas · vence <?= e(date('d/m', strtotime((string) $d['proxima']))) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?= $error('division_id') ?>
                        </div>
                        <div class="col-md-6">
                            <label for="punto_entrega_id" class="form-label">Punto de entrega</label>
                            <select class="form-select<?= $invalido('punto_entrega_id') ?>" id="punto_entrega_id" name="punto_entrega_id">
                                <?php foreach ($puntos as $p): ?>
                                    <option value="<?= (int) $p['id'] ?>"<?= $sel('punto_entrega_id', $p['id']) ?>><?= e($p['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?= $error('punto_entrega_id') ?>
                            <div class="form-text">La ventanilla de este punto le entrega la hoja al encuestador.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="fecha_entrega" class="form-label">Fecha de entrega</label>
                            <input type="date" class="form-control<?= $invalido('fecha_entrega') ?>" id="fecha_entrega" name="fecha_entrega"
                                   value="<?= e($entrada['fecha_entrega'] ?? '') ?>" min="<?= e($hoy) ?>" max="<?= e($maxima) ?>">
                            <?= $error('fecha_entrega') ?>
                            <div class="form-text">Por defecto, mañana: la hoja se entrega en la mañana siguiente.</div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-outline-primary mt-4">Ver vista previa</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card app-card h-100">
            <div class="card-body">
                <h2 class="h6">Listas sin hoja de ruta</h2>
                <?php if ($disponibles === []): ?>
                    <p class="text-secondary small mb-0">No hay solicitudes listas pendientes de asignar.</p>
                <?php else: ?>
                    <ul class="list-group list-group-flush small">
                        <?php foreach (array_slice($disponibles, 0, 12) as $d): ?>
                            <li class="list-group-item px-0 d-flex justify-content-between">
                                <span><?= e($d['nombre']) ?> <span class="text-secondary">· vence <?= e(date('d/m', strtotime((string) $d['proxima']))) ?></span></span>
                                <span class="badge app-badge-perfil-claro"><?= (int) $d['cantidad'] ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if ($plan !== null): ?>
    <h2 class="h5 mt-4 mb-3">Vista previa</h2>
    <?php if ($aviso): ?>
        <div class="alert alert-warning"><?= e($aviso) ?></div>
    <?php endif; ?>
    <?php if ($plan === []): ?>
        <div class="alert alert-info">No hay solicitudes listas sin hoja de ruta para esa zona<?= !empty($entrada['division_id']) ? ' y comuna o corregimiento' : '' ?>.</div>
    <?php else: ?>
        <?php require __DIR__ . '/_resumen.php'; ?>
        <div class="card app-card mb-3"><?php require __DIR__ . '/_tabla_plan.php'; ?></div>
        <?php if (!$aviso): ?>
            <form method="post" action="/hojas-ruta" class="d-flex gap-2">
                <?= Csrf::field() ?>
                <?php foreach (['encuestador_id', 'zona', 'punto_entrega_id', 'fecha_entrega', 'division_id'] as $campo): ?>
                    <input type="hidden" name="<?= e($campo) ?>" value="<?= e($entrada[$campo] ?? '') ?>">
                <?php endforeach; ?>
                <button type="submit" class="btn btn-primary">Generar hoja de ruta</button>
                <a class="btn btn-outline-secondary" href="/hojas-ruta">Cancelar</a>
            </form>
        <?php endif; ?>
    <?php endif; ?>
<?php endif; ?>

<script>
// Muestra solo las comunas (zona urbana) o los corregimientos (zona rural)
(function () {
    const zona = document.getElementById('zona');
    const division = document.getElementById('division_id');
    function filtrar() {
        const tipo = zona.value === 'rural' ? 'corregimiento' : 'comuna';
        for (const opcion of division.options) {
            if (!opcion.dataset.tipo) continue;
            opcion.hidden = opcion.dataset.tipo !== tipo;
            if (opcion.hidden && opcion.selected) division.value = '';
        }
    }
    zona.addEventListener('change', filtrar);
    filtrar();
})();
</script>
