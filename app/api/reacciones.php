<?php
require __DIR__ . '/_api.php';
$u = exigir_usuario();
exigir_post();
$d = entrada();
$id = (int)($d['comentario_id'] ?? 0);
$tipo = in_array($d['tipo'] ?? '', ['meayudo', 'amen'], true) ? $d['tipo'] : null;
if (!$tipo) error_api('Reacción no válida');
$st = db()->prepare("SELECT id FROM comentarios WHERE id = ? AND estado = 'publicado'");
$st->execute([$id]);
if (!$st->fetch()) error_api('Comentario no encontrado', 404);
$del = db()->prepare('DELETE FROM reacciones WHERE comentario_id = ? AND usuario_id = ? AND tipo = ?');
$del->execute([$id, $u['id'], $tipo]);
if ($del->rowCount() === 0) {
    db()->prepare('INSERT INTO reacciones (comentario_id, usuario_id, tipo) VALUES (?, ?, ?)')->execute([$id, $u['id'], $tipo]);
    responder(['ok' => true, 'activa' => true]);
}
responder(['ok' => true, 'activa' => false]);
