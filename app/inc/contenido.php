<?php
declare(strict_types=1);

/** Las 9 etapas de la gran historia, en orden cronológico (GUIA_DE_ESTILO.md, sección 6). */
function etapas_base(): array {
    return [
        ['id' => 1, 'resumen' => 'Dios crea el mundo y llama a Abraham para bendecir a todas las naciones.', 'nombre' => 'Orígenes', 'color' => '#1F7A4D', 'texto' => '#FFFFFF', 'partes' => [
            ['nombre' => 'La creación y la caída', 'resumen' => 'Dios crea un mundo bueno, el ser humano le da la espalda y el pecado se extiende.', 'plan' => [['genesis', 1, 11]]],
            ['nombre' => 'La prueba de Job', 'resumen' => 'Un hombre justo lo pierde todo y descubre que Dios sigue siendo sabio y bueno.', 'plan' => [['job']]],
            ['nombre' => 'Abraham e Isaac', 'resumen' => 'Dios le promete a Abraham una familia, una tierra y una bendición para el mundo.', 'plan' => [['genesis', 12, 26]]],
            ['nombre' => 'Jacob y José', 'resumen' => 'La promesa pasa a Jacob y sus hijos, y Dios usa a José para salvar a su familia.', 'plan' => [['genesis', 27, null]]],
        ]],
        ['id' => 2, 'resumen' => 'Dios libera a Israel de Egipto, le da su ley en el Sinaí y lo guía por el desierto.', 'nombre' => 'Éxodo y desierto', 'color' => '#C2410C', 'texto' => '#FFFFFF', 'partes' => [
            ['nombre' => 'Libres de Egipto', 'resumen' => 'Dios escucha el clamor de su pueblo, llama a Moisés y abre el mar.', 'plan' => [['exodo', 1, 18]]],
            ['nombre' => 'La ley en el Sinaí', 'resumen' => 'Dios hace un pacto con Israel, le da su ley y viene a vivir en medio de su pueblo.', 'plan' => [['exodo', 19, null], ['levitico'], ['numeros', 1, 10]]],
            ['nombre' => 'Cuarenta años en el desierto', 'resumen' => 'El pueblo desconfía y se queja, pero Dios lo sigue guiando y cuidando.', 'plan' => [['numeros', 11, null]]],
            ['nombre' => 'A las puertas de la tierra', 'resumen' => 'Moisés recuerda al pueblo todo lo que Dios hizo y lo llama a amarlo con todo el corazón.', 'plan' => [['deuteronomio']]],
        ]],
        ['id' => 3, 'resumen' => 'Israel entra a la tierra prometida y aprende, entre caídas, a depender de Dios.', 'nombre' => 'Conquista y jueces', 'color' => '#E8D9B5', 'texto' => '#1C1A17', 'partes' => [
            ['nombre' => 'Entrar a la tierra', 'resumen' => 'Josué guía al pueblo a cruzar el Jordán y Dios le da la victoria.', 'plan' => [['josue', 1, 12]]],
            ['nombre' => 'La herencia repartida', 'resumen' => 'Cada tribu recibe su parte y Josué llama a servir solo a Dios.', 'plan' => [['josue', 13, null]]],
            ['nombre' => 'El ciclo de los jueces', 'resumen' => 'El pueblo se aleja de Dios, sufre, clama, y Dios le envía libertadores.', 'plan' => [['jueces']]],
            ['nombre' => 'Una historia de lealtad', 'resumen' => 'En tiempos oscuros, Rut y Booz muestran el amor fiel que prepara el camino a David.', 'plan' => [['rut']]],
        ]],
        ['id' => 4, 'resumen' => 'Saúl, David y Salomón: Dios le promete a David un reino que no tendrá fin.', 'nombre' => 'Reino unido', 'color' => '#5B21B6', 'texto' => '#FFFFFF', 'partes' => [
            ['nombre' => 'Samuel y Saúl', 'resumen' => 'Dios le da a Israel un profeta y un primer rey, que termina rechazándolo.', 'plan' => [['1-samuel', 1, 15]]],
            ['nombre' => 'El ascenso de David', 'resumen' => 'Dios elige a un pastor joven que confía en él, aunque tenga que huir.', 'plan' => [['1-samuel', 16, null]]],
            ['nombre' => 'David, rey', 'resumen' => 'David reina, cae y se arrepiente, y Dios le promete un trono eterno.', 'plan' => [['2-samuel'], ['1-cronicas'], ['salmos']]],
            ['nombre' => 'Salomón y la sabiduría', 'resumen' => 'Salomón construye el templo y deja palabras sabias para vivir bien delante de Dios.', 'plan' => [['1-reyes', 1, 11], ['2-cronicas', 1, 9], ['proverbios'], ['eclesiastes'], ['cantares']]],
        ]],
        ['id' => 5, 'resumen' => 'El reino se divide en dos y los profetas llaman al pueblo a volver a Dios.', 'nombre' => 'Reino dividido', 'color' => '#9F1239', 'texto' => '#FFFFFF', 'partes' => [
            ['nombre' => 'Dos reinos, dos caminos', 'resumen' => 'El reino se parte; Elías y Eliseo enfrentan la idolatría y el norte termina cayendo.', 'plan' => [['1-reyes', 12, null], ['2-reyes', 1, 17], ['2-cronicas', 10, 28]]],
            ['nombre' => 'Profetas para Israel', 'resumen' => 'Dios envía profetas para llamar a su pueblo a volver antes del juicio.', 'plan' => [['abdias'], ['joel'], ['jonas'], ['amos'], ['oseas']]],
            ['nombre' => 'Judá se queda sola', 'resumen' => 'Reyes buenos y malos se turnan en Jerusalén mientras se acerca Babilonia.', 'plan' => [['2-reyes', 18, 24], ['2-cronicas', 29, 35]]],
            ['nombre' => 'Profetas para Judá', 'resumen' => 'Isaías, Jeremías y otros anuncian juicio, pero también al Mesías que vendrá.', 'plan' => [['isaias'], ['miqueas'], ['nahum'], ['sofonias'], ['habacuc'], ['jeremias'], ['lamentaciones']]],
        ]],
        ['id' => 6, 'resumen' => 'Babilonia se lleva al pueblo, pero Dios lo trae de regreso para reconstruir.', 'nombre' => 'Exilio y regreso', 'color' => '#1E3A8A', 'texto' => '#FFFFFF', 'partes' => [
            ['nombre' => 'Cae Jerusalén', 'resumen' => 'Babilonia destruye la ciudad y el templo, y el pueblo es llevado al exilio.', 'plan' => [['2-reyes', 25, null], ['2-cronicas', 36, null]]],
            ['nombre' => 'Fieles en Babilonia', 'resumen' => 'Lejos de casa, Ezequiel y Daniel muestran que Dios sigue reinando.', 'plan' => [['ezequiel'], ['daniel']]],
            ['nombre' => 'El regreso y el templo', 'resumen' => 'Un grupo vuelve a Jerusalén y, animado por los profetas, reconstruye el templo.', 'plan' => [['esdras', 1, 6], ['hageo'], ['zacarias']]],
            ['nombre' => 'Reconstruir el pueblo', 'resumen' => 'Dios protege a su pueblo en Persia, y Esdras y Nehemías levantan la ciudad y la fe.', 'plan' => [['ester'], ['esdras', 7, null], ['nehemias'], ['malaquias']]],
        ]],
        ['id' => 7, 'resumen' => 'Jesús, el Rey prometido, vive, muere y resucita para salvarnos.', 'nombre' => 'Vida de Jesús', 'color' => '#F2C14E', 'texto' => '#1C1A17', 'partes' => [
            ['nombre' => 'Marcos: Jesús en acción', 'resumen' => 'El relato más breve y rápido: Jesús es el Hijo de Dios que vino a servir.', 'plan' => [['marcos']]],
            ['nombre' => 'Mateo: el Rey prometido', 'resumen' => 'Jesús cumple las promesas del Antiguo Testamento y enseña cómo es su reino.', 'plan' => [['mateo']]],
            ['nombre' => 'Lucas: el Salvador de todos', 'resumen' => 'Jesús busca a los perdidos, a los pobres y a los que nadie toma en cuenta.', 'plan' => [['lucas']]],
            ['nombre' => 'Juan: para que creas', 'resumen' => 'Las señales y palabras de Jesús muestran que él es Dios hecho hombre.', 'plan' => [['juan']]],
        ]],
        ['id' => 8, 'resumen' => 'Llega el Espíritu Santo y las buenas noticias corren hasta los confines del mundo.', 'nombre' => 'Iglesia primitiva', 'color' => '#0F766E', 'texto' => '#FFFFFF', 'partes' => [
            ['nombre' => 'Nace la iglesia', 'resumen' => 'Jesús sube al cielo, llega el Espíritu Santo y la iglesia crece en Jerusalén.', 'plan' => [['hechos', 1, 12], ['santiago']]],
            ['nombre' => 'Los viajes de Pablo', 'resumen' => 'Pablo lleva las buenas noticias por el Imperio y escribe a las iglesias que funda.', 'plan' => [['hechos', 13, 14], ['galatas'], ['hechos', 15, 18], ['1-tesalonicenses'], ['2-tesalonicenses'], ['hechos', 19, 20], ['1-corintios'], ['2-corintios'], ['romanos']]],
            ['nombre' => 'Pablo preso', 'resumen' => 'Arrestado en Jerusalén y llevado a Roma, Pablo sigue escribiendo desde la cárcel.', 'plan' => [['hechos', 21, null], ['efesios'], ['filipenses'], ['colosenses'], ['filemon']]],
            ['nombre' => 'Las últimas cartas', 'resumen' => 'Los apóstoles animan a la iglesia a mantenerse firme en la verdad hasta el final.', 'plan' => [['1-timoteo'], ['tito'], ['1-pedro'], ['2-pedro'], ['2-timoteo'], ['hebreos'], ['judas'], ['1-juan'], ['2-juan'], ['3-juan']]],
        ]],
        ['id' => 9, 'resumen' => 'Jesús regresa, vence el mal y hace nuevas todas las cosas.', 'nombre' => 'Victoria final', 'color' => '#2563EB', 'texto' => '#FFFFFF', 'partes' => [
            ['nombre' => 'Cartas a siete iglesias', 'resumen' => 'Jesús resucitado habla a sus iglesias: las anima, las corrige y les promete la victoria.', 'plan' => [['apocalipsis', 1, 3]]],
            ['nombre' => 'El trono y el Cordero', 'resumen' => 'En el cielo, Dios reina y solo el Cordero puede abrir el libro de la historia.', 'plan' => [['apocalipsis', 4, 7]]],
            ['nombre' => 'El conflicto final', 'resumen' => 'Trompetas, copas y batallas muestran que el mal tiene los días contados.', 'plan' => [['apocalipsis', 8, 20]]],
            ['nombre' => 'Todo nuevo', 'resumen' => 'Dios vive para siempre con su pueblo en la Nueva Jerusalén.', 'plan' => [['apocalipsis', 21, null]]],
        ]],
    ];
}

