<?php
// Modo narrador: guion para grabar, subida del MP3 y sincronización de versículos (solo administradores).
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

$u = db_ok() ? usuario_actual() : null;
if (!$u) { header('Location: ' . base_url('entrar.php?volver=' . urlencode($_SERVER['REQUEST_URI'] ?? base_url('narrar.php')))); exit; }
if (!es_admin($u)) { http_response_code(403); cabecera('Narrar · BibliaversionAI'); echo '<section class="envoltura hero"><h1>Solo para administradores</h1></section>'; pie(); exit; }

$cat = catalogo();
$libro = preg_replace('/[^a-z0-9-]/', '', (string)($_GET['libro'] ?? 'genesis'));
if (!isset($cat[$libro])) $libro = 'genesis';
$cap = max(1, (int)($_GET['cap'] ?? 1));
if (!isset($cat[$libro]['capitulos'][$cap])) $cap = (int)array_key_first($cat[$libro]['capitulos']);
$C = capitulo($libro, $cap);
$versos = versos_del_capitulo($C);
$titulo = $C['titulo'];

// Título del salmo u otra línea antes del versículo 1 (sí se lee)
$intro = '';
$primero = $C['escenas'][0]['parrafos'][0] ?? '';
if ($primero !== '' && !preg_match('/^\s*[⁰¹²³⁴⁵⁶⁷⁸⁹]/u', $primero)) {
    $intro = trim(preg_split('/[⁰¹²³⁴⁵⁶⁷⁸⁹]/u', md_plain($primero))[0]);
}
// Versículos agrupados por escena (los títulos de escena no se leen)
$escenas = [];
$vistos = [];
foreach ($C['escenas'] as $esc) {
    $vs = [];
    foreach ($esc['versos'] ?? [] as $v) if (!isset($vistos[$v]) && isset($versos[$v])) { $vs[] = $v; $vistos[$v] = true; }
    if ($vs) $escenas[] = ['titulo' => preg_replace('/ \(continúa\)$/', '', $esc['titulo']), 'versos' => $vs];
}
$tiempos = audio_tiempos($libro, $cap);
$hayAudio = audio_existe($libro, $cap);
$srcAudio = base_url('api/audio.php?libro=' . $libro . '&cap=' . $cap) . ($hayAudio ? '&t=' . filemtime(audio_archivo($libro, $cap)) : '');
$hablado = $cat[$libro]['nombre'] . ', capítulo ' . $cap . '.';

cabecera('Narrar ' . $titulo . ' · BibliaversionAI', ['activo' => 'perfil', 'clase' => 'pagina-narrar']);
?>
<section class="envoltura hero hero-compacto">
  <p class="sobretitulo">Modo narrador</p>
  <h1>Narrar <?= e($titulo) ?></h1>
  <form class="narrar-elegir" method="get">
    <label>Libro <select name="libro"><?php foreach ($cat as $k => $l): ?><option value="<?= e($k) ?>" <?= $k === $libro ? 'selected' : '' ?>><?= e($l['nombre']) ?></option><?php endforeach; ?></select></label>
    <label>Capítulo <input type="number" name="cap" min="1" value="<?= $cap ?>" inputmode="numeric"></label>
    <button class="boton boton-pequeno">Abrir</button>
  </form>
  <p class="narrar-estado"><?= $hayAudio ? '✅ Este capítulo ya tiene narración' . ($tiempos ? ' y está sincronizado.' : ', pero falta sincronizar los versículos.') : 'Este capítulo todavía no tiene narración.' ?></p>
</section>

