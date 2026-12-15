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
$primerLectura = null;
foreach ($p['historia'] as $hk) if (in_array($hk, $apar, true)) { $primerLectura = $hk; break; }
if (!$primerLectura) $primerLectura = $apar[0] ?? $primer;
$urlCap = function (string $k) use ($p): string { [$l, $c] = explode(':', $k); return base_url('leer.php?libro=' . $l . '&cap=' . $c . '&personaje=' . rawurlencode($p['id'])); };

// ---------- Vista narrativa: «Su historia» ----------
if (($_GET['ver'] ?? '') === 'historia' && $p['relato']) {
    $palabras = 0;
    foreach ($p['relato'] as $parte) foreach ($parte['parrafos'] as $par) $palabras += count(preg_split('/\s+/u', $par));
    $minutos = max(1, (int)round($palabras / 180));
    $ids = array_keys($todos);
    $pos = array_search($p['id'], $ids, true);
    $siguiente = null;
    for ($i = $pos + 1; $i < count($ids); $i++) { if ($todos[$ids[$i]]['relato']) { $siguiente = $todos[$ids[$i]]; break; } }
    cabecera('La historia de ' . $p['nombre'] . ' · BibliaversionAI', ['activo' => 'personajes', 'clase' => 'pagina-personaje pagina-relato', 'descripcion' => 'La vida de ' . $p['nombre'] . ' contada como una historia, con los versículos de la Biblia.']);
    ?>
<article class="pj-ficha relato" style="--etapa:<?= e($et['color']) ?>;--etapa-texto:<?= e($et['texto']) ?>">
  <header class="pj-cab relato-cab">
    <span class="pj-cab-fondo" aria-hidden="true"><?= motivo_etapa($et['id']) ?></span>
    <div class="envoltura-lectura pj-cab-dentro">
      <div class="pj-cab-fila">
        <a class="boton-redondo" href="<?= e(personaje_url($p['id'])) ?>" aria-label="Volver a la ficha de <?= e($p['nombre']) ?>"><?= icono('atras', 20) ?></a>
        <span class="chip">Etapa <?= $et['id'] ?> · <?= e($et['nombre']) ?></span>
      </div>
      <p class="relato-sobre">Su historia</p>
      <h1><?= e($p['nombre']) ?></h1>
      <p class="pj-chips"><span><?= count($p['relato']) ?> partes · <?= $minutos ?> min de lectura</span></p>
    </div>
  </header>

  <div class="envoltura-lectura relato-cuerpo">
    <details class="relato-indice">
      <summary>Contenido</summary>
      <ol>
        <?php foreach ($p['relato'] as $n => $parte): ?><li><a href="#parte-<?= $n + 1 ?>"><?= e(preg_replace('/^\d+\.\s*/u', '', $parte['titulo'])) ?></a></li><?php endforeach; ?>
      </ol>
    </details>
    <p class="ayuda relato-ayuda">Toca cualquier cita para leer el versículo.</p>

    <?php foreach ($p['relato'] as $n => $parte):
      $html = implode('', array_map(fn($par) => '<p>' . enlazar_referencias(md_inline(preg_replace('/\s*\n\s*/u', ' ', $par))) . '</p>', $parte['parrafos']));
      $esJesus = stripos($parte['titulo'], 'Jesús') !== false;
      $titulo = preg_replace('/^\d+\.\s*/u', '', $parte['titulo']);
      // Enlace al pasaje: la primera cita de esta parte
      $cabPasaje = $parte['pasaje'] !== '' ? enlazar_referencias(e($parte['pasaje'])) : '';
      $fuente = $cabPasaje ?: $html;
      $pasaje = preg_match('/<a class="ref-biblica" href="([^"]+)">([^<]+)<\/a>/u', $fuente, $mm) ? [$mm[1], preg_replace('/:\d.*$/u', '', $mm[2])] : null;
    ?>
      <section class="relato-parte<?= $esJesus ? ' relato-jesus' : '' ?>" id="parte-<?= $n + 1 ?>">
        <?php if (!$esJesus): ?><span class="relato-num" aria-hidden="true"><?= $n + 1 ?></span><?php endif; ?>
        <h2><?= e($titulo) ?></h2>
        <?php if ($cabPasaje): ?><p class="relato-ref"><?= $cabPasaje ?></p><?php endif; ?>
        <?= $html ?>
        <?php if ($pasaje && !$esJesus): ?><a class="relato-pasaje" href="<?= e(preg_replace('/#.*$/', '', $pasaje[0])) ?>">Leer <?= e($pasaje[1]) ?> en la Biblia →</a><?php endif; ?>
      </section>
    <?php endforeach; ?>

    <?php if ($p['aprendo']): ?>
    <section class="pj-aprendo">
      <span class="sobretitulo">Lo que aprendo de su vida</span>
      <?php foreach ($p['aprendo'] as $par): ?><p><?= md_inline($par) ?></p><?php endforeach; ?>
    </section>
    <?php endif; ?>

    <nav class="relato-fin" aria-label="Seguir">
      <a class="boton boton-claro" href="<?= e(personaje_url($p['id'])) ?>"><?= icono('atras', 18) ?> Ficha de <?= e($p['nombre']) ?></a>
      <?php if ($siguiente): ?><a class="boton" href="<?= e(personaje_url($siguiente['id']) . '&ver=historia') ?>">La historia de <?= e($siguiente['nombre']) ?> <?= icono('flecha', 18) ?></a><?php endif; ?>
    </nav>
  </div>
</article>
<?php if ($esHebreo): ?><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Serif+Hebrew:wght@500&display=swap"><?php endif; ?>
<?php
    pie(['activo' => 'personajes']);
    exit;
}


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
    <section class="pj-avance" data-pj-id="<?= e($p['id']) ?>" data-pj-caps="<?= e(json_encode(array_values(array_intersect($p['historia'], $apar)) ?: ($p['historia'] ?: [$primerLectura]))) ?>">
      <?php if ($p['relato']): ?>
      <a class="boton boton-grande pj-leer" href="<?= e(personaje_url($p['id']) . '&ver=historia') ?>">Leer su historia <?= icono('flecha', 18) ?></a>
      <a class="pj-leer-biblia" href="<?= e($urlCap($primerLectura)) ?>" data-pj-leer>O lee sus capítulos en la Biblia →</a>
      <?php else: ?>
      <a class="boton boton-grande pj-leer" href="<?= e($urlCap($primerLectura)) ?>" data-pj-leer>Leer sus capítulos en la Biblia <?= icono('flecha', 18) ?></a>
      <?php endif; ?>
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

    <?php
    $arbol = personaje_arbol_genealogico($p, 1);
    if ($arbol['asc'] || $arbol['desc']):
      $etiquetaGen = function (int $g): string {
          if ($g < 0) return [-1 => 'Padres / Antepasados', -2 => 'Abuelos / Anteriores', -3 => 'Bisabuelos / Anteriores'][$g] ?? 'Generación -' . abs($g);
          if ($g > 0) return [1 => 'Hijos / Descendientes', 2 => 'Nietos / Posteriores', 3 => 'Bisnietos / Posteriores'][$g] ?? 'Generación +' . $g;
          return 'Protagonista';
      };
      $etapasArbol = [];
      foreach (etapas() as $et) $etapasArbol[$et['id']] = ['nombre' => $et['nombre'], 'color' => $et['color'], 'texto' => $et['texto']];
      $estiloEtapa = function (?int $et) use ($etapasArbol): string {
          return $et && isset($etapasArbol[$et]) ? ' style="--et:' . e($etapasArbol[$et]['color']) . ';--et-t:' . e($etapasArbol[$et]['texto']) . '"' : '';
      };
      $lineaAparece = fn(array $n): string => !empty($n['aparece']) ? '<small class="pj-arbol-aparece" data-sin-citas>Aparece: ' . e($n['aparece']['ref']) . '</small>' : '';
      $renderNodo = function (array $n, string $extra = '', bool $esHijo = true, int $gen = 0) use ($estiloEtapa, $lineaAparece): string {
          $exp = !empty($n['mas_asc']) || !empty($n['mas_desc']);
          $tag = $n['id'] ? 'a href="' . e(personaje_url($n['id'])) . '"' : ($exp ? 'button type="button"' : 'span');
          $cierre = $n['id'] ? 'a' : ($exp ? 'button' : 'span');
          $attrs = 'class="pj-arbol-nodo' . ($extra ? ' ' . $extra : '') . '" data-key="' . e($n['key']) . '" data-gen="' . $gen . '"' . ($exp ? ' data-mas="1"' : '');
          if (!empty($n['enlaces'])) $attrs .= ' data-enlaces="' . e(json_encode($n['enlaces'])) . '" data-dir="' . ($esHijo ? 'desc' : 'asc') . '"';
          $attrs .= $estiloEtapa($n['etapa'] ?? null);
          $badge = $exp ? '<span class="pj-arbol-mas" aria-label="Tiene más familiares">+</span>' : '';
          $relTxt = trim(($n['rel'] ?? '') . (!empty($n['cita']) ? ' · ' . $n['cita'] : ''));
          return '<' . $tag . ' ' . $attrs . '><span class="pj-avatar pj-avatar-chico" aria-hidden="true">' . e(iniciales($n['nombre'])) . '</span><span class="pj-arbol-txt"><b>' . e($n['nombre']) . '</b>' . ($relTxt !== '' ? '<small data-sin-citas>' . e($relTxt) . '</small>' : '') . $lineaAparece($n) . '</span>' . $badge . '</' . $cierre . '>';
      };
      $renderArbol = function (array $arb, int $limite) use ($p, $etiquetaGen, $renderNodo, $estiloEtapa, $lineaAparece): string {
          $ascKeys = array_slice(array_keys($arb['asc']), 0, $limite);
          $ascOrden = array_reverse($ascKeys, true);
          $descKeys = array_slice(array_keys($arb['desc']), 0, $limite);
          ob_start();
          ?>
          <div class="pj-arbol" data-pj-arbol>
            <svg class="pj-arbol-svg" aria-hidden="true"></svg>
            <?php foreach ($ascOrden as $g): ?>
              <div class="pj-arbol-nivel">
                <div class="pj-arbol-fila"><?php foreach ($arb['asc'][$g] as $n) echo $renderNodo($n, '', false, -$g); ?></div>
              </div>
            <?php endforeach; ?>
            <div class="pj-arbol-nivel pj-arbol-centro">
              <div class="pj-arbol-fila">
                <span class="pj-arbol-nodo pj-arbol-actual" data-key="<?= e($p['id']) ?>" data-gen="0"<?= $estiloEtapa($arb['etapa'] ?? null) ?>>
                  <span class="pj-avatar pj-avatar-chico" aria-hidden="true"><?= e(iniciales($p['nombre'])) ?></span>
                  <span class="pj-arbol-txt"><b><?= e($p['nombre']) ?></b><?= $lineaAparece($arb) ?></span>
                </span>
                <?php foreach ($arb['parejas'] as $par) echo $renderNodo($par, 'pj-arbol-pareja', true, 0); ?>
              </div>
            </div>
            <?php foreach ($descKeys as $g): ?>
              <div class="pj-arbol-nivel">
                <div class="pj-arbol-fila"><?php foreach ($arb['desc'][$g] as $n) echo $renderNodo($n, '', true, $g); ?></div>
              </div>
            <?php endforeach; ?>
          </div>
          <?php
          return (string)ob_get_clean();
      };
    ?>
    <section class="pj-arbol-sec" aria-label="Árbol genealógico">
      <div class="pj-arbol-cab">
        <div>
          <h2>Ascendencia y descendencia</h2>
          <p class="ayuda" style="margin:4px 0 0">Toca un nombre para ver su ficha, o explora el árbol paso a paso.</p>
        </div>
        <button type="button" class="boton boton-pequeno boton-claro" data-abrir="dlg-arbol">Explorar árbol →</button>
      </div>
      <?= $renderArbol($arbol, 1) ?>
      <?php if (in_array($p['id'], ['maria', 'jesus'], true)): ?>
      <details class="pj-nota-arbol">
        <summary>¿Por qué Elí aparece como padre de María en Lucas 3:23?</summary>
        <div class="pj-nota-arbol-cuerpo">
          <p>Aunque la Biblia no nombra directamente a los padres de María, el contraste entre los dos Evangelios aclara el vínculo:</p>
          <ul>
            <li><strong>En el griego original (Lucas 3:23):</strong> El texto dice literalmente <em>«de José, de Elí»</em> (<code>τοῦ Ἠλί</code>), sin escribir la palabra «hijo» (<em>huiós</em>). Indica pertenencia familiar directa.</li>
            <li><strong>En los registros judíos:</strong> Solo se anotaban varones. Cuando un padre no tenía hijos varones, el esposo de su hija (el yerno) ocupaba ese lugar en la lista oficial para preservar la herencia familiar (como en Números 27). No se usaba «yerno» en genealogías formales.</li>
            <li><strong>Mateo vs. Lucas:</strong> <strong>Mateo 1:16</strong> dice que Jacob <em>«engendró»</em> (<em>egénnesen</em>) a José (línea legal y real por Salomón). <strong>Lucas 3:23</strong> evita ese verbo y conecta por <strong>Elí</strong>, el suegro de José, trazando así la línea biológica de <strong>María</strong> hasta David por <strong>Natán</strong>.</li>
          </ul>
        </div>
      </details>
      <?php endif; ?>
    </section>
    <dialog id="dlg-arbol" class="hoja-lateral" aria-labelledby="dlg-arbol-tit" data-arbol-inicial="<?= e($p['id']) ?>" data-etapas="<?= e(json_encode($etapasArbol, JSON_UNESCAPED_UNICODE)) ?>">
      <div class="hoja-lat-cab">
        <div class="arbol-titulo">
          <button type="button" class="boton-redondo" data-arbol-atras hidden aria-label="Reiniciar árbol"><?= icono('atras', 18) ?></button>
          <div>
            <p class="sobretitulo">Árbol genealógico interactivo</p>
            <h2 id="dlg-arbol-tit"><?= e($p['nombre']) ?></h2>
          </div>
          <form method="dialog" class="arbol-cerrar"><button class="hoja-cerrar" aria-label="Cerrar panel"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button></form>
        </div>
        <div class="arbol-acciones">
          <button type="button" class="boton boton-pequeno" data-arbol-guardar>Guardar</button>
          <span class="pj-arbol-descarga">
            <select data-arbol-formato aria-label="Formato de descarga">
              <option value="svg">SVG</option>
              <option value="png">PNG</option>
              <option value="jpg">JPG</option>
            </select>
            <button type="button" class="boton boton-pequeno boton-claro" data-arbol-descargar>Descargar</button>
          </span>
          <button type="button" class="boton boton-pequeno boton-claro" data-arbol-ampliar aria-pressed="false">Ampliar</button>
          <a class="boton boton-pequeno boton-claro" data-arbol-ficha href="<?= e(personaje_url($p['id'])) ?>">Ver ficha →</a>
        </div>
      </div>
      <div class="pj-arbol-herramientas">
        <p class="ayuda" data-arbol-resumen style="margin:0">Toca <strong>+</strong>/<strong>−</strong> para desplegar u ocultar, o arrastra cualquier nombre para moverlo.</p>
        <div class="pj-arbol-zoom">
          <button type="button" class="boton-redondo" data-arbol-zoom="-0.15" aria-label="Alejar">−</button>
          <span data-arbol-zoom-pct>100%</span>
          <button type="button" class="boton-redondo" data-arbol-zoom="0.15" aria-label="Acercar">+</button>
          <button type="button" class="boton boton-pequeno boton-claro" data-arbol-mostrar hidden>Mostrar ocultos (<span data-arbol-ocultos-n>0</span>)</button>
          <button type="button" class="boton boton-pequeno boton-claro" data-arbol-ajustar>Ajustar</button>
          <button type="button" class="boton boton-pequeno boton-claro" data-arbol-reorganizar>Reorganizar</button>
        </div>
      </div>
      <div class="hoja-lat-cuerpo" data-arbol-cuerpo><?= $renderArbol($arbol, 1) ?></div>
    </dialog>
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
