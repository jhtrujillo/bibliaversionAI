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

/** Versículos donde aparece cada personaje por capítulo (_apariciones_versos.json). */
function personajes_apariciones_versos(): array {
    static $av = null;
    if ($av !== null) return $av;
    $f = personajes_dir() . '/_apariciones_versos.json';
    $j = is_file($f) ? json_decode((string)file_get_contents($f), true) : null;
    return $av = is_array($j) ? $j : [];
}

function personaje_versos_capitulo(array $p, string $libro, int $cap): array {
    $vs = personajes_apariciones_versos()[$p['id']][$libro . ':' . $cap] ?? [];
    return is_array($vs) ? array_map('intval', $vs) : [];
}

/** Filtra las escenas de un capítulo para conservar solo los versículos indicados. */
function filtrar_escenas_por_versos(array $escenas, array $versosPermitidos): array {
    if (!$versosPermitidos) return $escenas;
    $set = array_flip($versosPermitidos);
    $out = [];
    foreach ($escenas as $esc) {
        $htmls = []; $versos = [];
        foreach ($esc['html'] as $h) {
            $partes = preg_split('/(<sup class="v" id="v\d+" data-v="(\d+)">\d+<\/sup>)/u', $h, -1, PREG_SPLIT_DELIM_CAPTURE);
            if (count($partes) === 1) continue;
            $buf = '';
            for ($i = 1; $i < count($partes); $i += 3) {
                $n = (int)$partes[$i + 1];
                if (!isset($set[$n])) continue;
                $buf .= ($buf !== '' ? ' ' : '') . $partes[$i] . trim($partes[$i + 2] ?? '');
                $versos[] = $n;
            }
            if ($buf !== '') $htmls[] = $buf;
        }
        if ($htmls) {
            $esc['html'] = $htmls;
            $esc['versos'] = array_values(array_unique($versos));
            $esc['primer_verso'] = $esc['versos'][0];
            $esc['ultimo_verso'] = end($esc['versos']);
            $out[] = $esc;
        }
    }
    return $out ?: $escenas;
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

/** Grafo genealógico completo (padres, hijos, parejas y nombres) cacheado en memoria. */
function personaje_grafo_genealogico(): array {
    static $cache = null;
    if ($cache !== null) return $cache;
    $todos = personajes();
    $padresDe = [];
    $hijosDe = [];
    $parejasDe = [];
    $nombres = [];

    $agregar = function (&$mapa, string $origen, string $destRaw, string $rel, ?string $cita = null) use ($todos, &$nombres): void {
        $slug = mb_strtolower(trim($destRaw));
        $existe = isset($todos[$slug]);
        $key = $existe ? $slug : 'ext:' . $slug;
        $nombre = $existe ? $todos[$slug]['nombre'] : trim($destRaw);
        $nombres[$key] = $nombre;
        if (!isset($mapa[$origen][$key])) {
            $mapa[$origen][$key] = ['key' => $key, 'id' => $existe ? $slug : null, 'nombre' => $nombre, 'rel' => $rel, 'cita' => $cita];
        } elseif ($cita && empty($mapa[$origen][$key]['cita'])) {
            $mapa[$origen][$key]['cita'] = $cita;
        }
    };

    $lineaBiblica = require __DIR__ . '/genealogia_biblica.php';
    foreach ($lineaBiblica as $fila) {
        $pRaw = $fila[0];
        $hRaw = $fila[1];
        $rel = $fila[2];
        $cita = $fila[3] ?? null;
        $pSlug = mb_strtolower(trim($pRaw));
        $hSlug = mb_strtolower(trim($hRaw));
        $pKey = isset($todos[$pSlug]) ? $pSlug : 'ext:' . $pSlug;
        $hKey = isset($todos[$hSlug]) ? $hSlug : 'ext:' . $hSlug;
        $nombres[$pKey] = isset($todos[$pSlug]) ? $todos[$pSlug]['nombre'] : $pRaw;
        $nombres[$hKey] = isset($todos[$hSlug]) ? $todos[$hSlug]['nombre'] : $hRaw;
        if (preg_match('/\b(esposo|esposa)\b/ui', $rel)) {
            $agregar($parejasDe, $pKey, $hRaw, $rel, $cita);
            $agregar($parejasDe, $hKey, $pRaw, mb_strtolower(trim($rel)) === 'esposa' ? 'Esposo' : 'Esposa', $cita);
        } elseif (preg_match('/^(padre|madre)\b/ui', trim($rel))) {
            // La relación describe al progenitor (ej. «Padre legal»)
            $agregar($hijosDe, $pKey, $hRaw, 'Hijo/a', $cita);
            $agregar($padresDe, $hKey, $pRaw, $rel, $cita);
        } else {
            $agregar($hijosDe, $pKey, $hRaw, $rel, $cita);
            $agregar($padresDe, $hKey, $pRaw, 'Padre/Madre', $cita);
        }
    }

    foreach ($todos as $id => $pj) {
        $nombres[$id] = $pj['nombre'];
        foreach ($pj['familia'] as $f) {
            $rel = mb_strtolower($f['rel']);
            $dest = trim($f['id']);
            if ($dest === '') continue;
            $destSlug = mb_strtolower($dest);
            $destKey = isset($todos[$destSlug]) ? $destSlug : 'ext:' . $destSlug;
            if (preg_match('/\b(padre|madre)\b/u', $rel) && !preg_match('/\b(suegr|adoptiv|espiritual|en la fe|de su hijo|de su hija)\b/u', $rel)) {
                $agregar($padresDe, $id, $dest, $f['rel']);
                $agregar($hijosDe, $destKey, $id, 'Hijo/a');
            } elseif (preg_match('/\b(hijo|hija)\b/u', $rel) && !preg_match('/\b(de su hijo|de su hija|en la fe)\b/u', $rel)) {
                $agregar($hijosDe, $id, $dest, $f['rel']);
                $agregar($padresDe, $destKey, $id, 'Padre/Madre');
            } elseif (preg_match('/\b(esposo|esposa)\b/u', $rel)) {
                $agregar($parejasDe, $id, $dest, $f['rel']);
            }
        }
    }

    // ---- Sexo de cada persona (para decir Papá/Mamá, Hijo/Hija, Esposo/Esposa) ----
    $sexo = [];
    $poner = function (string $key, string $sx) use (&$sexo): void { if (!isset($sexo[$key])) $sexo[$key] = $sx; };
    $mujeres = ['eva', 'sara', 'agar', 'cetura', 'rebeca', 'lea', 'raquel', 'bilha', 'zilpa', 'dina', 'tamar', 'asenat', 'jocabed', 'miriam', 'séfora', 'rahab', 'débora', 'debora', 'rut', 'noemí', 'noemi', 'orfa', 'ana', 'penina', 'mical', 'abigail', 'betsabé', 'betsabe', 'jezabel', 'atalía', 'ester', 'naama', 'ada', 'zila', 'maaca', 'abital', 'haguit', 'egla', 'elisabet', 'maría', 'maria', 'maria-magdalena', 'maria-de-betania', 'marta', 'lidia', 'priscila', 'loida', 'eunice', 'tamar (hija de david)', 'zerúa', 'salomé', 'loida', 'ahinoam', 'merab', 'rizpa', 'hulda', 'vasti', 'safira', 'dorcas', 'febe'];
    foreach ($nombres as $key => $nom) {
        $slug = preg_replace('/^ext:/', '', $key);
        if (in_array($slug, $mujeres, true) || in_array(mb_strtolower($nom), $mujeres, true)) $sexo[$key] = 'f';
    }
    $deRel = function (string $rel): ?string {
        $r = mb_strtolower(trim($rel));
        if (preg_match('/^(hija|madre|esposa|hermana|abuela|tía|sobrina|nieta|mamá)\b/u', $r)) return 'f';
        if (preg_match('/^(hijo|padre|esposo|hermano|abuelo|tío|sobrino|nieto|papá)\b/u', $r) && !preg_match('/^hijo\/a|^padre\/madre/u', $r)) return 'm';
        return null;
    };
    foreach ($lineaBiblica as [$pRaw, $hRaw, $rel]) {
        $pSlug = mb_strtolower(trim($pRaw)); $hSlug = mb_strtolower(trim($hRaw));
        $pKey = isset($todos[$pSlug]) ? $pSlug : 'ext:' . $pSlug;
        $hKey = isset($todos[$hSlug]) ? $hSlug : 'ext:' . $hSlug;
        $sx = $deRel($rel);
        if ($sx && preg_match('/^(padre|madre)\b/ui', trim($rel))) $poner($pKey, $sx);
        elseif ($sx) $poner($hKey, $sx);
        if (preg_match('/\besposa\b/ui', $rel)) $poner($pKey, 'm');
        elseif (preg_match('/\besposo\b/ui', $rel)) $poner($pKey, 'f');
    }
    // En las genealogías bíblicas el que figura como progenitor es casi siempre el padre;
    // las madres ya quedaron marcadas arriba con la lista de mujeres.
    foreach ($lineaBiblica as [$pRaw, , $rel]) {
        if (preg_match('/\bespos[oa]\b/ui', $rel)) continue;
        $pSlug = mb_strtolower(trim($pRaw));
        $poner(isset($todos[$pSlug]) ? $pSlug : 'ext:' . $pSlug, 'm');
    }
    foreach ($todos as $id => $pj) {
        foreach ($pj['familia'] as $f) {
            $destSlug = mb_strtolower(trim($f['id']));
            if ($destSlug === '') continue;
            $destKey = isset($todos[$destSlug]) ? $destSlug : 'ext:' . $destSlug;
            $sx = $deRel($f['rel']);
            if ($sx) $poner($destKey, $sx);
        }
    }

    // ---- Etapa de cada persona: la de su ficha o la del pariente más cercano que tenga ficha ----
    $etapa = [];
    $cola = [];
    foreach ($todos as $id => $pj) { $etapa[$id] = (int)$pj['etapa']; $cola[] = [$id, 0]; }
    $vecinos = function (string $k) use ($padresDe, $hijosDe, $parejasDe): array {
        return array_merge(array_keys($padresDe[$k] ?? []), array_keys($hijosDe[$k] ?? []), array_keys($parejasDe[$k] ?? []));
    };
    for ($i = 0; $i < count($cola); $i++) {
        [$k, $d] = $cola[$i];
        if ($d >= 8) continue;
        foreach ($vecinos($k) as $v) {
            if (isset($etapa[$v])) continue;
            $etapa[$v] = $etapa[$k];
            $cola[] = [$v, $d + 1];
        }
    }

    return $cache = ['padres' => $padresDe, 'hijos' => $hijosDe, 'parejas' => $parejasDe, 'nombres' => $nombres, 'sexo' => $sexo, 'etapa' => $etapa];
}

/** Parentesco en lenguaje cercano: Papá, Mamá, Abuelo, Hija, Esposa… */
function parentesco(string $rel, ?string $sx, string $lado, int $nivel): string {
    $r = mb_strtolower(trim($rel));
    if (preg_match('/adoptiv|suegr|espiritual|en la fe/u', $r)) return $rel;
    $par = fn(string $m, string $f, string $ambos) => $sx === 'm' ? $m : ($sx === 'f' ? $f : $ambos);
    if ($lado === 'asc') {
        // «Padre legal», «Madre adoptiva»… conservan el matiz
        if ($nivel <= 1 && preg_match('/^(padre|madre)\s+(?!\/)(.+)$/u', $r, $mm) && !str_starts_with($mm[2], '/')) {
            return ($mm[1] === 'madre' ? 'Mamá' : 'Papá') . ' ' . $mm[2];
        }
        return match (true) {
            $nivel <= 1 => $par('Papá', 'Mamá', 'Papá/Mamá'),
            $nivel === 2 => $par('Abuelo', 'Abuela', 'Abuelo/a'),
            $nivel === 3 => $par('Bisabuelo', 'Bisabuela', 'Bisabuelo/a'),
            default => $par('Antepasado', 'Antepasada', 'Antepasado/a'),
        };
    }
    if ($lado === 'desc') {
        $extra = '';
        if (preg_match('/^hij[oa](?:\/a)?\s*(\(.*\))$/ui', trim($rel), $m)) $extra = ' ' . $m[1];
        return match (true) {
            $nivel <= 1 => $par('Hijo', 'Hija', 'Hijo/a') . $extra,
            $nivel === 2 => $par('Nieto', 'Nieta', 'Nieto/a'),
            $nivel === 3 => $par('Bisnieto', 'Bisnieta', 'Bisnieto/a'),
            default => $par('Descendiente', 'Descendiente', 'Descendiente'),
        };
    }
    // Pareja
    if (in_array($r, ['esposo', 'esposa'], true)) return $par('Esposo', 'Esposa', $rel);
    return $rel;
}

/** Primera aparición de un personaje con ficha: ['ref' => 'Génesis 11', 'url' => …] */
function personaje_primera_aparicion(?string $id): ?array {
    if (!$id) return null;
    $p = personaje($id);
    if (!$p) return null;
    $lista = personaje_apariciones($p);
    if (!$lista) return null;
    $k = $lista[0];
    [$l, $c] = explode(':', $k) + [1 => '1'];
    return ['ref' => ref_capitulo($k), 'url' => base_url('leer.php?libro=' . $l . '&cap=' . (int)$c)];
}

/** Datos extra de cada nodo del árbol: sexo, etapa y primera aparición. */
function arbol_extra_nodo(string $key, ?string $id): array {
    $g = personaje_grafo_genealogico();
    return ['sexo' => $g['sexo'][$key] ?? null, 'etapa' => $g['etapa'][$key] ?? null, 'aparece' => personaje_primera_aparicion($id)];
}

function personaje_arbol_por_key(string $inicioKey, int $maxGen = 1): array {
    $g = personaje_grafo_genealogico();
    $recorrer = function (array $grafo, string $inicio, string $lado) use ($maxGen, $g): array {
        $niveles = [];
        $vistos = [$inicio => true];
        $cola = [[$inicio, 0, null]];
        while ($cola) {
            [$actual, $nivel, $desdeKey] = array_shift($cola);
            if ($nivel >= $maxGen) continue;
            foreach ($grafo[$actual] ?? [] as $nodo) {
                $k = $nodo['key'];
                if (isset($vistos[$k])) {
                    foreach ($niveles[$nivel + 1] ?? [] as &$ex) {
                        if ($ex['key'] === $k && $desdeKey && !in_array($desdeKey, $ex['enlaces'], true)) $ex['enlaces'][] = $desdeKey;
                    }
                    unset($ex);
                    continue;
                }
                $vistos[$k] = true;
                $sigNivel = $nivel + 1;
                $niveles[$sigNivel][] = [
                    'key' => $k, 'id' => $nodo['id'], 'nombre' => $nodo['nombre'],
                    'rel' => parentesco($nodo['rel'], $g['sexo'][$k] ?? null, $lado, $sigNivel),
                    'cita' => $nodo['cita'] ?? null,
                    'enlaces' => [$actual],
                    'mas_asc' => !empty($g['padres'][$k]),
                    'mas_desc' => !empty($g['hijos'][$k]),
                    'num_desc' => count($g['hijos'][$k] ?? []),
                ];
                $cola[] = [$k, $sigNivel, $k];
            }
        }
        return $niveles;
    };
    $parejas = array_map(fn($n) => ['rel' => parentesco($n['rel'], $g['sexo'][$n['key']] ?? null, 'pareja', 0)] + $n + ['mas_asc' => !empty($g['padres'][$n['key']]), 'mas_desc' => !empty($g['hijos'][$n['key']])] + arbol_extra_nodo($n['key'], $n['id']), array_values($g['parejas'][$inicioKey] ?? []));
    $conExtra = function (array $niveles): array {
        foreach ($niveles as &$lista) foreach ($lista as &$n) $n += arbol_extra_nodo($n['key'], $n['id']);
        return $niveles;
    };
    $idInicio = isset(personajes()[$inicioKey]) ? $inicioKey : null;
    return [
        'key' => $inicioKey,
        'nombre' => $g['nombres'][$inicioKey] ?? $inicioKey,
        'asc' => $conExtra($recorrer($g['padres'], $inicioKey, 'asc')),
        'desc' => $conExtra($recorrer($g['hijos'], $inicioKey, 'desc')),
        'parejas' => $parejas,
    ] + arbol_extra_nodo($inicioKey, $idInicio);
}

/** Construye el árbol de ascendencia y descendencia (hasta $maxGen generaciones por lado). */
function personaje_arbol_genealogico(array $p, int $maxGen = 1): array {
    return personaje_arbol_por_key($p['id'], $maxGen);
}
