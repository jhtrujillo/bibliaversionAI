<?php
require __DIR__ . '/_api.php';
$u = exigir_usuario();
exigir_post();
$d = entrada();
$tam = in_array((int)($d['tamano'] ?? 18), [16, 18, 20, 22], true) ? (int)$d['tamano'] : 18;
$tema = in_array($d['tema'] ?? '', ['claro', 'sepia', 'oscuro'], true) ? $d['tema'] : 'claro';
$anim = !empty($d['animaciones']) ? 1 : 0;
db()->prepare('INSERT INTO preferencias (usuario_id, tamano, tema, animaciones) VALUES (?, ?, ?, ?)
  ON DUPLICATE KEY UPDATE tamano = VALUES(tamano), tema = VALUES(tema), animaciones = VALUES(animaciones)')
    ->execute([$u['id'], $tam, $tema, $anim]);
responder(['ok' => true]);
