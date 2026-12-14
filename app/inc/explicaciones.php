<?php
declare(strict_types=1);

/* Explicación de cada versículo: contenido-extra/explicaciones/<libro>-NN.md
   Formato: «# Libro N», luego «## v. N» o «## vv. N–M» y el texto. */

function explicaciones_dir(): string {
    return rtrim((string)cfg('extras', __DIR__ . '/../../contenido-extra'), '/') . '/explicaciones';
}

/** [versículo => ['ref' => 'v. 3' | 'vv. 3–5', 'html' => '…']] para un capítulo, o [] si no hay. */
function explicaciones_capitulo(string $libro, int $cap): array {
    $f = null;
    foreach (['%s-%02d.md', '%s-%03d.md'] as $fmt) {
        $p = explicaciones_dir() . '/' . sprintf($fmt, $libro, $cap);
        if (is_file($p)) { $f = $p; break; }
    }
    if (!$f) return [];
    $bloques = [];
    $actual = null;
    foreach (preg_split('/\R/u', (string)file_get_contents($f)) as $l) {
        $t = trim($l);
        if (preg_match('/^##\s*vv?\.\s*(\d+)(?:\s*[–—-]\s*(\d+))?\s*$/u', $t, $m)) {
            $ini = (int)$m[1]; $fin = isset($m[2]) ? max($ini, (int)$m[2]) : $ini;
            $bloques[] = ['ini' => $ini, 'fin' => $fin, 'lineas' => []];
            $actual = count($bloques) - 1;
            continue;
        }
        if ($actual !== null && !str_starts_with($t, '#')) $bloques[$actual]['lineas'][] = $t;
    }
    $out = [];
    foreach ($bloques as $b) {
        $pars = array_filter(array_map('trim', preg_split('/\n\s*\n/u', trim(implode("\n", $b['lineas'])))));
        if (!$pars) continue;
        $html = implode('', array_map(fn($p) => '<p>' . enlazar_referencias(md_inline(preg_replace('/\s*\n\s*/u', ' ', $p))) . '</p>', $pars));
        $ref = $b['fin'] > $b['ini'] ? 'vv. ' . $b['ini'] . '–' . $b['fin'] : 'v. ' . $b['ini'];
        for ($v = $b['ini']; $v <= $b['fin']; $v++) $out[$v] = ['ref' => $ref, 'html' => $html];
    }
    return $out;
}
