<?php
require __DIR__ . '/../inc/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=3600');

$key = mb_strtolower(trim((string)($_GET['id'] ?? '')));
$depth = max(1, min(10, (int)($_GET['depth'] ?? 1)));
$grafo = personaje_grafo_genealogico();
if ($key === '' || !isset($grafo['nombres'][$key])) {
    http_response_code(404);
    echo '{"ok":false}';
    exit;
}

$p = personaje($key);
$arb = personaje_arbol_por_key($key, $depth);
$prep = function (array $niveles): array {
    $out = [];
    foreach ($niveles as $g => $lista) {
        $out[(string)$g] = array_map(fn($n) => [
            'key' => $n['key'],
            'id' => $n['id'],
            'nombre' => $n['nombre'],
            'inicial' => iniciales($n['nombre']),
            'rel' => $n['rel'],
            'cita' => $n['cita'] ?? null,
            'enlaces' => $n['enlaces'],
            'mas_asc' => !empty($n['mas_asc']),
            'mas_desc' => !empty($n['mas_desc']),
            'num_desc' => (int)($n['num_desc'] ?? 0),
            'url' => $n['id'] ? personaje_url($n['id']) : null,
            'sexo' => $n['sexo'] ?? null, 'etapa' => $n['etapa'] ?? null, 'aparece' => $n['aparece'] ?? null,
        ], $lista);
    }
    return $out;
};

echo json_encode([
    'ok' => true,
    'id' => $key,
    'nombre' => $arb['nombre'],
    'inicial' => iniciales($arb['nombre']),
    'url' => $p ? personaje_url($p['id']) : null,
    'asc' => $prep($arb['asc']),
    'desc' => $prep($arb['desc']),
    'parejas' => array_map(fn($n) => [
        'key' => $n['key'],
        'id' => $n['id'],
        'nombre' => $n['nombre'],
        'inicial' => iniciales($n['nombre']),
        'rel' => $n['rel'],
        'cita' => $n['cita'] ?? null,
        'mas_asc' => !empty($n['mas_asc']),
        'mas_desc' => !empty($n['mas_desc']),
        'url' => $n['id'] ? personaje_url($n['id']) : null,
        'sexo' => $n['sexo'] ?? null, 'etapa' => $n['etapa'] ?? null, 'aparece' => $n['aparece'] ?? null,
    ], $arb['parejas']),
    'sexo' => $arb['sexo'] ?? null, 'etapa' => $arb['etapa'] ?? null, 'aparece' => $arb['aparece'] ?? null,
], JSON_UNESCAPED_UNICODE);
