-- Tabla: tiposcuenta
CREATE TABLE IF NOT EXISTS `tiposcuenta` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `tipoCuenta` VARCHAR(25) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

INSERT INTO `tiposcuenta` (`id`, `tipoCuenta`) VALUES (1, 'Administrador'), (2, 'Usuario');

-- Tabla: categorias
CREATE TABLE IF NOT EXISTS `categorias` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `categoria` VARCHAR(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

INSERT INTO `categorias` (`id`, `categoria`) VALUES (1, 'General'), (2, 'Escuela'), (3, 'Tecnica');

-- Tabla: cursos
CREATE TABLE IF NOT EXISTS `cursos` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `anio` INT NOT NULL,
  `division` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

INSERT INTO `cursos` (`id`, `anio`, `division`) VALUES (1, 1, 1), (2, 7, 1);