/** Etapas con su plan completo; las que tienen partes (subetapas) arman el plan con ellas. */
function etapas(): array {
    static $et = null;
    if ($et !== null) return $et;
    $et = etapas_base();
    foreach ($et as &$e) {
        if (!empty($e['partes'])) {
            $e['plan'] = [];
            foreach ($e['partes'] as $n => $pa) foreach ($pa['plan'] as $seg) { $e['plan'][] = $seg; }
        }
    }
    unset($e);
    return $et;
}

function libros_dir(): string {
    $d = realpath((string)cfg('libros'));
    return $d ?: (string)cfg('libros');
}

/** Libros disponibles: slug => [nombre, carpeta, capitulos => [n => archivo]] */
function catalogo(): array {
    static $cat = null;
    if ($cat !== null) return $cat;
    $cat = [];
    $dir = libros_dir();
    if (!is_dir($dir)) return $cat;
    foreach (scandir($dir) as $carpeta) {
        if (!preg_match('/^(\d+)-([a-z0-9-]+)$/', $carpeta, $m)) continue;
        $slug = $m[2];
        $caps = [];
        foreach (glob($dir . '/' . $carpeta . '/' . $slug . '-*.md') ?: [] as $f) {
            if (preg_match('/-(\d+)\.md$/', $f, $mm)) $caps[(int)$mm[1]] = $f;
        }
        if (!$caps) continue;
        ksort($caps);
        $primero = reset($caps);
        $linea = trim((string)fgets(fopen($primero, 'r')));
        $nombre = preg_replace('/^#\s*/', '', $linea);
        $nombre = trim(preg_replace('/\s+\d+$/', '', $nombre)) ?: ucfirst($slug);
        $cat[$slug] = ['slug' => $slug, 'nombre' => $nombre, 'orden' => (int)$m[1], 'capitulos' => $caps];
    }
    uasort($cat, fn($a, $b) => $a['orden'] <=> $b['orden']);
    return $cat;
}

