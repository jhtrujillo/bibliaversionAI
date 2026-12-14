<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';
require __DIR__ . '/inc/buscador.php';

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
<section class="hero envoltura">
  <p class="sobretitulo"><?= e($saludo) ?><?= $u && $u['nombre'] ? ', ' . e($u['nombre']) : '' ?></p>
  <h1>La Biblia como <em>una sola</em> historia.</h1>
  <p class="hero-sub">Traducida desde el hebreo, el arameo y el griego, en el orden en que sucedió, de la Creación a la Nueva Jerusalén.</p>
</section>

<?php if ($sig && $capSig): ?>
<section class="envoltura">
  <a class="tarjeta-continuar" id="continuar" style="--etapa:<?= e($etSig['color']) ?>"
     href="<?= e(base_url('leer.php?libro=' . $sig['libro'] . '&cap=' . $sig['cap'])) ?>"
     data-servidor="<?= $u ? '1' : '0' ?>">
    <span class="decor decor-1" aria-hidden="true"></span><span class="decor decor-2" aria-hidden="true"></span>
    <span class="chip">Continúa · Día <span data-dia><?= $diaSig ?></span> de tu plan</span>
    <span class="continuar-titulo" data-titulo><?= e($capSig['titulo']) ?></span>
    <span class="continuar-sub" data-sub><?= e($capSig['escenas'][0]['titulo'] ?? '') ?></span>
    <span class="barra-progreso"><span data-barra style="width:<?= count($plan) ? round(count($leidos) / count($plan) * 100, 1) : 0 ?>%"></span></span>
    <span class="continuar-pie"><span data-etapa>Etapa <?= $etSig['id'] ?> de 9 · <?= e($etSig['nombre']) ?></span><span class="leer-ahora">Leer ahora <?= icono('flecha', 18) ?></span></span>
  </a>
</section>
<?php endif; ?>

<section class="etapas-seccion">
  <div class="envoltura titulo-seccion titulo-con-flechas">
    <div>
      <p class="sobretitulo">La gran historia</p>
      <h2>De la Creación a la Nueva Jerusalén</h2>
    </div>
    <div class="flechas-carrusel">
      <button type="button" class="boton-redondo boton-borde" data-carrusel-prev aria-label="Ver etapas anteriores" disabled><?= icono('atras', 20) ?></button>
      <button type="button" class="boton-redondo boton-borde" data-carrusel-next aria-label="Ver más etapas"><?= icono('adelante', 20) ?></button>
    </div>
  </div>
  <div class="carrusel-marco" data-carrusel>
  <div class="etapas-carrusel" tabindex="0" aria-label="Las 9 etapas. Usa las flechas o desliza para ver más">
    <?php $iniPlan = 0; foreach (etapas() as $i => $et):
      $caps = $porEtapa[$et['id']] ?? [];
      $ini = $iniPlan; $iniPlan += count($caps);
      $libros = [];
      foreach ($et['plan'] as $seg) { $n = $cat[$seg[0]]['nombre'] ?? null; if ($n && !in_array($n, $libros, true)) $libros[] = $n; }
    ?>
      <?php $visibles = array_slice($libros, 0, 4); $resto = count($libros) - count($visibles); ?>
      <a class="etapa-tarjeta forma-<?= $i % 4 ?>" href="<?= e(base_url('biblioteca.php#etapa-' . $et['id'])) ?>" style="--etapa:<?= e($et['color']) ?>;--etapa-texto:<?= e($et['texto']) ?>" data-etapa-ini="<?= $ini ?>" data-etapa-fin="<?= $ini + count($caps) ?>">
        <span class="etapa-cab"><span class="etapa-num"><?= sprintf('%02d', $et['id']) ?></span><?= motivo_etapa($et['id']) ?></span>
        <span class="etapa-nombre"><?= e($et['nombre']) ?></span>
        <span class="etapa-resumen"><?= e($et['resumen']) ?></span>
        <?php if (!empty($et['partes'])): ?>
        <span class="etapa-partes"><?php foreach ($et['partes'] as $n => $pa): ?><span><b><?= $et['id'] ?>.<?= $n + 1 ?></b> <?= e($pa['nombre']) ?></span><?php endforeach; ?></span>
        <?php else: ?>
        <span class="etapa-libros"><?= $libros ? e(implode(' · ', $visibles)) . ($resto > 0 ? ' <b>+' . $resto . ' más</b>' : '') : 'Próximamente' ?></span>
        <?php endif; ?>
        <span class="etapa-pie">
          <span class="etapa-barra" aria-hidden="true"><i data-etapa-barra></i></span>
          <span class="etapa-caps"><?= count($caps) ? count($caps) . (count($caps) === 1 ? ' capítulo' : ' capítulos') : 'En traducción' ?><span data-etapa-leidos></span></span>
        </span>
      </a>
    <?php endforeach; ?>
  </div>
  </div>
  <div class="envoltura carrusel-progreso" aria-hidden="true"><span data-carrusel-barra></span></div>
</section>

<section class="envoltura ir-libro" aria-labelledby="ir-libro-titulo">
  <div class="titulo-seccion">
    <p class="sobretitulo">O ve directo</p>
    <h2 id="ir-libro-titulo">Elige un libro de la Biblia</h2>
  </div>
  <?php buscador_libros('inicio-libros'); ?>
  <a class="ir-libro-todos" href="<?= e(base_url('libros.php')) ?>">Ver los 66 libros en tarjetas <?= icono('flecha', 16) ?></a>
</section>

<section class="envoltura bento">
  <?php if ($nota): ?>
  <a class="bento-palabra" href="<?= e(base_url('leer.php?libro=' . $sig['libro'] . '&cap=' . $sig['cap'] . '#notas')) ?>">
    <span class="sobretitulo">Palabra original del día</span>
    <span class="bento-termino"><?= e($nota['original'] ?: $nota['termino']) ?></span>
    <span class="bento-desc"><?= e($nota['termino']) ?> · <?= e($capSig['titulo']) ?> <?= e($nota['ref']) ?></span>
  </a>
  <?php endif; ?>
  <?php if ($capSig && ($capSig['reto'] || $capSig['oracion'])): ?>
  <div class="bento-reto">
    <span class="sobretitulo"><?= $capSig['reto'] ? 'Reto del día' : 'Oración breve' ?></span>
    <p><?= md_inline($capSig['reto'] ?: $capSig['oracion']) ?></p>
  </div>
  <?php endif; ?>
  <div class="bento-semana" id="semana">
    <span class="sobretitulo">Tu semana</span>
    <span class="semana-num"><span data-semana>0</span> de 5</span>
    <span class="semana-desc">días con lectura. Meta semanal, sin rachas que se pierdan.</span>
    <span class="puntos" data-puntos aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></span>
  </div>
</section>
<?php pie(['activo' => 'inicio']);
