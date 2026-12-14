<?php
declare(strict_types=1);

/** Colores de resaltado con significado: clave => [etiqueta, color, plural, descripción] */
const COLORES_RESALTADO = [
    'amarillo' => ['Promesa', '#FDE68A', 'Promesas', 'Lo que Dios promete'],
    'azul' => ['Mandato', '#A9D6FF', 'Mandatos', 'Lo que Dios pide hacer'],
    'verde' => ['Crecer', '#BBF7D0', 'Para crecer', 'Algo que quiero vivir o cambiar'],
    'rosa' => ['Quién es Dios', '#FBCFE8', 'Quién es Dios', 'Su carácter y su amor'],
    'morado' => ['Jesús', '#DDD6FE', 'Jesús', 'Profecías sobre él y sus palabras'],
    'naranja' => ['Advertencia', '#FED7AA', 'Advertencias', 'Cuidado con esto'],
];

/** Crea la tabla de resaltados si la base se instaló antes de esta función. */
function asegurar_resaltados(): void {
    static $hecho = false;
    if ($hecho) return;
    $hecho = true;
    db()->exec("CREATE TABLE IF NOT EXISTS resaltados (
  usuario_id INT UNSIGNED NOT NULL,
  libro VARCHAR(40) NOT NULL,
  capitulo SMALLINT UNSIGNED NOT NULL,
  versiculo SMALLINT UNSIGNED NOT NULL,
  color ENUM('amarillo','azul','verde','rosa','morado','naranja') NOT NULL DEFAULT 'amarillo',
  creado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (usuario_id, libro, capitulo, versiculo),
  KEY ix_resaltados_fecha (usuario_id, actualizado),
  CONSTRAINT fk_res_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    // Bases creadas con 4 colores: agregar los nuevos
    $tipo = (string)(db()->query("SHOW COLUMNS FROM resaltados LIKE 'color'")->fetch()['Type'] ?? '');
    if ($tipo && strpos($tipo, 'naranja') === false) {
        db()->exec("ALTER TABLE resaltados MODIFY color ENUM('amarillo','azul','verde','rosa','morado','naranja') NOT NULL DEFAULT 'amarillo'");
    }
}
