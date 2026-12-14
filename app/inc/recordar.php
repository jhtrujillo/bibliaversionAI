<?php
declare(strict_types=1);

/* Cuentas: recordar el dispositivo (1 año) y contraseña opcional.
   - «Recordar»: al entrar se guarda una cookie con un token (selector:validador). Si la sesión del
     servidor se pierde, el token la restaura sin pedir correo. En la base solo se guarda el hash.
   - Contraseña: opcional, se crea desde el perfil. Se guarda con password_hash(). */

const COOKIE_RECORDAR = 'bvai_rec';
const DIAS_RECORDAR = 365;

function asegurar_cuentas(): void {
    static $hecho = false;
    if ($hecho) return;
    $hecho = true;
    $pdo = db();
    $pdo->exec("CREATE TABLE IF NOT EXISTS dispositivos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id INT UNSIGNED NOT NULL,
  selector CHAR(24) NOT NULL,
  validador_hash CHAR(64) NOT NULL,
  expira DATETIME NOT NULL,
  creado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  usado DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_dispositivos_selector (selector),
  KEY ix_dispositivos_usuario (usuario_id),
  CONSTRAINT fk_disp_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $col = $pdo->query("SHOW COLUMNS FROM usuarios LIKE 'clave_hash'")->fetch();
    if (!$col) $pdo->exec('ALTER TABLE usuarios ADD COLUMN clave_hash VARCHAR(255) NULL AFTER google_sub');
}

function cookie_recordar(string $valor, int $expira): void {
    if (headers_sent()) return;
    setcookie(COOKIE_RECORDAR, $valor, [
        'expires' => $expira,
        'path' => rtrim((string)cfg('base', ''), '/') . '/',
        'secure' => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

/** Recuerda este dispositivo para el usuario durante un año. */
function recordar_dispositivo(int $uid): void {
    asegurar_cuentas();
    $selector = bin2hex(random_bytes(12));
    $validador = bin2hex(random_bytes(32));
    $pdo = db();
    $pdo->prepare('INSERT INTO dispositivos (usuario_id, selector, validador_hash, expira) VALUES (?, ?, ?, NOW() + INTERVAL ' . DIAS_RECORDAR . ' DAY)')
        ->execute([$uid, $selector, hash('sha256', $validador)]);
    // Limpieza ocasional de dispositivos vencidos
    if (random_int(1, 20) === 1) $pdo->exec('DELETE FROM dispositivos WHERE expira < NOW()');
    cookie_recordar($selector . ':' . $validador, time() + DIAS_RECORDAR * 86400);
}

/** Si la sesión se perdió pero el dispositivo está recordado, la vuelve a abrir. Devuelve el id o 0. */
function restaurar_sesion_recordada(): int {
    $c = (string)($_COOKIE[COOKIE_RECORDAR] ?? '');
    if (!preg_match('/^([a-f0-9]{24}):([a-f0-9]{64})$/', $c, $m)) return 0;
    try {
        asegurar_cuentas();
        $pdo = db();
        $st = $pdo->prepare('SELECT d.id, d.usuario_id, d.validador_hash, u.estado FROM dispositivos d JOIN usuarios u ON u.id = d.usuario_id WHERE d.selector = ? AND d.expira > NOW()');
        $st->execute([$m[1]]);
        $row = $st->fetch();
        if (!$row) { cookie_recordar('', time() - 3600); return 0; }
        if (!hash_equals($row['validador_hash'], hash('sha256', $m[2])) || $row['estado'] !== 'activo') {
            // Token alterado o cuenta bloqueada: se invalida
            $pdo->prepare('DELETE FROM dispositivos WHERE id = ?')->execute([$row['id']]);
            cookie_recordar('', time() - 3600);
            return 0;
        }
        // Rotar el validador en cada uso
        $nuevo = bin2hex(random_bytes(32));
        $pdo->prepare('UPDATE dispositivos SET validador_hash = ?, usado = NOW(), expira = NOW() + INTERVAL ' . DIAS_RECORDAR . ' DAY WHERE id = ?')
            ->execute([hash('sha256', $nuevo), $row['id']]);
        cookie_recordar($m[1] . ':' . $nuevo, time() + DIAS_RECORDAR * 86400);
        session_regenerate_id(true);
        $_SESSION['uid'] = (int)$row['usuario_id'];
        $pdo->prepare('UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = ?')->execute([$row['usuario_id']]);
        return (int)$row['usuario_id'];
    } catch (Throwable $e) {
        return 0;
    }
}

/** Olvida este dispositivo (al cerrar sesión). */
function olvidar_dispositivo(): void {
    $c = (string)($_COOKIE[COOKIE_RECORDAR] ?? '');
    if (preg_match('/^([a-f0-9]{24}):/', $c, $m)) {
        try { asegurar_cuentas(); db()->prepare('DELETE FROM dispositivos WHERE selector = ?')->execute([$m[1]]); } catch (Throwable $e) {}
    }
    cookie_recordar('', time() - 3600);
}

function usuario_tiene_clave(int $uid): bool {
    asegurar_cuentas();
    $st = db()->prepare('SELECT clave_hash FROM usuarios WHERE id = ?');
    $st->execute([$uid]);
    return (string)($st->fetchColumn() ?: '') !== '';
}

function definir_clave(int $uid, string $clave): void {
    asegurar_cuentas();
    db()->prepare('UPDATE usuarios SET clave_hash = ? WHERE id = ?')->execute([password_hash($clave, PASSWORD_DEFAULT), $uid]);
}

/** Verifica correo y contraseña. Devuelve el correo si es correcta, o null. */
function verificar_clave(string $email, string $clave): ?string {
    asegurar_cuentas();
    $st = db()->prepare('SELECT email, clave_hash FROM usuarios WHERE email = ?');
    $st->execute([mb_strtolower(trim($email))]);
    $row = $st->fetch();
    // Verificar siempre (aunque no exista) para que el tiempo de respuesta no revele qué correos están registrados
    $hash = $row && $row['clave_hash'] ? $row['clave_hash'] : password_hash('cuenta-inexistente', PASSWORD_DEFAULT);
    $ok = password_verify($clave, $hash);
    return ($ok && $row && $row['clave_hash']) ? $row['email'] : null;
}
