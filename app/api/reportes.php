<?php
require __DIR__ . '/_api.php';
require __DIR__ . '/../inc/moderacion.php';
$u = exigir_usuario();
exigir_post();
$d = entrada();
$id = (int)($d['comentario_id'] ?? 0);
$motivo = in_array($d['motivo'] ?? '', ['inapropiado', 'ofensivo', 'spam', 'datos_personales', 'otro'], true) ? $d['motivo'] : 'otro';
if (!limite('reporte:' . $u['id'], 20, 3600)) error_api('Demasiados reportes seguidos.', 429);
$st = db()->prepare("SELECT id, usuario_id FROM comentarios WHERE id = ? AND estado = 'publicado'");
$st->execute([$id]);
$c = $st->fetch();
if (!$c) error_api('Comentario no encontrado', 404);
if ((int)$c['usuario_id'] === (int)$u['id']) error_api('No puedes reportar tu propio comentario.');
$ins = db()->prepare('INSERT IGNORE INTO reportes (comentario_id, usuario_id, motivo) VALUES (?, ?, ?)');
$ins->execute([$id, $u['id'], $motivo]);
if ($ins->rowCount()) {
    db()->prepare('UPDATE comentarios SET reportes_count = reportes_count + 1 WHERE id = ?')->execute([$id]);
    $n = db()->prepare('SELECT reportes_count FROM comentarios WHERE id = ?');
    $n->execute([$id]);
    if ((int)$n->fetchColumn() >= (int)cfg('reportes_para_ocultar', 3)) {
        db()->prepare("UPDATE comentarios SET estado = 'oculto', motivo_revision = 'Ocultado por reportes' WHERE id = ?")->execute([$id]);
        registrar_moderacion(null, $id, (int)$c['usuario_id'], 'auto_ocultar', 'Alcanzó el límite de reportes');
    }
}
responder(['ok' => true]);
