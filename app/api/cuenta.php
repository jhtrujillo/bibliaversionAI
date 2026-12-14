<?php
require __DIR__ . '/_api.php';
$u = exigir_usuario();

// Descarga de todos los datos del usuario (derecho de acceso, Ley 1581)
if (metodo() === 'GET' && ($_GET['accion'] ?? '') === 'exportar') {
    $pdo = db();
    asegurar_resaltados();
    $datos = ['usuario' => $u];
    foreach (['preferencias' => 'SELECT tamano, tema, animaciones FROM preferencias WHERE usuario_id = ?',
              'progreso' => 'SELECT libro, capitulo, leido_en FROM progreso WHERE usuario_id = ?',
              'notas' => 'SELECT libro, capitulo, versiculo, texto, creado FROM notas WHERE usuario_id = ?',
              'resaltados' => 'SELECT libro, capitulo, versiculo, color, actualizado FROM resaltados WHERE usuario_id = ?',
              'gracias' => 'SELECT libro, capitulo, posicion, texto FROM gracias WHERE usuario_id = ?',
              'quiz' => 'SELECT libro, capitulo, puntaje, total, creado FROM quiz_resultados WHERE usuario_id = ?',
              'comentarios' => 'SELECT libro, capitulo, versiculo, texto, estado, creado FROM comentarios WHERE usuario_id = ?'] as $k => $sql) {
        $st = $pdo->prepare($sql);
        $st->execute([$u['id']]);
        $datos[$k] = $st->fetchAll();
    }
    header('Content-Disposition: attachment; filename="mis-datos-bibliaversionai.json"');
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

exigir_post();
$d = entrada();
$accion = $d['accion'] ?? '';

if ($accion === 'perfil') {
    $nombre = texto_limpio($d['nombre'] ?? '', 40);
    if (mb_strlen($nombre) < 2) error_api('Escribe un nombre visible de al menos 2 letras.');
    require __DIR__ . '/../inc/moderacion.php';
    if (revisar_texto($nombre)) error_api('Ese nombre no está permitido. Prueba con otro.');
    $avatar = in_array($d['avatar'] ?? '', ['semilla', 'luz', 'agua', 'monte', 'estrella', 'olivo'], true) ? $d['avatar'] : 'semilla';
    db()->prepare('UPDATE usuarios SET nombre = ?, avatar = ? WHERE id = ?')->execute([$nombre, $avatar, $u['id']]);
    responder(['ok' => true]);
}

if ($accion === 'borrar') {
    if (($d['confirmacion'] ?? '') !== 'BORRAR') error_api('Escribe BORRAR para confirmar.');
    if ($u['rol'] === 'admin') {
        $n = (int)db()->query("SELECT COUNT(*) FROM usuarios WHERE rol = 'admin'")->fetchColumn();
        if ($n <= 1) error_api('Eres el único administrador. Asigna otro antes de borrar tu cuenta.');
    }
    // ON DELETE CASCADE borra progreso, notas, gracias, quiz, comentarios y reacciones
    db()->prepare('DELETE FROM usuarios WHERE id = ?')->execute([$u['id']]);
    db()->prepare('DELETE FROM accesos WHERE email = ?')->execute([$u['email']]);
    $_SESSION = [];
    session_regenerate_id(true);
    responder(['ok' => true]);
}

error_api('Acción no válida');
