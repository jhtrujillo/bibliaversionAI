<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';
require __DIR__ . '/inc/buscador.php';

function normalizar(string $s): string { return normalizar_nombre($s); }

$u = db_ok() ? usuario_actual() : null;
$leidos = [];
if ($u) {
    $st = db()->prepare('SELECT libro, capitulo FROM progreso WHERE usuario_id = ?');
    $st->execute([$u['id']]);
    foreach ($st as $r) $leidos[$r['libro'] . ':' . $r['capitulo']] = true;
}
$canon = biblia_canon();
$cat = catalogo();
$slug = preg_replace('/[^a-z0-9-]/', '', (string)($_GET['libro'] ?? ''));
$q = trim((string)($_GET['q'] ?? ''));

// Búsqueda desde el inicio: si coincide un solo libro disponible, ir directo a él
if ($q !== '' && $slug === '') {
    $nq = normalizar($q);
    $hits = array_filter($canon, fn($b) => isset($cat[$b['slug']]) && str_contains(normalizar($b['nombre']), $nq));
    if (count($hits) === 1) {
        header('Location: ' . base_url('libros.php?libro=' . reset($hits)['slug']));
        exit;
    }
}

/* ---------------- Detalle de un libro ---------------- */
if ($slug !== '' && isset($canon[$slug])) {
    $b = $canon[$slug];
    $disp = $cat[$slug]['capitulos'] ?? [];
    $et = etapa_de_libro($slug);
    $titulos = $disp ? titulos_capitulos($slug) : [];
    $nums = array_keys($disp);
    $faltan = $b['total'] - count($disp);
    // vecinos disponibles en orden canónico
    $slugs = array_keys($canon);
    $pos = array_search($slug, $slugs, true);
    $ant = $sig = null;
    for ($i = $pos - 1; $i >= 0; $i--) if (isset($cat[$slugs[$i]])) { $ant = $canon[$slugs[$i]]; break; }
    for ($i = $pos + 1; $i < count($slugs); $i++) if (isset($cat[$slugs[$i]])) { $sig = $canon[$slugs[$i]]; break; }
    $primero = null;
    foreach ($nums as $n) if (!isset($leidos[$slug . ':' . $n])) { $primero = $n; break; }
    $todoLeido = $nums && $primero === null;
    $primero = $primero ?? ($nums[0] ?? 1);

    cabecera($b['nombre'] . ' · Libros · BibliaversionAI', ['activo' => 'libros', 'descripcion' => $b['nombre'] . ': capítulos disponibles en BibliaversionAI.']);
    ?>
<div class="envoltura libro-detalle">
  <a class="volver-libros" href="<?= e(base_url('libros.php')) ?>"><?= icono('atras', 18) ?> Todos los libros</a>
  <header class="libro-cab" style="--etapa:<?= e($et['color']) ?>;--etapa-texto:<?= e($et['texto']) ?>">
    <span class="decor decor-1" aria-hidden="true"></span><span class="decor decor-2" aria-hidden="true"></span>
    <span class="libro-cab-num" aria-hidden="true"><?= sprintf('%02d', $b['numero']) ?></span>
    <p class="sobretitulo"><?= $b['testamento'] === 'AT' ? 'Antiguo Testamento' : 'Nuevo Testamento' ?> · <?= e($b['grupo']) ?></p>
    <h1><?= e($b['nombre']) ?></h1>
    <p class="libro-cab-sub">
      <?php if ($disp): ?>
        <?= count($disp) === $b['total'] ? $b['total'] . ($b['total'] === 1 ? ' capítulo' : ' capítulos') : count($disp) . ' de ' . $b['total'] . ' capítulos disponibles' ?> · Etapa <?= $et['id'] ?>: <?= e($et['nombre']) ?>
      <?php else: ?>
        <?= $b['total'] ?> <?= $b['total'] === 1 ? 'capítulo' : 'capítulos' ?> · En traducción
      <?php endif; ?>
    </p>
    <?php if ($disp): ?>
    <div class="libro-cab-acciones">
      <a class="boton boton-claro" data-continuar-libro data-libro="<?= e($slug) ?>" data-caps="<?= e(implode(',', $nums)) ?>"
         href="<?= e(base_url('leer.php?libro=' . $slug . '&cap=' . $primero)) ?>">
        <span data-etiqueta><?= $todoLeido ? 'Volver a leer desde el capítulo ' . $nums[0] : (($primero === $nums[0]) ? 'Empezar a leer' : 'Continuar en el capítulo ' . $primero) ?></span> <?= icono('flecha', 18) ?>
      </a>
      <a class="libro-cab-enlace" href="<?= e(base_url('biblioteca.php#etapa-' . $et['id'])) ?>">Ver en la gran historia</a>
    </div>
    <span class="barra-progreso" aria-hidden="true"><span data-libro-barra="<?= e($slug) ?>" data-total="<?= count($disp) ?>" style="width:0%"></span></span>
    <?php endif; ?>
  </header>

  <?php if ($disp): ?>
    <h2 class="titulo-caps">Capítulos</h2>
    <ol class="caps-lista">
      <?php foreach ($disp as $n => $_): $k = $slug . ':' . $n; ?>
        <li><a class="cap-item<?= isset($leidos[$k]) ? ' leido' : '' ?>" data-k="<?= e($k) ?>" style="--etapa:<?= e($et['color']) ?>;--etapa-texto:<?= e($et['texto']) ?>"
               href="<?= e(base_url('leer.php?libro=' . $slug . '&cap=' . $n)) ?>">
          <span class="cap-n"><?= $n ?></span>
          <span class="cap-t"><?= e($titulos[$n] ?: $b['nombre'] . ' ' . $n) ?></span>
          <span class="cap-check" aria-hidden="true"><?= icono('check', 20) ?></span>
          <span class="visualmente-oculto cap-estado"><?= isset($leidos[$k]) ? '(leído)' : '' ?></span>
        </a></li>
      <?php endforeach; ?>
    </ol>
    <?php if ($faltan > 0): ?>
      <p class="vacio libro-faltan">Los otros <?= $faltan ?> <?= $faltan === 1 ? 'capítulo está' : 'capítulos están' ?> en traducción.</p>
    <?php endif; ?>
  <?php else: ?>
    <div class="libro-pronto">
      <p><strong><?= e($b['nombre']) ?></strong> todavía está en traducción. Mientras tanto, puedes seguir la gran historia con los libros que ya están listos.</p>
      <a class="boton" href="<?= e(base_url('libros.php')) ?>">Ver libros disponibles</a>
    </div>
  <?php endif; ?>

  <nav class="libro-vecinos" aria-label="Otros libros">
    <?php if ($ant): ?><a href="<?= e(base_url('libros.php?libro=' . $ant['slug'])) ?>"><?= icono('atras', 18) ?><span><small>Anterior</small><?= e($ant['nombre']) ?></span></a><?php else: ?><span></span><?php endif; ?>
    <?php if ($sig): ?><a class="sig" href="<?= e(base_url('libros.php?libro=' . $sig['slug'])) ?>"><span><small>Siguiente</small><?= e($sig['nombre']) ?></span><?= icono('adelante', 18) ?></a><?php endif; ?>
  </nav>
</div>
<?php
    pie(['activo' => 'libros']);
    exit;
}

