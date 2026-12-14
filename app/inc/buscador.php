<?php
declare(strict_types=1);

function normalizar_nombre(string $s): string {
    $s = mb_strtolower(trim($s), 'UTF-8');
    return strtr($s, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n']);
}

/** Buscador de libros que también despliega la lista completa (combobox accesible). */
function buscador_libros(string $id, array $op = []): void {
    $cat = catalogo();
    $valor = (string)($op['valor'] ?? '');
    $rejilla = !empty($op['rejilla']);
    $grupos = [];
    foreach (biblia_canon() as $b) $grupos[$b['testamento'] . '|' . $b['grupo']][] = $b;
    $nDisp = count(array_filter(biblia_canon(), fn($b) => isset($cat[$b['slug']])));
    ?>
<form class="combo" data-combo action="<?= e(base_url('libros.php')) ?>" method="get" role="search">
  <div class="buscador combo-campo">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
    <label class="visualmente-oculto" for="<?= e($id) ?>-q">Busca un libro o abre la lista</label>
    <input id="<?= e($id) ?>-q" type="search" name="q" value="<?= e($valor) ?>" placeholder="Busca o elige un libro…" autocomplete="off" enterkeyhint="go"
           role="combobox" aria-expanded="false" aria-controls="<?= e($id) ?>-lista" aria-autocomplete="list"<?= $rejilla ? ' data-buscar' : '' ?>>
    <button type="button" class="combo-toggle" data-combo-toggle aria-controls="<?= e($id) ?>-lista" aria-expanded="false">
      <span>Lista</span>
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
    </button>
  </div>
  <div class="combo-panel" data-combo-panel hidden>
    <div class="combo-cab">
      <span class="combo-cuenta" data-combo-cuenta aria-live="polite">66 libros</span>
      <span class="segmentado segmentado-chico" role="group" aria-label="Qué libros mostrar">
        <button type="button" data-combo-filtro="todos" aria-pressed="true">Todos</button>
        <button type="button" data-combo-filtro="disp" aria-pressed="false">Disponibles (<?= $nDisp ?>)</button>
      </span>
    </div>
    <div class="combo-lista" id="<?= e($id) ?>-lista" role="listbox" aria-label="Libros de la Biblia">
      <?php foreach ($grupos as $clave => $libros): [$t, $g] = explode('|', $clave); ?>
      <div class="combo-grupo" role="group" aria-label="<?= e($g) ?>" data-combo-grupo>
        <p class="combo-grupo-tit" aria-hidden="true"><?= $t === 'AT' ? 'Antiguo' : 'Nuevo' ?> · <?= e($g) ?></p>
        <?php foreach ($libros as $b): $disp = $cat[$b['slug']]['capitulos'] ?? []; $et = etapa_de_libro($b['slug']); ?>
        <a class="combo-op<?= $disp ? '' : ' pronto' ?>" role="option" aria-selected="false" id="<?= e($id . '-' . $b['slug']) ?>"
           data-nombre="<?= e(normalizar_nombre($b['nombre'])) ?>" data-disp="<?= $disp ? '1' : '0' ?>" style="--etapa:<?= e($et['color']) ?>"
           href="<?= e(base_url('libros.php?libro=' . $b['slug'])) ?>" tabindex="-1">
          <span class="combo-punto" aria-hidden="true"></span>
          <span class="combo-nombre"><?= e($b['nombre']) ?></span>
          <span class="combo-meta"><?= $disp ? (count($disp) === $b['total'] ? $b['total'] . ' cap.' : count($disp) . ' de ' . $b['total'] . ' cap.') : 'En traducción' ?></span>
        </a>
        <?php endforeach; ?>
      </div>
      <?php endforeach; ?>
      <p class="combo-vacio" data-combo-vacio hidden>No encontramos ese libro.</p>
    </div>
  </div>
</form>
<?php
}
