<?php
require __DIR__ . '/_api.php';
require __DIR__ . '/../inc/moderacion.php';

$u = usuario_actual();

if (metodo() === 'GET') {
    asegurar_columna_editado();
    [$libro, $cap] = libro_cap($_GET);
    $uid = $u ? (int)$u['id'] : 0;
    $st = db()->prepare("SELECT c.id, c.usuario_id, c.versiculo, c.padre_id, c.texto, c.estado, c.creado, c.editado, us.nombre
        FROM comentarios c JOIN usuarios us ON us.id = c.usuario_id
        WHERE c.libro = ? AND c.capitulo = ? AND (c.estado = 'publicado' OR (c.estado = 'pendiente' AND c.usuario_id = ?))
        ORDER BY c.creado ASC LIMIT 300");
    $st->execute([$libro, $cap, $uid]);
    $filas = $st->fetchAll();
    $ids = array_column($filas, 'id');
    $conteos = []; $mias = [];
    if ($ids) {
        $in = implode(',', array_fill(0, count($ids), '?'));
        $r = db()->prepare("SELECT comentario_id, tipo, COUNT(*) n, SUM(usuario_id = ?) mia FROM reacciones WHERE comentario_id IN ($in) GROUP BY comentario_id, tipo");
        $r->execute(array_merge([$uid], $ids));
        foreach ($r as $x) {
            $conteos[$x['comentario_id']][$x['tipo']] = (int)$x['n'];
            if ((int)$x['mia'] > 0) $mias[$x['comentario_id']][] = $x['tipo'];
        }
    }
    $porId = []; $raiz = [];
    foreach ($filas as $f) {
        $c = [
            'id' => (int)$f['id'], 'autor' => $f['nombre'] ?: 'Lector', 'texto' => $f['texto'], 'estado' => $f['estado'],
            'versiculo' => $f['versiculo'] ? (int)$f['versiculo'] : null, 'fecha' => fecha_corta($f['creado']),
            'mio' => $uid && (int)$f['usuario_id'] === $uid, 'editado' => !empty($f['editado']),
            'reacciones' => (object)($conteos[$f['id']] ?? []), 'mis_reacciones' => $mias[$f['id']] ?? [], 'respuestas' => [],
        ];
        $porId[$c['id']] = $c;
        if ($f['padre_id']) $porId[(int)$f['padre_id']]['respuestas'][] = &$porId[$c['id']];
        else $raiz[] = &$porId[$c['id']];
    }
    // Respuestas cuyo padre no es visible no se muestran
    $lista = array_values(array_filter($raiz, fn($c) => isset($c['id'])));
    responder(['ok' => true, 'comentarios' => array_reverse($lista)]);
}

exigir_post();
$u = exigir_usuario();
$d = entrada();

// Editar un comentario propio: vuelve a pasar por la revisión automática
if (($d['accion'] ?? '') === 'editar') {
    asegurar_columna_editado();
    asegurar_texto_largo('comentarios');
    $id = (int)($d['id'] ?? 0);
    $st = db()->prepare("SELECT id, estado FROM comentarios WHERE id = ? AND usuario_id = ?");
    $st->execute([$id, $u['id']]);
    $c = $st->fetch();
    if (!$c || $c['estado'] === 'oculto') error_api('No puedes editar este comentario.', 404);
    $texto = texto_limpio($d['texto'] ?? '', TEXTO_LARGO_MAX_CARACTERES);
    if (mb_strlen($texto) < 2) error_api('El comentario está vacío.');
    exigir_largo_valido($texto);
    if (!limite('editar:' . $u['id'], 20, 600)) error_api('Editaste muchas veces seguidas. Espera unos minutos.', 429);
    $motivo = revisar_texto($texto);
    $estado = $c['estado'];
    if ($motivo && !es_moderador($u)) $estado = 'pendiente';
    db()->prepare('UPDATE comentarios SET texto = ?, estado = ?, motivo_revision = ?, editado = NOW() WHERE id = ? AND usuario_id = ?')
        ->execute([$texto, $estado, $estado === 'pendiente' ? ($motivo ?: 'Usuario nuevo') : null, $id, $u['id']]);
    responder(['ok' => true, 'estado' => $estado,
        'mensaje' => $estado === 'publicado' ? 'Cambios guardados.' : 'Cambios guardados. Tu comentario quedó en revisión.']);
}

[$libro, $cap] = libro_cap($d);
$texto = texto_limpio($d['texto'] ?? '', TEXTO_LARGO_MAX_CARACTERES);
if (mb_strlen($texto) < 2) error_api('El comentario está vacío.');
exigir_largo_valido($texto);
asegurar_texto_largo('comentarios');
if (!limite('comentario:' . $u['id'], 5, 600)) error_api('Escribiste varios comentarios seguidos. Espera unos minutos.', 429);

$padre = null;
if (!empty($d['padre_id'])) {
    $st = db()->prepare("SELECT id, padre_id FROM comentarios WHERE id = ? AND libro = ? AND capitulo = ? AND estado = 'publicado'");
    $st->execute([(int)$d['padre_id'], $libro, $cap]);
    $p = $st->fetch();
    if (!$p) error_api('No se encontró el comentario al que respondes.');
    $padre = $p['padre_id'] ? (int)$p['padre_id'] : (int)$p['id']; // solo un nivel de respuestas
}
$v = isset($d['versiculo']) && $d['versiculo'] !== null ? max(1, min(200, (int)$d['versiculo'])) : null;

$motivo = revisar_texto($texto);
$confiable = es_moderador($u) || (int)$u['comentarios_aprobados'] >= (int)cfg('aprobados_para_confianza', 3);
if (!$motivo && !$confiable) $motivo = 'Usuario nuevo';
$estado = $motivo ? 'pendiente' : 'publicado';

db()->prepare('INSERT INTO comentarios (usuario_id, libro, capitulo, versiculo, padre_id, texto, estado, motivo_revision) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
    ->execute([$u['id'], $libro, $cap, $v, $padre, $texto, $estado, $motivo]);

responder(['ok' => true, 'estado' => $estado,
    'mensaje' => $estado === 'publicado' ? 'Comentario publicado.' : 'Gracias. Tu comentario quedó en revisión y aparecerá cuando un moderador lo apruebe.']);
