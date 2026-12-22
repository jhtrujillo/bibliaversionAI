<?php
declare(strict_types=1);

/* Devocional por capítulo: contenido-extra/devocionales/<libro>-NN.md */

function devocionales_dir(): string {
    return rtrim((string)cfg('extras', __DIR__ . '/../../contenido-extra'), '/') . '/devocionales';
}

function devocional_capitulo(string $libro, int $cap): ?array {
    $f = null;
    foreach (['%s-%02d.md', '%s-%03d.md'] as $fmt) {
        $p = devocionales_dir() . '/' . sprintf($fmt, $libro, $cap);
        if (is_file($p)) { $f = $p; break; }
    }
    if (!$f) return null;

    $titulo = '';
    $tiempo = '3 min';
    $versiculo = '';
    $paso = '';
    $secciones = [];
    $actual = null;

    foreach (preg_split('/\R/u', (string)file_get_contents($f)) as $l) {
        $t = trim($l);
        if ($titulo === '' && preg_match('/^#\s+(.+)$/u', $t, $m)) {
            $titulo = trim($m[1]);
            continue;
        }
        if ($actual === null && preg_match('/^-\s*tiempo\s*:\s*(.+)$/ui', $t, $m)) {
            $tiempo = trim($m[1]);
            continue;
        }
        if ($actual === null && preg_match('/^-\s*capitulo\s*:/ui', $t)) {
            continue;
        }
        if ($versiculo === '' && preg_match('/^>\s*\*\*Vers[íi]culo ancla:\*\*\s*(.+)$/ui', $t, $m)) {
            $versiculo = trim($m[1]);
            continue;
        }
        if (preg_match('/^\*\*Paso pr[áa]ctico de hoy:\*\*\s*(.+)$/ui', $t, $m)) {
            $paso = trim($m[1]);
            continue;
        }
        if (preg_match('/^##\s+(.+)$/u', $t, $m)) {
            $secciones[] = ['titulo' => trim($m[1]), 'lineas' => []];
            $actual = count($secciones) - 1;
            continue;
        }
        if ($actual !== null) {
            $secciones[$actual]['lineas'][] = $t;
        }
    }

    if ($titulo === '' || !$secciones) return null;

    $secOut = [];
    foreach ($secciones as $s) {
        $items = [];
        $buf = [];
        foreach ($s['lineas'] as $ln) {
            if (preg_match('/^[-*]\s+(.+)$/u', $ln, $m)) {
                $items[] = trim($m[1]);
            } else {
                $buf[] = $ln;
            }
        }
        $pars = array_values(array_filter(array_map('trim', preg_split('/\n\s*\n/u', trim(implode("\n", $buf))))));
        $pars = array_map(fn($p) => preg_replace('/\s*\n\s*/u', ' ', $p), $pars);
        if (!$pars && !$items) continue;
        $secOut[] = [
            'titulo' => $s['titulo'],
            'parrafos' => $pars,
            'items' => $items,
            'jesus' => stripos($s['titulo'], 'Jesús') !== false,
            'oracion' => stripos($s['titulo'], 'Oración') !== false || stripos($s['titulo'], 'Oracion') !== false,
        ];
    }

    return [
        'titulo' => $titulo,
        'tiempo' => $tiempo,
        'versiculo' => $versiculo,
        'secciones' => $secOut,
        'paso' => $paso,
    ];
}

function devocional_cuerpo_html(array $dev): void {
    if ($dev['versiculo'] !== ''): ?>
      <blockquote class="dev-ancla"><?= enlazar_referencias(md_inline($dev['versiculo'])) ?></blockquote>
    <?php endif;
    foreach ($dev['secciones'] as $s):
      $cls = 'dev-sec' . ($s['jesus'] ? ' dev-jesus' : '') . ($s['oracion'] ? ' dev-oracion' : ''); ?>
      <div class="<?= $cls ?>">
        <h3><?= e($s['titulo']) ?></h3>
        <?php foreach ($s['parrafos'] as $p): ?>
          <p><?= enlazar_referencias(md_inline($p)) ?></p>
        <?php endforeach; ?>
        <?php if ($s['items']): ?>
          <ul><?php foreach ($s['items'] as $it): ?><li><?= enlazar_referencias(md_inline($it)) ?></li><?php endforeach; ?></ul>
        <?php endif; ?>
      </div>
    <?php endforeach;
    if ($dev['paso'] !== ''): ?>
      <div class="dev-paso"><strong>Paso práctico de hoy:</strong> <?= enlazar_referencias(md_inline($dev['paso'])) ?></div>
    <?php endif;
}

function devocional_bloque(array $dev): void {
    ?>
    <section class="dev-bloque" id="devocional" aria-label="Devocional del capítulo">
      <details class="dev-caja">
        <summary>
          <span class="dev-cab-txt">
            <span class="sobretitulo">Devocional del capítulo · <?= e($dev['tiempo']) ?></span>
            <strong><?= e($dev['titulo']) ?></strong>
          </span>
          <span class="dev-toggle" aria-hidden="true">Leer</span>
        </summary>
        <div class="dev-cuerpo">
          <?php devocional_cuerpo_html($dev); ?>
        </div>
      </details>
    </section>
    <?php
}
