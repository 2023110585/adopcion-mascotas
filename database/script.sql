-- Plataforma de Adopción de Mascotas · script de base de datos (MySQL / MariaDB)
-- Equivalente a las migraciones de Laravel. Uso: importar en una base vacía,
--   CREATE DATABASE adopcion_mascotas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
--   USE adopcion_mascotas;
-- Las contraseñas están cifradas con bcrypt (datos de PRUEBA: ver README.md).

SET NAMES utf8mb4;

CREATE TABLE users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  email_verified_at TIMESTAMP NULL,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'adoptante',
  telefono VARCHAR(9) NULL,
  direccion VARCHAR(255) NULL,
  remember_token VARCHAR(100) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY users_email_unique (email)
) ENGINE=InnoDB;

CREATE TABLE password_reset_tokens (
  email VARCHAR(255) NOT NULL,
  token VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NULL,
  PRIMARY KEY (email)
) ENGINE=InnoDB;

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
) ENGINE=InnoDB;

CREATE TABLE mascotas (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(100) NOT NULL,
  especie VARCHAR(20) NOT NULL,
  raza VARCHAR(100) NOT NULL,
  edad_meses SMALLINT UNSIGNED NOT NULL,
  sexo VARCHAR(10) NOT NULL,
  tamano VARCHAR(20) NOT NULL DEFAULT 'Mediano',
  estado VARCHAR(20) NOT NULL DEFAULT 'Disponible',
  descripcion TEXT NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

CREATE TABLE solicitudes (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  mascota_id BIGINT UNSIGNED NOT NULL,
  telefono VARCHAR(9) NOT NULL,
  direccion VARCHAR(255) NOT NULL,
  vivienda VARCHAR(20) NOT NULL,
  experiencia VARCHAR(2) NOT NULL,
  motivo TEXT NOT NULL,
  estado VARCHAR(20) NOT NULL DEFAULT 'Pendiente',
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY solicitudes_user_id_mascota_id_unique (user_id, mascota_id),
  CONSTRAINT solicitudes_user_id_foreign FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT solicitudes_mascota_id_foreign FOREIGN KEY (mascota_id) REFERENCES mascotas (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE entrevistas (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  solicitud_id BIGINT UNSIGNED NOT NULL,
  fecha DATE NOT NULL,
  hora VARCHAR(5) NOT NULL,
  tipo VARCHAR(30) NOT NULL,
  observaciones TEXT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY entrevistas_solicitud_id_unique (solicitud_id),
  CONSTRAINT entrevistas_solicitud_id_foreign FOREIGN KEY (solicitud_id) REFERENCES solicitudes (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Datos de PRUEBA
INSERT INTO users (name, email, password, role, created_at, updated_at) VALUES
('Administrador Refugio', 'admin@adopcion.test', '$2y$10$fXBNDeJttF4bRqIh5wedKuVuH7YKXPilPuQju8Bl8eivd6NLUymwG', 'admin', NOW(), NOW()),
('Ana Adoptante', 'adoptante@adopcion.test', '$2y$10$2sg2kEdZVApNCY4BZTSwPuWtUQDZ31SEZsNnnVJ53DebP2u0WBE7q', 'adoptante', NOW(), NOW());

INSERT INTO mascotas (nombre, especie, raza, edad_meses, sexo, tamano, estado, descripcion, created_at, updated_at) VALUES
('Firulais', 'Perro', 'Mestizo', 24, 'Macho', 'Mediano', 'Disponible', 'Juguetón y sociable. Se lleva bien con niños y otros perros.', NOW(), NOW()),
('Misu', 'Gato', 'Siamés', 12, 'Hembra', 'Pequeño', 'Disponible', 'Tranquila y cariñosa. Ideal para departamento.', NOW(), NOW()),
('Rocky', 'Perro', 'Labrador', 48, 'Macho', 'Grande', 'Disponible', 'Muy activo, necesita paseos diarios.', NOW(), NOW()),
('Nube', 'Gato', 'Angora', 36, 'Hembra', 'Pequeño', 'Disponible', 'Pelaje largo y suave.', NOW(), NOW()),
('Luna', 'Gato', 'Común europeo', 6, 'Hembra', 'Pequeño', 'Adoptada', 'Gatita curiosa, ya encontró hogar.', NOW(), NOW()),
('Toby', 'Perro', 'Beagle', 18, 'Macho', 'Mediano', 'Disponible', 'Curioso y enérgico.', NOW(), NOW()),
('Canela', 'Perro', 'Cocker Spaniel', 60, 'Hembra', 'Mediano', 'Disponible', 'Dulce y tranquila.', NOW(), NOW()),
('Simba', 'Gato', 'Mestizo', 9, 'Macho', 'Pequeño', 'Disponible', 'Cachorro travieso.', NOW(), NOW()),
('Bruno', 'Perro', 'Pastor alemán', 72, 'Macho', 'Grande', 'En proceso', 'Leal y protector.', NOW(), NOW()),
('Pelusa', 'Otro', 'Conejo enano', 14, 'Hembra', 'Pequeño', 'Disponible', 'Conejita dócil.', NOW(), NOW());
