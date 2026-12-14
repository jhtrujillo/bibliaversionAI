<?php
// Entrega la narración de un capítulo. Soporta "Range" para poder adelantar y retroceder.
require __DIR__ . '/../inc/bootstrap.php';
$libro = preg_replace('/[^a-z0-9-]/', '', (string)($_GET['libro'] ?? ''));
$cap = (int)($_GET['cap'] ?? 0);
$f = $libro && $cap ? audio_archivo($libro, $cap) : '';
if ($f === '') { http_response_code(404); exit; }
$tam = filesize($f);
$ini = 0; $fin = $tam - 1;
header('Content-Type: ' . (str_ends_with($f, '.m4a') ? 'audio/mp4' : 'audio/mpeg'));
header('Accept-Ranges: bytes');
header('Cache-Control: public, max-age=86400');
header('ETag: "' . md5($f . filemtime($f)) . '"');
if (isset($_SERVER['HTTP_RANGE']) && preg_match('/bytes=(\d*)-(\d*)/', $_SERVER['HTTP_RANGE'], $m)) {
    if ($m[1] !== '') $ini = (int)$m[1];
    if ($m[2] !== '') $fin = min((int)$m[2], $tam - 1);
    if ($m[1] === '' && $m[2] !== '') { $ini = max(0, $tam - (int)$m[2]); $fin = $tam - 1; }
    if ($ini > $fin || $ini >= $tam) { http_response_code(416); header("Content-Range: bytes */$tam"); exit; }
    http_response_code(206);
    header("Content-Range: bytes $ini-$fin/$tam");
}
header('Content-Length: ' . ($fin - $ini + 1));
$fp = fopen($f, 'rb');
fseek($fp, $ini);
$quedan = $fin - $ini + 1;
while ($quedan > 0 && !feof($fp)) {
    $trozo = fread($fp, (int)min(65536, $quedan));
    echo $trozo; $quedan -= strlen($trozo);
    flush();
}
fclose($fp);
