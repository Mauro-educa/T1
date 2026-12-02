
create database if not exists proyectos_alumnos;
create user alumno identified by 'alumno';
use proyectos_alumnos;
grant all on alumno.* to alumno;








create table alumnos(
id_alumno int auto_increment primary key,
dni VARCHAR(10),
nombre VARCHAR(50),
apellido1 VARCHAR(50),
apellido2 VARCHAR(50),
email VARCHAR(50),
telefono int (12),
ciclo VARCHAR(50)
);ENGINE=InnoDB;

-- 


