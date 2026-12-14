<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

$todos = personajes();
$grupo = (string)($_GET['grupo'] ?? '');
$hayGrupos = [];
foreach ($todos as $p) foreach ($p['grupos'] as $g) if (isset(GRUPOS_PERSONAJES[$g])) $hayGrupos[$g] = true;
if (!isset($hayGrupos[$grupo])) $grupo = '';
$lista = $grupo ? array_filter($todos, fn($p) => in_array($grupo, $p['grupos'], true)) : $todos;

$porEtapa = [];
foreach ($lista as $p) $porEtapa[$p['etapa']][] = $p;

function relacion_con(array $principal, string $id): string {
    foreach ($principal['familia'] as $f) if ($f['id'] === $id) return $f['rel'];
    return '';
}

function tarjeta_personaje(array $p, array $et): void {
    $caps = e(json_encode($p['historia']));
    if ($p['importante']): ?>
      <a class="pj-grande" href="<?= e(personaje_url($p['id'])) ?>" data-pj-caps="<?= $caps ?>">
        <span class="pj-fila">
          <span class="pj-avatar pj-avatar-grande" aria-hidden="true"><?= e(iniciales($p['nombre'])) ?></span>
          <span class="pj-textos"><b class="pj-nombre-grande"><?= e($p['nombre']) ?></b><span class="pj-frase"><?= e($p['frase']) ?></span></span>
        </span>
        <span class="pj-meta">
          <span><?= $p['fecha'] ? e($p['fecha']) . (str_starts_with($p['fecha'], 'c.') ? ' · aprox.' : '') : '' ?></span>
          <span class="pj-leidos" data-pj-leidos><?= count($p['historia']) ?> capítulos</span>
        </span>
        <span class="pj-barra" aria-hidden="true"><i data-pj-barra></i></span>
      </a>
    <?php else: ?>
      <a class="pj-item" href="<?= e(personaje_url($p['id'])) ?>">
        <span class="pj-avatar" aria-hidden="true"><?= e(iniciales($p['nombre'])) ?></span>
        <span class="pj-textos"><b><?= e($p['nombre']) ?></b><span class="pj-frase"><?= e($p['frase']) ?></span></span>
        <?php if ($p['fecha']): ?><span class="pj-fecha"><?= e($p['fecha']) ?></span><?php endif; ?>
      </a>
    <?php endif;
}

cabecera('Personajes de la Biblia · BibliaversionAI', ['activo' => 'personajes', 'descripcion' => 'Los personajes de la Biblia en orden cronológico: quién fue cada uno, sus momentos clave y dónde aparece.']);
?>
<section class="hero hero-compacto envoltura">
  <p class="sobretitulo">Personajes</p>
  <h1>Quién es quién, <em>en orden.</em></h1>
  <p class="hero-sub">Las personas de la gran historia, en el orden en que vivieron. Toca a alguien para conocer su historia y leerla.</p>
</section>

<?php if ($hayGrupos): ?>
<nav class="envoltura pj-filtros" aria-label="Filtrar personajes">
  <a href="<?= e(base_url('personajes.php')) ?>" <?= $grupo === '' ? 'aria-current="true"' : '' ?>>Todos</a>
  <?php foreach (GRUPOS_PERSONAJES as $g => $nombre): if (!isset($hayGrupos[$g])) continue; ?>
    <a href="<?= e(base_url('personajes.php?grupo=' . $g)) ?>" <?= $grupo === $g ? 'aria-current="true"' : '' ?>><?= e($nombre) ?></a>
  <?php endforeach; ?>
</nav>
<?php endif; ?>

<div class="envoltura pj-linea">
<?php if (!$lista): ?>
  <p class="ayuda">Todavía no hay personajes en esta sección.</p>
<?php endif; ?>
<?php foreach (etapas() as $i => $et): if (empty($porEtapa[$et['id']])) continue;
  $enEtapa = $porEtapa[$et['id']];
  $ids = array_column($enEtapa, 'id');
  $acomp = [];
  if (!$grupo) foreach ($enEtapa as $p) if ($p['junto_a'] && in_array($p['junto_a'], $ids, true)) $acomp[$p['junto_a']][] = $p;
?>
  <section class="pj-etapa" style="--etapa:<?= e($et['color']) ?>;--etapa-texto:<?= e($et['texto']) ?>" aria-labelledby="pj-etapa-<?= $et['id'] ?>">
    <a class="pj-etapa-cab forma-<?= $i % 4 ?>" href="<?= e(base_url('biblioteca.php#etapa-' . $et['id'])) ?>">
      <span class="pj-etapa-num"><?= sprintf('%02d', $et['id']) ?></span>
      <span><b id="pj-etapa-<?= $et['id'] ?>"><?= e($et['nombre']) ?></b><span><?= e($et['resumen']) ?></span></span>
    </a>
    <ol class="pj-lista">
      <?php foreach ($enEtapa as $p):
        if (!$grupo && $p['junto_a'] && in_array($p['junto_a'], $ids, true)) continue; ?>
        <li class="<?= $p['importante'] ? 'pj-li-grande' : '' ?>">
          <?php tarjeta_personaje($p, $et); ?>
          <?php if (!empty($acomp[$p['id']])): ?>
            <div class="pj-mismo">
              <span class="pj-mismo-tit">Al mismo tiempo</span>
              <div class="pj-mismo-grid">
                <?php foreach ($acomp[$p['id']] as $a): $rel = relacion_con($p, $a['id']); ?>
                  <a href="<?= e(personaje_url($a['id'])) ?>"><span class="pj-avatar pj-avatar-chico" aria-hidden="true"><?= e(iniciales($a['nombre'])) ?></span><span class="pj-textos"><b><?= e($a['nombre']) ?></b><span><?= e($rel ?: $a['frase']) ?></span></span></a>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ol>
  </section>
<?php endforeach; ?>
  <p class="ayuda pj-pronto">Iremos sumando más personajes de la gran historia.</p>
</div>
<?php pie(['activo' => 'personajes']);
