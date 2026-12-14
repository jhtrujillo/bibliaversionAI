<?php
// Texto original palabra por palabra de un capítulo (se carga solo cuando el lector lo pide)
require __DIR__ . '/../inc/bootstrap.php';
// Comprime la respuesta (unos 100 KB de JSON bajan a unos 20 KB)
if (!ini_get('zlib.output_compression') && extension_loaded('zlib')) ob_start('ob_gzhandler');
$libro = preg_replace('/[^a-z0-9-]/', '', (string)($_GET['libro'] ?? ''));
$cap = (int)($_GET['cap'] ?? 0);
$o = $libro && $cap ? original_capitulo($libro, $cap) : [];
header('Content-Type: application/json; charset=utf-8');
if (!$o) { http_response_code(404); echo '{"ok":false}'; exit; }
$C = capitulo($libro, $cap);
$o['titulo'] = $C['titulo'] ?? '';
$o['es'] = [];
if ($C) foreach (array_keys($o['versos']) as $v) $o['es'][$v] = texto_verso($C, (int)$v);
header('Cache-Control: public, max-age=86400');
echo json_encode($o, JSON_UNESCAPED_UNICODE);
