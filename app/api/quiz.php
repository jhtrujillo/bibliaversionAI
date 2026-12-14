<?php
require __DIR__ . '/_api.php';
$u = exigir_usuario();
exigir_post();
$d = entrada();
[$libro, $cap] = libro_cap($d);
$quiz = extras_capitulo($libro, $cap)['quiz'] ?? [];
if (!$quiz) error_api('Este capítulo no tiene quiz');
$resp = array_slice(array_map('intval', (array)($d['respuestas'] ?? [])), 0, count($quiz));
// El puntaje se calcula en el servidor, no se confía en el navegador
$bien = 0;
foreach ($quiz as $i => $q) if (isset($resp[$i]) && $resp[$i] === (int)$q['correcta']) $bien++;
db()->prepare('INSERT INTO quiz_resultados (usuario_id, libro, capitulo, respuestas, puntaje, total) VALUES (?, ?, ?, ?, ?, ?)')
    ->execute([$u['id'], $libro, $cap, implode(',', $resp), $bien, count($quiz)]);
responder(['ok' => true, 'puntaje' => $bien, 'total' => count($quiz)]);
