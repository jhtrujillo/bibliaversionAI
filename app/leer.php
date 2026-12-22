<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

$plan = plan_lectura();
$libro = preg_replace('/[^a-z0-9-]/', '', (string)($_GET['libro'] ?? ''));
$cap = (int)($_GET['cap'] ?? 0);
if ($libro === '' && $plan) { $libro = $plan[0]['libro']; $cap = $plan[0]['cap']; }
$C = capitulo($libro, $cap);
if (!$C) {
    http_response_code(404);
    cabecera('Capítulo no encontrado · BibliaversionAI');
    echo '<section class="envoltura hero"><h1>No encontramos ese capítulo</h1><p class="hero-sub">Puede que aún esté en traducción.</p><p><a class="boton" href="' . e(base_url('biblioteca.php')) . '">Ver la gran historia</a></p></section>';
    pie();
    exit;
}
$pjId = preg_replace('/[^a-z0-9-]/', '', (string)($_GET['personaje'] ?? ''));
$pj = $pjId !== '' ? personaje($pjId) : null;
$pjVersos = $pj ? personaje_versos_capitulo($pj, $libro, $cap) : [];
if ($pj && $pjVersos) {
    $C['escenas'] = filtrar_escenas_por_versos($C['escenas'], $pjVersos);
}
$modo = ($_GET['modo'] ?? '') === 'corrido' ? 'corrido' : 'historias';
$pos = posicion_en_plan($libro, $cap);
$etapa = etapa_por_id($plan[$pos]['etapa'] ?? 1);
$parteTxt = parte_nombre($etapa, $plan[$pos]['parte'] ?? null);
$sig = $plan[$pos + 1] ?? null;
$ant = $pos > 0 ? $plan[$pos - 1] : null;
if ($pj) {
    $rutaPj = personaje_apariciones($pj);
    $idxPj = array_search($libro . ':' . $cap, $rutaPj, true);
    $a = $idxPj !== false ? ($rutaPj[$idxPj - 1] ?? null) : null;
    $s = $idxPj !== false ? ($rutaPj[$idxPj + 1] ?? null) : ($rutaPj[0] ?? null);
    $ant = $a ? (function ($k) { [$l, $c] = explode(':', $k); return ['libro' => $l, 'cap' => (int)$c]; })($a) : null;
    $sig = $s ? (function ($k) { [$l, $c] = explode(':', $k); return ['libro' => $l, 'cap' => (int)$c]; })($s) : null;
}
$cat = catalogo();
$urlCap = fn($p, $m = null) => base_url('leer.php?libro=' . $p['libro'] . '&cap=' . $p['cap'] . ($m ? '&modo=' . $m : '') . ($pj ? '&personaje=' . rawurlencode($pj['id']) : ''));
$sigNombre = $sig ? $cat[$sig['libro']]['nombre'] . ' ' . $sig['cap'] : '';

$u = db_ok() ? usuario_actual() : null;
$pjCap = personajes_en_capitulo($libro, $cap);
$ens = ensenanza_capitulo($libro, $cap);
$dev = devocional_capitulo($libro, $cap);
$det = detalles_capitulo($libro, $cap);
$expl = explicaciones_capitulo($libro, $cap);
$tieneOriginal = original_existe($libro, $cap);
$tieneAudio = audio_existe($libro, $cap);
$audioJs = $tieneAudio ? ['src' => base_url('api/audio.php?libro=' . $libro . '&cap=' . $cap) . '&t=' . filemtime(audio_archivo($libro, $cap)), 'tiempos' => (object)audio_tiempos($libro, $cap)] : null;
$esAdmin = es_admin($u ?? null);
$esGriego = idioma_original($libro) === 'griego';
$idiomaOrig = $esGriego ? 'griego' : 'hebreo';
$letraOrig = $esGriego ? 'α' : 'א';
$x = $C['extras'];
$clave = null;
if (!empty($x['clave'])) {
    $t = texto_verso($C, (int)$x['clave']);
    if ($t) $clave = ['ref' => $C['titulo'] . ':' . (int)$x['clave'], 'texto' => $t];
}
$quiz = array_values(array_filter($x['quiz'] ?? [], fn($q) => isset($q['pregunta'], $q['opciones'], $q['correcta'])));

