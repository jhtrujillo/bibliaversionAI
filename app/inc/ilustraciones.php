<?php
declare(strict_types=1);

const COLORES_ESCENA = [
    'abismo' => '#24324A', 'luz' => '#B45309', 'cielo' => '#1D4ED8', 'tierra' => '#15803D', 'astros' => '#3730A3',
    'mar' => '#0E7490', 'humanidad' => '#C2410C', 'bueno' => '#9A3412', 'camino' => '#7C2D12', 'monte' => '#4338CA',
    'fuego' => '#B91C1C', 'ciudad' => '#6D28D9', 'portada' => '#1F7A4D',
];

/** Elige la ilustración de una escena por palabras de su título. */
function tipo_escena(string $titulo, int $i): string {
    $t = mb_strtolower($titulo);
    $mapa = [
        'comienzo|principio|abismo|antes del comienzo' => 'abismo',
        'luz|lámpara|día 1' => 'luz',
        'cielo|nube|lluvia|diluvio|agua' => 'cielo',
        'tierra|planta|jardín|huerto|árbol|campo|semilla' => 'tierra',
        'sol|luna|estrella|noche' => 'astros',
        'pez|peces|ave|mar|río|jordán' => 'mar',
        'humanidad|hombre|mujer|familia|hijos|hija|pueblo|discípul|seguir' => 'humanidad',
        'bueno|bendic|fruto|herencia|cosecha' => 'bueno',
        'camino|viaje|salida|desierto|marcha|campamento' => 'camino',
        'monte|sinaí|montaña' => 'monte',
        'fuego|altar|sacrificio|ofrenda|holocausto' => 'fuego',
        'ciudad|templo|tabernáculo|casa|torre' => 'ciudad',
    ];
    foreach ($mapa as $palabras => $tipo) {
        if (preg_match('/' . $palabras . '/u', $t)) return $tipo;
    }
    $ciclo = ['camino', 'monte', 'tierra', 'cielo', 'ciudad', 'astros', 'mar', 'bueno'];
    return $ciclo[$i % count($ciclo)];
}

function color_escena(string $tipo): string {
    return COLORES_ESCENA[$tipo] ?? '#1F7A4D';
}

