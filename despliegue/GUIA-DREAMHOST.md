# Publicar BibliaversionAI en samokai.com/blibliaversion

## 1. Crear la base de datos (una sola vez)
1. Panel de DreamHost › **MySQL Databases** › *Add New Database*.
2. Nombre de la base: por ejemplo `bibliaversion`. Hostname: por ejemplo `mysql.samokai.com`. Crea un usuario y una clave nuevos.
3. Abre **phpMyAdmin** desde ese mismo panel, elige la base y ve a **Importar**: sube el archivo `app/sql/schema.sql` del proyecto.

## 2. Crear el correo remitente (una sola vez)
Panel › **Mail › Manage Email** › crea `no-responder@samokai.com`. Así llegan los enlaces para entrar a la app.

## 3. Completar la configuración (una sola vez)
Abre `despliegue/config.produccion.php` y reemplaza todo lo que dice **CAMBIAR**: los datos de la base del paso 1 y tu correo de administrador.

## 4. Subir (cada vez que haya cambios)
En la Terminal:
```bash
cd "/Users/estuvar4/Documents/2. software/23. Bibliaversion"
./subir.sh
```
Te pedirá la clave de SFTP una vez. La primera subida tarda unos minutos (unos 150 MB); las siguientes, segundos.

## 5. Revisar
Abre https://samokai.com/blibliaversion/ y entra con tu correo.

## Dónde queda cada cosa en el servidor
- `~/samokai.com/blibliaversion/` → la app (pública)
- `~/bibliaversion-datos/` → libros, extras y texto original (no se pueden descargar desde internet)

## Si algo falla
- **«Permission denied» al subir:** revisa el usuario y la clave de SFTP en el panel (Websites › Manage SFTP users).
- **La página dice que no hay base de datos:** revisa los datos `db` de `config.produccion.php` y vuelve a ejecutar `./subir.sh`.
- **No llega el correo para entrar:** revisa que exista el buzón `no-responder@samokai.com` y la carpeta de spam.
