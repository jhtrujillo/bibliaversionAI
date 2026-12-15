<?php
require __DIR__ . '/_api.php';
$u = exigir_usuario();

db()->exec("CREATE TABLE IF NOT EXISTS arboles_usuario (
  usuario_id INT UNSIGNED NOT NULL,
  personaje_id VARCHAR(60) NOT NULL,
  estado MEDIUMTEXT NOT NULL,
  actualizado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (usuario_id, personaje_id),
  CONSTRAINT fk_arb_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

if (metodo() === 'GET') {
    $pj = preg_replace('/[^a-z0-9-]/', '', (string)($_GET['personaje'] ?? ''));
    if ($pj === '') error_api('Personaje no válido');
    $st = db()->prepare('SELECT estado FROM arboles_usuario WHERE usuario_id = ? AND personaje_id = ?');
    $st->execute([$u['id'], $pj]);
    $row = $st->fetch();
    $estado = $row ? json_decode((string)$row['estado'], true) : null;
    responder(['ok' => true, 'estado' => is_array($estado) ? $estado : null]);
}

exigir_post();
$d = entrada();
$pj = preg_replace('/[^a-z0-9-]/', '', (string)($d['personaje'] ?? ''));
if ($pj === '' || !personaje($pj)) error_api('Personaje no válido');

if (($d['accion'] ?? '') === 'borrar') {
    db()->prepare('DELETE FROM arboles_usuario WHERE usuario_id = ? AND personaje_id = ?')->execute([$u['id'], $pj]);
    responder(['ok' => true]);
}

$estado = $d['estado'] ?? null;
if (!is_array($estado)) error_api('Estado no válido');
$limpio = [
    'expandidos' => array_values(array_slice(array_map('strval', (array)($estado['expandidos'] ?? [])), 0, 200)),
    'ocultos' => array_values(array_slice(array_map('strval', (array)($estado['ocultos'] ?? [])), 0, 200)),
    'posManual' => is_array($estado['posManual'] ?? null) ? $estado['posManual'] : new stdClass(),
    'zoom' => max(0.35, min(1.5, (float)($estado['zoom'] ?? 1))),
];
$json = json_encode($limpio, JSON_UNESCAPED_UNICODE);
db()->prepare('INSERT INTO arboles_usuario (usuario_id, personaje_id, estado) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE estado = VALUES(estado)')
    ->execute([$u['id'], $pj, $json]);
responder(['ok' => true]);
