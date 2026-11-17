-- =========================================================================
-- SCRIPT SQL ACTUALIZADO - PROYECTO TORNEOS DEPORTIVOS (HITO 3 - 75% AVANCE)
-- Base de datos: torneos_deportivos (MySQL 8.0 / Laragon)
-- =========================================================================

CREATE DATABASE IF NOT EXISTS `torneos_deportivos` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `torneos_deportivos`;

CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `tipo` ENUM('organizador', 'participante') NOT NULL DEFAULT 'participante',
    `email_verified_at` TIMESTAMP NULL,
    `password` VARCHAR(255) NOT NULL,
    `remember_token` VARCHAR(100) NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `torneos` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nombre` VARCHAR(150) NOT NULL,
    `disciplina` VARCHAR(80) NOT NULL,
    `formato` VARCHAR(80) NOT NULL,
    `cupos` INT UNSIGNED NOT NULL DEFAULT 8,
    `fecha_inicio` DATE NOT NULL,
    `estado` VARCHAR(40) NOT NULL DEFAULT 'Inscripciones Abiertas',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `equipos` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `torneo_id` BIGINT UNSIGNED NOT NULL,
    `nombre` VARCHAR(120) NOT NULL,
    `capitan` VARCHAR(120) NOT NULL,
    `email_contacto` VARCHAR(150) NOT NULL,
    `pj` INT UNSIGNED NOT NULL DEFAULT 0,
    `pg` INT UNSIGNED NOT NULL DEFAULT 0,
    `pe` INT UNSIGNED NOT NULL DEFAULT 0,
    `pp` INT UNSIGNED NOT NULL DEFAULT 0,
    `puntos` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_equipos_torneo` FOREIGN KEY (`torneo_id`) REFERENCES `torneos`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `partidos` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `torneo_id` BIGINT UNSIGNED NOT NULL,
    `equipo_local` VARCHAR(120) NOT NULL,
    `equipo_visitante` VARCHAR(120) NOT NULL,
    `fecha_hora` VARCHAR(80) NOT NULL,
    `cancha` VARCHAR(120) NOT NULL,
    `estado` VARCHAR(60) NOT NULL DEFAULT 'Programado',
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_partidos_torneo` FOREIGN KEY (`torneo_id`) REFERENCES `torneos`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO `torneos` (`id`, `nombre`, `disciplina`, `formato`, `cupos`, `fecha_inicio`, `estado`) VALUES
(1, 'Copa Relámpago Universitaria', 'Fútbol 7', 'Fase de Grupos', 16, '2026-11-20', 'En Curso'),
(2, 'Torneo Apertura eSports Valorant', 'eSports', 'Eliminación Directa', 8, '2026-11-25', 'Inscripciones Abiertas'),
(3, 'Abierto Regional de Tenis', 'Tenis', 'Llaves Singles', 12, '2026-12-01', 'Inscripciones Abiertas');

INSERT INTO `equipos` (`torneo_id`, `nombre`, `capitan`, `email_contacto`, `pj`, `pg`, `pe`, `pp`, `puntos`) VALUES
(1, 'Los Halcones FC', 'Carlos Gómez', 'halcones@torneo.com', 3, 2, 1, 0, 7),
(1, 'Atlético Sistemas', 'Marco Espinoza', 'sistemas@torneo.com', 3, 2, 0, 1, 6),
(1, 'Real Ingeniería', 'Luis Paredes', 'real.ing@torneo.com', 3, 1, 1, 1, 4),
(1, 'Deportivo Huánuco', 'Jorge Rojas', 'deportivo.hco@torneo.com', 3, 0, 0, 3, 0);

INSERT INTO `partidos` (`torneo_id`, `equipo_local`, `equipo_visitante`, `fecha_hora`, `cancha`, `estado`) VALUES
(1, 'Los Halcones FC', 'Atlético Sistemas', '20/11/2026 - 16:00', 'Cancha Sintética #1', 'Finalizado (2 - 1)'),
(1, 'Real Ingeniería', 'Deportivo Huánuco', '20/11/2026 - 17:30', 'Cancha Sintética #2', 'Finalizado (3 - 0)'),
(1, 'Atlético Sistemas', 'Real Ingeniería', '22/11/2026 - 18:00', 'Cancha Principal', 'Programado');
