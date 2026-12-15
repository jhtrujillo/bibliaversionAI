<?php
require __DIR__ . '/_api.php';
$u = exigir_usuario();

function asegurar_arboles_usuario(): void {
    static $hecho = false;
    if ($hecho) return;
    $hecho = true;
    $pdo = db();
    $pdo->exec("CREATE TABLE IF NOT EXISTS arboles_usuario (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id INT UNSIGNED NOT NULL,
  personaje_id VARCHAR(60) NOT NULL,
  nombre VARCHAR(100) NOT NULL DEFAULT '',
  estado MEDIUMTEXT NOT NULL,
  actualizado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY ix_arb_usuario (usuario_id, actualizado),
  CONSTRAINT fk_arb_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $col = $pdo->query("SHOW COLUMNS FROM arboles_usuario LIKE 'id'")->fetch();
    if (!$col) {
        $pdo->exec('ALTER TABLE arboles_usuario DROP PRIMARY KEY, ADD COLUMN id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST, ADD COLUMN nombre VARCHAR(100) NOT NULL DEFAULT "" AFTER personaje_id, ADD KEY ix_arb_usuario (usuario_id, actualizado)');
    }
}
asegurar_arboles_usuario();

if (metodo() === 'GET') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $st = db()->prepare('SELECT id, personaje_id, nombre, estado FROM arboles_usuario WHERE id = ? AND usuario_id = ?');
        $st->execute([$id, $u['id']]);
        $row = $st->fetch();
        if (!$row) error_api('Árbol no encontrado', 404);
        $estado = json_decode((string)$row['estado'], true);
        responder(['ok' => true, 'arbol' => ['id' => (int)$row['id'], 'personaje_id' => $row['personaje_id'], 'nombre' => $row['nombre'], 'estado' => is_array($estado) ? $estado : null]]);
    }
    $st = db()->prepare('SELECT id, personaje_id, nombre, actualizado FROM arboles_usuario WHERE usuario_id = ? ORDER BY actualizado DESC');
    $st->execute([$u['id']]);
    responder(['ok' => true, 'lista' => $st->fetchAll()]);
}

exigir_post();
$d = entrada();
if (($d['accion'] ?? '') === 'borrar') {
    $id = (int)($d['id'] ?? 0);
    db()->prepare('DELETE FROM arboles_usuario WHERE id = ? AND usuario_id = ?')->execute([$id, $u['id']]);
    responder(['ok' => true]);
}

$pj = preg_replace('/[^a-z0-9-]/', '', (string)($d['personaje'] ?? ''));
if ($pj === '' || !personaje($pj)) error_api('Personaje no válido');
$nombre = texto_limpio($d['nombre'] ?? '', 100);
if ($nombre === '') error_api('Escribe un nombre para guardar el árbol.');

$estado = $d['estado'] ?? null;
if (!is_array($estado)) error_api('Estado no válido');
$limpio = [
    'expandidos' => array_values(array_slice(array_map('strval', (array)($estado['expandidos'] ?? [])), 0, 250)),
    'expandidosHijos' => array_values(array_slice(array_map('strval', (array)($estado['expandidosHijos'] ?? [])), 0, 250)),
    'ocultos' => array_values(array_slice(array_map('strval', (array)($estado['ocultos'] ?? [])), 0, 250)),
    'posManual' => (function ($pm) {
        // Solo desplazamientos numéricos razonables, máximo 250 personas
        if (!is_array($pm)) return new stdClass();
        $out = [];
        foreach (array_slice($pm, 0, 250, true) as $k => $v) {
            $k = mb_substr((string)$k, 0, 80);
            if (!is_array($v)) continue;
            $out[$k] = ['dx' => max(-20000, min(20000, (float)($v['dx'] ?? 0))), 'dy' => max(-20000, min(20000, (float)($v['dy'] ?? 0)))];
        }
        return $out ?: new stdClass();
    })($estado['posManual'] ?? null),
    'zoom' => max(0.35, min(1.5, (float)($estado['zoom'] ?? 1))),
];
$json = json_encode($limpio, JSON_UNESCAPED_UNICODE);
$id = (int)($d['id'] ?? 0);
if ($id > 0) {
    $st = db()->prepare('UPDATE arboles_usuario SET nombre = ?, estado = ? WHERE id = ? AND usuario_id = ?');
    $st->execute([$nombre, $json, $id, $u['id']]);
    responder(['ok' => true, 'id' => $id]);
}
$st = db()->prepare('INSERT INTO arboles_usuario (usuario_id, personaje_id, nombre, estado) VALUES (?, ?, ?, ?)');
$st->execute([$u['id'], $pj, $nombre, $json]);
responder(['ok' => true, 'id' => (int)db()->lastInsertId()]);
