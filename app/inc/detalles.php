<?php
declare(strict_types=1);

/* Detalles poco conocidos por capítulo: contenido-extra/detalles/<libro>-NN.md */

function detalles_dir(): string {
    return rtrim((string)cfg('extras', __DIR__ . '/../../contenido-extra'), '/') . '/detalles';
}

function detalles_capitulo(string $libro, int $cap): ?array {
    $f = null;
    foreach (['%s-%02d.md', '%s-%03d.md'] as $fmt) {
        $p = detalles_dir() . '/' . sprintf($fmt, $libro, $cap);
        if (is_file($p)) { $f = $p; break; }
    }
    if (!$f) return null;

    $titulo = '';
    $items = [];
    $actual = null;

    foreach (preg_split('/\R/u', (string)file_get_contents($f)) as $l) {
        $t = trim($l);
        if ($titulo === '' && preg_match('/^#\s+(.+)$/u', $t, $m)) {
            $titulo = trim($m[1]);
            continue;
        }
        if ($actual === null && preg_match('/^-\s*capitulo\s*:/ui', $t)) {
            continue;
        }
        if (preg_match('/^##\s+(?:\d+\.\s*)?(.+)$/u', $t, $m)) {
            $items[] = ['titulo' => trim($m[1]), 'tipo' => '', 'verso' => '', 'lineas' => []];
            $actual = count($items) - 1;
            continue;
        }
        if ($actual !== null) {
            if ($items[$actual]['tipo'] === '' && preg_match('/^-\s*tipo\s*:\s*(.+)$/ui', $t, $m)) {
                $items[$actual]['tipo'] = trim($m[1]);
                continue;
            }
            if ($items[$actual]['verso'] === '' && preg_match('/^-\s*verso\s*:\s*(.+)$/ui', $t, $m)) {
                $items[$actual]['verso'] = trim($m[1]);
                continue;
            }
            $items[$actual]['lineas'][] = $t;
        }
    }

    $out = [];
    foreach ($items as $it) {
        $pars = array_values(array_filter(array_map('trim', preg_split('/\n\s*\n/u', trim(implode("\n", $it['lineas']))))));
        $pars = array_map(fn($p) => preg_replace('/\s*\n\s*/u', ' ', $p), $pars);
        if (!$pars) continue;
        $out[] = [
            'titulo' => $it['titulo'],
            'tipo' => $it['tipo'],
            'verso' => $it['verso'],
            'parrafos' => $pars,
            'jesus' => stripos($it['tipo'], 'Jesús') !== false,
        ];
    }

    if (!$out) return null;
    return [
        'titulo' => $titulo !== '' ? $titulo : 'Detalles poco conocidos',
        'items' => $out,
    ];
}

function detalles_cuerpo_html(array $det): void {
    ?>
    <div class="det-lista">
      <?php foreach ($det['items'] as $i => $it): ?>
        <article class="det-item<?= $it['jesus'] ? ' det-jesus' : '' ?>">
          <div class="det-meta">
            <?php if ($it['tipo'] !== ''): ?><span class="det-chip"><?= e($it['tipo']) ?></span><?php endif; ?>
            <?php if ($it['verso'] !== ''): ?><span class="det-verso"><?= enlazar_referencias(e($it['verso'])) ?></span><?php endif; ?>
          </div>
          <h3><?= ($i + 1) . '. ' . e($it['titulo']) ?></h3>
          <?php foreach ($it['parrafos'] as $p): ?>
            <p><?= enlazar_referencias(md_inline($p)) ?></p>
          <?php endforeach; ?>
        </article>
      <?php endforeach; ?>
    </div>
    <?php
}

function detalles_bloque(array $det): void {
    $n = count($det['items']);
    ?>
    <section class="det-bloque" id="detalles" aria-label="Detalles poco conocidos">
      <details class="dev-caja det-caja">
        <summary>
          <span class="dev-cab-txt">
            <span class="sobretitulo">Curiosidades bíblicas · <?= $n ?> datos</span>
            <strong><?= e($det['titulo']) ?></strong>
          </span>
          <span class="dev-toggle" aria-hidden="true">Explorar</span>
        </summary>
        <div class="dev-cuerpo">
          <?php detalles_cuerpo_html($det); ?>
        </div>
      </details>
    </section>
    <?php
}
