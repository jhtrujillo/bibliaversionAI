<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

$u = db_ok() ? usuario_actual() : null;
$plan = plan_lectura();
$leidos = [];
if ($u) {
    $st = db()->prepare('SELECT libro, capitulo FROM progreso WHERE usuario_id = ?');
    $st->execute([$u['id']]);
    foreach ($st as $r) $leidos[$r['libro'] . ':' . $r['capitulo']] = true;
}
$sig = $plan[0] ?? null;
foreach ($plan as $p) { if (!isset($leidos[$p['libro'] . ':' . $p['cap']])) { $sig = $p; break; } }
$capSig = $sig ? capitulo($sig['libro'], $sig['cap']) : null;
$etSig = $sig ? etapa_por_id($sig['etapa']) : etapas()[0];
$diaSig = $sig ? posicion_en_plan($sig['libro'], $sig['cap']) + 1 : 1;

// Capítulos disponibles por etapa
$porEtapa = [];
foreach ($plan as $p) $porEtapa[$p['etapa']][] = $p;
$cat = catalogo();

$hora = (int)date('G');
$saludo = $hora < 12 ? 'Buenos días' : ($hora < 19 ? 'Buenas tardes' : 'Buenas noches');
$nota = $capSig['notas'][0] ?? null;

cabecera('BibliaversionAI · La Biblia como una sola historia', ['activo' => 'inicio', 'clase' => 'pagina-inicio']);
?>
<section class="hero hero-limpio envoltura">
  <p class="hero-saludo"><?= e($saludo) ?><?= $u && $u['nombre'] ? ', ' . e($u['nombre']) : '' ?></p>
  <h1><?= $sig ? 'Sigue la historia' : 'La Biblia como <em>una sola</em> historia.' ?></h1>
</section>

<?php if ($sig && $capSig): ?>
<section class="envoltura">
  <a class="tarjeta-continuar" id="continuar" style="--etapa:<?= e($etSig['color']) ?>"
     href="<?= e(base_url('leer.php?libro=' . $sig['libro'] . '&cap=' . $sig['cap'])) ?>"
     data-servidor="<?= $u ? '1' : '0' ?>">
    <span class="continuar-chip">Día <span data-dia><?= $diaSig ?></span> · <span data-etapa><?= e($etSig['nombre']) ?></span></span>
    <span class="continuar-textos">
      <span class="continuar-titulo" data-titulo><?= e($capSig['titulo']) ?></span>
      <span class="continuar-sub" data-sub><?= e($capSig['escenas'][0]['titulo'] ?? '') ?></span>
    </span>
    <span class="barra-progreso" hidden><span data-barra></span></span>
    <span class="continuar-pie" id="semana">
      <span class="puntos" data-puntos role="img" aria-label="Días con lectura esta semana"><i></i><i></i><i></i><i></i><i></i></span>
      <span class="sr-only"><span data-semana>0</span> de 5 días esta semana</span>
      <span class="leer-ahora">Leer</span>
    </span>
  </a>
</section>
<?php endif; ?>

<section class="etapas-seccion">
  <div class="envoltura titulo-seccion titulo-fila">
    <h2>La gran historia</h2>
    <a class="ver-todo" href="<?= e(base_url('biblioteca.php')) ?>">Ver todo</a>
  </div>
  <div class="carrusel-marco" data-carrusel>
  <div class="etapas-carrusel" tabindex="0" aria-label="Las 9 etapas. Desliza para ver más">
    <?php $iniPlan = 0; foreach (etapas() as $i => $et):
      $caps = $porEtapa[$et['id']] ?? [];
      $ini = $iniPlan; $iniPlan += count($caps);
    ?>
      <a class="etapa-tarjeta etapa-mini" href="<?= e(base_url('biblioteca.php#etapa-' . $et['id'])) ?>" style="--etapa:<?= e($et['color']) ?>;--etapa-texto:<?= e($et['texto']) ?>" data-etapa-ini="<?= $ini ?>" data-etapa-fin="<?= $ini + count($caps) ?>">
        <span class="etapa-cab"><span class="etapa-num"><?= sprintf('%02d', $et['id']) ?></span><?= motivo_etapa($et['id']) ?></span>
        <span class="etapa-nombre"><?= e($et['nombre']) ?></span>
        <span class="etapa-pie">
          <span class="etapa-barra" aria-hidden="true"><i data-etapa-barra></i></span>
          <span class="etapa-caps"><?= count($caps) ? count($caps) . (count($caps) === 1 ? ' capítulo' : ' capítulos') : 'En traducción' ?><span data-etapa-leidos></span></span>
        </span>
      </a>
    <?php endforeach; ?>
  </div>
  </div>
</section>

<?php if ($nota || ($capSig && ($capSig['reto'] || $capSig['oracion']))): ?>
<section class="envoltura para-hoy">
  <h2>Para hoy</h2>
  <div class="tarjeta-hoy">
    <?php if ($nota): ?>
    <a class="hoy-palabra" href="<?= e(base_url('leer.php?libro=' . $sig['libro'] . '&cap=' . $sig['cap'] . '&modo=corrido#notas')) ?>">
      <span><span class="hoy-etiqueta">Palabra original</span><span class="bento-termino"><?= e($nota['original'] ?: $nota['termino']) ?></span></span>
      <span class="bento-desc"><?= e($nota['termino']) ?> · <?= e($capSig['titulo']) ?> <?= e($nota['ref']) ?></span>
    </a>
    <?php endif; ?>
    <?php if ($capSig && ($capSig['reto'] || $capSig['oracion'])): ?>
    <div class="hoy-reto">
      <span class="hoy-etiqueta"><?= $capSig['reto'] ? 'Reto' : 'Oración breve' ?></span>
      <p><?= md_inline($capSig['reto'] ?: $capSig['oracion']) ?></p>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>
<?php pie(['activo' => 'inicio']);