// ---- Tarjetas ----
$tarjetas = [];
$tarjetas[] = ['tipo' => 'portada', 'nav' => 'Portada'];
if ($C['antes']) $tarjetas[] = ['tipo' => 'antes', 'nav' => 'Antes de leer'];
$numEsc = count($C['escenas']);
foreach ($C['escenas'] as $i => $esc) {
    $tipo = tipo_escena($esc['titulo'], $i);
    $tarjetas[] = ['tipo' => 'escena', 'nav' => $esc['titulo'], 'esc' => $esc, 'ilus' => $tipo, 'color' => color_escena($tipo), 'n' => $i + 1];
}
$coloresVida = ['#C2410C', '#5B21B6', '#0F766E', '#9F1239', '#1E3A8A'];
$cv = 0;
foreach ($C['vida'] as $v) {
    $jesus = stripos($v['titulo'], 'Jesús') !== false;
    $tarjetas[] = ['tipo' => 'vida', 'nav' => $v['titulo'], 'vida' => $v, 'color' => $jesus ? '#1F7A4D' : $coloresVida[$cv++ % count($coloresVida)], 'jesus' => $jesus];
}
if ($ens) $tarjetas[] = ['tipo' => 'ensenanza', 'nav' => 'Enseñanza bíblica'];
if ($dev) $tarjetas[] = ['tipo' => 'devocional', 'nav' => 'Devocional'];
if ($det) $tarjetas[] = ['tipo' => 'detalles', 'nav' => 'Detalles poco conocidos'];
if ($pjCap) $tarjetas[] = ['tipo' => 'personajes', 'nav' => 'Quiénes aparecen'];
if ($clave) $tarjetas[] = ['tipo' => 'clave', 'nav' => 'Versículo clave'];
if ($quiz) $tarjetas[] = ['tipo' => 'quiz', 'nav' => 'Mini quiz'];
if ($C['oracion']) $tarjetas[] = ['tipo' => 'reto', 'nav' => 'Oración'];
if ($C['notas']) $tarjetas[] = ['tipo' => 'notas', 'nav' => 'Notas del original'];
$tarjetas[] = ['tipo' => 'comunidad', 'nav' => 'Comunidad'];
$tarjetas[] = ['tipo' => 'final', 'nav' => 'Final del capítulo'];
$total = count($tarjetas);

$datosJs = [
    'libro' => $libro, 'cap' => $cap, 'titulo' => $C['titulo'], 'etapa' => $etapa['nombre'],
    'notas' => array_map(fn($n) => ['ref' => $n['ref'], 'termino' => $n['termino'], 'original' => $n['original'], 'texto' => md_plain($n['texto'])], $C['notas']),
    'quiz' => array_map(fn($q) => ['pregunta' => $q['pregunta'], 'opciones' => array_values($q['opciones']), 'correcta' => (int)$q['correcta']], $quiz),
    'siguiente' => $sig ? $urlCap($sig, $modo === 'corrido' ? 'corrido' : null) : null,
    'logueado' => (bool)$u,
    'explicaciones' => (object)$expl,
];

$titulo = $C['titulo'] . ' · ' . ($C['escenas'][0]['titulo'] ?? '') . ' · BibliaversionAI';
$desc = md_plain($C['antes']);

function pj_franja(array $lista, bool $titulo = true): void {
    ?><section class="pj-franja" aria-label="Personajes de este capítulo">
      <?php if ($titulo): ?><div class="pj-franja-cab"><h2>En este capítulo</h2><a href="<?= e(base_url('personajes.php')) ?>">Ver todos</a></div><?php endif; ?>
      <div class="pj-franja-fila">
        <?php foreach ($lista as $i => $p): $et = etapa_por_id($p['etapa']); ?>
          <a class="<?= $i === 0 ? 'pj-franja-prim' : '' ?>" href="<?= e(personaje_url($p['id'])) ?>" style="--etapa:<?= e($et['color']) ?>;--etapa-texto:<?= e($et['texto']) ?>">
            <span class="pj-avatar" aria-hidden="true"><?= e(iniciales($p['nombre'])) ?></span>
            <b><?= e($p['nombre']) ?></b>
            <span><?= e($p['frase']) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </section><?php
}

