<?php
require __DIR__ . '/_api.php';
$u = exigir_usuario();

if (metodo() === 'GET') {
    [$libro, $cap] = libro_cap($_GET);
    $st = db()->prepare('SELECT id, versiculo, texto, creado, actualizado FROM notas WHERE usuario_id = ? AND libro = ? AND capitulo = ? ORDER BY creado DESC');
    $st->execute([$u['id'], $libro, $cap]);
    responder(['ok' => true, 'notas' => $st->fetchAll()]);
}

exigir_post();
$d = entrada();
if (($d['accion'] ?? '') === 'borrar') {
    db()->prepare('DELETE FROM notas WHERE id = ? AND usuario_id = ?')->execute([(int)($d['id'] ?? 0), $u['id']]);
    responder(['ok' => true]);
}
if (($d['accion'] ?? '') === 'editar') {
    $texto = texto_limpio($d['texto'] ?? '', TEXTO_LARGO_MAX_CARACTERES);
    if ($texto === '') error_api('La nota está vacía');
    exigir_largo_valido($texto);
    asegurar_texto_largo('notas');
    $st = db()->prepare('UPDATE notas SET texto = ? WHERE id = ? AND usuario_id = ?');
    $st->execute([$texto, (int)($d['id'] ?? 0), $u['id']]);
    responder(['ok' => true]);
}
[$libro, $cap] = libro_cap($d);
$texto = texto_limpio($d['texto'] ?? '', TEXTO_LARGO_MAX_CARACTERES);
if ($texto === '') error_api('La nota está vacía');
exigir_largo_valido($texto);
asegurar_texto_largo('notas');
if (!limite('nota:' . $u['id'], 60, 3600)) error_api('Demasiadas notas en poco tiempo. Espera un momento.', 429);
$v = isset($d['versiculo']) && $d['versiculo'] !== null ? max(1, min(200, (int)$d['versiculo'])) : null;
db()->prepare('INSERT INTO notas (usuario_id, libro, capitulo, versiculo, texto) VALUES (?, ?, ?, ?, ?)')
    ->execute([$u['id'], $libro, $cap, $v, $texto]);
responder(['ok' => true, 'id' => (int)db()->lastInsertId()]);
