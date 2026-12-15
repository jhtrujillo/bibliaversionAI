-- BibliaversionAI · esquema MySQL (MySQL 5.7+ / 8, MariaDB 10.4+)
-- Se puede importar en phpMyAdmin o ejecutar con install.php

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  email VARCHAR(190) NOT NULL,
  nombre VARCHAR(60) NOT NULL DEFAULT '',
  avatar VARCHAR(30) NOT NULL DEFAULT 'semilla',
  rol ENUM('lector','moderador','admin') NOT NULL DEFAULT 'lector',
  estado ENUM('activo','bloqueado') NOT NULL DEFAULT 'activo',
  google_sub VARCHAR(64) NULL,
  clave_hash VARCHAR(255) NULL,
  comentarios_aprobados INT UNSIGNED NOT NULL DEFAULT 0,
  acepto_datos_en DATETIME NULL,
  creado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ultimo_acceso DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuarios_email (email),
  UNIQUE KEY uq_usuarios_google (google_sub)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Enlaces de acceso de un solo uso enviados al correo (se guarda solo el hash)
CREATE TABLE IF NOT EXISTS accesos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  email VARCHAR(190) NOT NULL,
  token_hash CHAR(64) NOT NULL,
  expira DATETIME NOT NULL,
  usado_en DATETIME NULL,
  ip VARCHAR(45) NULL,
  creado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_accesos_token (token_hash),
  KEY ix_accesos_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS preferencias (
  usuario_id INT UNSIGNED NOT NULL,
  tamano TINYINT UNSIGNED NOT NULL DEFAULT 18,
  tema ENUM('claro','sepia','oscuro') NOT NULL DEFAULT 'sepia',
  animaciones TINYINT(1) NOT NULL DEFAULT 1,
  actualizado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (usuario_id),
  CONSTRAINT fk_pref_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS progreso (
  usuario_id INT UNSIGNED NOT NULL,
  libro VARCHAR(40) NOT NULL,
  capitulo SMALLINT UNSIGNED NOT NULL,
  leido_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (usuario_id, libro, capitulo),
  KEY ix_progreso_fecha (usuario_id, leido_en),
  CONSTRAINT fk_prog_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Notas privadas (solo las ve su autor)
CREATE TABLE IF NOT EXISTS notas (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id INT UNSIGNED NOT NULL,
  libro VARCHAR(40) NOT NULL,
  capitulo SMALLINT UNSIGNED NOT NULL,
  versiculo SMALLINT UNSIGNED NULL,
  texto MEDIUMTEXT NOT NULL,
  creado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY ix_notas_usuario (usuario_id, libro, capitulo),
  CONSTRAINT fk_notas_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Versículos resaltados (solo los ve su autor)
CREATE TABLE IF NOT EXISTS resaltados (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Respuestas del reto del día ("tres gracias")
CREATE TABLE IF NOT EXISTS gracias (
  usuario_id INT UNSIGNED NOT NULL,
  libro VARCHAR(40) NOT NULL,
  capitulo SMALLINT UNSIGNED NOT NULL,
  posicion TINYINT UNSIGNED NOT NULL,
  texto VARCHAR(280) NOT NULL,
  actualizado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (usuario_id, libro, capitulo, posicion),
  CONSTRAINT fk_gracias_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS quiz_resultados (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id INT UNSIGNED NOT NULL,
  libro VARCHAR(40) NOT NULL,
  capitulo SMALLINT UNSIGNED NOT NULL,
  respuestas VARCHAR(255) NOT NULL,
  puntaje TINYINT UNSIGNED NOT NULL,
  total TINYINT UNSIGNED NOT NULL,
  creado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY ix_quiz_usuario (usuario_id, libro, capitulo),
  CONSTRAINT fk_quiz_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Comentarios públicos (pasan por moderación)
CREATE TABLE IF NOT EXISTS comentarios (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id INT UNSIGNED NOT NULL,
  libro VARCHAR(40) NOT NULL,
  capitulo SMALLINT UNSIGNED NOT NULL,
  versiculo SMALLINT UNSIGNED NULL,
  padre_id INT UNSIGNED NULL,
  texto MEDIUMTEXT NOT NULL,
  estado ENUM('pendiente','publicado','oculto') NOT NULL DEFAULT 'pendiente',
  motivo_revision VARCHAR(120) NULL,
  reportes_count INT UNSIGNED NOT NULL DEFAULT 0,
  editado DATETIME NULL,
  creado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY ix_com_capitulo (libro, capitulo, estado, creado),
  KEY ix_com_estado (estado, creado),
  KEY ix_com_usuario (usuario_id),
  CONSTRAINT fk_com_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  CONSTRAINT fk_com_padre FOREIGN KEY (padre_id) REFERENCES comentarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reacciones (
  comentario_id INT UNSIGNED NOT NULL,
  usuario_id INT UNSIGNED NOT NULL,
  tipo ENUM('meayudo','amen') NOT NULL,
  creado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (comentario_id, usuario_id, tipo),
  CONSTRAINT fk_reac_com FOREIGN KEY (comentario_id) REFERENCES comentarios(id) ON DELETE CASCADE,
  CONSTRAINT fk_reac_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reportes (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  comentario_id INT UNSIGNED NOT NULL,
  usuario_id INT UNSIGNED NOT NULL,
  motivo VARCHAR(40) NOT NULL,
  creado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_reporte (comentario_id, usuario_id),
  CONSTRAINT fk_rep_com FOREIGN KEY (comentario_id) REFERENCES comentarios(id) ON DELETE CASCADE,
  CONSTRAINT fk_rep_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS moderacion_log (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  moderador_id INT UNSIGNED NULL,
  comentario_id INT UNSIGNED NULL,
  usuario_afectado INT UNSIGNED NULL,
  accion VARCHAR(30) NOT NULL,
  detalle VARCHAR(255) NULL,
  creado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY ix_modlog_fecha (creado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Límite de peticiones (comentarios, envíos de correo)
CREATE TABLE IF NOT EXISTS limites (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  clave VARCHAR(120) NOT NULL,
  creado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY ix_limites (clave, creado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dispositivos recordados (cookie de 1 año; se guarda solo el hash del validador)
CREATE TABLE IF NOT EXISTS dispositivos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id INT UNSIGNED NOT NULL,
  selector CHAR(24) NOT NULL,
  validador_hash CHAR(64) NOT NULL,
  expira DATETIME NOT NULL,
  creado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  usado DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_dispositivos_selector (selector),
  KEY ix_dispositivos_usuario (usuario_id),
  CONSTRAINT fk_disp_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Árboles genealógicos personalizados (solo los ve su autor)
CREATE TABLE IF NOT EXISTS arboles_usuario (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id INT UNSIGNED NOT NULL,
  personaje_id VARCHAR(60) NOT NULL,
  nombre VARCHAR(100) NOT NULL DEFAULT '',
  estado MEDIUMTEXT NOT NULL,
  actualizado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY ix_arb_usuario (usuario_id, actualizado),
  CONSTRAINT fk_arb_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
