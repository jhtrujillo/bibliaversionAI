<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

$u = db_ok() ? usuario_actual() : null;
if (!$u) { header('Location: ' . base_url('entrar.php?volver=' . urlencode(base_url('versiculos.php')))); exit; }
asegurar_resaltados();
$pdo = db();
$cat = catalogo();

// Resaltados y notas por versículo, juntos
$items = [];
$st = $pdo->prepare('SELECT libro, capitulo, versiculo, color, actualizado FROM resaltados WHERE usuario_id = ?');
$st->execute([$u['id']]);
foreach ($st as $r) {
    $k = $r['libro'] . ':' . $r['capitulo'] . ':' . $r['versiculo'];
    $items[$k] = ['libro' => $r['libro'], 'cap' => (int)$r['capitulo'], 'v' => (int)$r['versiculo'], 'color' => $r['color'], 'notas' => [], 'fecha' => $r['actualizado']];
}
$st = $pdo->prepare('SELECT libro, capitulo, versiculo, texto, actualizado FROM notas WHERE usuario_id = ? AND versiculo IS NOT NULL ORDER BY creado');
$st->execute([$u['id']]);
foreach ($st as $n) {
    $k = $n['libro'] . ':' . $n['capitulo'] . ':' . $n['versiculo'];
    if (!isset($items[$k])) $items[$k] = ['libro' => $n['libro'], 'cap' => (int)$n['capitulo'], 'v' => (int)$n['versiculo'], 'color' => null, 'notas' => [], 'fecha' => $n['actualizado']];
    $items[$k]['notas'][] = $n;
    if ($n['actualizado'] > $items[$k]['fecha']) $items[$k]['fecha'] = $n['actualizado'];
}
$items = array_filter($items, fn($i) => isset($cat[$i['libro']]['capitulos'][$i['cap']]));

$orden = ($_GET['orden'] ?? 'recientes') === 'biblia' ? 'biblia' : 'recientes';
if ($orden === 'biblia') {
    uasort($items, fn($a, $b) => [$cat[$a['libro']]['orden'], $a['cap'], $a['v']] <=> [$cat[$b['libro']]['orden'], $b['cap'], $b['v']]);
} else {
    uasort($items, fn($a, $b) => strcmp($b['fecha'], $a['fecha']));
}

// Texto de cada versículo (un capítulo se lee una sola vez)
$caps = [];
foreach ($items as &$i) {
    $ck = $i['libro'] . ':' . $i['cap'];
    if (!array_key_exists($ck, $caps)) $caps[$ck] = capitulo($i['libro'], $i['cap']);
    $i['texto'] = $caps[$ck] ? texto_verso($caps[$ck], $i['v']) : '';
}
unset($i);

$conteo = ['todos' => count($items), 'notas' => count(array_filter($items, fn($i) => $i['notas']))];
foreach (COLORES_RESALTADO as $k => $_) $conteo[$k] = count(array_filter($items, fn($i) => $i['color'] === $k));

cabecera('Mis versículos · BibliaversionAI', ['activo' => 'perfil']);
?>
<section class="envoltura hero hero-compacto">
  <p class="sobretitulo"><a href="<?= e(base_url('perfil.php')) ?>">Mi perfil</a></p>
  <h1>Mis versículos</h1>
  <p class="hero-sub">Los versículos que resaltaste y tus notas sobre ellos. Solo tú los ves. Para agregar más, toca cualquier versículo mientras lees.</p>
</section>
<div class="envoltura">
  <?php if (!$items): ?>
    <section class="panel"><p class="ayuda" style="margin:0">Todavía no has resaltado ni anotado versículos. Abre un capítulo y toca el versículo que te hable: podrás resaltarlo con un color y escribir lo que piensas.</p>
    <p><a class="boton" href="<?= e(base_url('biblioteca.php')) ?>">Ir a la gran historia</a></p></section>
  <?php else: ?>
  <div class="filtros-res" role="group" aria-label="Filtrar">
    <button type="button" data-filtro="todos" aria-pressed="true">Todos · <?= $conteo['todos'] ?></button>
    <?php foreach (COLORES_RESALTADO as $k => [$nombre, $hex, $plural]): if (!$conteo[$k]) continue; ?>
      <button type="button" data-filtro="<?= $k ?>" aria-pressed="false"><i style="--c:<?= $hex ?>"></i><?= e($plural) ?> · <?= $conteo[$k] ?></button>
    <?php endforeach; ?>
    <?php if ($conteo['notas']): ?><button type="button" data-filtro="notas" aria-pressed="false">Con notas · <?= $conteo['notas'] ?></button><?php endif; ?>
    <a class="boton-pildora" style="margin-left:auto;background:#F3EFE6" href="?orden=<?= $orden === 'biblia' ? 'recientes' : 'biblia' ?>"><?= $orden === 'biblia' ? 'Ordenar por fecha' : 'Ordenar como en la Biblia' ?></a>
  </div>
  <ul class="lista-versiculos">
    <?php foreach ($items as $i): $hex = $i['color'] ? COLORES_RESALTADO[$i['color']][1] : null; ?>
      <li class="tarjeta-verso" data-color="<?= e($i['color'] ?? '') ?>" data-con-notas="<?= $i['notas'] ? '1' : '0' ?>"<?= $hex ? ' style="--c:' . e($hex) . '"' : '' ?>>
        <?php if ($i['color']): ?><span class="etiqueta-res" style="--c:<?= e($hex) ?>"><?= e(COLORES_RESALTADO[$i['color']][0]) ?></span><?php endif; ?>
        <a class="ref" href="<?= e(base_url('leer.php?libro=' . $i['libro'] . '&cap=' . $i['cap'] . '&modo=corrido#v' . $i['v'])) ?>"><?= e($cat[$i['libro']]['nombre'] . ' ' . $i['cap'] . ':' . $i['v']) ?></a>
        <?php if ($i['texto']): ?><blockquote><?= e($i['texto']) ?></blockquote><?php endif; ?>
        <?php foreach ($i['notas'] as $n): ?>
          <div class="nota-propia"><?= nl2br(e($n['texto'])) ?><small><?= e(date('d/m/Y', strtotime($n['actualizado']))) ?></small></div>
        <?php endforeach; ?>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php endif; ?>
</div>
<script>
(() => {
  const botones = document.querySelectorAll('[data-filtro]');
  function filtrar(b) {
    const f = b.dataset.filtro;
    botones.forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
    document.querySelectorAll('.tarjeta-verso').forEach((t) => {
      t.hidden = !(f === 'todos' || (f === 'notas' ? t.dataset.conNotas === '1' : t.dataset.color === f));
    });
  }
  botones.forEach((b) => b.addEventListener('click', () => filtrar(b)));
  const inicial = new URLSearchParams(location.search).get('filtro');
  const bi = inicial && document.querySelector('[data-filtro="' + inicial + '"]');
  if (bi) filtrar(bi);
})();
</script>
<?php pie(['activo' => 'perfil']);
