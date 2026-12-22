<?php
declare(strict_types=1);

/* Enseñanza bíblica de cada capítulo: contenido-extra/ensenanzas/<libro>-NN.md */

function ensenanzas_dir(): string {
    return rtrim((string)cfg('extras', __DIR__ . '/../../contenido-extra'), '/') . '/ensenanzas';
}

function ensenanza_archivo(string $libro, int $cap): ?string {
    foreach (['%s-%02d.md', '%s-%03d.md'] as $fmt) {
        $f = ensenanzas_dir() . '/' . sprintf($fmt, $libro, $cap);
        if (is_file($f)) return $f;
    }
    return null;
}

/** Lee la enseñanza de un capítulo, o null si aún no tiene. */
function ensenanza_capitulo(string $libro, int $cap): ?array {
    $f = ensenanza_archivo($libro, $cap);
    if (!$f) return null;
    $out = ['titulo' => '', 'clave' => null, 'secciones' => [], 'minutos' => 1];
    $campos = [];
    $sec = null;
    $palabras = 0;
    foreach (preg_split('/\R/u', (string)file_get_contents($f)) as $l) {
        $t = trim($l);
        if (preg_match('/^##\s+(.+)$/u', $t, $m)) { $sec = count($out['secciones']); $out['secciones'][] = ['titulo' => trim($m[1]), 'lineas' => []]; continue; }
        if ($sec === null) {
            if (preg_match('/^#\s+(.+)$/u', $t, $m)) $out['titulo'] = trim($m[1]);
            elseif (preg_match('/^-\s*([a-z_]+)\s*:\s*(.*)$/u', $t, $m)) $campos[$m[1]] = trim($m[2]);
            continue;
        }
        $out['secciones'][$sec]['lineas'][] = $l;
        $palabras += str_word_count(strip_tags($t), 0, 'áéíóúñÁÉÍÓÚÑüÜ');
    }
    if (!empty($campos['clave']) && preg_match('/^([a-z0-9-]+)\s+(\d+):(\d+)$/', $campos['clave'], $m)) {
        $C = capitulo($m[1], (int)$m[2]);
        $txt = $C ? texto_verso($C, (int)$m[3]) : '';
        if ($txt !== '') $out['clave'] = ['ref' => (catalogo()[$m[1]]['nombre'] ?? $m[1]) . ' ' . $m[2] . ':' . $m[3], 'texto' => $txt];
    }
    $out['minutos'] = max(1, (int)round($palabras / 170));
    return $out;
}

/** Convierte «Romanos 8:20» o «Salmo 39» en enlaces al lector. */
function enlazar_referencias(string $html): string {
    static $re = null, $mapa = [];
    if ($re === null) {
        foreach (catalogo() as $slug => $l) {
            $mapa[mb_strtolower($l['nombre'])] = $slug;
            if ($slug === 'salmos') { $mapa['salmo'] = $slug; $mapa['salmos'] = $slug; }
        }
        $nombres = array_keys($mapa);
        usort($nombres, fn($a, $b) => mb_strlen($b) <=> mb_strlen($a));
        $re = '/(?<![\p{L}])(' . implode('|', array_map(fn($n) => preg_quote($n, '/'), $nombres)) . ')\s+(\d{1,3})(?::(\d{1,3})(?:[–—-](\d{1,3}))?((?:\s*,\s*\d{1,3}(?:\s*[–—-]\s*\d{1,3})?)*))?(?![\p{L}\d]|:\d)/iu';
    }
    return preg_replace_callback($re, function ($m) use ($mapa) {
        $slug = $mapa[mb_strtolower($m[1])] ?? null;
        $cap = (int)$m[2];
        if (!$slug || !isset(catalogo()[$slug]['capitulos'][$cap])) return $m[0];
        $v1 = !empty($m[3]) ? (int)$m[3] : 0;
        $vf1 = !empty($m[4]) ? (int)$m[4] : 0;
        $extra = $m[5] ?? '';
        $baseTxt = $extra !== '' ? mb_substr($m[0], 0, mb_strlen($m[0]) - mb_strlen($extra)) : $m[0];
        $mk = function (string $txt, int $v, int $vf) use ($slug, $cap): string {
            $url = base_url('leer.php?libro=' . $slug . '&cap=' . $cap . '&modo=corrido' . ($v ? '#v' . $v : ''));
            return '<a class="ref-biblica" href="' . e($url) . '" data-ref="' . e($slug . '|' . $cap . '|' . $v . '|' . $vf) . '">' . $txt . '</a>';
        };
        $out = $mk($baseTxt, $v1, $vf1);
        if ($extra !== '') {
            $out .= preg_replace_callback('/(\s*,\s*)(\d{1,3})(?:\s*[–—-]\s*(\d{1,3}))?/u', function ($e) use ($mk) {
                $v = (int)$e[2];
                $vf = !empty($e[3]) ? (int)$e[3] : 0;
                return $e[1] . $mk($e[2] . (!empty($e[3]) ? '–' . $e[3] : ''), $v, $vf);
            }, $extra);
        }
        return $out;
    }, $html);
}

