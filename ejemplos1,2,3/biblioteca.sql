create database biblioteca;
create user biblioteca identified by 'biblioteca';
use biblioteca;
grant all on biblioteca.* to biblioteca;
--
CREATE TABLE libros (
  ISBN VARCHAR(8)primary key,
  titulo varchar(255),
  autor varchar(50),
  tematica varchar (11),
  fecha date,
  n_paginas INT(5),
  posicion varchar(255),
  ejemplar int(5),
  prestado Bit

) engine =innodb;


CREATE TABLE ordenacion (
  posicion VARCHAR(8)primary key,
 planta int(3),
 seccion int(3),
 estanteria int(3),
 descripcion varchar(255)
) engine =innodb;

USE biblioteca;

-- Insertar ubicaciones
USE biblioteca;

INSERT INTO ordenacion (posicion, planta, seccion, estanteria, descripcion) VALUES
('P1S1E1', 1, 1, 1, 'Libros de ciencias situados en la planta 1 - Estantería 1'),
('P1S1E2', 1, 1, 2, 'Libros de ciencias situados en la planta 1 - Estantería 2'),
('P1S2E1', 1, 2, 1, 'Libros de humanidades situados en la planta 1 - Estantería 1'),
('P1S2E2', 1, 2, 2, 'Libros de humanidades situados en la planta 1 - Estantería 2'),
('P1S3E1', 1, 3, 1, 'Libros de ocio situados en la planta 1 - Estantería 1'),
('P1S3E2', 1, 3, 2, 'Libros de ocio situados en la planta 1 - Estantería 2');

INSERT INTO libros (ISBN, titulo, autor, tematica, fecha, n_paginas, posicion, ejemplar, prestado) VALUES
('1234567-9', 'Informática aplicada', 'Eva Muela', 'Ciencias', '2009-02-05', 125, 'P1S1E1', 1, 1),
('2568796-3', 'Cocina Artesana', 'Justa Vega', 'Ocio', '2009-01-01', 450, 'P1S3E1', 1, 1),
('2689537-7', 'Política Social', 'Pedro Crespo', 'Humanidades', '2009-02-19', 400, 'P1S2E1', 1, 1),
('5689726-9', 'Office 2007', 'Eva Muela', 'Ciencias', '2009-01-14', 350, 'P1S1E2', 2, 0),
('5689741-7', 'Las sociedades Modernas', 'Pedro Crespo', 'Humanidades', '2009-07-11', 150, 'P1S2E2', 2, 0),
('5896325-3', 'El arte de la cocina', 'Justa Vega', NULL, '2009-02-28', 120, 'P1S3E1', 1, 1),
('5896347-7', 'Políticas de Género', 'Pedro Crespo', 'Humanidades', '2009-04-25', 210, 'P1S2E2', 2, 0),
('6975412-9', 'Alfabetización informática', 'Eva Muela', 'Ciencias', '2009-02-03', 95, 'P1S1E1', 1, 1),
('8956876-9', 'Diseño gráfico', 'Eva Muela', 'Ciencias', '2009-03-13', 225, 'P1S1E2', 2, 0);