/** Plan de lectura cronológico con los capítulos que existen. Cada item: [libro, cap, etapa_id] */
function plan_lectura(): array {
    static $plan = null;
    if ($plan !== null) return $plan;
    $cat = catalogo();
    $plan = [];
    $vistos = [];
    foreach (etapas() as $et) {
        $segs = [];
        if (!empty($et['partes'])) {
            foreach ($et['partes'] as $n => $pa) foreach ($pa['plan'] as $seg) $segs[] = [$seg, $n + 1];
        } else {
            foreach ($et['plan'] as $seg) $segs[] = [$seg, null];
        }
        foreach ($segs as [$seg, $parte]) {
            [$slug, $desde, $hasta] = $seg + [null, 1, null];
            if (!isset($cat[$slug])) continue;
            foreach (array_keys($cat[$slug]['capitulos']) as $c) {
                if ($c < $desde || ($hasta !== null && $c > $hasta)) continue;
                $k = $slug . ':' . $c;
                if (isset($vistos[$k])) continue;
                $vistos[$k] = true;
                $plan[] = ['libro' => $slug, 'cap' => $c, 'etapa' => $et['id'], 'parte' => $parte];
            }
        }
    }
    // Libros que existan pero no estén en el plan, al final
    foreach ($cat as $slug => $libro) {
        foreach (array_keys($libro['capitulos']) as $c) {
            if (!isset($vistos[$slug . ':' . $c])) $plan[] = ['libro' => $slug, 'cap' => $c, 'etapa' => 9, 'parte' => null];
        }
    }
    return $plan;
}

