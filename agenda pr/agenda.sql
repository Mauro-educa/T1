
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS agenda
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_spanish_ci;

CREATE USER IF NOT EXISTS 'agenda'@'localhost'
  IDENTIFIED BY 'agenda1234';

GRANT SELECT, INSERT, UPDATE, DELETE ON agenda.* TO 'agenda'@'localhost';

USE agenda;


DROP TABLE IF EXISTS contactos;
create table contactos(
nombre VARCHAR(50) primary key,
telefono int (12)
) ENGINE=InnoDB;

INSERT INTO contactos (nombre, telefono) VALUES
  ('Pepe ', 123456789),
  ('Mauro', 12344444);