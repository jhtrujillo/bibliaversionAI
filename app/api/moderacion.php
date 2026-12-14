<?php
require __DIR__ . '/_api.php';
require __DIR__ . '/../inc/moderacion.php';
$m = exigir_moderador();
exigir_post();
$d = entrada();
$accion = $d['accion'] ?? '';
$pdo = db();

if (in_array($accion, ['aprobar', 'ocultar', 'eliminar', 'restaurar'], true)) {
    $id = (int)($d['id'] ?? 0);
    $st = $pdo->prepare('SELECT id, usuario_id, estado FROM comentarios WHERE id = ?');
    $st->execute([$id]);
    $c = $st->fetch();
    if (!$c) error_api('Comentario no encontrado', 404);
    if ($accion === 'aprobar' || $accion === 'restaurar') {
        $pdo->prepare("UPDATE comentarios SET estado = 'publicado', motivo_revision = NULL, reportes_count = 0 WHERE id = ?")->execute([$id]);
        $pdo->prepare('DELETE FROM reportes WHERE comentario_id = ?')->execute([$id]);
        if ($c['estado'] === 'pendiente') $pdo->prepare('UPDATE usuarios SET comentarios_aprobados = comentarios_aprobados + 1 WHERE id = ?')->execute([$c['usuario_id']]);
    } elseif ($accion === 'ocultar') {
        $pdo->prepare("UPDATE comentarios SET estado = 'oculto' WHERE id = ?")->execute([$id]);
    } else {
        $pdo->prepare('DELETE FROM comentarios WHERE id = ?')->execute([$id]);
    }
    registrar_moderacion((int)$m['id'], $accion === 'eliminar' ? null : $id, (int)$c['usuario_id'], $accion, 'Comentario ' . $id);
    responder(['ok' => true]);
}

if (in_array($accion, ['bloquear', 'desbloquear'], true)) {
    $uid = (int)($d['usuario_id'] ?? 0);
    if ($uid === (int)$m['id']) error_api('No puedes bloquearte a ti mismo.');
    $st = $pdo->prepare('SELECT rol FROM usuarios WHERE id = ?');
    $st->execute([$uid]);
    $rol = $st->fetchColumn();
    if (!$rol) error_api('Usuario no encontrado', 404);
    if ($rol === 'admin') error_api('No se puede bloquear a un administrador.');
    $pdo->prepare('UPDATE usuarios SET estado = ? WHERE id = ?')->execute([$accion === 'bloquear' ? 'bloqueado' : 'activo', $uid]);
    if ($accion === 'bloquear') $pdo->prepare("UPDATE comentarios SET estado = 'oculto' WHERE usuario_id = ? AND estado = 'pendiente'")->execute([$uid]);
    registrar_moderacion((int)$m['id'], null, $uid, $accion);
    responder(['ok' => true]);
}

if ($accion === 'rol') {
    if ($m['rol'] !== 'admin') error_api('Solo el administrador puede cambiar roles.', 403);
    $uid = (int)($d['usuario_id'] ?? 0);
    $rol = in_array($d['rol'] ?? '', ['lector', 'moderador'], true) ? $d['rol'] : null;
    if (!$rol || $uid === (int)$m['id']) error_api('Cambio de rol no válido');
    $pdo->prepare("UPDATE usuarios SET rol = ? WHERE id = ? AND rol <> 'admin'")->execute([$rol, $uid]);
    registrar_moderacion((int)$m['id'], null, $uid, 'rol', $rol);
    responder(['ok' => true]);
}

error_api('Acción no válida');
