<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

$u = db_ok() ? usuario_actual() : null;
if (!$u) { header('Location: ' . base_url('entrar.php?volver=' . urlencode(base_url('perfil.php')))); exit; }
$pdo = db();
$tieneClave = usuario_tiene_clave((int)$u['id']);
$sugerirClave = !$tieneClave && isset($_GET['crear_clave']);
$trasClave = (string)($_SESSION['tras_clave'] ?? base_url(''));
$cat = catalogo();
$plan = plan_lectura();

$st = $pdo->prepare('SELECT libro, capitulo, leido_en FROM progreso WHERE usuario_id = ? ORDER BY leido_en DESC');
$st->execute([$u['id']]);
$progreso = $st->fetchAll();
$st = $pdo->prepare('SELECT libro, capitulo, versiculo, texto, creado FROM notas WHERE usuario_id = ? ORDER BY creado DESC LIMIT 50');
$st->execute([$u['id']]);
$notas = $st->fetchAll();
$st = $pdo->prepare('SELECT libro, capitulo, GROUP_CONCAT(texto ORDER BY posicion SEPARATOR " · ") t, MAX(actualizado) f FROM gracias WHERE usuario_id = ? GROUP BY libro, capitulo ORDER BY f DESC LIMIT 30');
$st->execute([$u['id']]);
$gracias = $st->fetchAll();
$st = $pdo->prepare('SELECT libro, capitulo, texto, estado, creado FROM comentarios WHERE usuario_id = ? ORDER BY creado DESC LIMIT 30');
$st->execute([$u['id']]);
$comentarios = $st->fetchAll();
asegurar_resaltados();
$st = $pdo->prepare('SELECT COUNT(*) FROM resaltados WHERE usuario_id = ?');
$st->execute([$u['id']]);
$numResaltados = (int)$st->fetchColumn();
$st = $pdo->prepare('SELECT color, COUNT(*) n FROM resaltados WHERE usuario_id = ? GROUP BY color');
$st->execute([$u['id']]);
$porColor = $st->fetchAll(PDO::FETCH_KEY_PAIR);
$st = $pdo->prepare('SELECT COUNT(*) FROM notas WHERE usuario_id = ? AND versiculo IS NOT NULL');
$st->execute([$u['id']]);
$numNotasVerso = (int)$st->fetchColumn();
$semana = $pdo->prepare('SELECT COUNT(DISTINCT DATE(leido_en)) FROM progreso WHERE usuario_id = ? AND leido_en >= (CURDATE() - INTERVAL WEEKDAY(CURDATE()) DAY)');
$semana->execute([$u['id']]);
$diasSemana = (int)$semana->fetchColumn();

$nombreCap = fn($l, $c) => ($cat[$l]['nombre'] ?? $l) . ' ' . $c;
$urlCap = fn($l, $c) => base_url('leer.php?libro=' . $l . '&cap=' . $c);
$avatares = ['semilla' => '#1F7A4D', 'luz' => '#B45309', 'agua' => '#1D4ED8', 'monte' => '#5B21B6', 'estrella' => '#3730A3', 'olivo' => '#4D7C0F'];
$estados = ['pendiente' => 'En revisión', 'publicado' => 'Publicado', 'oculto' => 'Oculto'];

cabecera('Mi perfil · BibliaversionAI', ['activo' => 'perfil']);
?>
<section class="envoltura hero hero-compacto">
  <p class="sobretitulo"><?= e($u['rol'] === 'admin' ? 'Administrador' : ($u['rol'] === 'moderador' ? 'Moderador' : 'Lector')) ?></p>
  <h1>Hola, <?= e($u['nombre']) ?></h1>