/** Markdown sencillo de una sección: párrafos, listas con «-» y listas numeradas. */
function ensenanza_html(array $lineas): string {
    $h = ''; $lista = null; $par = [];
    $cerrarPar = function () use (&$par, &$h) { if ($par) { $h .= '<p>' . enlazar_referencias(md_inline(implode(' ', $par))) . '</p>'; $par = []; } };
    $cerrarLista = function () use (&$lista, &$h) { if ($lista) { $h .= '</' . $lista . '>'; $lista = null; } };
    foreach ($lineas as $l) {
        $t = trim($l);
        if ($t === '') { $cerrarPar(); $cerrarLista(); continue; }
        if (preg_match('/^[-*]\s+(.+)$/u', $t, $m) || preg_match('/^\d+[.)]\s+(.+)$/u', $t, $m)) {
            $cerrarPar();
            $tipo = preg_match('/^\d/', $t) ? 'ol' : 'ul';
            if ($lista !== $tipo) { $cerrarLista(); $h .= '<' . $tipo . '>'; $lista = $tipo; }
            $h .= '<li>' . enlazar_referencias(md_inline($m[1])) . '</li>';
            continue;
        }
        $cerrarLista();
        $par[] = $t;
    }
    $cerrarPar(); $cerrarLista();
    return $h;
}

/** Bloque de la enseñanza para el lector. $plegable: la primera sección visible y el resto al abrir. */
function ensenanza_bloque(array $E, bool $plegable = true): void {
    $secs = $E['secciones'];
    $primera = $secs ? array_shift($secs) : null;
    ?><section class="ensenanza" id="ensenanza" aria-labelledby="ensenanza-titulo">
      <p class="sobretitulo">Enseñanza bíblica · <?= (int)$E['minutos'] ?> min</p>
      <h2 id="ensenanza-titulo"><?= e($E['titulo']) ?></h2>
      <?php if ($E['clave']): ?><blockquote class="ens-clave"><?= e($E['clave']['texto']) ?><cite><?= e($E['clave']['ref']) ?></cite></blockquote><?php endif; ?>
      <?php if ($primera): ?><div class="ens-idea"><?= ensenanza_html($primera['lineas']) ?></div><?php endif; ?>
      <?php if ($secs): ?>
        <?php if ($plegable): ?><details class="ens-mas"><summary><span class="ens-abrir">Leer la enseñanza completa</span><span class="ens-cerrar">Cerrar la enseñanza</span></summary><?php endif; ?>
        <?php foreach ($secs as $s): ?>
          <div class="ens-sec<?= stripos($s['titulo'], 'conversar') !== false ? ' ens-conversar' : '' ?><?= stripos($s['titulo'], 'oración') !== false ? ' ens-oracion' : '' ?>">
            <h3><?= e($s['titulo']) ?></h3>
            <?= ensenanza_html($s['lineas']) ?>
          </div>
        <?php endforeach; ?>
        <?php if ($plegable): ?></details><?php endif; ?>
      <?php endif; ?>
    </section><?php
}
