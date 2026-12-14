<?php
// Texto de una cita bíblica para la ventana emergente: ?libro=juan&cap=3&v=16&vf=18
require __DIR__ . '/../inc/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
$libro = preg_replace('/[^a-z0-9-]/', '', (string)($_GET['libro'] ?? ''));
$cap = (int)($_GET['cap'] ?? 0);
$v = max(0, (int)($_GET['v'] ?? 0));
$vf = max($v, (int)($_GET['vf'] ?? $v));
$cat = catalogo();
$C = ($libro && $cap && isset($cat[$libro]['capitulos'][$cap])) ? capitulo($libro, $cap) : null;
if (!$C) { http_response_code(404); echo '{"ok":false}'; exit; }

$todos = versos_del_capitulo($C);
$nombre = $cat[$libro]['nombre'];
if ($v > 0) {
    $vf = min($vf, $v + 11); // como máximo 12 versículos en la ventana
    $sel = [];
    for ($i = $v; $i <= $vf; $i++) if (isset($todos[$i])) $sel[] = [$i, $todos[$i]];
    $ref = $nombre . ' ' . $cap . ':' . $v . ($vf > $v ? '–' . $vf : '');
    $completo = false;
} else {
    // Solo el capítulo: el título y los primeros versículos
    $sel = [];
    foreach ($todos as $n => $t) { $sel[] = [$n, $t]; if (count($sel) >= 3) break; }
    $ref = $nombre . ' ' . $cap;
    $completo = count($todos) <= 3;
}
if (!$sel) { http_response_code(404); echo '{"ok":false}'; exit; }

header('Cache-Control: public, max-age=86400');
echo json_encode([
    'ok' => true,
    'ref' => $ref,
    'titulo' => $v > 0 ? '' : ($C['escenas'][0]['titulo'] ?? ''),
    'versos' => $sel,
    'mas' => $v === 0 && !$completo,
    'url' => base_url('leer.php?libro=' . $libro . '&cap=' . $cap . '&modo=corrido' . ($v ? '#v' . $v : '')),
], JSON_UNESCAPED_UNICODE);
