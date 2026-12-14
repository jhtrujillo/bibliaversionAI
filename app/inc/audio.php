<?php
declare(strict_types=1);

/** Carpeta de narraciones: <libro>-<cap>.mp3 y <libro>-<cap>.json (inicio de cada versículo en segundos). */
function audio_dir(): string {
    return rtrim((string)cfg('audio', __DIR__ . '/../../audio'), '/');
}
function audio_nombre(string $libro, int $cap): string {
    return sprintf('%s-%02d', preg_replace('/[^a-z0-9-]/', '', $libro), $cap);
}
/** Archivo de la narración (.mp3 o .m4a), o '' si no hay. */
function audio_archivo(string $libro, int $cap): string {
    foreach (['mp3', 'm4a'] as $ext) {
        $f = audio_dir() . '/' . audio_nombre($libro, $cap) . '.' . $ext;
        if (is_file($f)) return $f;
    }
    return '';
}
function audio_existe(string $libro, int $cap): bool {
    return audio_archivo($libro, $cap) !== '';
}
function audio_tiempos(string $libro, int $cap): array {
    $f = audio_dir() . '/' . audio_nombre($libro, $cap) . '.json';
    if (!is_file($f)) return [];
    $j = json_decode((string)file_get_contents($f), true);
    return is_array($j['versos'] ?? null) ? $j['versos'] : [];
}
function es_admin(?array $u): bool {
    return $u && $u['rol'] === 'admin';
}