</section>
<div class="envoltura rejilla-perfil">
  <div>
    <section class="panel">
      <h2>Tu avance</h2>
      <div class="estadisticas">
        <div class="estadistica"><b><?= count($progreso) ?></b><span>capítulos leídos</span></div>
        <div class="estadistica"><b><?= $diasSemana ?></b><span>días esta semana</span></div>
        <div class="estadistica"><b><?= count($plan) ? round(count($progreso) / count($plan) * 100) : 0 ?>%</b><span>del plan disponible</span></div>
      </div>
      <?php if ($progreso): ?>
        <h3 style="font-size:18px;margin:16px 0 8px">Últimos leídos</h3>
        <ul class="lista-simple"><?php foreach (array_slice($progreso, 0, 6) as $p): ?>
          <li><a href="<?= e($urlCap($p['libro'], $p['capitulo'])) ?>"><?= e($nombreCap($p['libro'], $p['capitulo'])) ?></a> <small>· <?= e(date('d/m/Y', strtotime($p['leido_en']))) ?></small></li>
        <?php endforeach; ?></ul>
      <?php endif; ?>
    </section>
    <section class="panel">
      <h2>Mis versículos</h2>
      <div class="estadisticas">
        <div class="estadistica"><b><?= $numResaltados ?></b><span>resaltados</span></div>
        <div class="estadistica"><b><?= $numNotasVerso ?></b><span>notas en versículos</span></div>
      </div>
      <?php if ($porColor): ?><div class="accesos-res">
        <?php foreach (COLORES_RESALTADO as $k => [$nombre, $hex, $plural]): if (empty($porColor[$k])) continue; ?>
          <a href="<?= e(base_url('versiculos.php?filtro=' . $k)) ?>" style="--c:<?= e($hex) ?>"><?= e($plural) ?> · <?= (int)$porColor[$k] ?></a>
        <?php endforeach; ?>
      </div><?php endif; ?>
      <p class="ayuda">Mientras lees, toca cualquier versículo y elige un color según lo que significa para ti: promesa, mandato, crecer, quién es Dios, Jesús o advertencia.</p>
      <a class="boton" href="<?= e(base_url('versiculos.php')) ?>">Ver mis versículos</a>
      <?php if (es_admin($u)): ?><a class="boton boton-claro" style="margin-top:8px" href="<?= e(base_url('narrar.php')) ?>">🎙 Narrar capítulos</a><?php endif; ?>
    </section>
    <section class="panel">
      <h2>Mis notas privadas</h2>
      <?php if (!$notas): ?><p class="ayuda">Aún no tienes notas. Puedes escribirlas en la tarjeta «Comunidad» de cada capítulo, eligiendo «Solo para mí».</p><?php else: ?>
      <ul class="lista-simple"><?php foreach ($notas as $n): ?>
        <li><a href="<?= e($urlCap($n['libro'], $n['capitulo'])) ?>"><?= e($nombreCap($n['libro'], $n['capitulo'])) ?><?= $n['versiculo'] ? ':' . (int)$n['versiculo'] : '' ?></a><br><?= nl2br(e($n['texto'])) ?></li>
      <?php endforeach; ?></ul><?php endif; ?>
    </section>
    <section class="panel">
      <h2>Mis «gracias»</h2>
      <?php if (!$gracias): ?><p class="ayuda">Lo que escribas en el reto del día aparecerá aquí.</p><?php else: ?>
      <ul class="lista-simple"><?php foreach ($gracias as $g): ?>
        <li><small><?= e($nombreCap($g['libro'], $g['capitulo'])) ?></small><br><?= e($g['t']) ?></li>
      <?php endforeach; ?></ul><?php endif; ?>
    </section>
  </div>
  <div>
    <section class="panel">
      <h2>Tu perfil público</h2>
      <form class="formulario" style="border:0;padding:0" id="form-perfil">
        <label class="campo">Nombre visible (puede ser un apodo)<input name="nombre" maxlength="40" required value="<?= e($u['nombre']) ?>"></label>
        <fieldset style="border:0;padding:0;margin:0"><legend class="campo" style="margin-bottom:6px">Avatar</legend>
          <div class="avatares"><?php foreach ($avatares as $k => $c): ?>
            <label><input type="radio" name="avatar" value="<?= e($k) ?>" <?= $u['avatar'] === $k ? 'checked' : '' ?>><span class="avatar" style="background:<?= e($c) ?>" title="<?= e(ucfirst($k)) ?>"><?= e(mb_strtoupper(mb_substr($u['nombre'], 0, 1))) ?></span><span class="saltar"><?= e($k) ?></span></label>
          <?php endforeach; ?></div>
        </fieldset>
        <button class="boton">Guardar perfil</button>
        <p class="ayuda" id="estado-perfil" aria-live="polite" style="margin:0">Tu correo nunca se muestra a otras personas.</p>
      </form>
    </section>
    <section class="panel">
      <h2>Mis árboles genealógicos</h2>
      <?php
      $misArboles = [];
      try {
          $stA = db()->prepare('SELECT id, personaje_id, nombre, actualizado FROM arboles_usuario WHERE usuario_id = ? ORDER BY actualizado DESC');
          $stA->execute([$u['id']]);
          $misArboles = $stA->fetchAll();
      } catch (Throwable $e) {}
      if (!$misArboles): ?><p class="ayuda">Cuando armes un árbol genealógico y lo guardes con nombre, aparecerá aquí.</p><?php else: ?>
      <ul class="lista-simple"><?php foreach ($misArboles as $a): $pjA = personaje($a['personaje_id']); ?>
        <li style="display:flex;justify-content:space-between;align-items:center;gap:10px">
          <span><strong><?= e($a['nombre']) ?></strong><br><small><?= e($pjA['nombre'] ?? $a['personaje_id']) ?></small></span>
          <span style="display:flex;gap:6px">
            <a class="boton boton-pequeno boton-claro" href="<?= e(personaje_url($a['personaje_id']) . '&arbol=' . (int)$a['id']) ?>">Abrir</a>
            <button type="button" class="boton boton-pequeno boton-claro" data-borrar-arbol="<?= (int)$a['id'] ?>">Borrar</button>
          </span>
        </li>
      <?php endforeach; ?></ul><?php endif; ?>
    </section>
    <section class="panel">
      <h2>Mis comentarios</h2>
      <?php if (!$comentarios): ?><p class="ayuda">Todavía no has comentado.</p><?php else: ?>
      <ul class="lista-simple"><?php foreach ($comentarios as $c): ?>
        <li><small><?= e($nombreCap($c['libro'], $c['capitulo'])) ?> · <?= e($estados[$c['estado']]) ?></small><br><?= e(mb_strimwidth($c['texto'], 0, 160, '…')) ?></li>
      <?php endforeach; ?></ul><?php endif; ?>
    </section>
    <section class="panel<?= $sugerirClave ? ' panel-destacado' : '' ?>" id="contrasena">
      <?php if ($sugerirClave): ?><p class="aviso" style="margin-top:0"><strong>¡Ya entraste!</strong> Crea ahora tu contraseña para entrar la próxima vez sin esperar un correo. <a href="<?= e($trasClave) ?>">Ahora no, seguir leyendo</a></p><?php endif; ?>
      <h2>Contraseña</h2>
      <p class="ayuda" style="margin-top:0"><?= $tieneClave ? 'Ya tienes una contraseña. Puedes cambiarla aquí.' : 'Crea una contraseña para entrar desde otro dispositivo sin esperar el correo. Es opcional: siempre podrás entrar también con un enlace al correo.' ?></p>
      <form class="formulario" style="border:0;padding:0" id="form-clave">
        <input type="email" name="usuario" value="<?= e($u['email']) ?>" autocomplete="username" hidden>
        <label class="campo"><?= $tieneClave ? 'Nueva contraseña' : 'Contraseña' ?> (mínimo 8 caracteres)<input type="password" name="clave" minlength="8" maxlength="200" required autocomplete="new-password"></label>
        <label class="campo">Repítela<input type="password" name="confirmar" minlength="8" maxlength="200" required autocomplete="new-password"></label>
        <button class="boton"><?= $tieneClave ? 'Cambiar contraseña' : 'Crear contraseña' ?></button>
        <p class="ayuda" id="estado-clave" aria-live="polite" style="margin:0"></p>
      </form>
    </section>
    <section class="panel">
      <h2>Tus datos</h2>
      <p class="ayuda">Puedes descargar todo lo que guardamos sobre ti o borrar tu cuenta cuando quieras.</p>
      <div class="opciones opciones-2">
        <a class="boton boton-claro" href="<?= e(base_url('api/cuenta.php?accion=exportar')) ?>">Descargar mis datos</a>
        <button type="button" class="boton boton-claro" id="salir">Cerrar sesión</button>
      </div>
      <details style="margin-top:14px"><summary style="cursor:pointer;font-weight:700">Borrar mi cuenta</summary>
        <form class="formulario" style="border:0;padding:12px 0 0" id="form-borrar">
          <p style="margin:0">Se borrarán tu progreso, resaltados, notas, «gracias», resultados y comentarios. No se puede deshacer.</p>
          <label class="campo">Escribe BORRAR para confirmar<input name="confirmacion" autocomplete="off"></label>
          <button class="boton boton-peligro">Borrar mi cuenta definitivamente</button>
        </form>
      </details>
    </section>
  </div>
