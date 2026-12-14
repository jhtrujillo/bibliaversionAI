<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';

$u = db_ok() ? usuario_actual() : null;
if (!$u) { header('Location: ' . base_url('entrar.php?volver=' . urlencode(base_url('moderacion.php')))); exit; }
if (!es_moderador($u)) { http_response_code(403); cabecera('Sin permiso'); echo '<section class="envoltura hero"><h1>No tienes permiso para moderar</h1></section>'; pie(); exit; }

$vista = in_array($_GET['ver'] ?? '', ['pendientes', 'reportados', 'ocultos', 'usuarios', 'historial'], true) ? $_GET['ver'] : 'pendientes';
$pdo = db();
$cat = catalogo();
$conteo = fn($sql) => (int)$pdo->query($sql)->fetchColumn();
$n = [
    'pendientes' => $conteo("SELECT COUNT(*) FROM comentarios WHERE estado = 'pendiente'"),
    'reportados' => $conteo("SELECT COUNT(*) FROM comentarios WHERE estado = 'publicado' AND reportes_count > 0"),
    'ocultos' => $conteo("SELECT COUNT(*) FROM comentarios WHERE estado = 'oculto'"),
];
$filtros = ['pendientes' => "c.estado = 'pendiente'", 'reportados' => "c.estado = 'publicado' AND c.reportes_count > 0", 'ocultos' => "c.estado = 'oculto'"];
$items = [];
if (isset($filtros[$vista])) {
    $items = $pdo->query("SELECT c.*, us.nombre, us.email, us.estado AS estado_usuario, us.comentarios_aprobados FROM comentarios c JOIN usuarios us ON us.id = c.usuario_id WHERE {$filtros[$vista]} ORDER BY c.creado ASC LIMIT 100")->fetchAll();
} elseif ($vista === 'usuarios') {
    $items = $pdo->query("SELECT us.id, us.nombre, us.email, us.rol, us.estado, us.creado, us.comentarios_aprobados, (SELECT COUNT(*) FROM comentarios c WHERE c.usuario_id = us.id) total FROM usuarios us ORDER BY us.creado DESC LIMIT 200")->fetchAll();
} else {
    $items = $pdo->query("SELECT l.*, m.nombre moderador FROM moderacion_log l LEFT JOIN usuarios m ON m.id = l.moderador_id ORDER BY l.creado DESC LIMIT 100")->fetchAll();
}
$titulos = ['pendientes' => 'Pendientes', 'reportados' => 'Reportados', 'ocultos' => 'Ocultos', 'usuarios' => 'Usuarios', 'historial' => 'Historial'];

