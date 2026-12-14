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

if ($accion === 'google') {
    if (!limite('google:' . client_ip(), 20, 3600)) error_api('Demasiados intentos. Espera un momento.', 429);
    $g = verificar_google((string)($d['credencial'] ?? ''));
    if (!$g) error_api('No pudimos verificar tu cuenta de Google.');
    try { iniciar_sesion_email($g[0], $g[1], $g[2]); } catch (RuntimeException $e) { error_api($e->getMessage(), 403); }
    responder(['ok' => true]);
}

if ($accion === 'salir') {
    $_SESSION = [];
    session_regenerate_id(true);
    responder(['ok' => true]);
}

error_api('Acción no válida');
