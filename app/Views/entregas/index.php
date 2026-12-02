<?php
/** @var array{punto_nombre: ?string} $usuario */
/** @var array{hoy: list<array<string, mixed>>, proximas: list<array<string, mixed>>, entregadas: list<array<string, mixed>>} $grupos */
/** @var string $hoy */
use App\Core\Csrf;

$secciones = [
    'hoy'        => ['Para entregar hoy', 'Entrégale la hoja impresa al encuestador cuando llegue y regístralo aquí.'],
    'proximas'   => ['Próximas entregas', 'Hojas ya generadas por el enrutador. Puedes imprimirlas con anticipación.'],
    'entregadas' => ['Entregadas (últimos 7 días)', ''],
];
?>
<div class="mb-3">
    <h1 class="h3 mb-0">Entrega de hojas de ruta</h1>
    <p class="text-secondary mb-0"><?= e($usuario['punto_nombre'] ?? '') ?></p>
</div>

<?php foreach ($secciones as $clave => [$titulo, $ayuda]): ?>
    <h2 class="h5 mt-4 mb-1"><?= e($titulo) ?> <span class="badge app-badge-perfil-claro"><?= count($grupos[$clave]) ?></span></h2>
    <?php if ($ayuda): ?><p class="small text-secondary mb-2"><?= e($ayuda) ?></p><?php endif; ?>
    <div class="card app-card">
        <?php if ($grupos[$clave] === []): ?>
            <div class="card-body text-secondary small">No hay hojas en esta sección.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                    <tr><th>Código</th><th>Fecha de entrega</th><th>Encuestador</th><th>Zona</th><th class="text-end">Solicitudes</th><th class="text-end"></th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($grupos[$clave] as $h): ?>
                        <tr>
                            <td class="fw-semibold text-nowrap"><?= e($h['codigo']) ?></td>
                            <td class="text-nowrap<?= $clave === 'hoy' && (string) $h['fecha_entrega'] < $hoy ? ' text-danger' : '' ?>">
                                <?= e(date('d/m/Y', strtotime((string) $h['fecha_entrega']))) ?>
                                <?php if ($clave === 'entregadas'): ?>
                                    <div class="small text-secondary">Entregada <?= e(date('d/m H:i', strtotime((string) $h['entregada_en']))) ?> por <?= e($h['entregada_por_nombres']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?= e($h['encuestador_nombres'] . ' ' . $h['encuestador_apellidos']) ?><br><span class="small text-secondary">Doc. <?= e($h['encuestador_documento']) ?></span></td>
                            <td><?= e(ucfirst((string) $h['zona'])) ?></td>
                            <td class="text-end"><?= (int) $h['total'] ?></td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-outline-secondary" href="/hojas-ruta/<?= (int) $h['id'] ?>/pdf" target="_blank" rel="noopener">Imprimir PDF</a>
                                <a class="btn btn-sm btn-outline-primary" href="/hojas-ruta/<?= (int) $h['id'] ?>">Ver</a>
                                <?php if ($clave === 'hoy'): ?>
                                    <form method="post" action="/entregas/<?= (int) $h['id'] ?>" class="d-inline">
                                        <?= Csrf::field() ?>
                                        <button type="submit" class="btn btn-sm btn-success">Marcar entregada</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
<?php endforeach; ?>
