<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

$u = db_ok() ? usuario_actual() : null;
$leidos = [];
if ($u) {
    $st = db()->prepare('SELECT libro, capitulo FROM progreso WHERE usuario_id = ?');
    $st->execute([$u['id']]);
    foreach ($st as $r) $leidos[$r['libro'] . ':' . $r['capitulo']] = true;
}
$cat = catalogo();
$plan = plan_lectura();
// Agrupar por etapa y luego por bloque de libro (respetando el orden cronológico)
$grupos = [];
foreach ($plan as $i => $p) {
    $et = $p['etapa'];
    $ult = isset($grupos[$et]) ? count($grupos[$et]) - 1 : -1;
    $parte = $p['parte'] ?? null;
    if ($ult < 0 || $grupos[$et][$ult]['libro'] !== $p['libro'] || $grupos[$et][$ult]['parte'] !== $parte) {
        $grupos[$et][] = ['libro' => $p['libro'], 'caps' => [], 'parte' => $parte];
        $ult++;
    }
    $grupos[$et][$ult]['caps'][] = ['cap' => $p['cap'], 'dia' => $i + 1];
}

cabecera('La gran historia · BibliaversionAI', ['activo' => 'biblioteca']);
?>
<section class="envoltura hero hero-compacto">
  <p class="sobretitulo">Plan cronológico</p>
  <h1>La gran historia</h1>
  <p class="hero-sub"><?= count($plan) ?> capítulos disponibles, en el orden en que sucedieron. Los marcados con ✓ ya los leíste.</p>
</section>
<div class="envoltura lista-etapas">
<?php foreach (etapas() as $et): ?>
  <section class="bloque-etapa" id="etapa-<?= $et['id'] ?>" style="--etapa:<?= e($et['color']) ?>;--etapa-texto:<?= e($et['texto']) ?>">
    <header class="bloque-etapa-cab">
      <span class="etapa-num"><?= sprintf('%02d', $et['id']) ?></span>
      <h2><?= e($et['nombre']) ?></h2>
    </header>
    <?php if (empty($grupos[$et['id']])): ?>
      <p class="vacio">En traducción. Pronto estará disponible.</p>
    <?php else: $parteActual = null; foreach ($grupos[$et['id']] as $g): ?>
      <?php if ($g['parte'] && $g['parte'] !== $parteActual): $parteActual = $g['parte']; $pa = $et['partes'][$g['parte'] - 1]; ?>
        <div class="parte-cab" id="etapa-<?= $et['id'] ?>-<?= $g['parte'] ?>">
          <span class="parte-num"><?= $et['id'] ?>.<?= $g['parte'] ?></span>
          <div><h3><?= e($pa['nombre']) ?></h3><p><?= e($pa['resumen']) ?></p></div>
        </div>
      <?php endif; ?>
      <div class="bloque-libro">
        <h3><?= e($cat[$g['libro']]['nombre']) ?></h3>
        <ul class="chips-capitulos">
          <?php foreach ($g['caps'] as $c): $k = $g['libro'] . ':' . $c['cap']; ?>
            <li><a class="chip-cap<?= isset($leidos[$k]) ? ' leido' : '' ?>" data-k="<?= e($k) ?>" href="<?= e(base_url('leer.php?libro=' . $g['libro'] . '&cap=' . $c['cap'])) ?>" aria-label="<?= e($cat[$g['libro']]['nombre'] . ' ' . $c['cap'] . ', día ' . $c['dia']) ?>"><?= $c['cap'] ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; endif; ?>
  </section>
<?php endforeach; ?>
</div>
<?php pie(['activo' => 'biblioteca']);
