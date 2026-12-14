<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

$id = preg_replace('/[^a-z0-9-]/', '', (string)($_GET['id'] ?? ''));
$p = $id !== '' ? personaje($id) : null;
if (!$p) {
    http_response_code(404);
    cabecera('Personaje no encontrado · BibliaversionAI', ['activo' => 'personajes']);
    echo '<section class="envoltura hero"><h1>No encontramos a esa persona</h1><p class="hero-sub">Puede que su ficha aún no esté lista.</p><p><a class="boton" href="' . e(base_url('personajes.php')) . '">Ver todos los personajes</a></p></section>';
    pie(['activo' => 'personajes']);
    exit;
}
$et = etapa_por_id($p['etapa']);
$todos = personajes();
$apar = personaje_apariciones($p);
$otros = array_values(array_diff($apar, $p['historia']));
// Primero los otros libros (lo más revelador), luego los demás capítulos de los libros de su historia
$librosHist = array_unique(array_map(fn($k) => explode(':', $k)[0], $p['historia']));
$otros = array_merge(array_values(array_filter($otros, fn($k) => !in_array(explode(':', $k)[0], $librosHist, true))), array_values(array_filter($otros, fn($k) => in_array(explode(':', $k)[0], $librosHist, true))));
$clave = personaje_clave($p);
$esHebreo = (bool)preg_match('/\p{Hebrew}/u', $p['original']);
$primer = $p['historia'][0] ?? ($apar[0] ?? null);
$urlCap = function (string $k): string { [$l, $c] = explode(':', $k); return base_url('leer.php?libro=' . $l . '&cap=' . $c); };

