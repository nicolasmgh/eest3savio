-- Script Maestro para EEST N°3 Savio
-- Generado por EL GOAT para arreglar inconsistencias
-- Ejecutar en una base de datos vacía llamada 'eest3savio'

SET FOREIGN_KEY_CHECKS=0;

-- --------------------------------------------------------
-- 1. Tablas Base (Catálogos)
-- --------------------------------------------------------

-- Tabla: tiposcuenta
DROP TABLE IF EXISTS `tiposcuenta`;
CREATE TABLE `tiposcuenta` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `tipoCuenta` VARCHAR(25) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tiposcuenta` (`id`, `tipoCuenta`) VALUES (1, 'Administrador'), (2, 'Usuario');

-- Tabla: categorias
DROP TABLE IF EXISTS `categorias`;
CREATE TABLE `categorias` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `categoria` VARCHAR(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `categorias` (`id`, `categoria`) VALUES (1, 'Interés General'), (2, 'Escuela'), (3, 'Técnica'), (4, 'Anuncios');

-- Tabla: cursos
DROP TABLE IF EXISTS `cursos`;
CREATE TABLE `cursos` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `anio` INT NOT NULL,
  `division` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `cursos` (`id`, `anio`, `division`) VALUES (1, 1, 1), (2, 7, 1);

-- --------------------------------------------------------
-- 2. Tablas Principales
-- --------------------------------------------------------

-- Tabla: usuarios
DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE `usuarios` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(30) NOT NULL,
  `apellido` VARCHAR(30) NOT NULL,
  `correo` VARCHAR(60) NOT NULL,
  `password` VARCHAR(40) NOT NULL,
  `legajo` VARCHAR(10) DEFAULT NULL,
  `idCurso` INT DEFAULT NULL,
  `idTipoCuenta` INT NOT NULL,
  `fechaAlta` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_usuarios_tiposcuenta` (`idTipoCuenta`),
  KEY `fk_usuarios_cursos` (`idCurso`),
  CONSTRAINT `fk_usuarios_cursos` FOREIGN KEY (`idCurso`) REFERENCES `cursos` (`id`),
  CONSTRAINT `fk_usuarios_tiposcuenta` FOREIGN KEY (`idTipoCuenta`) REFERENCES `tiposcuenta` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertar un usuario admin de prueba (password: 1234, asumiendo hash o texto plano según código viejo)
INSERT INTO `usuarios` (`id`, `nombre`, `apellido`, `correo`, `password`, `idTipoCuenta`, `fechaAlta`) 
VALUES (16, 'Admin', 'Sistema', 'admin@eest3savio.edu.ar', '1234', 1, NOW());

-- Tabla: noticias
DROP TABLE IF EXISTS `noticias`;
CREATE TABLE `noticias` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `titulo` VARCHAR(100) DEFAULT NULL,
  `idCategoria` INT NOT NULL,
  `portada` VARCHAR(100) NOT NULL,
  `contenido` LONGTEXT,
  `fecha` VARCHAR(30) NOT NULL,
  `hora` VARCHAR(15) NOT NULL,
  `idAutor` INT DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_noticias_categorias` (`idCategoria`),
  KEY `fk_noticias_usuarios` (`idAutor`),
  CONSTRAINT `fk_noticias_categorias` FOREIGN KEY (`idCategoria`) REFERENCES `categorias` (`id`),
  CONSTRAINT `fk_noticias_usuarios` FOREIGN KEY (`idAutor`) REFERENCES `usuarios` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertar noticias recuperadas (adaptadas con idCategoria y idAutor)
INSERT INTO `noticias` (`id`, `titulo`, `idCategoria`, `portada`, `contenido`, `fecha`, `hora`, `idAutor`) VALUES 
(8, '¡20 tipografías para web que deberías descargar!', 1, '1685835930_fonts-12.avif', '<p>Contenido de prueba recuperado...</p>', '2023-06-03', '20:45:30', 16),
(9, 'Noticia de Prueba 2', 2, '1685847039_fonts-12.avif', '<p>Más contenido...</p>', '2023-06-03', '23:50:39', 16);

-- Tabla: eventos
DROP TABLE IF EXISTS `eventos`;
CREATE TABLE `eventos` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `titulo` VARCHAR(60) NOT NULL,
  `fecha` VARCHAR(30) NOT NULL,
  `portada` VARCHAR(1000) NOT NULL,
  `contenido` VARCHAR(15000) NOT NULL,
  `idAutor` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_eventos_usuarios` (`idAutor`),
  CONSTRAINT `fk_eventos_usuarios` FOREIGN KEY (`idAutor`) REFERENCES `usuarios` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertar eventos recuperados (si había)
-- (Dejo vacío por ahora si no es crítico, o puedo rescatar del otro sql si querés)

SET FOREIGN_KEY_CHECKS=1;
