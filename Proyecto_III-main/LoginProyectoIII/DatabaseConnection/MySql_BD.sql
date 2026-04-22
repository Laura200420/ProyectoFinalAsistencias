CREATE DATABASE asistencia_personal;
USE asistencia_personal;

CREATE TABLE `asistencia_personal`.`usuarios` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `firebaseUID` VARCHAR(200) NOT NULL,
  `email` VARCHAR(300) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `firebaseUID_UNIQUE` (`firebaseUID` ASC) VISIBLE);

CREATE TABLE `asistencia_personal`.`asistencias` (
  id INT NOT NULL AUTO_INCREMENT,
  usuariosID INT NOT NULL,
  fecha DATE NOT NULL,
  hora_entrada TIME NULL,
  hora_salida TIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuario_fecha (usuariosID, fecha),
  CONSTRAINT fk_asistencias_usuarios
    FOREIGN KEY (usuariosID)
    REFERENCES asistencia_personal.usuarios (id)
    ON DELETE RESTRICT
    ON UPDATE RESTRICT
);