/** SVG decorativo de 390×260 con estilo de recorte de papel. */
function ilustracion(string $tipo): string {
    $c = [
        'portada' => '<circle cx="300" cy="90" r="130" fill="#FFFFFF" fill-opacity=".14"/><circle cx="250" cy="170" r="44" fill="#F2C14E"/><circle cx="60" cy="50" r="3" fill="#E3F4EA"/><circle cx="120" cy="30" r="2" fill="#E3F4EA"/><circle cx="90" cy="110" r="2.5" fill="#E3F4EA"/>',
        'abismo' => '<path d="M0 170 Q50 150 100 170T200 170T300 170T400 170V260H0Z" fill="#2F4466"/><path d="M0 200 Q50 182 100 200T200 200T300 200T400 200V260H0Z" fill="#3A5480"/><path d="M40 110C120 60 200 140 280 90S360 70 380 100" fill="none" stroke="#9DB4D8" stroke-width="3" stroke-linecap="round" stroke-dasharray="2 10"/><path d="M60 135C140 95 210 160 300 120" fill="none" stroke="#C9D8EE" stroke-width="2" stroke-linecap="round" stroke-dasharray="1 9"/>',
        'luz' => '<rect x="0" y="170" width="390" height="90" fill="#7C2D12"/><g stroke="#FCD34D" stroke-width="5" stroke-linecap="round"><path d="M195 20V0"/><path d="M120 50L104 34"/><path d="M270 50L286 34"/><path d="M90 120H62"/><path d="M300 120H328"/></g><circle cx="195" cy="125" r="70" fill="#F2C14E"/><circle cx="195" cy="125" r="44" fill="#FDE68A"/>',
        'cielo' => '<g fill="#FFFFFF"><ellipse cx="110" cy="80" rx="60" ry="24"/><ellipse cx="150" cy="66" rx="40" ry="26"/><ellipse cx="290" cy="110" rx="52" ry="20"/><ellipse cx="315" cy="98" rx="30" ry="20"/></g><path d="M0 190Q50 170 100 190T200 190T300 190T400 190V260H0Z" fill="#3B82F6"/><path d="M0 220Q50 204 100 220T200 220T300 220T400 220V260H0Z" fill="#1E3A8A"/>',
        'tierra' => '<path d="M0 200Q60 190 120 205V260H0Z" fill="#0E7490"/><path d="M90 260Q180 120 300 170T390 150V260Z" fill="#166534"/><path d="M200 260Q290 190 390 210V260Z" fill="#4D7C0F"/><rect x="262" y="105" width="10" height="60" rx="4" fill="#78350F"/><circle cx="267" cy="92" r="34" fill="#84CC16"/><circle cx="255" cy="85" r="6" fill="#F2C14E"/><circle cx="280" cy="100" r="6" fill="#F2C14E"/><path d="M160 190q6-22 0-34M160 172q12-8 16-20M160 178q-12-6-14-18" stroke="#BEF264" stroke-width="4" fill="none" stroke-linecap="round"/>',
        'astros' => '<circle cx="110" cy="120" r="56" fill="#F2C14E"/><circle cx="110" cy="120" r="36" fill="#FDE68A"/><circle cx="285" cy="100" r="40" fill="#E0E7FF"/><circle cx="305" cy="88" r="36" fill="#3730A3"/><g fill="#E0E7FF"><circle cx="200" cy="40" r="3"/><circle cx="240" cy="180" r="2.5"/><circle cx="350" cy="190" r="3"/><circle cx="30" cy="40" r="2"/><circle cx="190" cy="210" r="2"/><circle cx="360" cy="40" r="2.5"/></g>',
        'mar' => '<path d="M0 150Q50 132 100 150T200 150T300 150T400 150V260H0Z" fill="#155E75"/><g fill="#67E8F9"><ellipse cx="110" cy="200" rx="26" ry="12"/><path d="M84 200l-16-12v24z"/><ellipse cx="260" cy="225" rx="20" ry="9"/><path d="M240 225l-12-9v18z"/></g><g fill="none" stroke="#FFFFFF" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><path d="M150 60q12-14 24 0q12-14 24 0"/><path d="M250 90q9-10 18 0q9-10 18 0"/><path d="M70 100q8-9 16 0q8-9 16 0"/></g>',
        'humanidad' => '<circle cx="320" cy="60" r="30" fill="#F2C14E"/><path d="M0 220Q195 150 390 220V260H0Z" fill="#7C2D12"/><circle cx="165" cy="105" r="20" fill="#FED7AA"/><path d="M138 200q0-66 27-70q27 4 27 70z" fill="#FED7AA"/><circle cx="228" cy="112" r="18" fill="#FDBA74"/><path d="M204 200q0-60 24-64q24 4 24 64z" fill="#FDBA74"/><path d="M188 160q10 8 20 0" stroke="#FFFFFF" stroke-width="5" fill="none" stroke-linecap="round"/>',
        'bueno' => '<path d="M0 210Q195 170 390 210V260H0Z" fill="#7C2D12"/><rect x="188" y="110" width="14" height="90" rx="5" fill="#451A03"/><circle cx="195" cy="95" r="62" fill="#4D7C0F"/><circle cx="160" cy="110" r="34" fill="#65A30D"/><circle cx="232" cy="108" r="34" fill="#65A30D"/><g fill="#F2C14E"><circle cx="170" cy="80" r="8"/><circle cx="215" cy="70" r="8"/><circle cx="240" cy="115" r="8"/><circle cx="150" cy="120" r="8"/><circle cx="195" cy="120" r="8"/></g><g stroke="#FDE68A" stroke-width="4" stroke-linecap="round"><path d="M60 70v20M50 80h20"/><path d="M330 60v16M322 68h16"/></g>',
        'camino' => '<circle cx="300" cy="70" r="34" fill="#F2C14E"/><path d="M0 170Q100 140 200 165T390 150V260H0Z" fill="#9A3412"/><path d="M0 210Q120 185 240 205T390 195V260H0Z" fill="#C2410C"/><path d="M175 260C185 225 200 205 230 175" stroke="#FDBA74" stroke-width="14" fill="none" stroke-linecap="round"/><g fill="#FED7AA"><path d="M80 175l10-30 10 30z"/><path d="M110 170l8-24 8 24z"/></g>',
        'monte' => '<circle cx="90" cy="70" r="26" fill="#FDE68A"/><path d="M40 260L170 70L300 260Z" fill="#312E81"/><path d="M170 70L210 128L188 120L170 140L150 118L132 126Z" fill="#E0E7FF"/><path d="M220 260L310 130L390 260Z" fill="#3730A3"/><g fill="#C7D2FE"><ellipse cx="170" cy="60" rx="60" ry="14"/></g>',
        'fuego' => '<rect x="140" y="190" width="110" height="40" rx="6" fill="#7F1D1D"/><path d="M195 70C230 110 240 140 222 175C214 190 176 190 168 175C150 140 170 120 195 70Z" fill="#F97316"/><path d="M195 120C212 140 214 160 204 176C198 184 190 184 186 176C178 160 182 142 195 120Z" fill="#FDE68A"/><g fill="#FCA5A5"><circle cx="120" cy="80" r="3"/><circle cx="280" cy="60" r="3"/><circle cx="300" cy="140" r="2"/></g>',
        'ciudad' => '<circle cx="80" cy="60" r="24" fill="#F2C14E"/><path d="M0 230H390V260H0Z" fill="#4C1D95"/><g fill="#7C3AED"><rect x="60" y="140" width="60" height="90"/><rect x="250" y="120" width="70" height="110"/></g><g fill="#A78BFA"><rect x="140" y="100" width="90" height="130"/><path d="M130 100L185 60L240 100Z"/></g><g fill="#EDE9FE"><rect x="175" y="180" width="20" height="50" rx="10"/><rect x="80" y="160" width="12" height="16"/><rect x="270" y="140" width="12" height="16"/><rect x="295" y="140" width="12" height="16"/></g>',
    ];
    $bg = color_escena($tipo);
    $inner = $c[$tipo] ?? $c['camino'];
    return '<svg class="ilus" viewBox="0 0 390 260" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false"><rect width="390" height="260" fill="' . $bg . '"/>' . $inner . '</svg>';
}

