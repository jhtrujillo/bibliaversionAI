<?php
require __DIR__ . '/_api.php';
require_once __DIR__ . '/../inc/versiculos.php';
$u = exigir_usuario();
asegurar_resaltados();

if (metodo() === 'GET') {
    [$libro, $cap] = libro_cap($_GET);
    $st = db()->prepare('SELECT versiculo, color FROM resaltados WHERE usuario_id = ? AND libro = ? AND capitulo = ? ORDER BY versiculo');
    $st->execute([$u['id'], $libro, $cap]);
    $res = array_map(fn($r) => ['versiculo' => (int)$r['versiculo'], 'color' => $r['color']], $st->fetchAll());
    $st = db()->prepare('SELECT id, versiculo, texto, creado, actualizado FROM notas WHERE usuario_id = ? AND libro = ? AND capitulo = ? AND versiculo IS NOT NULL ORDER BY versiculo, creado');
    $st->execute([$u['id'], $libro, $cap]);
    $notas = array_map(fn($n) => ['id' => (int)$n['id'], 'versiculo' => (int)$n['versiculo'], 'texto' => $n['texto'], 'fecha' => fecha_corta($n['actualizado'] ?: $n['creado'])], $st->fetchAll());
    responder(['ok' => true, 'resaltados' => $res, 'notas' => $notas]);
}

exigir_post();
$d = entrada();
[$libro, $cap] = libro_cap($d);
$versos = array_values(array_unique(array_filter(array_map('intval', (array)($d['versiculos'] ?? [$d['versiculo'] ?? 0])), fn($v) => $v >= 1 && $v <= 200)));
if (!$versos) error_api('Versículo no válido');
$color = (string)($d['color'] ?? '');
if (!limite('resaltar:' . $u['id'], 300, 3600)) error_api('Demasiados cambios en poco tiempo. Espera un momento.', 429);
if ($color === '') {
    $st = db()->prepare('DELETE FROM resaltados WHERE usuario_id = ? AND libro = ? AND capitulo = ? AND versiculo = ?');
    foreach ($versos as $v) $st->execute([$u['id'], $libro, $cap, $v]);
} else {
    if (!isset(COLORES_RESALTADO[$color])) error_api('Color no válido');
    $st = db()->prepare('INSERT INTO resaltados (usuario_id, libro, capitulo, versiculo, color) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE color = VALUES(color)');
    foreach ($versos as $v) $st->execute([$u['id'], $libro, $cap, $v, $color]);
}
responder(['ok' => true]);
