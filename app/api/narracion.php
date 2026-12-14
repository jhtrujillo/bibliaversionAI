<?php
require __DIR__ . '/_api.php';
$u = exigir_usuario();
if (!es_admin($u)) error_api('Solo el administrador puede subir narraciones', 403);
if (metodo() !== 'POST') error_api('Método no permitido', 405);
$t = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf'] ?? '');
if (!is_string($t) || !hash_equals(csrf_token(), $t)) error_api('La sesión expiró. Recarga la página.', 419);

$dir = audio_dir();
if (!is_dir($dir) && !@mkdir($dir, 0755, true)) error_api('No se pudo crear la carpeta de audio');

// Subida del archivo (multipart/form-data)
if (!empty($_FILES['audio'])) {
    [$libro, $cap] = libro_cap($_POST);
    $a = $_FILES['audio'];
    if ($a['error'] !== UPLOAD_ERR_OK) {
        $msg = in_array($a['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) ? 'El archivo es muy grande para el servidor (máximo ' . ini_get('upload_max_filesize') . ').' : 'No se pudo subir el archivo (código ' . $a['error'] . ').';
        error_api($msg);
    }
    $cab = (string)file_get_contents($a['tmp_name'], false, null, 0, 12);
    $esMp3 = str_starts_with($cab, 'ID3') || (strlen($cab) >= 2 && ord($cab[0]) === 0xFF && (ord($cab[1]) & 0xE0) === 0xE0);
    $esM4a = substr($cab, 4, 4) === 'ftyp';
    if (!$esMp3 && !$esM4a) error_api('El archivo debe ser MP3 o M4A (el formato de Notas de voz).');
    $ext = $esMp3 ? 'mp3' : 'm4a';
    foreach (['mp3', 'm4a'] as $x) { $viejo = $dir . '/' . audio_nombre($libro, $cap) . '.' . $x; if ($x !== $ext && is_file($viejo)) @unlink($viejo); }
    $dest = $dir . '/' . audio_nombre($libro, $cap) . '.' . $ext;
    if (!move_uploaded_file($a['tmp_name'], $dest)) error_api('No se pudo guardar el archivo.');
    @chmod($dest, 0644);
    responder(['ok' => true, 'tam' => filesize($dest)]);
}

// Tiempos de inicio de cada versículo (JSON)
$d = entrada();
[$libro, $cap] = libro_cap($d);
if (($d['accion'] ?? '') === 'tiempos') {
    $vs = [];
    foreach ((array)($d['versos'] ?? []) as $v => $s) {
        $v = (int)$v; $s = round((float)$s, 2);
        if ($v >= 0 && $v <= 200 && $s >= 0) $vs[(string)$v] = $s;
    }
    ksort($vs, SORT_NUMERIC);
    $ok = file_put_contents($dir . '/' . audio_nombre($libro, $cap) . '.json', json_encode(['libro' => $libro, 'cap' => $cap, 'versos' => $vs, 'actualizado' => date('c'), 'por' => $u['email']], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    if ($ok === false) error_api('No se pudieron guardar los tiempos.');
    responder(['ok' => true, 'n' => count($vs)]);
}
error_api('Acción no válida');