/** Nombre de la parte (subetapa) de un capítulo del plan, o '' si su etapa no tiene partes. */
function parte_nombre(array $et, ?int $parte): string {
    return ($parte && isset($et['partes'][$parte - 1])) ? $et['id'] . '.' . $parte . ' ' . $et['partes'][$parte - 1]['nombre'] : '';
}

function etapa_por_id(int $id): array {
    foreach (etapas() as $et) if ($et['id'] === $id) return $et;
    return etapas()[0];
}

function posicion_en_plan(string $libro, int $cap): int {
    foreach (plan_lectura() as $i => $p) if ($p['libro'] === $libro && $p['cap'] === $cap) return $i;
    return -1;
}

// ---------------- Markdown ----------------

function md_inline(string $s): string {
    $s = e($s);
    $s = preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $s);
    $s = preg_replace('/(?<![\w*])\*(?!\s)(.+?)(?<!\s)\*(?![\w*])/u', '<em>$1</em>', $s);
    return $s;
}

function md_plain(string $s): string {
    return trim(preg_replace('/\*{1,2}([^*]+)\*{1,2}/u', '$1', $s));
}

const SUPERS = ['⁰' => '0', '¹' => '1', '²' => '2', '³' => '3', '⁴' => '4', '⁵' => '5', '⁶' => '6', '⁷' => '7', '⁸' => '8', '⁹' => '9'];

