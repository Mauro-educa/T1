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