</div>
<script>
(() => {
  const csrf = document.querySelector('meta[name="csrf"]').content, base = document.body.dataset.base;
  const post = (ruta, body) => fetch(base + '/api/' + ruta, { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf }, body: JSON.stringify(body) }).then((r) => r.json());
  const fp = document.getElementById('form-perfil'), est = document.getElementById('estado-perfil');
  fp.addEventListener('submit', async (ev) => { ev.preventDefault(); const r = await post('cuenta.php', { accion: 'perfil', nombre: fp.nombre.value, avatar: fp.avatar.value }); est.textContent = r.ok ? 'Perfil guardado.' : r.error; if (r.ok) setTimeout(() => location.reload(), 600); });
  document.getElementById('salir').addEventListener('click', async () => { await post('auth.php', { accion: 'salir' }); try { localStorage.removeItem('bv_migrado'); } catch (e) {} location.href = base + '/'; });
  const fk = document.getElementById('form-clave'), ek = document.getElementById('estado-clave');
  fk.addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const r = await post('auth.php', { accion: 'definir_clave', clave: fk.clave.value, confirmar: fk.confirmar.value });
    ek.textContent = r.ok ? r.mensaje : r.error;
    if (r.ok) { fk.reset(); try { localStorage.setItem('bv_tiene_clave', '1'); } catch (e) {} <?php if ($sugerirClave): ?>ek.innerHTML = ''; ek.append(r.mensaje + ' '); const a = document.createElement('a'); a.href = <?= json_encode($trasClave) ?>; a.textContent = 'Seguir leyendo →'; a.style.fontWeight = '700'; ek.append(a);<?php endif; ?> }
  });
  const fb = document.getElementById('form-borrar');
  document.addEventListener('click', async (ev) => {
    const ba = ev.target.closest('[data-borrar-arbol]');
    if (!ba || !confirm('¿Borrar este árbol guardado?')) return;
    const r = await post('arbol_usuario.php', { accion: 'borrar', id: +ba.dataset.borrarArbol });
    if (r.ok) ba.closest('li').remove();
  });
  fb.addEventListener('submit', async (ev) => { ev.preventDefault(); const r = await post('cuenta.php', { accion: 'borrar', confirmacion: fb.confirmacion.value.trim() }); if (r.ok) { try { Object.keys(localStorage).filter((k) => k.startsWith('bv_')).forEach((k) => localStorage.removeItem(k)); } catch (e) {} location.href = base + '/'; } else alert(r.error); });
})();
</script>
<?php pie(['activo' => 'perfil']);
