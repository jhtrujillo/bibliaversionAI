# BibliaversionAI en MAMP

## 1. Conectar la carpeta a MAMP (una sola vez)
Abre la Terminal y ejecuta:

```bash
ln -s "/Users/estuvar4/Documents/2. software/23. Bibliaversion/app" /Applications/MAMP/htdocs/bibliaversionai
```

## 2. Encender MAMP
Abre MAMP y presiona **Start**. Por defecto Apache usa el puerto 8888 y MySQL el 8889 (usuario `root`, clave `root`).

## 3. Revisar la configuración
`app/inc/config.php` ya viene con los valores de MAMP. Cambia solo esto:

- `'admins' => ['tu-correo@ejemplo.com']` → pon tu correo. Esa cuenta será administradora.
- Si tu MAMP usa otros puertos o clave, ajusta `'db'` y `'url'`.

## 4. Crear la base de datos
Abre en el navegador: http://localhost:8888/bibliaversionai/install.php
Crea la base `bibliaversionai` con sus 12 tablas.

## 5. Usar la app
http://localhost:8888/bibliaversionai/

- **Entrar:** en local no se envían correos; el enlace para entrar aparece en pantalla.
- **Moderación:** con tu cuenta de administrador aparece «Moderación» en el menú.
- **Probar en el celular o la tableta:** conéctalos al mismo wifi y abre `http://IP-DE-TU-MAC:8888/bibliaversionai/` (la IP está en Ajustes del Sistema › Red). Cambia `'url'` en config.php a esa dirección si quieres que los enlaces de acceso funcionen desde el celular.

## Contenido
- Los capítulos se leen directo de `../libros/*.md`. Si agregas o corriges un capítulo, se ve al recargar.
- Versículo clave y quiz opcionales por capítulo en `../contenido-extra/libro-NN.json` (ver `genesis-01.json`).

## Pasar a DreamHost (después)
1. Sube la carpeta `app` (como `bibliaversionai`), `libros` y `contenido-extra` respetando la misma estructura.
2. Crea la base de datos en el panel de DreamHost e importa `sql/schema.sql` en phpMyAdmin.
3. En `config.php`: `'entorno' => 'produccion'`, datos de la base de DreamHost, `'url'` con https y un `'correo_remitente'` de tu dominio.
4. Borra `install.php` del servidor.
