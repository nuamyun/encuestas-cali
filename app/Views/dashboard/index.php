<?php
/** @var \App\Models\Reglas\RangoFechas $rango */
/** @var list<array{id: int, nombre: string}> $puntos */
/** @var ?int $puntoId */
/** @var array<string, mixed> $ind */
/** @var array<string, int> $porDia */
/** @var array<string, array{hojas: int, solicitudes: int, entregadas: int}> $encuestadores */
/** @var array{total: int, entregadas: int} $hojas */
$accion = '/dashboard';
$pct = static fn (?float $v): string => $v === null ? '—' : number_format($v, 1, ',', '.') . ' %';

$kpis = [
    ['Radicadas', $ind['total'], 'en el periodo'],
    ['Pendientes', $ind['porEstado']['pendiente'], 'por revisar en la bitácora'],
    ['Listas sin hoja', $ind['listasSinHoja'], 'esperando hoja de ruta'],
    ['En hoja de ruta', $ind['enHoja'], 'asignadas a un encuestador'],
    ['Rechazadas', $ind['porEstado']['rechazada'], $pct($ind['pctRechazadas']) . ' del total'],
    ['Vencidas sin hoja', $ind['vencidasSinHoja'], 'pasaron los 15 días'],
    ['Cumplimiento', $pct($ind['cumplimiento']), 'hoja entregada antes de la fecha límite'],
    ['Hojas de ruta', $hojas['total'], $hojas['entregadas'] . ' entregadas'],
];

$puntosOrden = $ind['porPunto'];
uasort($puntosOrden, static fn (array $a, array $b): int => $b['total'] <=> $a['total']);

$datos = [
    'dias'     => array_map(static fn (string $d): string => date('d/m', strtotime($d)), array_keys($porDia)),
    'porDia'   => array_values($porDia),
    'estados'  => [$ind['porEstado']['pendiente'], $ind['porEstado']['lista'], $ind['porEstado']['rechazada']],
    'puntos'   => array_map(static fn (string $p): string => str_replace(['Punto de atención ', 'Oficina principal (Comuna 17)'], ['', 'Principal (C17)'], $p), array_keys($puntosOrden)),
    'puntoPendiente' => array_column($puntosOrden, 'pendiente'),
    'puntoLista'     => array_column($puntosOrden, 'lista'),
    'puntoRechazada' => array_column($puntosOrden, 'rechazada'),
    'zonas'    => [$ind['urbanas'], $ind['rurales']],
    'encuestadores' => array_keys($encuestadores),
    'carga'    => array_column(array_values($encuestadores), 'solicitudes'),
];
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <div>
        <h1 class="h3 mb-0">Dashboard</h1>
        <p class="text-secondary mb-0">Solicitudes radicadas del <?= e($rango->texto()) ?><?= $puntoId ? ' en el punto seleccionado' : ' en todos los puntos' ?>.</p>
    </div>
    <?php require __DIR__ . '/../partials/filtro_rango.php'; ?>
</div>

<div class="row g-3 mb-4">
    <?php foreach ($kpis as [$titulo, $valor, $nota]): ?>
        <div class="col-6 col-lg-3">
            <div class="card app-card h-100"><div class="card-body">
                <div class="small text-secondary"><?= e($titulo) ?></div>
                <div class="app-kpi"><?= e($valor) ?></div>
                <div class="small text-secondary"><?= e($nota) ?></div>
            </div></div>
        </div>
    <?php endforeach; ?>
</div>

<?php if ($ind['total'] === 0): ?>
    <div class="alert alert-info">No hay solicitudes radicadas en este periodo.</div>
<?php else: ?>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card app-card h-100"><div class="card-body">
            <h2 class="h6">Solicitudes radicadas por día</h2>
            <div class="app-grafico"><canvas id="g-dias" aria-label="Solicitudes radicadas por día" role="img"></canvas></div>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card app-card h-100"><div class="card-body">
            <h2 class="h6">Por estado</h2>
            <div class="app-grafico"><canvas id="g-estados" aria-label="Solicitudes por estado" role="img"></canvas></div>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card app-card h-100"><div class="card-body">
            <h2 class="h6">Por punto de atención</h2>
            <div class="app-grafico"><canvas id="g-puntos" aria-label="Solicitudes por punto de atención y estado" role="img"></canvas></div>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card app-card h-100"><div class="card-body">
            <h2 class="h6">Zona urbana y rural</h2>
            <div class="app-grafico"><canvas id="g-zonas" aria-label="Solicitudes por zona" role="img"></canvas></div>
        </div></div>
    </div>
    <div class="col-12">
        <div class="card app-card"><div class="card-body">
            <h2 class="h6">Carga por encuestador (solicitudes en sus hojas de ruta)</h2>
            <?php if ($encuestadores === []): ?>
                <p class="text-secondary small mb-0">Aún no hay hojas de ruta en este periodo.</p>
            <?php else: ?>
                <div class="app-grafico"><canvas id="g-encuestadores" aria-label="Solicitudes asignadas por encuestador" role="img"></canvas></div>
            <?php endif; ?>
        </div></div>
    </div>