/** Motivo pequeño de cada etapa de la gran historia (usa el color del texto de la tarjeta). */
function motivo_etapa(int $id): string {
    $m = [
        1 => '<circle cx="86" cy="18" r="10"/><path d="M0 56Q30 30 60 46T120 40V60H0Z" opacity=".55"/><rect x="34" y="22" width="5" height="22" rx="2"/><circle cx="36.5" cy="20" r="12"/>',
        2 => '<path d="M8 56L46 10L84 56Z"/><path d="M46 10L56 24L48 21L46 28L40 22Z" opacity=".5"/><path d="M80 56Q90 44 100 56T120 56" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" opacity=".6"/>',
        3 => '<path d="M14 56V24h10v6h8v-6h10v6h8v-6h10V56Z"/><path d="M72 56V32h8v5h7v-5h8v5h7v-5h8V56Z" opacity=".55"/><rect x="30" y="40" width="12" height="16" rx="6" opacity=".4"/>',
        4 => '<path d="M24 50L18 16L40 32L60 8L80 32L102 16L96 50Z"/><rect x="24" y="52" width="72" height="6" rx="3" opacity=".55"/><circle cx="60" cy="8" r="4"/>',
        5 => '<path d="M14 50L10 18L30 32L48 12L54 50Z"/><path d="M66 50L72 12L90 32L110 18L106 50Z" opacity=".55"/><path d="M60 4V58" stroke="currentColor" stroke-width="2" stroke-dasharray="4 4" opacity=".6"/>',
        6 => '<path d="M0 46Q20 38 40 46T80 46T120 46" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" opacity=".55"/><path d="M58 40V16h56v24Z"/><path d="M58 24h56M72 16v8M86 24v8M100 16v8M72 32v8M100 32v8" stroke="var(--etapa)" stroke-width="2"/><path d="M14 30l10-8 10 8" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>',
        7 => '<circle cx="92" cy="20" r="11" opacity=".55"/><path d="M6 58V34a26 26 0 0 1 52 0V58Z"/><rect x="22" y="36" width="20" height="22" rx="10" fill="var(--etapa)"/><circle cx="74" cy="46" r="12" opacity=".8"/>',
        8 => '<path d="M38 8C50 22 52 32 46 42C43 47 33 47 30 42C24 32 30 24 38 8Z"/><path d="M62 4C76 20 78 32 71 43C67 49 55 49 52 43C45 32 52 22 62 4Z" opacity=".75"/><path d="M84 12C94 24 95 32 90 40C88 44 80 44 78 40C73 32 78 26 84 12Z" opacity=".55"/><path d="M8 56H112" stroke="currentColor" stroke-width="3" stroke-linecap="round" opacity=".5"/>',
        9 => '<g stroke="currentColor" stroke-width="3" stroke-linecap="round" opacity=".55"><path d="M60 2v8M38 8l5 7M82 8l-5 7M24 20l8 4M96 20l-8 4"/></g><path d="M18 58V34h14V24h14v-8h28v8h14v10h14V58Z"/><rect x="52" y="38" width="16" height="20" rx="8" fill="var(--etapa)"/>',
    ];
    $inner = $m[$id] ?? $m[1];
    return '<svg class="etapa-motivo" viewBox="0 0 120 60" fill="currentColor" aria-hidden="true" focusable="false">' . $inner . '</svg>';
}
