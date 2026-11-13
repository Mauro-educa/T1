create database alumnosDB;
create user alumnosDB identified by 'usuario';
use alumnosDB;
grant all on alumnosDB.* to alumnosDB;
--
CREATE TABLE alumno (
  nombre VARCHAR(75) not null,
  apellido1 VARCHAR(75)not null,
  apellido2 VARCHAR(75),
  dni CHAR(9) primary key
) engine =innodb;
--

--
CREATE TABLE modulo (
  nombre VARCHAR(75)not null,
  nHoras int not null,
  cod  int primary key auto_increment
) engine=innodb;
--

create table cursa (
cod int not null,
foreign key (cod) references modulo (cod),
index (cod),
dni char(9) not null,
index (dni),
foreign key (dni) references alumno (dni),
primary key (cod,dni)
)engine=innodb;


INSERT INTO alumno (nombre, apellido1, apellido2, dni) VALUES
('Carlos', 'García', 'López', '12345678A'),
('María', 'Fernández', 'Pérez', '23456789B'),
('Juan', 'Martínez', 'Sánchez', '34567890C'),
('Laura', 'González', 'Ruiz', '45678901D'),
('Pedro', 'Rodríguez', 'Díaz', '56789012E');


INSERT INTO modulo (nombre, nHoras) VALUES
('Programación', 256),
('Bases de Datos', 192),
('Lenguajes de Marcas', 128),
('Entornos de Desarrollo', 96),
('Sistemas Informáticos', 192);


INSERT INTO cursa (cod, dni) VALUES
(1, '12345678A'),
(2, '23456789B'),
(3, '34567890C'),
(4, '45678901D'),
(5, '56789012E');

-- SELECT 
--     a.dni,
--     a.nombre,
--     a.apellido1,
--     a.apellido2,
--     m.cod,
--     m.nombre
-- FROM alumno a
-- JOIN cursa c ON c.dni = a.dni
-- JOIN modulo m ON m.cod = c.cod;