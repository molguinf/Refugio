CREATE DATABASE IF NOT EXISTS mundomascota
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE mundomascota;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS historial_mascotas;
DROP TABLE IF EXISTS notificaciones;
DROP TABLE IF EXISTS evento_usuario;
DROP TABLE IF EXISTS eventos;
DROP TABLE IF EXISTS donaciones;
DROP TABLE IF EXISTS adopciones;
DROP TABLE IF EXISTS mascotas;
DROP TABLE IF EXISTS failed_jobs;
DROP TABLE IF EXISTS job_batches;
DROP TABLE IF EXISTS jobs;
DROP TABLE IF EXISTS cache_locks;
DROP TABLE IF EXISTS cache;
DROP TABLE IF EXISTS sessions;
DROP TABLE IF EXISTS password_reset_tokens;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS migrations;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE migrations (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  migration VARCHAR(255) NOT NULL,
  batch INT NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  rol ENUM('admin', 'empleado', 'cliente') NOT NULL DEFAULT 'cliente',
  telefono VARCHAR(255) NULL,
  direccion VARCHAR(255) NULL,
  foto VARCHAR(255) NULL,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  email_verified_at TIMESTAMP NULL,
  password VARCHAR(255) NOT NULL,
  remember_token VARCHAR(100) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY users_email_unique (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE password_reset_tokens (
  email VARCHAR(255) NOT NULL,
  token VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NULL,
  PRIMARY KEY (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sessions (
  id VARCHAR(255) NOT NULL,
  user_id BIGINT UNSIGNED NULL,
  ip_address VARCHAR(45) NULL,
  user_agent TEXT NULL,
  payload LONGTEXT NOT NULL,
  last_activity INT NOT NULL,
  PRIMARY KEY (id),
  KEY sessions_user_id_index (user_id),
  KEY sessions_last_activity_index (last_activity)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cache (
  `key` VARCHAR(255) NOT NULL,
  value MEDIUMTEXT NOT NULL,
  expiration INT NOT NULL,
  PRIMARY KEY (`key`),
  KEY cache_expiration_index (expiration)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cache_locks (
  `key` VARCHAR(255) NOT NULL,
  owner VARCHAR(255) NOT NULL,
  expiration INT NOT NULL,
  PRIMARY KEY (`key`),
  KEY cache_locks_expiration_index (expiration)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE jobs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  queue VARCHAR(255) NOT NULL,
  payload LONGTEXT NOT NULL,
  attempts TINYINT UNSIGNED NOT NULL,
  reserved_at INT UNSIGNED NULL,
  available_at INT UNSIGNED NOT NULL,
  created_at INT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  KEY jobs_queue_index (queue)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE job_batches (
  id VARCHAR(255) NOT NULL,
  name VARCHAR(255) NOT NULL,
  total_jobs INT NOT NULL,
  pending_jobs INT NOT NULL,
  failed_jobs INT NOT NULL,
  failed_job_ids LONGTEXT NOT NULL,
  options MEDIUMTEXT NULL,
  cancelled_at INT NULL,
  created_at INT NOT NULL,
  finished_at INT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE failed_jobs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  uuid VARCHAR(255) NOT NULL,
  connection TEXT NOT NULL,
  queue TEXT NOT NULL,
  payload LONGTEXT NOT NULL,
  exception LONGTEXT NOT NULL,
  failed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY failed_jobs_uuid_unique (uuid)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE mascotas (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(255) NOT NULL,
  especie ENUM('perro', 'gato', 'conejo', 'ave', 'otro') NOT NULL,
  raza VARCHAR(255) NULL,
  edad ENUM('cachorro', 'joven', 'adulto', 'senior') NOT NULL,
  tamano ENUM('pequeno', 'mediano', 'grande') NULL,
  sexo ENUM('macho', 'hembra') NOT NULL,
  descripcion TEXT NULL,
  estado ENUM('disponible', 'en_proceso', 'adoptado', 'no_disponible') NOT NULL DEFAULT 'disponible',
  foto VARCHAR(255) NULL,
  estado_salud TEXT NULL,
  vacunado TINYINT(1) NOT NULL DEFAULT 0,
  esterilizado TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE adopciones (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  mascota_id BIGINT UNSIGNED NOT NULL,
  estado ENUM('pendiente', 'aprobada', 'rechazada', 'cancelada') NOT NULL DEFAULT 'pendiente',
  motivo TEXT NULL,
  observaciones TEXT NULL,
  tiene_espacio TINYINT(1) NOT NULL DEFAULT 0,
  tiene_otros_animales TINYINT(1) NOT NULL DEFAULT 0,
  experiencia_previa TEXT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  PRIMARY KEY (id),
  KEY adopciones_user_id_foreign (user_id),
  KEY adopciones_mascota_id_foreign (mascota_id),
  CONSTRAINT adopciones_user_id_foreign FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT adopciones_mascota_id_foreign FOREIGN KEY (mascota_id) REFERENCES mascotas (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE donaciones (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NULL,
  monto DECIMAL(10,2) NOT NULL,
  tipo ENUM('monetaria', 'especie') NOT NULL DEFAULT 'monetaria',
  descripcion VARCHAR(255) NULL,
  anonima TINYINT(1) NOT NULL DEFAULT 0,
  nombre_donante VARCHAR(255) NULL,
  metodo_pago ENUM('efectivo', 'transferencia', 'tarjeta', 'otro') NOT NULL DEFAULT 'efectivo',
  comprobante VARCHAR(255) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  PRIMARY KEY (id),
  KEY donaciones_user_id_foreign (user_id),
  CONSTRAINT donaciones_user_id_foreign FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE eventos (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  titulo VARCHAR(255) NOT NULL,
  descripcion TEXT NULL,
  fecha DATE NOT NULL,
  hora TIME NULL,
  lugar VARCHAR(255) NULL,
  cupos INT NULL,
  imagen VARCHAR(255) NULL,
  estado ENUM('activo', 'cancelado', 'finalizado') NOT NULL DEFAULT 'activo',
  user_id BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  PRIMARY KEY (id),
  KEY eventos_user_id_foreign (user_id),
  CONSTRAINT eventos_user_id_foreign FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE evento_usuario (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  evento_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY evento_usuario_evento_id_user_id_unique (evento_id, user_id),
  KEY evento_usuario_user_id_foreign (user_id),
  CONSTRAINT evento_usuario_evento_id_foreign FOREIGN KEY (evento_id) REFERENCES eventos (id) ON DELETE CASCADE,
  CONSTRAINT evento_usuario_user_id_foreign FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE notificaciones (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  titulo VARCHAR(255) NOT NULL,
  mensaje TEXT NOT NULL,
  tipo ENUM('adopcion', 'donacion', 'evento', 'sistema') NOT NULL DEFAULT 'sistema',
  leida TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  PRIMARY KEY (id),
  KEY notificaciones_user_id_foreign (user_id),
  CONSTRAINT notificaciones_user_id_foreign FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE historial_mascotas (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  mascota_id BIGINT UNSIGNED NOT NULL,
  user_id BIGINT UNSIGNED NULL,
  tipo ENUM('salud', 'vacuna', 'adopcion', 'ingreso', 'otro') NOT NULL,
  titulo VARCHAR(255) NOT NULL,
  descripcion TEXT NOT NULL,
  fecha DATE NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  PRIMARY KEY (id),
  KEY historial_mascotas_mascota_id_foreign (mascota_id),
  KEY historial_mascotas_user_id_foreign (user_id),
  CONSTRAINT historial_mascotas_mascota_id_foreign FOREIGN KEY (mascota_id) REFERENCES mascotas (id) ON DELETE CASCADE,
  CONSTRAINT historial_mascotas_user_id_foreign FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO migrations (migration, batch) VALUES
('0001_01_01_000000_create_users_table', 1),
('0001_01_01_000001_create_cache_table', 1),
('0001_01_01_000002_create_jobs_table', 1),
('2026_06_06_015201_add_role_to_users_table', 2),
('2026_06_06_015202_create_mascotas_table', 2),
('2026_06_06_015203_create_adopciones_table', 2),
('2026_06_06_015204_create_donaciones_table', 2),
('2026_06_06_015205_create_eventos_table', 2),
('2026_06_06_015206_create_evento_usuario_table', 2),
('2026_06_06_015207_create_notificaciones_table', 2),
('2026_06_06_015208_create_historial_mascotas_table', 2);

INSERT INTO users (id, name, email, rol, telefono, direccion, foto, activo, email_verified_at, password, remember_token, created_at, updated_at) VALUES
(1, 'Administrador', 'admin@mundomascota.com', 'admin', NULL, NULL, NULL, 1, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', NULL, NOW(), NOW()),
(2, 'Empleado Refugio', 'empleado@mundomascota.com', 'empleado', NULL, NULL, NULL, 1, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', NULL, NOW(), NOW()),
(3, 'Cliente Demo', 'cliente@mundomascota.com', 'cliente', NULL, NULL, NULL, 1, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', NULL, NOW(), NOW());

INSERT INTO mascotas (id, nombre, especie, raza, edad, tamano, sexo, descripcion, estado, foto, estado_salud, vacunado, esterilizado, created_at, updated_at) VALUES
(1, 'Max', 'perro', 'Labrador', 'joven', 'grande', 'macho', 'Muy jugueton y carinoso, ideal para familias con ninos.', 'disponible', NULL, NULL, 1, 0, NOW(), NOW()),
(2, 'Luna', 'gato', 'Mestiza', 'adulto', 'pequeno', 'hembra', 'Tranquila e independiente, perfecta para apartamentos.', 'disponible', NULL, NULL, 1, 1, NOW(), NOW()),
(3, 'Rocky', 'perro', 'Pastor Aleman', 'adulto', 'grande', 'macho', 'Leal y protector, necesita espacio para correr.', 'disponible', NULL, NULL, 1, 1, NOW(), NOW()),
(4, 'Mia', 'gato', 'Siames', 'cachorro', 'pequeno', 'hembra', 'Muy activa y curiosa, le encanta jugar.', 'disponible', NULL, NULL, 0, 0, NOW(), NOW()),
(5, 'Toby', 'perro', 'Beagle', 'cachorro', 'mediano', 'macho', 'Energico y curioso, excelente olfato.', 'disponible', NULL, NULL, 1, 0, NOW(), NOW()),
(6, 'Coco', 'conejo', 'Holandes', 'joven', 'pequeno', 'macho', 'Docil y sociable, facil de cuidar.', 'disponible', NULL, NULL, 0, 0, NOW(), NOW());

INSERT INTO eventos (id, titulo, descripcion, fecha, hora, lugar, cupos, imagen, estado, user_id, created_at, updated_at) VALUES
(1, 'Feria de Adopciones Mensual', 'Ven a conocer a nuestros animales y encuentra a tu companero perfecto. Habra actividades para toda la familia.', DATE_ADD(CURDATE(), INTERVAL 15 DAY), '10:00:00', 'Parque Central, Av. Principal', 100, NULL, 'activo', 1, NOW(), NOW()),
(2, 'Taller de Cuidado Animal', 'Aprende sobre nutricion, salud y bienestar de tus mascotas con nuestros veterinarios.', DATE_ADD(CURDATE(), INTERVAL 7 DAY), '15:00:00', 'Refugio Mundo Mascota', 30, NULL, 'activo', 1, NOW(), NOW());
