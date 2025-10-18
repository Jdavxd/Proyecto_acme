CREATE DATABASE IF NOT EXISTS db_acme
DEFAULT CHARACTER SET utf8
DEFAULT COLLATE utf8_general_ci;


USE db_acme;

CREATE TABLE tbl_propietario (
    id_propietario INT AUTO_INCREMENT PRIMARY KEY,
    numero_cedula INT NOT NULL UNIQUE,
    primer_nombre VARCHAR(50) NOT NULL,
    segundo_nombre VARCHAR(50),
    apellidos VARCHAR(80) NOT NULL,
    direccion VARCHAR(100),
    telefono VARCHAR(20),
    ciudad VARCHAR(50)
);

CREATE TABLE tbl_conductor (
    id_conductor INT AUTO_INCREMENT PRIMARY KEY,
    numero_cedula INT NOT NULL UNIQUE,
    primer_nombre VARCHAR(50) NOT NULL,
    segundo_nombre VARCHAR(50),
    apellidos VARCHAR(80) NOT NULL,
    direccion VARCHAR(100),
    telefono VARCHAR(20),
    ciudad VARCHAR(50)
);

CREATE TABLE tbl_marca (
    id_marca INT AUTO_INCREMENT PRIMARY KEY,
    nombre_marca VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE tbl_vehiculo (
    id_vehiculo INT AUTO_INCREMENT PRIMARY KEY,
    placa VARCHAR(10) NOT NULL UNIQUE,
    color VARCHAR(30),
    nombre_tipo VARCHAR(20) NOT NULL,
    id_marca INT NOT NULL,
    id_propietario INT NOT NULL,
    id_conductor INT NOT NULL,
    FOREIGN KEY (id_marca) REFERENCES tbl_marca(id_marca),
    FOREIGN KEY (id_propietario) REFERENCES tbl_propietario(id_propietario),
    FOREIGN KEY (id_conductor) REFERENCES tbl_conductor(id_conductor)
);