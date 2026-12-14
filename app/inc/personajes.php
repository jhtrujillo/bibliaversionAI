<?php
declare(strict_types=1);

/* Personajes de la Biblia: fichas en contenido-extra/personajes/*.md */

const GRUPOS_PERSONAJES = ['mujeres' => 'Mujeres', 'reyes' => 'Reyes', 'profetas' => 'Profetas', 'apostoles' => 'Apóstoles'];

function personajes_dir(): string {
    return rtrim((string)cfg('extras', __DIR__ . '/../../contenido-extra'), '/') . '/personajes';
}

/** Todas las fichas, en orden cronológico (etapa, luego orden). */
function personajes(): array {
    static $todos = null;
    if ($todos !== null) return $todos;
    $todos = [];
    foreach (glob(personajes_dir() . '/*.md') ?: [] as $f) {
        $id = basename($f, '.md');
        if (!preg_match('/^[a-z0-9][a-z0-9-]*$/', $id)) continue;
        $p = personaje_leer($id, (string)file_get_contents($f));
        if ($p) $todos[$id] = $p;
    }
    uasort($todos, fn($a, $b) => [$a['etapa'], $a['orden'], $a['nombre']] <=> [$b['etapa'], $b['orden'], $b['nombre']]);
    return $todos;
}

function personaje(string $id): ?array {
    return personajes()[$id] ?? null;
}

/** Convierte «genesis 15» o «genesis 15:6» en [libro, cap, verso]. */
function personaje_ref(string $t): ?array {
    if (!preg_match('/^([a-z0-9-]+)\s+(\d+)(?::(\d+))?$/', trim($t), $m)) return null;
    return [$m[1], (int)$m[2], isset($m[3]) ? (int)$m[3] : null];
}

function personaje_leer(string $id, string $md): ?array {
    $campos = [];
    $nombre = $id;
    $secciones = [];
    $sec = null;
    foreach (preg_split('/\R/u', $md) as $l) {
        $t = trim($l);
        if (preg_match('/^##\s+(.+)$/u', $t, $m)) { $sec = mb_strtolower(trim($m[1])); $secciones[$sec] = []; continue; }
        if ($sec === null) {
            if (preg_match('/^#\s+(.+)$/u', $t, $m)) $nombre = trim($m[1]);
            elseif (preg_match('/^-\s*([a-z_]+)\s*:\s*(.*)$/u', $t, $m)) $campos[$m[1]] = trim($m[2]);
            continue;
        }
        $secciones[$sec][] = $l;
    }
    $parrafos = function (?array $ls): array {
        if (!$ls) return [];
        $txt = trim(implode("\n", $ls));
        return $txt === '' ? [] : array_values(array_filter(array_map('trim', preg_split('/\n\s*\n/u', $txt))));
    };
    $lista = function (?array $ls): array {
        $out = [];
        foreach ($ls ?? [] as $l) if (preg_match('/^\s*-\s+(.+)$/u', $l, $m)) $out[] = array_map('trim', explode('|', $m[1]));
        return $out;
    };
    $cat = catalogo();
    $historia = [];
    foreach (preg_split('/\s*,\s*/', $campos['historia'] ?? '', -1, PREG_SPLIT_NO_EMPTY) as $seg) {
        if (!preg_match('/^([a-z0-9-]+)\s+(\d+)(?:\s*-\s*(\d+))?$/', $seg, $m) || !isset($cat[$m[1]])) continue;
        for ($c = (int)$m[2]; $c <= (int)($m[3] ?? $m[2]); $c++) if (isset($cat[$m[1]]['capitulos'][$c])) $historia[] = $m[1] . ':' . $c;
    }
    $momentos = [];
    foreach ($lista($secciones['momentos clave'] ?? null) as $it) {
        $r = personaje_ref($it[0] ?? '');
        if ($r && isset($cat[$r[0]]['capitulos'][$r[1]])) $momentos[] = ['libro' => $r[0], 'cap' => $r[1], 'titulo' => $it[1] ?? '', 'detalle' => $it[2] ?? ''];
    }
    $familia = [];
    foreach ($lista($secciones['familia'] ?? null) as $it) $familia[] = ['id' => $it[0], 'rel' => $it[1] ?? ''];
    // Relato narrativo: «## Su historia» con partes «### Título»
    $relato = [];
    foreach ($secciones['su historia'] ?? [] as $l) {
        if (preg_match('/^###\s+(.+?)(?:\s+\|\s+(.+))?$/u', trim($l), $m)) { $relato[] = ['titulo' => trim($m[1]), 'pasaje' => trim($m[2] ?? ''), 'lineas' => []]; continue; }
        if ($relato) $relato[count($relato) - 1]['lineas'][] = $l;
    }
    foreach ($relato as &$parte) $parte['parrafos'] = $parrafos($parte['lineas']);
    unset($parte);
    return [
        'id' => $id,
        'nombre' => $nombre,
        'etapa' => max(1, min(9, (int)($campos['etapa'] ?? 1))),
        'orden' => (int)($campos['orden'] ?? 999),
        'fecha' => $campos['fecha'] ?? '',
        'original' => $campos['original'] ?? '',
        'significado' => $campos['significado'] ?? '',
        'nota_nombre' => $campos['nota_nombre'] ?? '',
        'frase' => $campos['frase'] ?? '',
        'grupos' => array_values(array_filter(array_map(fn($g) => strtr(mb_strtolower(trim($g)), ['ó' => 'o']), explode(',', $campos['grupos'] ?? '')))),
        'importante' => in_array(mb_strtolower($campos['importante'] ?? ''), ['si', 'sí', 'true', '1'], true),
        'junto_a' => $campos['junto_a'] ?? '',
        'historia' => $historia,
        'clave' => personaje_ref($campos['clave'] ?? ''),
        'quien' => $parrafos($secciones['quién fue'] ?? $secciones['quien fue'] ?? null),
        'momentos' => $momentos,
        'familia' => $familia,
        'aprendo' => $parrafos($secciones['lo que aprendo'] ?? null),
        'relato' => array_map(fn($p) => ['titulo' => $p['titulo'], 'pasaje' => $p['pasaje'], 'parrafos' => $p['parrafos']], $relato),
    ];
}