</div>

<details class="mt-4">
    <summary class="small">Ver los datos en tabla</summary>
    <div class="card app-card mt-2"><div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead><tr><th>Punto de atención</th><th class="text-end">Total</th><th class="text-end">Pendientes</th><th class="text-end">Listas</th><th class="text-end">Rechazadas</th><th class="text-end">En hoja</th></tr></thead>
            <tbody>
            <?php foreach ($puntosOrden as $nombre => $d): ?>
                <tr><td><?= e($nombre) ?></td><td class="text-end"><?= $d['total'] ?></td><td class="text-end"><?= $d['pendiente'] ?></td><td class="text-end"><?= $d['lista'] ?></td><td class="text-end"><?= $d['rechazada'] ?></td><td class="text-end"><?= $d['enHoja'] ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div></div>
</details>

<script>
(function () {
    if (!window.Chart) { return; }
    const d = <?= json_encode($datos, JSON_THROW_ON_ERROR | JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) ?>;
    // Colores: estados con significado fijo (gris, verde, rojo, como las etiquetas
    // de la aplicación); un solo azul cuando la serie es una sola.
    const C = { azul: '#257de0', naranja: '#f47230', pendiente: '#8a8f98', lista: '#008a17', rechazada: '#ec4647' };
    Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
    Chart.defaults.color = '#5c6570';
    Chart.defaults.plugins.legend.labels.boxWidth = 12;
    const ejes = { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#e9edf1' } } };
    const barra = { borderRadius: 4, borderSkipped: 'start', maxBarThickness: 28 };

    new Chart(document.getElementById('g-dias'), {
        type: 'bar',
        data: { labels: d.dias, datasets: [Object.assign({ label: 'Radicadas', data: d.porDia, backgroundColor: C.azul }, barra)] },
        options: { maintainAspectRatio: false, scales: ejes, plugins: { legend: { display: false } } }
    });
    new Chart(document.getElementById('g-estados'), {
        type: 'doughnut',
        data: { labels: ['Pendientes', 'Listas', 'Rechazadas'], datasets: [{ data: d.estados, backgroundColor: [C.pendiente, C.lista, C.rechazada], borderColor: '#fff', borderWidth: 2 }] },
        options: { maintainAspectRatio: false, cutout: '62%', plugins: { legend: { position: 'bottom' } } }
    });
    new Chart(document.getElementById('g-puntos'), {
        type: 'bar',
        data: { labels: d.puntos, datasets: [
            Object.assign({ label: 'Pendientes', data: d.puntoPendiente, backgroundColor: C.pendiente }, barra, { borderRadius: 0 }),
            Object.assign({ label: 'Listas', data: d.puntoLista, backgroundColor: C.lista }, barra, { borderRadius: 0 }),
            Object.assign({ label: 'Rechazadas', data: d.puntoRechazada, backgroundColor: C.rechazada }, barra)
        ] },
        options: { maintainAspectRatio: false, scales: { x: Object.assign({ stacked: true }, ejes.x), y: Object.assign({ stacked: true }, ejes.y) },
                   datasets: { bar: { borderColor: '#fff', borderWidth: { top: 2 } } }, plugins: { legend: { position: 'bottom' } } }
    });
    new Chart(document.getElementById('g-zonas'), {
        type: 'doughnut',
        data: { labels: ['Urbana', 'Rural'], datasets: [{ data: d.zonas, backgroundColor: [C.azul, C.naranja], borderColor: '#fff', borderWidth: 2 }] },
        options: { maintainAspectRatio: false, cutout: '62%', plugins: { legend: { position: 'bottom' } } }
    });
    const carga = document.getElementById('g-encuestadores');
    if (carga) {
        new Chart(carga, {
            type: 'bar',
            data: { labels: d.encuestadores, datasets: [Object.assign({ label: 'Solicitudes asignadas', data: d.carga, backgroundColor: C.azul }, barra)] },
            options: { indexAxis: 'y', maintainAspectRatio: false, scales: { x: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#e9edf1' } }, y: { grid: { display: false } } }, plugins: { legend: { display: false } } }
        });
    }
})();
</script>
<?php endif; ?>
