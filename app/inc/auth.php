<?php
declare(strict_types=1);

/** Crea o encuentra el usuario por correo y abre la sesión. */
function iniciar_sesion_email(string $email, ?string $googleSub = null, string $nombre = ''): array {
    $pdo = db();
    $email = mb_strtolower(trim($email));
    $st = $pdo->prepare('SELECT * FROM usuarios WHERE email = ?');
    $st->execute([$email]);
    $u = $st->fetch();
    if (!$u) {
        $rol = in_array($email, array_map('mb_strtolower', (array)cfg('admins', [])), true) ? 'admin' : 'lector';
        $nombre = $nombre !== '' ? mb_substr($nombre, 0, 60) : mb_substr(explode('@', $email)[0], 0, 30);
        $avatares = ['semilla', 'luz', 'agua', 'monte', 'estrella', 'olivo'];
        $pdo->prepare('INSERT INTO usuarios (email, nombre, avatar, rol, google_sub, acepto_datos_en) VALUES (?, ?, ?, ?, ?, NOW())')
            ->execute([$email, $nombre, $avatares[array_rand($avatares)], $rol, $googleSub]);
        $st->execute([$email]);
        $u = $st->fetch();
    } elseif ($googleSub && !$u['google_sub']) {
        $pdo->prepare('UPDATE usuarios SET google_sub = ? WHERE id = ?')->execute([$googleSub, $u['id']]);
    }
    // Correos de 'admins' en config.php: quedan como administradores aunque la cuenta ya existiera
    if ($u['rol'] !== 'admin' && in_array($email, array_map('mb_strtolower', (array)cfg('admins', [])), true)) {
        $pdo->prepare("UPDATE usuarios SET rol = 'admin' WHERE id = ?")->execute([$u['id']]);
        $u['rol'] = 'admin';
    }
    if ($u['estado'] !== 'activo') throw new RuntimeException('Esta cuenta está bloqueada.');
    session_regenerate_id(true);
    $_SESSION['uid'] = (int)$u['id'];
    $pdo->prepare('UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = ?')->execute([$u['id']]);
    // Recordar este dispositivo por un año: no volverá a pedir correo
    recordar_dispositivo((int)$u['id']);
    return $u;
}

/** Genera un enlace de acceso de un solo uso. Devuelve la URL. */
function crear_enlace_acceso(string $email): string {
    $token = bin2hex(random_bytes(32));
    db()->prepare('INSERT INTO accesos (email, token_hash, expira, ip) VALUES (?, ?, NOW() + INTERVAL 15 MINUTE, ?)')
        ->execute([mb_strtolower(trim($email)), hash('sha256', $token), client_ip()]);
    return rtrim((string)cfg('url'), '/') . '/entrar.php?token=' . $token;
}

/** Valida y consume un token. Devuelve el correo o null. */
function consumir_token(string $token): ?string {
    if (!preg_match('/^[a-f0-9]{64}$/', $token)) return null;
    $pdo = db();
    $st = $pdo->prepare('SELECT id, email FROM accesos WHERE token_hash = ? AND usado_en IS NULL AND expira > NOW()');
    $st->execute([hash('sha256', $token)]);
    $row = $st->fetch();
    if (!$row) return null;
    $up = $pdo->prepare('UPDATE accesos SET usado_en = NOW() WHERE id = ? AND usado_en IS NULL');
    $up->execute([$row['id']]);
    return $up->rowCount() === 1 ? $row['email'] : null;
}

function enviar_correo_acceso(string $email, string $url): bool {
    $app = (string)cfg('nombre_app', 'BibliaversionAI');
    $asunto = '=?UTF-8?B?' . base64_encode('Tu enlace para entrar a ' . $app) . '?=';
    $cuerpo = "Hola:\n\nToca este enlace para entrar a $app (no necesitas contraseña). Funciona una sola vez y vence en 15 minutos:\n\n$url\n\nDespués de entrar podrás crear una contraseña en tu perfil, para entrar la próxima vez sin esperar un correo.\n\nSi no pediste este correo, puedes ignorarlo.\n";
    $cab = 'From: ' . $app . ' <' . cfg('correo_remitente') . ">\r\nContent-Type: text/plain; charset=UTF-8\r\nMIME-Version: 1.0";
    return @mail($email, $asunto, $cuerpo, $cab);
}

/** Verifica el token de Google Identity Services. Devuelve [email, sub, nombre] o null. */
function verificar_google(string $credencial): ?array {
    $cid = (string)cfg('google_client_id', '');
    if ($cid === '' || strlen($credencial) > 4096) return null;
    $url = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($credencial);
    $resp = null;
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8]);
        $resp = curl_exec($ch);
        curl_close($ch);
    } else {
        $resp = @file_get_contents($url);
    }
    $d = json_decode((string)$resp, true);
    if (!is_array($d) || ($d['aud'] ?? '') !== $cid) return null;
    if (!in_array($d['iss'] ?? '', ['accounts.google.com', 'https://accounts.google.com'], true)) return null;
    if (($d['email_verified'] ?? '') !== 'true' && ($d['email_verified'] ?? false) !== true) return null;
    if ((int)($d['exp'] ?? 0) < time()) return null;
    return [$d['email'], $d['sub'], (string)($d['given_name'] ?? $d['name'] ?? '')];
}
