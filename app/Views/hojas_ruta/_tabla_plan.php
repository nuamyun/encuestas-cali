<?php
/** Tabla de control de una hoja de ruta (vista previa y detalle). @var list<array<string, mixed>> $plan */
?>
<div class="table-responsive">
    <table class="table table-sm table-hover align-middle mb-0">
        <thead>
        <tr>
            <th class="text-center">#</th>
            <th>Día / visita estimada</th>
            <th>Solicitante</th>
            <th>Celular</th>
            <th>Dirección</th>
            <th>Barrio · Comuna</th>
            <th>Fecha límite</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($plan as $s): ?>
            <tr class="<?= $s['en_riesgo'] ? 'table-warning' : '' ?>">
                <td class="text-center fw-semibold"><?= (int) $s['orden'] ?></td>
                <td class="text-nowrap">Día <?= (int) $s['dia'] ?> · <?= e(date('d/m', strtotime((string) $s['fecha_visita']))) ?></td>
                <td>
                    <?= e($s['nombres'] . ' ' . $s['apellidos']) ?><br>
                    <span class="small text-secondary">Doc. <?= e($s['documento']) ?> · #<?= (int) $s['id'] ?></span>
                </td>
                <td class="text-nowrap"><?= e($s['celular']) ?></td>
                <td>
                    <?= e($s['direccion']) ?>
                    <?php if ($s['latitud'] === null): ?><br><span class="badge text-bg-warning">Sin georreferenciar</span><?php endif; ?>
                </td>
                <td><?= e($s['barrio']) ?><br><span class="small text-secondary"><?= e($s['comuna']) ?></span></td>
                <td class="text-nowrap">
                    <?= e(date('d/m/Y', strtotime((string) $s['fecha_limite']))) ?>
                    <?php if ($s['en_riesgo']): ?><br><span class="badge text-bg-warning">En riesgo</span><?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