/** Capítulos donde aparece cada personaje (calculado con herramientas/personajes/apariciones.py). */
function personajes_apariciones(): array {
    static $a = null;
    if ($a !== null) return $a;
    $f = personajes_dir() . '/_apariciones.json';
    $j = is_file($f) ? json_decode((string)file_get_contents($f), true) : null;
    return $a = is_array($j) ? $j : [];
}

function personaje_apariciones(array $p): array {
    $a = personajes_apariciones()[$p['id']] ?? [];
    return $a ?: $p['historia'];
}

/** Personajes que aparecen en un capítulo, en orden de la línea de tiempo. */
function personajes_en_capitulo(string $libro, int $cap): array {
    $k = $libro . ':' . $cap;
    $out = [];
    foreach (personajes() as $p) if (in_array($k, personaje_apariciones($p), true)) $out[] = $p;
    return $out;
}

/** «genesis:12» → «Génesis 12» */
function ref_capitulo(string $k): string {
    [$l, $c] = explode(':', $k) + [1 => ''];
    return (catalogo()[$l]['nombre'] ?? ucfirst($l)) . ' ' . $c;
}

/** Tramos de la historia como texto: «Génesis 11 al 25». */
function personaje_tramos(array $p): string {
    $tramos = [];
    foreach ($p['historia'] as $k) {
        [$l, $c] = explode(':', $k); $c = (int)$c;
        $u = count($tramos) - 1;
        if ($u >= 0 && $tramos[$u][0] === $l && $tramos[$u][2] === $c - 1) $tramos[$u][2] = $c;
        else $tramos[] = [$l, $c, $c];
    }
    return implode(' · ', array_map(fn($t) => (catalogo()[$t[0]]['nombre'] ?? $t[0]) . ' ' . $t[1] . ($t[2] > $t[1] ? ' al ' . $t[2] : ''), $tramos));
}

function personaje_url(string $id): string {
    return base_url('personaje.php?id=' . rawurlencode($id));
}

function iniciales(string $nombre): string {
    return mb_strtoupper(mb_substr(trim($nombre), 0, 1));
}

/** Texto del versículo clave, tomado de la traducción. */
function personaje_clave(array $p): ?array {
    if (!$p['clave'] || !$p['clave'][2]) return null;
    [$l, $c, $v] = $p['clave'];
    $C = capitulo($l, $c);
    if (!$C) return null;
    $t = texto_verso($C, $v);
    return $t === '' ? null : ['ref' => (catalogo()[$l]['nombre'] ?? $l) . ' ' . $c . ':' . $v, 'texto' => $t, 'url' => base_url('leer.php?libro=' . $l . '&cap=' . $c . '&modo=corrido#v' . $v)];
}
