<?php
// Instalador: crea la base de datos y las tablas. Úsalo una vez en MAMP.
// En DreamHost importa sql/schema.sql desde phpMyAdmin y borra este archivo.
declare(strict_types=1);
$cfgFile = __DIR__ . '/inc/config.php';
header('Content-Type: text/html; charset=utf-8');
echo '<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Instalar BibliaversionAI</title><body style="font-family:system-ui,sans-serif;max-width:640px;margin:40px auto;padding:0 20px;line-height:1.5">';
echo '<h1>Instalar BibliaversionAI</h1>';
if (!is_file($cfgFile)) { echo '<p>❌ Falta <code>inc/config.php</code>. Copia <code>inc/config.example.php</code> como <code>inc/config.php</code>.</p>'; exit; }
$cfg = require $cfgFile;
if (($cfg['entorno'] ?? '') !== 'local') { http_response_code(403); echo '<p>El instalador solo funciona con <code>\'entorno\' => \'local\'</code>. En producción importa <code>sql/schema.sql</code> en phpMyAdmin.</p>'; exit; }
$c = $cfg['db'];
try {
    $pdo = new PDO(sprintf('mysql:host=%s;port=%d;charset=utf8mb4', $c['host'], (int)$c['puerto']), $c['usuario'], $c['clave'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    if (!preg_match('/^[A-Za-z0-9_]+$/', $c['nombre'])) throw new RuntimeException('Nombre de base de datos no válido');
    $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . $c['nombre'] . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE `' . $c['nombre'] . '`');
    $sql = file_get_contents(__DIR__ . '/sql/schema.sql');
    foreach (array_filter(array_map('trim', explode(';', preg_replace('/^--.*$/m', '', $sql)))) as $q) $pdo->exec($q);
    $tablas = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    echo '<p>✅ Base de datos <strong>' . htmlspecialchars($c['nombre']) . '</strong> lista con ' . count($tablas) . ' tablas:</p><p><code>' . htmlspecialchars(implode(', ', $tablas)) . '</code></p>';
    $libros = realpath($cfg['libros']);
    echo $libros && is_dir($libros) ? '<p>✅ Carpeta de libros encontrada: <code>' . htmlspecialchars($libros) . '</code></p>' : '<p>⚠️ No encuentro la carpeta de libros. Revisa <code>\'libros\'</code> en config.php.</p>';
    echo '<p>Siguiente paso: escribe tu correo en <code>\'admins\'</code> de config.php y entra desde <a href="' . htmlspecialchars(rtrim($cfg['base'], '/')) . '/entrar.php">Entrar</a>. Tu cuenta quedará como administrador.</p>';
    echo '<p><a href="' . htmlspecialchars(rtrim($cfg['base'], '/')) . '/">Abrir BibliaversionAI →</a></p>';
} catch (Throwable $e) {
    echo '<p>❌ No se pudo conectar o crear las tablas: <code>' . htmlspecialchars($e->getMessage()) . '</code></p><p>Revisa que MAMP esté encendido y los datos de <code>db</code> en config.php (MAMP usa normalmente el puerto 8889, usuario root y clave root).</p>';
}
