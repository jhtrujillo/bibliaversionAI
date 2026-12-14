<?php
require __DIR__ . '/_api.php';
$u = exigir_usuario();

if (metodo() === 'GET') {
    $st = db()->prepare('SELECT libro, capitulo, leido_en FROM progreso WHERE usuario_id = ? ORDER BY leido_en');
    $st->execute([$u['id']]);
    responder(['ok' => true, 'leidos' => $st->fetchAll()]);
}

exigir_post();
$d = entrada();
$ins = db()->prepare('INSERT IGNORE INTO progreso (usuario_id, libro, capitulo, leido_en) VALUES (?, ?, ?, ?)');
$items = isset($d['lote']) && is_array($d['lote']) ? array_slice($d['lote'], 0, 2000) : [$d];
$n = 0;
foreach ($items as $it) {
    $libro = preg_replace('/[^a-z0-9-]/', '', (string)($it['libro'] ?? ''));
    $cap = (int)($it['capitulo'] ?? 0);
    if (!isset(catalogo()[$libro]['capitulos'][$cap])) continue;
    $t = isset($it['leido_en']) ? strtotime((string)$it['leido_en']) : false;
    $fecha = ($t && $t <= time() + 300 && $t > strtotime('2020-01-01')) ? date('Y-m-d H:i:s', $t) : date('Y-m-d H:i:s');
    $ins->execute([$u['id'], $libro, $cap, $fecha]);
    $n += $ins->rowCount();
}
responder(['ok' => true, 'guardados' => $n]);
