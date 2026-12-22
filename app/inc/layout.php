<?php
declare(strict_types=1);

function icono(string $n, int $s = 20): string {
    $p = [
        'libro' => '<path d="M12 6c-2-1.5-5-2-8-1.5v13c3-.5 6 0 8 1.5 2-1.5 5-2 8-1.5v-13c-3-.5-6 0-8 1.5z"/><path d="M12 6v13"/>',
        'inicio' => '<path d="M4 11l8-7 8 7"/><path d="M6 10v9h12v-9"/>',
        'libros' => '<path d="M5 4h4v16H5zM10 4h4v16h-4z"/><path d="M15.5 5.2l3.8-1 3.2 15.5-3.8 1z"/>',
        'plan' => '<rect x="4" y="5" width="16" height="15" rx="3"/><path d="M8 3v4M16 3v4M4 10h16"/>',
        'perfil' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
        'flecha' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'atras' => '<path d="M15 6l-6 6 6 6"/>',
        'adelante' => '<path d="M9 6l6 6-6 6"/>',
        'cerrar' => '<path d="M6 6l12 12M18 6L6 18"/>',
        'compartir' => '<path d="M12 15V3M7 8l5-5 5 5"/><path d="M5 13v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6"/>',
        'check' => '<circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/>',
        'personas' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c1-3.5 3.5-5.5 6.5-5.5s5.5 2 6.5 5.5"/><circle cx="17" cy="9" r="2.5"/><path d="M16 14.6c2.6-.3 4.6 1.4 5.5 4.4"/>',
        'descubre' => '<circle cx="12" cy="12" r="9"/><path d="M15.8 8.2l-2.2 5.4-5.4 2.2 2.2-5.4z"/>',
        'escudo' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/>',
    ][$n] ?? '';
    return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $p . '</svg>';
}

function cabecera(string $titulo, array $op = []): void {
    $u = db_ok() ? usuario_actual() : null;
    $pref = db_ok() ? preferencias_usuario($u) : ['tamano' => 18, 'tema' => 'sepia', 'animaciones' => 1];
    $activo = $op['activo'] ?? '';
    $clase = $op['clase'] ?? '';
    $desc = $op['descripcion'] ?? 'BibliaversionAI: la Biblia como una sola historia, traducida desde los idiomas originales para jóvenes.';
    ?><!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($titulo) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="theme-color" content="#1F7A4D">
<meta name="csrf" content="<?= e(csrf_token()) ?>">
<link rel="manifest" href="<?= e(base_url('manifest.webmanifest')) ?>">
<link rel="icon" href="<?= e(base_url('assets/icono.svg')) ?>" type="image/svg+xml">
<link rel="apple-touch-icon" href="<?= e(base_url('assets/icono-192.png')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,700;0,9..144,800;1,9..144,500&family=Literata:ital,opsz,wght@0,7..72,400;0,7..72,700;1,7..72,400&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/app.css')) ?>?v=92">
</head>
<body class="<?= e($clase) ?>" data-base="<?= e(rtrim((string)cfg('base'), '/')) ?>" data-sesion="<?= $u ? '1' : '0' ?>"
  data-tamano="<?= (int)$pref['tamano'] ?>" data-tema="<?= e($pref['tema']) ?>" data-animaciones="<?= (int)$pref['animaciones'] ?>" data-fondo="neutro" data-ilustraciones="0">
<a class="saltar" href="#contenido">Saltar al contenido</a>
<?php if (empty($op['sin_barra'])): ?>
<header class="barra">
  <a class="marca" href="<?= e(base_url('')) ?>" aria-label="BibliaversionAI, inicio">
    <span class="marca-icono"><?= icono('libro', 22) ?></span>
    <span class="marca-texto">Bibliaversion<span>AI</span></span>
  </a>
  <nav class="nav-sup" aria-label="Principal">
    <a href="<?= e(base_url('')) ?>" <?= $activo === 'inicio' ? 'aria-current="page"' : '' ?>>Inicio</a>
    <a href="<?= e(base_url('biblioteca.php')) ?>" <?= $activo === 'biblioteca' ? 'aria-current="page"' : '' ?>>La gran historia</a>
    <a href="<?= e(base_url('personajes.php')) ?>" <?= $activo === 'personajes' ? 'aria-current="page"' : '' ?>>Personajes</a>
    <a href="<?= e(base_url('descubre.php')) ?>" <?= $activo === 'descubre' ? 'aria-current="page"' : '' ?>>Descubre</a>
    <a href="<?= e(base_url('libros.php')) ?>" <?= $activo === 'libros' ? 'aria-current="page"' : '' ?>>Libros</a>
    <?php if ($u && es_moderador($u)): ?><a href="<?= e(base_url('moderacion.php')) ?>" <?= $activo === 'moderacion' ? 'aria-current="page"' : '' ?>>Moderación</a><?php endif; ?>
    <?php if ($u): ?>
      <a class="nav-perfil" href="<?= e(base_url('perfil.php')) ?>" <?= $activo === 'perfil' ? 'aria-current="page"' : '' ?>><?= e($u['nombre'] ?: 'Mi perfil') ?></a>
    <?php else: ?>
      <a class="boton boton-pequeno" href="<?= e(base_url('entrar.php')) ?>">Entrar</a>
    <?php endif; ?>
  </nav>
</header>
<?php endif; ?>
<main id="contenido"><?php
}

function pie(array $op = []): void {
    $u = db_ok() ? usuario_actual() : null;
    $activo = $op['activo'] ?? '';
    ?></main>
<?php if (empty($op['sin_barra'])): ?>
<footer class="pie">
  <p>BibliaversionAI · Traducción independiente desde los idiomas originales.</p>
  <p><a href="<?= e(base_url('privacidad.php')) ?>">Privacidad y fuentes</a></p>
</footer>
<nav class="nav-inf" aria-label="Navegación inferior">
  <a href="<?= e(base_url('')) ?>" <?= $activo === 'inicio' ? 'aria-current="page"' : '' ?>><?= icono('inicio') ?><span>Inicio</span></a>
  <a href="<?= e(base_url('leer.php')) ?>" data-continuar <?= $activo === 'leer' ? 'aria-current="page"' : '' ?>><?= icono('libro') ?><span>Leer</span></a>
  <a href="<?= e(base_url('biblioteca.php')) ?>" <?= $activo === 'biblioteca' ? 'aria-current="page"' : '' ?>><?= icono('plan') ?><span>Historia</span></a>
  <a href="<?= e(base_url('descubre.php')) ?>" <?= in_array($activo, ['descubre', 'personajes'], true) ? 'aria-current="page"' : '' ?>><?= icono('descubre') ?><span>Descubre</span></a>
  <a href="<?= e(base_url($u ? 'perfil.php' : 'entrar.php')) ?>" <?= $activo === 'perfil' ? 'aria-current="page"' : '' ?>><?= icono('perfil') ?><span><?= $u ? 'Perfil' : 'Entrar' ?></span></a>
</nav>
<?php endif; ?>
<script>window.BV_PLAN = <?= json_encode(array_map(fn($p) => $p['libro'] . ':' . $p['cap'], plan_lectura()), JSON_UNESCAPED_UNICODE) ?>;
window.BV_LIBROS = <?= json_encode(array_map(fn($l) => $l['nombre'], catalogo()), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;</script>
<script src="<?= e(base_url('assets/app.js')) ?>?v=91" defer></script>
<script src="<?= e(base_url('assets/citas.js')) ?>?v=41" defer></script>
</body>
</html><?php
}
