<?php
declare(strict_types=1);

/**
 * Revisión automática antes de publicar. Devuelve null si está bien,
 * o el motivo por el que el comentario debe quedar en revisión.
 */
function revisar_texto(string $t): ?string {
    $min = mb_strtolower($t);
    if (preg_match('~(https?://|www\.|\b[a-z0-9-]+\.(com|net|org|co|io|ly|me|xyz)\b)~i', $t)) return 'Contiene un enlace';
    if (preg_match('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', $t)) return 'Contiene un correo';
    if (preg_match('/(\+?\d[\d\s().-]{7,}\d)/', $t)) return 'Contiene un número de teléfono';
    if (preg_match('/@\w{3,}/', $t)) return 'Menciona una cuenta de red social';
    // Lista básica; ajústala según tu comunidad. Solo envía a revisión, no bloquea.
    $sensibles = '/(?<![\p{L}])(hijueputa|hp|gonorrea|malparid\p{L}*|marica|puta|puto|mierda|pendej\p{L}*|idiota|est[uú]pid\p{L}*|imb[eé]cil|verga|chimba|culo|coño|joder|perra|zorra|porno|nudes?|drogas?|suicid\p{L}*|matarme|cortarme|whatsapp|telegram|instagram|snapchat|tiktok)(?![\p{L}])/u';
    if (preg_match($sensibles, $min)) return 'Revisión por palabra sensible';
    if (mb_strlen($t) > 20 && preg_match_all('/\p{Lu}/u', $t) > mb_strlen($t) * 0.6) return 'Escrito en mayúsculas';
    return null;
}

function registrar_moderacion(?int $moderador, ?int $comentario, ?int $usuario, string $accion, string $detalle = ''): void {
    db()->prepare('INSERT INTO moderacion_log (moderador_id, comentario_id, usuario_afectado, accion, detalle) VALUES (?, ?, ?, ?, ?)')
        ->execute([$moderador, $comentario, $usuario, $accion, mb_substr($detalle, 0, 255)]);
}