cabecera($p['nombre'] . ' · Personajes · BibliaversionAI', ['activo' => 'personajes', 'clase' => 'pagina-personaje', 'descripcion' => $p['nombre'] . ': ' . $p['frase'] . '.']);
?>
<article class="pj-ficha" style="--etapa:<?= e($et['color']) ?>;--etapa-texto:<?= e($et['texto']) ?>">
  <header class="pj-cab">
    <span class="pj-cab-fondo" aria-hidden="true"><?= motivo_etapa($et['id']) ?></span>
    <div class="envoltura-lectura pj-cab-dentro">
      <div class="pj-cab-fila">
        <a class="boton-redondo" href="<?= e(base_url('personajes.php')) ?>" aria-label="Volver a todos los personajes"><?= icono('atras', 20) ?></a>
        <span class="chip">Etapa <?= $et['id'] ?> · <?= e($et['nombre']) ?></span>
      </div>
      <?php if ($p['original']): ?><span class="pj-original" lang="<?= $esHebreo ? 'he' : 'el' ?>" dir="<?= $esHebreo ? 'rtl' : 'ltr' ?>"><?= e($p['original']) ?></span><?php endif; ?>
      <h1><?= e($p['nombre']) ?></h1>
      <?php if ($p['significado'] && mb_strtolower($p['significado']) !== 'incierto'): ?><p class="pj-significado">«<?= e($p['significado']) ?>»</p><?php endif; ?>
      <?php if ($p['nota_nombre']): ?><p class="pj-nota-nombre"><?= e($p['nota_nombre']) ?></p><?php endif; ?>
      <?php if ($p['fecha']): ?><p class="pj-chips"><span><?= e($p['fecha']) ?><?= str_starts_with($p['fecha'], 'c.') ? ' · aprox.' : '' ?></span></p><?php endif; ?>
    </div>
  </header>

  <div class="envoltura-lectura pj-cuerpo">
    <?php if ($primer): ?>
    <section class="pj-avance" data-pj-caps="<?= e(json_encode($p['historia'] ?: [$primer])) ?>">
      <a class="boton boton-grande pj-leer" href="<?= e($urlCap($primer)) ?>" data-pj-leer>Leer su historia <?= icono('flecha', 18) ?></a>
      <?php if (count($p['historia']) > 1): ?>
      <div class="pj-avance-fila"><span>Tu avance</span><span data-pj-leidos>0 de <?= count($p['historia']) ?> capítulos</span></div>
      <span class="pj-barra" aria-hidden="true"><i data-pj-barra></i></span>
      <?php endif; ?>
    </section>
    <?php endif; ?>

    <?php if ($p['quien']): ?>
    <section>
      <h2>Quién fue</h2>
      <?php foreach ($p['quien'] as $par): ?><p><?= md_inline($par) ?></p><?php endforeach; ?>
    </section>
    <?php endif; ?>

    <?php if ($p['momentos']): ?>
    <section>
      <h2>Sus momentos clave</h2>
      <ol class="pj-momentos">
        <?php foreach ($p['momentos'] as $n => $m): ?>
          <li><a href="<?= e($urlCap($m['libro'] . ':' . $m['cap'])) ?>" data-k="<?= e($m['libro'] . ':' . $m['cap']) ?>">
            <span class="pj-num" aria-hidden="true"><span><?= $n + 1 ?></span><?= icono('check', 18) ?></span>
            <span class="pj-textos"><b><?= e($m['titulo']) ?></b><?php if ($m['detalle']): ?><span><?= e($m['detalle']) ?></span><?php endif; ?></span>
            <span class="pj-ref"><?= e(ref_capitulo($m['libro'] . ':' . $m['cap'])) ?></span>
          </a></li>
        <?php endforeach; ?>
      </ol>
    </section>
    <?php endif; ?>

    <?php if ($p['familia']): ?>
    <section>
      <h2>Su familia y conexiones</h2>
      <div class="pj-familia">
        <?php foreach ($p['familia'] as $f): $o = $todos[$f['id']] ?? null; $nom = $o['nombre'] ?? $f['id']; ?>
          <?php if ($o): ?><a href="<?= e(personaje_url($o['id'])) ?>"><?php else: ?><span class="pj-sin-ficha"><?php endif; ?>
            <span class="pj-avatar" aria-hidden="true"><?= e(iniciales($nom)) ?></span><b><?= e($nom) ?></b><span><?= e($f['rel']) ?></span>
          <?php if ($o): ?></a><?php else: ?></span><?php endif; ?>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>

    <?php if ($apar): ?>
    <section>
      <h2>Dónde aparece</h2>
      <div class="pj-donde">
        <?php if ($p['historia']): ?><p class="pj-donde-tit"><b>Su historia: <?= e(personaje_tramos($p)) ?></b><span><?= count($p['historia']) ?> <?= count($p['historia']) === 1 ? 'capítulo' : 'capítulos' ?></span></p><?php endif; ?>
        <?php if ($otros): ?>
          <p class="pj-mismo-tit">También lo mencionan</p>
          <div class="pj-chips-caps">
            <?php foreach (array_slice($otros, 0, 10) as $k): ?><a href="<?= e($urlCap($k)) ?>"><?= e(ref_capitulo($k)) ?></a><?php endforeach; ?>
          </div>
          <?php if (count($otros) > 10): ?>
          <details class="pj-mas">
            <summary>Ver <?= count($otros) - 10 ?> más</summary>
            <div class="pj-chips-caps"><?php foreach (array_slice($otros, 10) as $k): ?><a href="<?= e($urlCap($k)) ?>"><?= e(ref_capitulo($k)) ?></a><?php endforeach; ?></div>
          </details>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </section>
    <?php endif; ?>

    <?php if ($p['aprendo']): ?>
    <section class="pj-aprendo">
      <span class="sobretitulo">Lo que aprendo de su vida</span>
      <?php foreach ($p['aprendo'] as $par): ?><p><?= md_inline($par) ?></p><?php endforeach; ?>
    </section>
    <?php endif; ?>

    <?php if ($clave): ?>
    <a class="pj-clave" href="<?= e($clave['url']) ?>">
      <span class="sobretitulo">Versículo clave · <?= e($clave['ref']) ?></span>
      <p>«<?= e($clave['texto']) ?>»</p>
    </a>
    <?php endif; ?>
  </div>
</article>
<?php if ($esHebreo): ?><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Serif+Hebrew:wght@500&display=swap"><?php endif; ?>
<?php pie(['activo' => 'personajes']);
