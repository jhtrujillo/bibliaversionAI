<?php
declare(strict_types=1);

mb_internal_encoding('UTF-8');
date_default_timezone_set('America/Bogota');

$configFile = __DIR__ . '/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    echo '<p style="font-family:sans-serif;padding:24px">Falta <code>inc/config.php</code>. Copia <code>inc/config.example.php</code> como <code>inc/config.php</code> y ajusta los datos.</p>';
    exit;
}
$GLOBALS['CFG'] = require $configFile;

function cfg(string $key, $default = null) {
    return $GLOBALS['CFG'][$key] ?? $default;
}

function base_url(string $path = ''): string {
    return rtrim((string)cfg('base', ''), '/') . '/' . ltrim($path, '/');
}

function e($s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function is_https(): bool {
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $c = cfg('db');
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $c['host'], (int)$c['puerto'], $c['nombre']);
    $pdo = new PDO($dsn, $c['usuario'], $c['clave'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec("SET time_zone = '-05:00'");
    asegurar_esquema($pdo);
    return $pdo;
}

/** Crea las tablas la primera vez (si la base está vacía). Deja una marca para no repetir la revisión. */
function asegurar_esquema(PDO $pdo): void {
    $marca = __DIR__ . '/.esquema-ok';
    if (is_file($marca)) return;
    $hay = $pdo->query("SHOW TABLES LIKE 'usuarios'")->fetchColumn();
    if (!$hay) {
        $sql = (string)@file_get_contents(__DIR__ . '/esquema.sql');
        foreach (array_filter(array_map('trim', explode(';', preg_replace('/^--.*$/m', '', $sql)))) as $q) $pdo->exec($q);
        error_log('[BibliaversionAI] Tablas creadas automáticamente');
    }
    @file_put_contents($marca, date('c'));
}

function db_ok(): bool {
    try { db(); return true; } catch (Throwable $e) { return false; }
}

// --- Sesión segura ---
// La sesión dura 60 días. En el hosting se guarda en una carpeta propia para que
// la limpieza automática del servidor (que borra sesiones a los 24 minutos) no cierre la sesión.
$duracionSesion = 60 * 60 * 24 * 60;
ini_set('session.gc_maxlifetime', (string)$duracionSesion);
if ($dirSes = cfg('sesiones')) {
    if (!is_dir($dirSes)) @mkdir($dirSes, 0700, true);
    if (is_dir($dirSes) && is_writable($dirSes)) session_save_path($dirSes);
}
session_name('bvai');
session_set_cookie_params([
    'lifetime' => $duracionSesion,
    'path' => rtrim((string)cfg('base', ''), '/') . '/',
    'secure' => is_https(),
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function csrf_token(): string { return $_SESSION['csrf']; }

function usuario_actual(): ?array {
    static $u = false;
    if ($u !== false) return $u;
    $u = null;
    // Si la sesión se perdió pero este dispositivo está recordado, se reabre sola
    if (empty($_SESSION['uid']) && !empty($_COOKIE[COOKIE_RECORDAR]) && db_ok()) restaurar_sesion_recordada();
    if (!empty($_SESSION['uid']) && db_ok()) {
        $st = db()->prepare('SELECT id, email, nombre, avatar, rol, estado, comentarios_aprobados, creado FROM usuarios WHERE id = ?');
        $st->execute([$_SESSION['uid']]);
        $row = $st->fetch();
        if ($row && $row['estado'] === 'activo') $u = $row;
        else unset($_SESSION['uid']);
    }
    return $u;
}

function es_moderador(?array $u): bool {
    return $u && in_array($u['rol'], ['moderador', 'admin'], true);
}

function preferencias_usuario(?array $u): array {
    $p = ['tamano' => 18, 'tema' => 'sepia', 'animaciones' => 1];
    if ($u) {
        $st = db()->prepare('SELECT tamano, tema, animaciones FROM preferencias WHERE usuario_id = ?');
        $st->execute([$u['id']]);
        if ($row = $st->fetch()) $p = array_merge($p, $row);
    }
    return $p;
}

function client_ip(): string {
    return substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);
}

/** Devuelve true si la acción está permitida y la registra. */
function limite(string $clave, int $max, int $segundos): bool {
    $pdo = db();
    $pdo->prepare('DELETE FROM limites WHERE creado < (NOW() - INTERVAL 1 DAY)')->execute();
    $st = $pdo->prepare('SELECT COUNT(*) FROM limites WHERE clave = ? AND creado > (NOW() - INTERVAL ? SECOND)');
    $st->execute([$clave, $segundos]);
    if ((int)$st->fetchColumn() >= $max) return false;
    $pdo->prepare('INSERT INTO limites (clave) VALUES (?)')->execute([$clave]);
    return true;
}

require_once __DIR__ . '/contenido.php';
require_once __DIR__ . '/ilustraciones.php';
require_once __DIR__ . '/versiculos.php';
require_once __DIR__ . '/audio.php';
require_once __DIR__ . '/recordar.php';
require_once __DIR__ . '/personajes.php';
require_once __DIR__ . '/ensenanzas.php';
require_once __DIR__ . '/explicaciones.php';
require_once __DIR__ . '/devocionales.php';
require_once __DIR__ . '/detalles.php';
