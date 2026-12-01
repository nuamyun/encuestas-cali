<?php
/** Leyenda de los íconos del mapa (R5). Con $leyendaOrden muestra también el orden de visita. */
?>
<div class="app-leyenda-mapa">
    <span><i class="principal">★</i>Oficina principal (Comuna 17)</span>
    <span><i>P</i>Punto de atención</span>
    <?php if (!empty($leyendaOrden)): ?>
        <span><i class="orden">1</i>Orden de visita</span>
        <span><i class="riesgo">!</i>Visita estimada después de la fecha límite</span>
    <?php endif; ?>
</div>
