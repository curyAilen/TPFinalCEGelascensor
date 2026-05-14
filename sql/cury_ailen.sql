-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         10.4.32-MariaDB - mariadb.org binary distribution
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.10.0.7000
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para ceg_el_ascensor
CREATE DATABASE IF NOT EXISTS `ceg_el_ascensor` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `ceg_el_ascensor`;

-- Volcando estructura para tabla ceg_el_ascensor.clases
CREATE TABLE IF NOT EXISTS `clases` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `tipo` enum('Alto Rendimiento','Recreativa') DEFAULT 'Recreativa',
  `horario` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla ceg_el_ascensor.clases: ~3 rows (aproximadamente)
REPLACE INTO `clases` (`id`, `nombre`, `descripcion`, `tipo`, `horario`) VALUES
	(1, 'Entrenamiento Pro', 'Clases intensivas para competidores de alto rendimiento.', 'Alto Rendimiento', 'Lunes y Miércoles 18:00'),
	(2, 'Salto Libre', 'Diversión garantizada para todas las edades.', 'Recreativa', 'Martes y Jueves 17:00'),
	(3, 'Técnica de Acrobacia', 'Enfocado en perfeccionar giros y saltos complejos.', 'Alto Rendimiento', 'Viernes 19:00'),
	(4, 'Alto Rendimiento', 'Destinado a adultos mayores de 18 a 26 años', 'Alto Rendimiento', 'Lunes, Miercoles y Viernes 19:00 a 21:00');

-- Volcando estructura para tabla ceg_el_ascensor.usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla ceg_el_ascensor.usuarios: ~2 rows (aproximadamente)
REPLACE INTO `usuarios` (`id`, `username`, `password`) VALUES
	(1, 'admin', '$2y$10$ykCQkJ6EmZzoZZdNjZwTU.q.2/6SCTz8iGv4lFfUMhsatYIrMrIyq'),
	(2, 'ailu', '$2y$10$zhHIaO2i6JTnWhsnz5hsa.2/UPl83ahlMDeysJItb2gaBIaJ0xxYe');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