/* ---------------- Todos los libros ---------------- */
$numDisp = count(array_filter($canon, fn($b) => isset($cat[$b['slug']])));
$porGrupo = [];
foreach ($canon as $b) $porGrupo[$b['testamento']][$b['grupo']][] = $b;

cabecera('Libros de la Biblia · BibliaversionAI', ['activo' => 'libros', 'descripcion' => 'Elige cualquiera de los 66 libros de la Biblia.']);
?>
<section class="envoltura hero hero-compacto">
  <p class="sobretitulo">Los 66 libros</p>
  <h1>Elige un libro</h1>
  <p class="hero-sub"><?= $numDisp ?> libros ya están disponibles; el resto se está traduciendo. También puedes leer todo <a href="<?= e(base_url('biblioteca.php')) ?>">en el orden de la gran historia</a>.</p>
</section>

<div class="envoltura" data-filtro-libros>
  <div class="libros-herramientas">
    <?php buscador_libros('pagina-libros', ['valor' => $q, 'rejilla' => true]); ?>
    <div class="segmentado" role="group" aria-label="Filtrar libros">
      <button type="button" data-filtro="todos" aria-pressed="true">Todos</button>
      <button type="button" data-filtro="AT" aria-pressed="false">Antiguo</button>
      <button type="button" data-filtro="NT" aria-pressed="false">Nuevo</button>
      <button type="button" data-filtro="disp" aria-pressed="false">Disponibles</button>
    </div>
  </div>
  <p class="vacio" data-sin-resultados hidden>No encontramos ese libro. Revisa cómo está escrito.</p>

  <?php foreach (['AT' => 'Antiguo Testamento', 'NT' => 'Nuevo Testamento'] as $t => $nombreT): ?>
  <section class="testamento" data-testamento="<?= $t ?>">
    <h2><?= $nombreT ?></h2>
    <?php foreach ($porGrupo[$t] as $grupo => $libros): ?>
    <div class="grupo-libros" data-grupo>
      <h3 class="sobretitulo"><?= e($grupo) ?></h3>
      <ul class="libros-grid">
        <?php foreach ($libros as $b):
          $disp = $cat[$b['slug']]['capitulos'] ?? [];
          $et = etapa_de_libro($b['slug']);
          $nl = 0; foreach ($disp as $n => $_) if (isset($leidos[$b['slug'] . ':' . $n])) $nl++;
          $attrs = 'data-libro-item data-nombre="' . e(normalizar($b['nombre'])) . '" data-t="' . $b['testamento'] . '" data-disp="' . ($disp ? '1' : '0') . '"';
        ?>
        <li <?= $attrs ?>>
          <?php if ($disp): ?>
          <a class="libro-tile" href="<?= e(base_url('libros.php?libro=' . $b['slug'])) ?>" style="--etapa:<?= e($et['color']) ?>;--etapa-texto:<?= e($et['texto']) ?>">
            <span class="libro-num"><?= sprintf('%02d', $b['numero']) ?></span>
            <span class="libro-nombre"><?= e($b['nombre']) ?></span>
            <span class="libro-meta"><?= count($disp) === $b['total'] ? $b['total'] . ' cap.' : count($disp) . ' de ' . $b['total'] . ' cap.' ?><span data-libro-leidos="<?= e($b['slug']) ?>"><?= $nl ? ' · ' . $nl . ' leídos' : '' ?></span></span>
            <span class="libro-barra" aria-hidden="true"><span data-libro-barra="<?= e($b['slug']) ?>" data-total="<?= count($disp) ?>" style="width:<?= round($nl / count($disp) * 100) ?>%"></span></span>
          </a>
          <?php else: ?>
          <a class="libro-tile pronto" href="<?= e(base_url('libros.php?libro=' . $b['slug'])) ?>">
            <span class="libro-num"><?= sprintf('%02d', $b['numero']) ?></span>
            <span class="libro-nombre"><?= e($b['nombre']) ?></span>
            <span class="libro-meta">En traducción</span>
          </a>
          <?php endif; ?>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endforeach; ?>
  </section>
  <?php endforeach; ?>
</div>
<?php pie(['activo' => 'libros']);
