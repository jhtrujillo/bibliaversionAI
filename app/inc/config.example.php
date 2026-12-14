<?php
// Copia este archivo como config.php y ajusta los valores.
// config.php NO se debe subir a GitHub ni compartir (tiene contraseñas).

return [
    // 'local' en MAMP (muestra el enlace de acceso en pantalla en vez de enviarlo).
    // 'produccion' en DreamHost.
    'entorno' => 'local',

    // Carpeta pública donde vive la app dentro del dominio, sin barra final.
    // MAMP con el enlace en htdocs/bibliaversionai -> '/bibliaversionai'
    // DreamHost en advantascience.com/bibliaversionai -> '/bibliaversionai'
    'base' => '/bibliaversionai',

    // Dirección completa del sitio (para los enlaces del correo)
    'url' => 'http://localhost:8888/bibliaversionai',

    // Base de datos. Valores por defecto de MAMP: puerto 8889, usuario root, clave root.
    'db' => [
        'host' => '127.0.0.1',
        'puerto' => 8889,
        'nombre' => 'bibliaversionai',
        'usuario' => 'root',
        'clave' => 'root',
    ],

    // Carpeta con los capítulos en Markdown
    'libros' => __DIR__ . '/../../libros',
    // Extras opcionales por capítulo (versículo clave, quiz)
    'extras' => __DIR__ . '/../../contenido-extra',
    'original' => __DIR__ . '/../../contenido-original',
    // Narraciones en audio (MP3 por capítulo)
    'audio' => __DIR__ . '/../../audio',

    // Correos que serán administradores al registrarse
    'admins' => ['tu-correo@ejemplo.com'],

    // Inicio con Google (opcional). Crea un "OAuth Client ID" tipo Web en
    // Google Cloud Console y agrega el origen http://localhost:8888
    'google_client_id' => '',

    // Remitente de los correos de acceso (en DreamHost usa un correo de tu dominio)
    'correo_remitente' => 'no-responder@advantascience.com',
    'nombre_app' => 'BibliaversionAI',

    // Moderación: comentarios aprobados que necesita un usuario nuevo
    // antes de que sus comentarios se publiquen sin revisión
    'aprobados_para_confianza' => 3,
    // Reportes que ocultan un comentario automáticamente
    'reportes_para_ocultar' => 3,
];
