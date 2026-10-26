-- Crear base de datos si no existe
CREATE DATABASE IF NOT EXISTS `auxilio_nfc` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `auxilio_nfc`;

-- 1. Tabla de Cuidadores / Tutores
CREATE TABLE IF NOT EXISTS `tutores` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(120) NOT NULL,
  `correo` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `telefono` VARCHAR(20) NOT NULL,
  `creado_en` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Tabla de Pacientes y Pulseras NFC
CREATE TABLE IF NOT EXISTS `pacientes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `id_pulsera` VARCHAR(50) NOT NULL UNIQUE,
  `tutor_id` INT NOT NULL,
  `nombre` VARCHAR(120) NOT NULL,
  `edad` INT NOT NULL,
  `tipo_sangre` VARCHAR(10) NOT NULL,
  `foto` VARCHAR(255) DEFAULT 'https://ui-avatars.com/api/?name=Paciente&background=00b4d8&color=060d17&size=150',
  `condicion` TEXT NOT NULL,
  `alergias` TEXT NOT NULL,
  `medicamentos` TEXT NOT NULL,
  `indicaciones` TEXT NOT NULL,
  `actualizado_en` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`tutor_id`) REFERENCES `tutores`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Datos de prueba por defecto (Demo) con actualización de valores si ya existen
INSERT INTO `tutores` (`id`, `nombre`, `correo`, `password`, `telefono`) VALUES
(1, 'María Pérez Martínez', 'tutor@ejemplo.com', '123456', '+524813310661')
ON DUPLICATE KEY UPDATE 
  `nombre` = VALUES(`nombre`),
  `telefono` = VALUES(`telefono`);

INSERT INTO `pacientes` (`id_pulsera`, `tutor_id`, `nombre`, `edad`, `tipo_sangre`, `condicion`, `alergias`, `medicamentos`, `indicaciones`) VALUES
('NFC-98231', 1, 'Don Juan Pérez Martínez', 60, 'O+', 'Alzheimer Leve / Hipertensión Arterial', 'Penicilina, Sulfamidas', 'Donepezilo 10mg (Por las mañanas), Losartán 50mg (Por las noches)', 'Si se encuentra desorientado o asustado, háblele con voz pausada por su nombre, manténgalo en la sombra y contacte a su familiar inmediatamente.')
ON DUPLICATE KEY UPDATE 
  `nombre` = VALUES(`nombre`),
  `edad` = VALUES(`edad`),
  `tipo_sangre` = VALUES(`tipo_sangre`),
  `condicion` = VALUES(`condicion`),
  `alergias` = VALUES(`alergias`),
  `medicamentos` = VALUES(`medicamentos`),
  `indicaciones` = VALUES(`indicaciones`);