<div class="envoltura narrar">
  <details class="panel narrar-consejos">
    <summary><strong>1. Antes de grabar: consejos</strong></summary>
    <ul>
      <li><strong>Lugar:</strong> un cuarto pequeño con cortinas, cama o ropa colgada (absorben el eco). Apaga ventiladores, aire acondicionado y notificaciones.</li>
      <li><strong>Equipo:</strong> sirve el celular con la app de notas de voz o grabadora. Mejor aún, unos audífonos con micrófono o un micrófono USB. Pon el micrófono a unos 15–20 cm de la boca, un poco de lado para evitar los soplidos en la «p».</li>
      <li><strong>Lectura:</strong> lee este guion desde otra pantalla (tablet o computador). Habla con calma, como contándole la historia a un amigo; sonríe en los pasajes alegres y baja el ritmo en los solemnes.</li>
      <li><strong>Pausas:</strong> deja un segundo de silencio entre versículos y dos entre escenas. Si te equivocas, haz una pausa, chasquea los dedos y repite la frase completa: el chasquido marca dónde editar.</li>
      <li><strong>Inicio:</strong> empieza diciendo «<?= e($hablado) ?>». Los títulos de escena en gris <em>no</em> se leen.</li>
      <li><strong>Archivo final:</strong> MP3 o M4A. La app Notas de voz del iPhone o del Mac graba en M4A: se puede subir tal cual.</li>
    </ul>
  </details>

  <section class="panel guion" id="guion">
    <div class="guion-barra">
      <strong>2. Guion</strong>
      <span class="grupo-botones">
        <button type="button" class="boton-pildora" data-guion-tam="-1" aria-label="Letra más pequeña">A−</button>
        <button type="button" class="boton-pildora" data-guion-tam="1" aria-label="Letra más grande">A+</button>
        <button type="button" class="boton-pildora" data-guion-completa>Pantalla completa</button>
      </span>
    </div>
    <div class="guion-texto" data-guion>
      <p class="guion-inicio">«<?= e($hablado) ?>»</p>
      <?php if ($intro): ?><p class="guion-verso"><span class="guion-num">título</span><?= e($intro) ?></p><?php endif; ?>
      <?php foreach ($escenas as $esc): ?>
        <p class="guion-escena"><?= e($esc['titulo']) ?> <small>(no se lee)</small></p>
        <?php foreach ($esc['versos'] as $v): ?>
          <p class="guion-verso" data-v="<?= $v ?>"><span class="guion-num"><?= $v ?></span><?= e($versos[$v]) ?></p>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="panel">
    <h2>3. Subir la grabación</h2>
    <form class="formulario" data-narrar-subir style="border:0;padding:0">
      <label class="campo">Archivo MP3 o M4A de <?= e($titulo) ?><input type="file" name="audio" accept="audio/mpeg,audio/mp4,audio/x-m4a,.mp3,.m4a" required></label>
      <button class="boton">Subir narración</button>
      <progress max="100" value="0" hidden data-progreso></progress>
      <p class="ayuda" data-subir-estado aria-live="polite" style="margin:0"><?= $hayAudio ? 'Si subes otro archivo, reemplaza el actual (y conviene volver a sincronizar).' : '' ?></p>
    </form>
  </section>

  <section class="panel sincronizar" data-sincronizar <?= $hayAudio ? '' : 'hidden' ?>>
    <h2>4. Sincronizar versículos</h2>
    <p class="ayuda">Así la app resalta cada versículo mientras suena. Dale <strong>Reproducir</strong> y toca el botón grande (o la barra espaciadora) justo cuando empiece cada versículo. Para corregir uno, pausa, ubica el audio en el punto exacto y toca ese versículo en la lista.</p>
    <audio controls preload="metadata" src="<?= e($srcAudio) ?>" data-sinc-audio></audio>
    <button type="button" class="boton boton-ancho sinc-marcar" data-sinc-marcar>Empieza el versículo <span data-sinc-sig>1</span></button>
    <div class="opciones opciones-2">
      <button type="button" class="boton boton-claro" data-sinc-deshacer>Deshacer la última marca</button>
      <button type="button" class="boton" data-sinc-guardar>Guardar sincronización</button>
    </div>
    <p class="ayuda" data-sinc-estado aria-live="polite"></p>
    <ol class="sinc-lista" data-sinc-lista></ol>
  </section>
</div>
<script>
window.BV_NARRAR = <?= json_encode(['libro' => $libro, 'cap' => $cap, 'versos' => array_keys($vistos), 'tiempos' => (object)$tiempos], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
</script>
<?php pie(['activo' => 'perfil']);