cabecera('Moderación · BibliaversionAI', ['activo' => 'moderacion']);
?>
<section class="envoltura hero hero-compacto"><p class="sobretitulo">Panel de moderación</p><h1>Cuidar la comunidad</h1></section>
<div class="envoltura">
  <nav class="pestanas" aria-label="Secciones">
    <?php foreach ($titulos as $k => $t): ?><a href="?ver=<?= $k ?>" <?= $vista === $k ? 'aria-current="page"' : '' ?>><?= e($t) ?><?= isset($n[$k]) ? ' (' . $n[$k] . ')' : '' ?></a><?php endforeach; ?>
  </nav>
  <?php if (!$items): ?><div class="panel"><p class="ayuda" style="margin:0">No hay nada aquí. ✨</p></div><?php endif; ?>

  <?php if (isset($filtros[$vista])): foreach ($items as $c): ?>
    <article class="panel mod-item" data-item>
      <div class="comentario-cab"><strong><?= e($c['nombre']) ?></strong><span><?= e(($cat[$c['libro']]['nombre'] ?? $c['libro']) . ' ' . $c['capitulo'] . ($c['versiculo'] ? ':' . $c['versiculo'] : '')) ?> · <?= e(date('d/m/Y H:i', strtotime($c['creado']))) ?></span></div>
      <?php if ($c['motivo_revision']): ?><span class="pendiente" style="font-size:13px;font-weight:700;color:#9A3412">Motivo: <?= e($c['motivo_revision']) ?></span><?php endif; ?>
      <?php if ($c['reportes_count']): ?><span style="font-size:13px;font-weight:700;color:#9F1239"><?= (int)$c['reportes_count'] ?> reporte(s)</span><?php endif; ?>
      <p style="margin:0;white-space:pre-line;overflow-wrap:anywhere"><?= e($c['texto']) ?></p>
      <small class="ayuda">Usuario con <?= (int)$c['comentarios_aprobados'] ?> comentarios aprobados<?= $c['estado_usuario'] === 'bloqueado' ? ' · BLOQUEADO' : '' ?></small>
      <div class="mod-acciones">
        <?php if ($c['estado'] !== 'publicado' || $c['reportes_count']): ?><button class="boton boton-pequeno" data-mod="<?= $c['estado'] === 'oculto' ? 'restaurar' : 'aprobar' ?>" data-id="<?= (int)$c['id'] ?>"><?= $c['estado'] === 'oculto' ? 'Restaurar' : 'Aprobar' ?></button><?php endif; ?>
        <?php if ($c['estado'] !== 'oculto'): ?><button class="boton boton-pequeno boton-claro" data-mod="ocultar" data-id="<?= (int)$c['id'] ?>">Ocultar</button><?php endif; ?>
        <button class="boton boton-pequeno boton-claro" data-mod="eliminar" data-id="<?= (int)$c['id'] ?>">Eliminar</button>
        <?php if ($c['estado_usuario'] === 'activo'): ?><button class="boton boton-pequeno boton-peligro" data-mod="bloquear" data-usuario="<?= (int)$c['usuario_id'] ?>">Bloquear usuario</button><?php endif; ?>
      </div>
    </article>
  <?php endforeach; elseif ($vista === 'usuarios'): ?>
    <div class="panel"><ul class="lista-simple">
      <?php foreach ($items as $x): ?>
        <li data-item><strong><?= e($x['nombre']) ?></strong> <small><?= e($x['email']) ?> · <?= e($x['rol']) ?> · <?= e($x['estado']) ?> · <?= (int)$x['total'] ?> comentarios · desde <?= e(date('d/m/Y', strtotime($x['creado']))) ?></small>
          <div class="mod-acciones" style="margin-top:6px">
            <?php if ($x['rol'] !== 'admin' && (int)$x['id'] !== (int)$u['id']): ?>
              <button class="boton boton-pequeno boton-claro" data-mod="<?= $x['estado'] === 'activo' ? 'bloquear' : 'desbloquear' ?>" data-usuario="<?= (int)$x['id'] ?>"><?= $x['estado'] === 'activo' ? 'Bloquear' : 'Desbloquear' ?></button>
              <?php if ($u['rol'] === 'admin'): ?><button class="boton boton-pequeno boton-claro" data-mod="rol" data-rol="<?= $x['rol'] === 'moderador' ? 'lector' : 'moderador' ?>" data-usuario="<?= (int)$x['id'] ?>"><?= $x['rol'] === 'moderador' ? 'Quitar moderador' : 'Hacer moderador' ?></button><?php endif; ?>
            <?php endif; ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ul></div>
  <?php else: ?>
    <div class="panel"><ul class="lista-simple">
      <?php foreach ($items as $x): ?><li><strong><?= e($x['accion']) ?></strong> <small>· <?= e($x['moderador'] ?: 'Automático') ?> · <?= e(date('d/m/Y H:i', strtotime($x['creado']))) ?></small><br><?= e($x['detalle']) ?></li><?php endforeach; ?>
    </ul></div>
  <?php endif; ?>
</div>
<script>
(() => {
  const csrf = document.querySelector('meta[name="csrf"]').content, base = document.body.dataset.base;
  document.addEventListener('click', async (ev) => {
    const b = ev.target.closest('[data-mod]'); if (!b) return;
    const accion = b.dataset.mod;
    if ((accion === 'eliminar' || accion === 'bloquear') && !confirm(accion === 'eliminar' ? '¿Eliminar este comentario definitivamente?' : '¿Bloquear a este usuario? No podrá entrar ni comentar.')) return;
    const body = { accion, id: +b.dataset.id || undefined, usuario_id: +b.dataset.usuario || undefined, rol: b.dataset.rol };
    b.disabled = true;
    const r = await fetch(base + '/api/moderacion.php', { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf }, body: JSON.stringify(body) }).then((x) => x.json());
    if (r.ok) location.reload(); else { alert(r.error); b.disabled = false; }
  });
})();
</script>
<?php pie(['activo' => 'moderacion']);
