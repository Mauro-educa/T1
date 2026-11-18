create database alumnosDB;
create user alumnosDB identified by 'usuario';
use alumnosDB;
grant all on alumnosDB.* to alumnosDB;
--
CREATE TABLE editoriales (
  nombre VARCHAR(75)not null,

  cod  int primary key auto_increment
) engine=innodb;
--
CREATE TABLE libros (
  nombre VARCHAR(75) not null,
  cod int ,
  foreign key (cod) references editoriales (cod),
  index (cod),
  id int primary key auto_increment,

) engine =innodb;

create table pertenece (
cod int not null,
foreign key (cod) references editoriales (cod),
index (cod),
id int not null,
index (dni),
foreign key (id) references libros (id),
primary key (cod,id)
)engine=innodb;


INSERT INTO libros (nombre,cod) VALUES
('El quijote',1),
('Platero y yo',2);


INSERT INTO editoriales (nombre) VALUES
('anaya'),
('el barco de vapor', ),



INSERT INTO pertenece (cod, dni) VALUES
(1, 1),
(2, 1),
(1, 2),

