CREATE DATABASE IF NOT EXISTS base_usuarios;

USE base_usuarios;

CREATE TABLE IF NOT EXISTS usuario (
  id          INT(11)      NOT NULL AUTO_INCREMENT,
  primer_nombre VARCHAR(100) NOT NULL,
  email       VARCHAR(100) UNIQUE NOT NULL,
  contraseña  VARCHAR(255) NOT NULL,   -- VARCHAR(255) to hold bcrypt hashes
  PRIMARY KEY (id)
);