function bloque_escena_html(array $esc): string {
    $h = '';
    foreach ($esc['html'] as $p) {
        $cls = str_starts_with(strip_tags($p), '—') || preg_match('/^<sup[^>]*>\d+<\/sup>—/u', $p) ? ' class="dialogo"' : '';
        // Poesía (Salmos, Proverbios, profetas): conserva cada línea
        if (str_contains(trim($p), "\n")) {
            $cls = ' class="poesia"';
            $p = preg_replace('/\s*\n\s*/u', '<br>', trim($p));
        }
        $h .= '<p' . $cls . '>' . $p . '</p>';
    }
    return $h;
}

if ($modo === 'corrido') {
    cabecera($titulo, ['activo' => 'leer', 'clase' => 'pagina-corrido', 'descripcion' => $desc]);
    ?>
<article class="corrido" style="--etapa:<?= e($etapa['color']) ?>;--etapa-titulo:<?= e($etapa['texto'] === '#FFFFFF' ? $etapa['color'] : '#1C1A17') ?>">
  <header class="corrido-cab" style="--etapa-texto:<?= e($etapa['texto']) ?>">
    <div class="envoltura-lectura">
      <div class="corrido-acciones">
        <span class="chip">Etapa <?= $etapa['id'] ?> · <?= e($etapa['nombre']) ?><?= $parteTxt ? ' · ' . e($parteTxt) : '' ?></span>
        <span class="grupo-botones">
          <a class="boton-redondo" href="<?= e(base_url('libros.php?libro=' . $libro)) ?>" aria-label="Capítulos de <?= e($C['titulo']) ?>"><?= icono('libros', 18) ?></a>
          <?php if ($tieneOriginal): ?><button type="button" class="boton-redondo boton-heb" data-interlineal-toggle aria-pressed="false" aria-label="Mostrar el <?= $idiomaOrig ?> debajo de cada versículo" title="<?= ucfirst($idiomaOrig) ?> bajo cada versículo"><?= $letraOrig ?></button><?php endif; ?>
          <?php if ($tieneAudio): ?><button type="button" class="boton-redondo boton-escuchar" data-escuchar aria-label="Escuchar este capítulo" title="Escuchar">▶</button><?php endif; ?>
          <?php if ($esAdmin): ?><a class="boton-redondo" href="<?= e(base_url('narrar.php?libro=' . $libro . '&cap=' . $cap)) ?>" aria-label="Narrar este capítulo" title="Narrar">🎙</a><?php endif; ?>
          <button type="button" class="boton-redondo" data-abrir="dlg-aa" aria-label="Ajustes de lectura">Aa</button>
          <a class="boton boton-pequeno boton-claro" href="<?= e($urlCap(['libro' => $libro, 'cap' => $cap])) ?>">Modo historias</a>
        </span>
      </div>
      <h1><?= e($C['titulo']) ?></h1>
      <p class="corrido-sub"><?= e($C['escenas'][0]['titulo'] ?? '') ?></p>
    </div>
  </header>
  <div class="envoltura-lectura">
    <aside class="antes"><strong>Antes de leer</strong><p><?= md_inline($C['antes']) ?></p></aside>
    <?php if ($pj): ?>
      <div class="pj-lectura-aviso">
        <span>Leyendo versículos de <strong><?= e($pj['nombre']) ?></strong><?= $pjVersos ? ' (' . count($pjVersos) . ')' : '' ?></span>
        <span><a href="<?= e(personaje_url($pj['id'])) ?>">Su ficha</a> · <a href="<?= e(base_url('leer.php?libro=' . $libro . '&cap=' . $cap . '&modo=corrido')) ?>">Capítulo completo</a></span>
      </div>
    <?php endif; ?>
    <?php if ($expl): ?><p class="aviso-explica"><span aria-hidden="true">?</span> Toca cualquier versículo para ver qué significa.</p><?php endif; ?>
    <div class="texto-biblico">
      <?php foreach ($C['escenas'] as $esc): if (str_ends_with($esc['titulo'], '(continúa)')): ?>
        <?= bloque_escena_html($esc) ?>
      <?php else: ?>
        <h2><?= e($esc['titulo']) ?></h2>
        <?= bloque_escena_html($esc) ?>
      <?php endif; endforeach; ?>
    </div>
    <?php if ($C['notas']): ?><p class="ayuda">Toca las palabras subrayadas para ver el idioma original.</p><?php endif; ?>
    <?php if ($ens) ensenanza_bloque($ens); ?>
    <?php if ($dev) devocional_bloque($dev); ?>
    <?php if ($det) detalles_bloque($det); ?>
    <?php if ($pjCap) pj_franja($pjCap); ?>
    <section class="vida-corrido">
      <h2>Para tu vida <em>hoy</em></h2>
      <?php foreach ($C['vida'] as $v): ?>
        <div class="vida-item"><h3><?= md_inline($v['titulo']) ?></h3><p><?= md_inline($v['texto']) ?></p></div>
      <?php endforeach; ?>
      <?php if ($C['oracion']): ?><div class="vida-item oracion"><h3>Oración breve</h3><p><?= md_inline($C['oracion']) ?></p></div><?php endif; ?>
    </section>
    <?php if ($C['notas']): ?>
    <section class="notas-corrido" id="notas">
      <h2>Notas del texto original</h2>
      <?php foreach ($C['notas'] as $n): ?>
        <div class="nota-item"><span class="nota-ref"><?= e($n['ref']) ?></span><h3><?= e($n['termino']) ?> <?php if ($n['original']): ?><em><?= e($n['original']) ?></em><?php endif; ?></h3><p><?= md_inline($n['texto']) ?></p></div>
      <?php endforeach; ?>
    </section>
    <?php endif; ?>
    <section class="comunidad" data-comunidad id="comunidad"><h2>Comunidad</h2><div data-comentarios><p class="ayuda">Cargando comentarios…</p></div></section>
    <div class="final-corrido">
      <button type="button" class="boton boton-grande" data-marcar-leido><?= icono('check') ?> <span>Marcar como leído</span></button>
      <div class="paginacion">
        <?php if ($ant): ?><a class="boton boton-claro" href="<?= e($urlCap($ant, 'corrido')) ?>"><?= icono('atras', 18) ?> <?= e($cat[$ant['libro']]['nombre'] . ' ' . $ant['cap']) ?></a><?php endif; ?>
        <?php if ($sig): ?><a class="boton" href="<?= e($urlCap($sig, 'corrido')) ?>"><?= e($sigNombre) ?> <?= icono('flecha', 18) ?></a><?php endif; ?>
      </div>
    </div>
  </div>
</article>
<?php
    include __DIR__ . '/inc/dialogos.php';
    echo original_para_lector($C, $libro, $cap);
    echo '<script>window.BV_CAP = ' . json_encode($datosJs, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . ';' . ($audioJs ? 'window.BV_AUDIO = ' . json_encode($audioJs, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . ';' : '') . '</script>';
    pie(['activo' => 'leer']);
    exit;
}

// ---------------- Modo historias ----------------
cabecera($titulo, ['activo' => 'leer', 'clase' => 'pagina-historias', 'sin_barra' => true, 'descripcion' => $desc]);
?>
<div class="historias" data-historias style="--etapa:<?= e($etapa['color']) ?>;--etapa-texto:<?= e($etapa['texto']) ?>" data-total="<?= $total ?>">
  <div class="hist-top">
    <div class="hist-barras" aria-hidden="true"><?php for ($i = 0; $i < $total; $i++): ?><span></span><?php endfor; ?></div>
    <div class="hist-fila">
      <a class="boton-redondo" href="<?= e(base_url('')) ?>" aria-label="Cerrar y volver al inicio"><?= icono('cerrar', 18) ?></a>
      <span class="hist-contador" aria-live="polite"><span data-actual>1</span> de <?= $total ?></span>
      <span class="grupo-botones">
        <a class="boton-redondo" href="<?= e(base_url('libros.php?libro=' . $libro)) ?>" aria-label="Ver todos los capítulos de este libro"><?= icono('libros', 18) ?></a>
        <?php if ($tieneAudio): ?><button type="button" class="boton-redondo boton-escuchar" data-escuchar aria-label="Escuchar este capítulo" title="Escuchar">▶</button><?php endif; ?>
        <button type="button" class="boton-redondo" data-abrir="dlg-aa" aria-label="Ajustes de lectura">Aa</button>
        <a class="boton-pildora" href="<?= e($urlCap(['libro' => $libro, 'cap' => $cap], 'corrido')) ?>">De corrido</a>
      </span>
    </div>
  </div>

  <nav class="hist-indice" aria-label="Tarjetas del capítulo">
    <a class="hist-volver" href="<?= e(base_url('')) ?>"><span class="marca-icono"><?= icono('libro', 20) ?></span><span class="marca-texto">Bibliaversion<span>AI</span></span></a>
    <p class="sobretitulo">Etapa <?= $etapa['id'] ?> · <?= e($etapa['nombre']) ?><?= $parteTxt ? ' · ' . e($parteTxt) : '' ?></p>
    <p class="hist-indice-titulo"><?= e($C['titulo']) ?></p>
    <a class="hist-indice-libro" href="<?= e(base_url('libros.php?libro=' . $libro)) ?>">Todos los capítulos <?= icono('adelante', 14) ?></a>
    <ol>
      <?php foreach ($tarjetas as $i => $t): ?>
        <li><button type="button" data-ir="<?= $i ?>"><span class="punto" style="background:<?= e($t['color'] ?? 'var(--etapa)') ?>"></span><?= e($t['nav']) ?></button></li>
      <?php endforeach; ?>
    </ol>
  </nav>

  <div class="hist-pista" data-pista tabindex="0" aria-label="Capítulo en tarjetas. Usa las flechas para avanzar">
  <?php foreach ($tarjetas as $i => $t): ?>
    <?php if ($t['tipo'] === 'portada'): ?>
      <section class="tarjeta t-portada<?= $etapa['texto'] !== '#FFFFFF' ? ' t-clara' : '' ?>" aria-label="Portada">
        <div class="ilus-fondo" data-parallax><?= ilustracion('portada') ?></div>
        <div class="t-contenido entra">
          <span class="chip chip-blanco">Etapa <?= $etapa['id'] ?> · <?= e($etapa['nombre']) ?><?= $parteTxt ? ' · ' . e($parteTxt) : '' ?></span>
          <h1><?= e($C['titulo']) ?></h1>
          <p class="portada-sub"><?= e($C['escenas'][0]['titulo'] ?? '') ?></p>
          <p class="portada-meta"><?= $total ?> tarjetas · <?= (int)$C['total_versos'] ?> versículos · unos <?= max(3, (int)round($total * 0.6)) ?> minutos</p>
        </div>
      </section>
    <?php elseif ($t['tipo'] === 'antes'): ?>
      <section class="tarjeta t-texto t-amarilla" aria-label="Antes de leer">
        <div class="t-contenido entra"><span class="sobretitulo">Antes de leer</span><p class="t-frase"><?= md_inline($C['antes']) ?></p></div>
      </section>
    <?php elseif ($t['tipo'] === 'escena'): $esc = $t['esc']; ?>
      <section class="tarjeta t-escena" aria-label="<?= e($esc['titulo']) ?>" style="--escena:<?= e($t['color']) ?>">
        <div class="escena-ilus"><div data-parallax><?= ilustracion($t['ilus']) ?></div></div>
        <div class="escena-hoja">
          <div class="escena-cab">
            <div class="entra"><span class="sobretitulo">Escena <?= $t['n'] ?> de <?= $numEsc ?><?= $esc['primer_verso'] ? ' · vv. ' . $esc['primer_verso'] . ($esc['ultimo_verso'] !== $esc['primer_verso'] ? '–' . $esc['ultimo_verso'] : '') : '' ?></span>
              <h2><?= e($esc['titulo']) ?></h2></div>
            <?php if ($tieneOriginal && $esc['primer_verso']): ?><button type="button" class="boton-redondo boton-borde boton-heb" data-original-abrir="<?= (int)$esc['primer_verso'] ?>" aria-label="Ver esta escena en <?= $idiomaOrig ?> original" title="Ver en <?= $idiomaOrig ?>"><?= $letraOrig ?></button><?php endif; ?>
            <button type="button" class="boton-redondo boton-borde" data-compartir="<?= (int)$esc['primer_verso'] ?>" aria-label="Compartir un versículo de esta escena"><?= icono('compartir', 18) ?></button>
          </div>
          <?php if ($pj && $t['n'] === 1): ?>
            <div class="pj-lectura-aviso">
              <span>Versículos de <strong><?= e($pj['nombre']) ?></strong><?= $pjVersos ? ' (' . count($pjVersos) . ')' : '' ?></span>
              <span><a href="<?= e(personaje_url($pj['id'])) ?>">Su ficha</a> · <a href="<?= e(base_url('leer.php?libro=' . $libro . '&cap=' . $cap)) ?>">Capítulo completo</a></span>
            </div>
          <?php endif; ?>
          <div class="texto-biblico"><?= bloque_escena_html($esc) ?></div>
        </div>
      </section>
    <?php elseif ($t['tipo'] === 'vida'): $v = $t['vida']; ?>
      <section class="tarjeta t-texto" aria-label="<?= e($v['titulo']) ?>" style="--fondo:<?= e($t['color']) ?>">
        <div class="t-contenido entra">
          <span class="sobretitulo"><?= $t['jesus'] ? '¿Dónde vemos a Jesús aquí?' : 'Para tu vida hoy' ?></span>
          <?php if (!$t['jesus']): ?><h2><?= md_inline($v['titulo']) ?></h2><?php endif; ?>
          <p class="t-frase<?= mb_strlen($v['texto']) > 260 ? ' t-frase-larga' : '' ?>"><?= md_inline($v['texto']) ?></p>
        </div>
      </section>
    <?php elseif ($t['tipo'] === 'devocional' && $dev): ?>
      <section class="tarjeta t-panel" aria-label="Devocional del capítulo">
        <div class="t-contenido t-scroll dev-tarjeta">
          <span class="sobretitulo">Devocional · <?= e($dev['tiempo']) ?></span>
          <h2><?= e($dev['titulo']) ?></h2>
          <?php devocional_cuerpo_html($dev); ?>
        </div>
      </section>
    <?php elseif ($t['tipo'] === 'detalles' && $det): ?>
      <section class="tarjeta t-panel" aria-label="Detalles poco conocidos">
        <div class="t-contenido t-scroll dev-tarjeta">
          <span class="sobretitulo">Curiosidades bíblicas · <?= count($det['items']) ?> datos</span>
          <h2><?= e($det['titulo']) ?></h2>
          <?php detalles_cuerpo_html($det); ?>
        </div>
      </section>
    <?php elseif ($t['tipo'] === 'clave'): ?>
      <section class="tarjeta t-texto t-amarilla t-clave" aria-label="Versículo clave">
        <div class="t-contenido entra">
          <span class="sobretitulo">Versículo para memorizar</span>
          <p class="clave-texto">«<?= e($clave['texto']) ?>»</p>
          <span class="clave-ref"><?= e($clave['ref']) ?></span>
          <button type="button" class="boton boton-oscuro" data-compartir="<?= (int)$x['clave'] ?>">Compartir como imagen</button>
        </div>
      </section>
    <?php elseif ($t['tipo'] === 'quiz'): ?>
      <section class="tarjeta t-panel" aria-label="Mini quiz">
        <div class="t-contenido t-scroll">
          <span class="sobretitulo">Mini quiz</span>
          <h2>¿Qué recuerdas?</h2>
          <div data-quiz></div>
          <p class="quiz-puntaje" data-quiz-puntaje aria-live="polite">Responde las <?= count($quiz) ?> preguntas</p>
        </div>
      </section>
    <?php elseif ($t['tipo'] === 'reto'): ?>
      <section class="tarjeta t-panel t-oscura" aria-label="Oración">
        <div class="t-contenido t-scroll">
          <?php if ($C['oracion']): ?>
            <div class="oracion-caja"><span class="sobretitulo">Oración breve</span><p><?= md_inline($C['oracion']) ?></p></div>
          <?php endif; ?>
          <form class="gracias" data-gracias>
            <p>Escribe tres cosas por las que das gracias hoy:</p>
            <?php for ($g = 1; $g <= 3; $g++): ?>
              <label>Gracias <?= $g ?><input type="text" maxlength="280" name="g<?= $g ?>" placeholder="Hoy agradezco por…" autocomplete="off"></label>
            <?php endfor; ?>
            <p class="ayuda" data-gracias-estado><?= $u ? 'Se guarda en tu cuenta. Solo tú lo ves.' : 'Se guarda solo en este dispositivo.' ?></p>
          </form>
        </div>
      </section>
    <?php elseif ($t['tipo'] === 'notas'): ?>
      <section class="tarjeta t-panel t-notas" aria-label="Notas del texto original" id="notas">
        <div class="t-contenido t-scroll">
          <h2>Notas del texto original</h2>
          <?php foreach ($C['notas'] as $n): ?>
            <div class="nota-item"><span class="nota-ref"><?= e($n['ref']) ?></span><h3><?= e($n['termino']) ?> <?php if ($n['original']): ?><em><?= e($n['original']) ?></em><?php endif; ?></h3><p><?= md_inline($n['texto']) ?></p></div>
          <?php endforeach; ?>
        </div>
      </section>
    <?php elseif ($t['tipo'] === 'ensenanza'): ?>
      <section class="tarjeta t-panel" aria-label="Enseñanza bíblica">
        <div class="t-contenido t-scroll"><?php ensenanza_bloque($ens, false); ?></div>
      </section>
    <?php elseif ($t['tipo'] === 'personajes'): ?>
      <section class="tarjeta t-panel" aria-label="Quiénes aparecen">
        <div class="t-contenido t-scroll">
          <span class="sobretitulo">Personajes</span>
          <h2>Quiénes aparecen en este capítulo</h2>
          <?php pj_franja($pjCap, false); ?>
        </div>
      </section>
    <?php elseif ($t['tipo'] === 'comunidad'): ?>
      <section class="tarjeta t-panel" aria-label="Comunidad" data-comunidad>
        <div class="t-contenido t-scroll">
          <span class="sobretitulo">Comunidad</span>
          <h2>¿Qué te habló este capítulo?</h2>
          <div data-comentarios><p class="ayuda">Cargando comentarios…</p></div>
        </div>
      </section>
    <?php else: ?>
      <section class="tarjeta t-texto t-amarilla t-final" aria-label="Final del capítulo">
        <div class="t-contenido entra">
          <h2 data-final-titulo>¡Terminaste <?= e($C['titulo']) ?>!</h2>
          <p data-final-texto>Márcalo como leído para sumar el día a tu semana.</p>
          <button type="button" class="boton boton-oscuro boton-grande" data-marcar-leido><?= icono('check') ?> <span>Marcar como leído</span></button>
          <?php if ($sig): ?><a class="boton boton-borde-oscuro boton-grande" href="<?= e($urlCap($sig)) ?>">Seguir con <?= e($sigNombre) ?> <?= icono('flecha', 18) ?></a><?php endif; ?>
        </div>
      </section>
    <?php endif; ?>
  <?php endforeach; ?>
  </div>

  <div class="hist-controles">
    <button type="button" class="boton-redondo boton-grande-redondo" data-prev aria-label="Tarjeta anterior"><?= icono('atras', 22) ?></button>
    <span class="hist-ayuda">Desliza, usa las flechas o el teclado</span>
    <button type="button" class="boton-redondo boton-grande-redondo boton-principal" data-next aria-label="Tarjeta siguiente"><?= icono('adelante', 22) ?></button>
  </div>
</div>
<?php
include __DIR__ . '/inc/dialogos.php';
echo original_para_lector($C, $libro, $cap);
echo '<script>window.BV_CAP = ' . json_encode($datosJs, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . ';' . ($audioJs ? 'window.BV_AUDIO = ' . json_encode($audioJs, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . ';' : '') . '</script>';
pie(['sin_barra' => true]);
