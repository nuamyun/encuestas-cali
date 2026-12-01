<?php
/** Datos de control de la hoja. @var array{total: int, dias: int, enRiesgo: int, capacidad: int, ultimaVisita: ?string, divisiones: int} $resumen */
use App\Models\Reglas\HojaRutaPlanificador;
?>
<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
        <div class="card app-card h-100"><div class="card-body">
            <div class="small text-secondary">Solicitudes</div>
            <div class="app-kpi"><?= $resumen['total'] ?> <span class="fs-6 text-secondary">/ <?= HojaRutaPlanificador::MAX_SOLICITUDES ?></span></div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card app-card h-100"><div class="card-body">
            <div class="small text-secondary">Días de trabajo</div>
            <div class="app-kpi"><?= $resumen['dias'] ?></div>
            <div class="small text-secondary"><?= $resumen['capacidad'] ?> visitas por día</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card app-card h-100"><div class="card-body">
            <div class="small text-secondary">Última visita estimada</div>
            <div class="app-kpi"><?= $resumen['ultimaVisita'] ? e(date('d/m', strtotime($resumen['ultimaVisita']))) : '—' ?></div>
            <div class="small text-secondary"><?= $resumen['divisiones'] ?> comuna(s) o corregimiento(s)</div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card app-card h-100<?= $resumen['enRiesgo'] > 0 ? ' border border-warning' : '' ?>"><div class="card-body">
            <div class="small text-secondary">En riesgo de vencerse</div>
            <div class="app-kpi<?= $resumen['enRiesgo'] > 0 ? ' text-warning-emphasis' : '' ?>"><?= $resumen['enRiesgo'] ?></div>
            <div class="small text-secondary">visita estimada después de la fecha límite</div>
        </div></div>
    </div>
</div>