/** Convierte un párrafo con números en superíndice a HTML con <sup data-v>. Devuelve [html, versos] */
/** $previo: último versículo del párrafo anterior (el texto antes del primer número le pertenece). */
function md_parrafo_biblico(string $p, int $previo = 0): array {
    $versos = [];
    $html = md_inline($p);
    $html = preg_replace_callback('/([⁰¹²³⁴⁵⁶⁷⁸⁹]+)\s?/u', function ($m) use (&$versos) {
        $n = (int)strtr($m[1], SUPERS);
        $versos[] = $n;
        return '<sup class="v" id="v' . $n . '" data-v="' . $n . '">' . $n . '</sup>';
    }, $html);
    // Cada versículo en su propio <span class="vs"> para poder resaltarlo y tocarlo
    $partes = preg_split('/(<sup class="v" id="v\d+" data-v="(\d+)">\d+<\/sup>)/u', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
    $envolver = function (string $txt, $n) {
        $balanceado = substr_count($txt, '<em>') === substr_count($txt, '</em>') && substr_count($txt, '<strong>') === substr_count($txt, '</strong>');
        return $balanceado && trim(strip_tags($txt)) !== '' ? '<span class="vs" data-vs="' . $n . '">' . $txt . '</span>' : $txt;
    };
    if (count($partes) === 1) {
        // Párrafo sin número: es la continuación del versículo anterior
        if ($previo > 0) $html = $envolver($html, $previo);
    } else {
        $out = $previo > 0 ? $envolver($partes[0], $previo) : $partes[0];
        for ($i = 1; $i < count($partes); $i += 3) {
            $sup = $partes[$i]; $n = $partes[$i + 1]; $txt = $partes[$i + 2] ?? '';
            $balanceado = substr_count($txt, '<em>') === substr_count($txt, '</em>') && substr_count($txt, '<strong>') === substr_count($txt, '</strong>');
            $out .= $sup . ($balanceado && trim($txt) !== '' ? '<span class="vs" data-vs="' . $n . '">' . $txt . '</span>' : $txt);
        }
        $html = $out;
    }
    return [$html, $versos];
}

/** Lee y estructura un capítulo. */
function capitulo(string $libro, int $cap): ?array {
    $cat = catalogo();
    if (!isset($cat[$libro]['capitulos'][$cap])) return null;
    $raw = str_replace("\r\n", "\n", (string)file_get_contents($cat[$libro]['capitulos'][$cap]));
    $lineas = explode("\n", $raw);

    $out = ['libro' => $libro, 'libro_nombre' => $cat[$libro]['nombre'], 'cap' => $cap, 'titulo' => '', 'antes' => '',
        'escenas' => [], 'vida' => [], 'reto' => '', 'oracion' => '', 'notas' => [], 'total_versos' => 0];
    $seccion = 'inicio';
    $actual = null;
    $buffer = [];

    $cerrarEscena = function () use (&$actual, &$buffer, &$out) {
        if ($actual !== null) {
            $actual['parrafos'] = array_values(array_filter(array_map('trim', preg_split("/\n\s*\n/", implode("\n", $buffer))), fn($x) => $x !== '' && $x !== '---'));
            if ($actual['parrafos']) $out['escenas'][] = $actual;
        }
        $actual = null; $buffer = [];
    };

    foreach ($lineas as $ln) {
        if (preg_match('/^#\s+(.+)$/u', $ln, $m)) { $out['titulo'] = trim($m[1]); continue; }
        if (preg_match('/^>\s*\*\*Antes de leer:\*\*\s*(.*)$/u', $ln, $m)) { $out['antes'] = trim($m[1]); continue; }
        if (preg_match('/^##\s+(.+)$/u', $ln, $m)) {
            $h = trim($m[1]);
            $cerrarEscena();
            if (stripos($h, 'Para tu vida') === 0) { $seccion = 'vida'; continue; }
            if (stripos($h, 'Notas del texto') === 0) { $seccion = 'notas'; continue; }
            $seccion = 'texto';
            $actual = ['titulo' => $h];
            continue;
        }
        if ($seccion === 'texto' || ($seccion === 'inicio' && trim($ln) !== '' && !str_starts_with(trim($ln), '>'))) {
            if ($seccion === 'inicio') { $seccion = 'texto'; $actual = ['titulo' => $out['titulo']]; }
            if (trim($ln) === '---') continue;
            $buffer[] = $ln;
            continue;
        }
        if ($seccion === 'vida') {
            if (preg_match('/^\*\s+\*\*(.+?)\*\*\s*(.*)$/u', $ln, $m)) {
                $out['vida'][] = ['titulo' => rtrim(trim($m[1]), ':'), 'texto' => trim($m[2])];
            } elseif (preg_match('/^\*\*Reto del día:\*\*\s*(.*)$/u', $ln, $m)) {
                $out['reto'] = trim($m[1]);
            } elseif (preg_match('/^\*\*Oración breve:\*\*\s*(.*)$/u', $ln, $m)) {
                $out['oracion'] = trim($m[1]);
            }
            continue;
        }
        if ($seccion === 'notas' && preg_match('/^\*\s+(.*)$/u', $ln, $m)) {
            $b = $m[1];
            $nota = ['ref' => '', 'termino' => '', 'original' => '', 'texto' => '', 'verso' => null];
            if (preg_match('/^\*\*(.+?)\*\*\s*(.*)$/u', $b, $mm)) {
                $cab = rtrim(trim($mm[1]), ':');
                $nota['texto'] = trim($mm[2]);
                if (preg_match('/^(vv?\.\s*[\d–\-,\s]+?(?:\s*y\s*vv?\.\s*[\d–\-,\s]+?)?)(?:\s*—|\s+[–-])\s*(.*)$/u', $cab, $r)) {
                    $nota['ref'] = trim($r[1]);
                    $cab = trim($r[2]);
                    if (preg_match('/(\d+)/', $nota['ref'], $num)) $nota['verso'] = (int)$num[1];
                }
                if (preg_match('/^«([^»]+)»\s*(?:\((.+)\))?$/u', $cab, $t)) {
                    $nota['termino'] = trim(md_plain($t[1]));
                    $nota['original'] = md_plain($t[2] ?? '');
                } else {
                    $nota['termino'] = md_plain($cab);
                }
            } else {
                $nota['texto'] = $b;
            }
            $out['notas'][] = $nota;
        }
    }
    $cerrarEscena();

    // Dividir escenas muy largas para que quepan en una tarjeta
    $escenas = [];
    foreach ($out['escenas'] as $esc) {
        $grupo = []; $largo = 0; $parte = 0;
        foreach ($esc['parrafos'] as $p) {
            $l = mb_strlen($p);
            if ($grupo && $largo + $l > 1250) {
                $escenas[] = ['titulo' => $esc['titulo'] . ($parte ? ' (continúa)' : ''), 'parrafos' => $grupo];
                $grupo = []; $largo = 0; $parte++;
            }
            $grupo[] = $p; $largo += $l;
        }
        if ($grupo) $escenas[] = ['titulo' => $esc['titulo'] . ($parte ? ' (continúa)' : ''), 'parrafos' => $grupo];
    }

    // HTML de cada escena y palabras con nota del original
    $notasPorVerso = [];
    foreach ($out['notas'] as $i => $n) if ($n['verso'] && $n['termino']) $notasPorVerso[$n['verso']][] = $i;
    $usadas = [];
    foreach ($escenas as &$esc) {
        $htmls = []; $versos = [];
        foreach ($esc['parrafos'] as $p) {
            [$h, $vs] = md_parrafo_biblico($p, $ultimoVerso ?? 0);
            if ($vs) $ultimoVerso = end($vs);
            $versos = array_merge($versos, $vs);
            $htmls[] = $h;
        }
        $esc['html'] = $htmls;
        $esc['versos'] = $versos;
        $esc['primer_verso'] = $versos[0] ?? null;
        $esc['ultimo_verso'] = $versos ? end($versos) : null;
        $out['total_versos'] = max($out['total_versos'], $esc['ultimo_verso'] ?? 0);
        // Marcar términos de las notas en el verso correspondiente
        foreach ($esc['html'] as &$h) {
            foreach ($notasPorVerso as $v => $idxs) {
                $pos = strpos($h, 'data-v="' . $v . '"');
                if ($pos === false) continue;
                foreach ($idxs as $ni) {
                    if (isset($usadas[$ni])) continue;
                    $finVerso = strpos($h, '<sup', $pos + 5);
                    $tramo = substr($h, $pos, ($finVerso === false ? strlen($h) : $finVerso) - $pos);
                    // Busca el término completo; si no aparece igual, su primera palabra significativa
                    // También prueba cada tramo de términos compuestos («A… B», «A / B»)
                    $termino = $out['notas'][$ni]['termino'];
                    $candidatos = [e($termino)];
                    $tramos = preg_split('/\s*(?:…|\.\.\.|\/)\s*/u', $termino, -1, PREG_SPLIT_NO_EMPTY);
                    foreach ($tramos as $tr) {
                        $tr = trim($tr, " \t¡!¿?“”\"'«»,.;:");
                        if ($tr !== '' && $tr !== $termino) $candidatos[] = e($tr);
                    }
                    foreach ($tramos as $tr) {
                        foreach (preg_split('/[\s,]+/u', $tr) as $w) {
                            $w = trim($w, "¡!¿?“”\"'«»,.;:");
                            if (mb_strlen($w) > 4) { $candidatos[] = e($w); break; }
                        }
                    }
                    $candidatos = array_values(array_unique($candidatos));
                    $ip = false; $term = '';
                    foreach ($candidatos as $cand) {
                        $desde = 0;
                        while (($pr = mb_stripos($tramo, $cand, $desde)) !== false) {
                            // Solo coincidencias en texto visible, nunca dentro de una etiqueta HTML
                            $antes = mb_substr($tramo, 0, $pr);
                            if (mb_strrpos($antes, '<') === false || mb_strrpos($antes, '>') > mb_strrpos($antes, '<')) { $ip = $pr; break; }
                            $desde = $pr + 1;
                        }
                        if ($ip !== false) { $term = $cand; break; }
                    }
                    if ($ip === false) continue;
                    $ipBytes = strlen(mb_substr($tramo, 0, $ip));
                    $orig = substr($tramo, $ipBytes, strlen($term));
                    if (substr_count(substr($tramo, 0, $ipBytes), '<span role="button"') > substr_count(substr($tramo, 0, $ipBytes), '</span>')) continue;
                    $boton = '<span role="button" tabindex="0" class="palabra" data-nota="' . $ni . '" aria-haspopup="dialog">' . $orig . '</span>';
                    $tramo = substr($tramo, 0, $ipBytes) . $boton . substr($tramo, $ipBytes + strlen($term));
                    $h = substr($h, 0, $pos) . $tramo . ($finVerso === false ? '' : substr($h, $finVerso));
                    $usadas[$ni] = true;
                    $pos = strpos($h, 'data-v="' . $v . '"');
                }
            }
        }
        unset($h);
    }
    unset($esc);
    $out['escenas'] = $escenas;
    $out['extras'] = extras_capitulo($libro, $cap);
    return $out;
}

function extras_capitulo(string $libro, int $cap): array {
    $f = rtrim((string)cfg('extras'), '/') . sprintf('/%s-%02d.json', $libro, $cap);
    if (!is_file($f)) return [];
    $j = json_decode((string)file_get_contents($f), true);
    return is_array($j) ? $j : [];
}

/** Texto original palabra por palabra (hebreo o griego) de un capítulo, si existe. */
function original_capitulo(string $libro, int $cap): array {
    $dir = (string)cfg('original', __DIR__ . '/../../contenido-original');
    $f = rtrim($dir, '/') . sprintf('/%s-%02d.json', $libro, $cap);
    if (!is_file($f)) return [];
    $j = json_decode((string)file_get_contents($f), true);
    return is_array($j) && !empty($j['versos']) ? $j : [];
}

/** ¿Hay texto original para este capítulo? (sin leer el archivo completo) */
function original_existe(string $libro, int $cap): bool {
    $dir = (string)cfg('original', __DIR__ . '/../../contenido-original');
    return is_file(rtrim($dir, '/') . sprintf('/%s-%02d.json', $libro, $cap));
}

/** Idioma original de un libro: griego en el Nuevo Testamento, hebreo en el Antiguo. */
function idioma_original(string $libro): string {
    return (catalogo()[$libro]['orden'] ?? 1) >= 40 ? 'griego' : 'hebreo';
}

/** Marca para el lector: el texto original se pide a la API solo cuando se necesita. */
function original_para_lector(array $C, string $libro, int $cap): string {
    if (!original_existe($libro, $cap)) return '';
    $meta = ['src' => base_url('api/original.php?libro=' . $libro . '&cap=' . $cap), 'idioma' => idioma_original($libro)];
    $fuente = $meta['idioma'] === 'griego' ? 'Noto+Serif:ital,wght@0,400;0,600;1,400' : 'Noto+Serif+Hebrew:wght@400;600';
    return '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=' . $fuente . '&display=swap">'
        . '<script type="application/json" id="bv-original">' . json_encode($meta, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) . '</script>';
}

/** Texto de un versículo (para compartir o versículo clave). */
function texto_verso(array $capitulo, int $v): string {
    $m = versos_del_capitulo($capitulo);
    return $m[$v] ?? '';
}

/** Texto plano de cada versículo del capítulo (une los párrafos que continúan un versículo). */
function versos_del_capitulo(array $capitulo): array {
    static $cache = [];
    $k = ($capitulo['libro'] ?? '') . ':' . ($capitulo['cap'] ?? '') . ':' . md5(json_encode($capitulo['escenas'] ?? []));
    if (isset($cache[$k])) return $cache[$k];
    $todo = [];
    foreach ($capitulo['escenas'] as $esc) foreach ($esc['parrafos'] as $p) $todo[] = md_plain($p);
    $partes = preg_split('/([⁰¹²³⁴⁵⁶⁷⁸⁹]+)/u', implode("\n", $todo), -1, PREG_SPLIT_DELIM_CAPTURE);
    $out = [];
    for ($i = 1; $i < count($partes); $i += 2) {
        $n = (int)strtr($partes[$i], SUPERS);
        $t = trim(preg_replace('/\s+/u', ' ', $partes[$i + 1] ?? ''));
        $out[$n] = isset($out[$n]) ? $out[$n] . ' ' . $t : $t;
    }
    return $cache[$k] = $out;
}

/* ---------- Los 66 libros en orden canónico ---------- */

/** slug => [nombre, capítulos totales, testamento (AT|NT), grupo] */
function biblia_canon(): array {
    static $c = null;
    if ($c !== null) return $c;
    $grupos = [
        ['AT', 'Pentateuco', ['genesis' => ['Génesis', 50], 'exodo' => ['Éxodo', 40], 'levitico' => ['Levítico', 27], 'numeros' => ['Números', 36], 'deuteronomio' => ['Deuteronomio', 34]]],
        ['AT', 'Libros históricos', ['josue' => ['Josué', 24], 'jueces' => ['Jueces', 21], 'rut' => ['Rut', 4], '1-samuel' => ['1 Samuel', 31], '2-samuel' => ['2 Samuel', 24], '1-reyes' => ['1 Reyes', 22], '2-reyes' => ['2 Reyes', 25], '1-cronicas' => ['1 Crónicas', 29], '2-cronicas' => ['2 Crónicas', 36], 'esdras' => ['Esdras', 10], 'nehemias' => ['Nehemías', 13], 'ester' => ['Ester', 10]]],
        ['AT', 'Poesía y sabiduría', ['job' => ['Job', 42], 'salmos' => ['Salmos', 150], 'proverbios' => ['Proverbios', 31], 'eclesiastes' => ['Eclesiastés', 12], 'cantares' => ['Cantares', 8]]],
        ['AT', 'Profetas mayores', ['isaias' => ['Isaías', 66], 'jeremias' => ['Jeremías', 52], 'lamentaciones' => ['Lamentaciones', 5], 'ezequiel' => ['Ezequiel', 48], 'daniel' => ['Daniel', 12]]],
        ['AT', 'Profetas menores', ['oseas' => ['Oseas', 14], 'joel' => ['Joel', 3], 'amos' => ['Amós', 9], 'abdias' => ['Abdías', 1], 'jonas' => ['Jonás', 4], 'miqueas' => ['Miqueas', 7], 'nahum' => ['Nahúm', 3], 'habacuc' => ['Habacuc', 3], 'sofonias' => ['Sofonías', 3], 'hageo' => ['Hageo', 2], 'zacarias' => ['Zacarías', 14], 'malaquias' => ['Malaquías', 4]]],
        ['NT', 'Evangelios', ['mateo' => ['Mateo', 28], 'marcos' => ['Marcos', 16], 'lucas' => ['Lucas', 24], 'juan' => ['Juan', 21]]],
        ['NT', 'Historia de la iglesia', ['hechos' => ['Hechos', 28]]],
        ['NT', 'Cartas de Pablo', ['romanos' => ['Romanos', 16], '1-corintios' => ['1 Corintios', 16], '2-corintios' => ['2 Corintios', 13], 'galatas' => ['Gálatas', 6], 'efesios' => ['Efesios', 6], 'filipenses' => ['Filipenses', 4], 'colosenses' => ['Colosenses', 4], '1-tesalonicenses' => ['1 Tesalonicenses', 5], '2-tesalonicenses' => ['2 Tesalonicenses', 3], '1-timoteo' => ['1 Timoteo', 6], '2-timoteo' => ['2 Timoteo', 4], 'tito' => ['Tito', 3], 'filemon' => ['Filemón', 1]]],
        ['NT', 'Cartas generales', ['hebreos' => ['Hebreos', 13], 'santiago' => ['Santiago', 5], '1-pedro' => ['1 Pedro', 5], '2-pedro' => ['2 Pedro', 3], '1-juan' => ['1 Juan', 5], '2-juan' => ['2 Juan', 1], '3-juan' => ['3 Juan', 1], 'judas' => ['Judas', 1]]],
        ['NT', 'Profecía', ['apocalipsis' => ['Apocalipsis', 22]]],
    ];
    $c = [];
    $n = 0;
    foreach ($grupos as [$t, $g, $libros]) {
        foreach ($libros as $slug => [$nombre, $total]) {
            $c[$slug] = ['slug' => $slug, 'nombre' => $nombre, 'total' => $total, 'testamento' => $t, 'grupo' => $g, 'numero' => ++$n];
        }
    }
    return $c;
}

/** Etapa (de las 9) a la que pertenece un libro: la primera donde aparece en el plan. */
function etapa_de_libro(string $slug): array {
    foreach (etapas() as $et) {
        foreach ($et['plan'] as $seg) if ($seg[0] === $slug) return $et;
    }
    return etapas()[0];
}

/** Título de cada capítulo disponible (la primera escena), leyendo solo el inicio del archivo. */
function titulos_capitulos(string $slug): array {
    $cat = catalogo();
    $out = [];
    foreach ($cat[$slug]['capitulos'] ?? [] as $n => $f) {
        $out[$n] = '';
        $h = @fopen($f, 'r');
        if (!$h) continue;
        for ($i = 0; $i < 60 && ($l = fgets($h)) !== false; $i++) {
            if (preg_match('/^##\s+(.+)$/', trim($l), $m)) { $out[$n] = trim($m[1]); break; }
        }
        fclose($h);
    }
    return $out;
}
