<?php
declare(strict_types=1);
require __DIR__ . '/../inc/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function responder(array $datos, int $codigo = 200): void {
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}
function error_api(string $msg, int $codigo = 400): void {
    responder(['ok' => false, 'error' => $msg], $codigo);
}

set_exception_handler(function (Throwable $e) {
    error_log('[BibliaversionAI] ' . $e->getMessage() . ' en ' . $e->getFile() . ':' . $e->getLine());
    $msg = cfg('entorno') === 'local' ? $e->getMessage() : 'Error del servidor';
    error_api($msg, 500);
});

if (!db_ok()) error_api('No hay conexión con la base de datos. Revisa inc/config.php y ejecuta install.php.', 503);

function metodo(): string { return $_SERVER['REQUEST_METHOD'] ?? 'GET'; }

function entrada(): array {
    static $d = null;
    if ($d !== null) return $d;
    $raw = file_get_contents('php://input') ?: '';
    $d = json_decode($raw, true);
    if (!is_array($d)) $d = $_POST;
    return $d;
}

function exigir_post(): void {
    if (metodo() !== 'POST') error_api('Método no permitido', 405);
    $t = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? (entrada()['csrf'] ?? '');
    if (!is_string($t) || !hash_equals(csrf_token(), $t)) error_api('La sesión expiró. Recarga la página.', 419);
}

function exigir_usuario(): array {
    $u = usuario_actual();
    if (!$u) error_api('Necesitas iniciar sesión', 401);
    return $u;
}

function exigir_moderador(): array {
    $u = exigir_usuario();
    if (!es_moderador($u)) error_api('No tienes permiso', 403);
    return $u;
}

/** Valida libro y capítulo contra los archivos existentes. */
function libro_cap(array $d): array {
    $libro = preg_replace('/[^a-z0-9-]/', '', (string)($d['libro'] ?? ''));
    $cap = (int)($d['capitulo'] ?? 0);
    if (!isset(catalogo()[$libro]['capitulos'][$cap])) error_api('Capítulo no válido');
    return [$libro, $cap];
}

function texto_limpio($s, int $max): string {
    $s = trim(str_replace("\r\n", "\n", (string)$s));
    $s = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $s);
    return mb_substr($s, 0, $max);
}

function fecha_corta(string $f): string {
    $meses = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
    $t = strtotime($f);
    return date('j', $t) . ' ' . $meses[(int)date('n', $t) - 1] . (date('Y', $t) !== date('Y') ? ' ' . date('Y', $t) : '');
}
