
CREATE DATABASE IF NOT EXISTS `evento` 
DEFAULT CHARACTER SET utf8mb4 
COLLATE utf8mb4_general_ci;


USE `evento`;

CREATE TABLE IF NOT EXISTS `eventos` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(150) NOT NULL,
  `data_evento` DATE NOT NULL,
  `local_evento` VARCHAR(200) NOT NULL,
  `preco_ingresso` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;