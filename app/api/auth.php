<?php
require __DIR__ . '/_api.php';
require __DIR__ . '/../inc/auth.php';

exigir_post();
$d = entrada();
$accion = $d['accion'] ?? '';

if ($accion === 'enlace') {
    $email = mb_strtolower(trim((string)($d['email'] ?? '')));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) error_api('Escribe un correo válido.');
    if (empty($d['acepto'])) error_api('Debes aceptar la política de tratamiento de datos.');
    if (!limite('correo:' . $email, 5, 3600) || !limite('ip-correo:' . client_ip(), 15, 3600)) {
        error_api('Pediste muchos enlaces. Espera un rato e inténtalo de nuevo.', 429);
    }
    $url = crear_enlace_acceso($email);
    if (cfg('entorno') === 'local') {
        // En MAMP no hay servidor de correo: mostramos el enlace para poder probar.
        responder(['ok' => true, 'mensaje' => 'Modo local: usa este enlace para entrar.', 'enlace_local' => $url]);
    }
    enviar_correo_acceso($email, $url);
    // Misma respuesta exista o no la cuenta, para no revelar correos registrados
    responder(['ok' => true, 'mensaje' => 'Te enviamos un enlace a tu correo. Revisa también la carpeta de spam.']);
}

if ($accion === 'clave') {
    $email = mb_strtolower(trim((string)($d['email'] ?? '')));
    $clave = (string)($d['clave'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $clave === '') error_api('Escribe tu correo y tu contraseña.');
    if (!limite('clave:' . $email, 8, 900) || !limite('ip-clave:' . client_ip(), 30, 900)) {
        error_api('Demasiados intentos. Espera unos minutos o entra con un enlace al correo.', 429);
    }
    $ok = verificar_clave($email, $clave);
    if (!$ok) error_api('Correo o contraseña incorrectos. Si no has creado una contraseña, entra con un enlace al correo.');
    try { iniciar_sesion_email($ok); } catch (RuntimeException $e) { error_api($e->getMessage(), 403); }
    responder(['ok' => true]);
}

if ($accion === 'definir_clave') {
    $u = usuario_actual();
    if (!$u) error_api('Tu sesión terminó. Vuelve a entrar.', 401);
    $clave = (string)($d['clave'] ?? '');
    if (mb_strlen($clave) < 8) error_api('La contraseña debe tener al menos 8 caracteres.');
    if (mb_strlen($clave) > 200) error_api('La contraseña es demasiado larga.');
    if ($clave !== (string)($d['confirmar'] ?? '')) error_api('Las dos contraseñas no coinciden.');
    definir_clave((int)$u['id'], $clave);
    responder(['ok' => true, 'mensaje' => 'Listo. Desde ahora puedes entrar con tu correo y esta contraseña.']);
}

if ($accion === 'google') {
    if (!limite('google:' . client_ip(), 20, 3600)) error_api('Demasiados intentos. Espera un momento.', 429);
    $g = verificar_google((string)($d['credencial'] ?? ''));
    if (!$g) error_api('No pudimos verificar tu cuenta de Google.');
    try { iniciar_sesion_email($g[0], $g[1], $g[2]); } catch (RuntimeException $e) { error_api($e->getMessage(), 403); }
    responder(['ok' => true]);
}

if ($accion === 'salir') {
    olvidar_dispositivo();
    $_SESSION = [];
    session_regenerate_id(true);
    responder(['ok' => true]);
}

error_api('Acción no válida');
