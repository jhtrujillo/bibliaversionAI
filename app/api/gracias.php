<?php
require __DIR__ . '/_api.php';
$u = exigir_usuario();

if (metodo() === 'GET') {
    [$libro, $cap] = libro_cap($_GET);
    $st = db()->prepare('SELECT posicion, texto FROM gracias WHERE usuario_id = ? AND libro = ? AND capitulo = ?');
    $st->execute([$u['id'], $libro, $cap]);
    $g = ['', '', ''];
    foreach ($st as $r) if ($r['posicion'] >= 1 && $r['posicion'] <= 3) $g[$r['posicion'] - 1] = $r['texto'];
    responder(['ok' => true, 'gracias' => $g]);
}

exigir_post();
$d = entrada();
[$libro, $cap] = libro_cap($d);
$lista = array_slice(array_values((array)($d['gracias'] ?? [])), 0, 3);
$pdo = db();
$up = $pdo->prepare('INSERT INTO gracias (usuario_id, libro, capitulo, posicion, texto) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE texto = VALUES(texto)');
$del = $pdo->prepare('DELETE FROM gracias WHERE usuario_id = ? AND libro = ? AND capitulo = ? AND posicion = ?');
foreach ($lista as $i => $t) {
    $t = texto_limpio($t, 280);
    if ($t === '') $del->execute([$u['id'], $libro, $cap, $i + 1]);
    else $up->execute([$u['id'], $libro, $cap, $i + 1, $t]);
}
responder(['ok' => true]);
