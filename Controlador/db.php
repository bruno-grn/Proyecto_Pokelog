<?php


$hostname = 'localhost';
$db_user  = 'root';
$db_pass  = '';
$database = 'base_usuarios';

$conn = mysqli_connect($hostname, $db_user, $db_pass);
if (!$conn) {
    die('Error de conexión MySQL: ' . mysqli_connect_error());
}

if (!mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
    die('No se pudo crear la base de datos: ' . mysqli_error($conn));
}

if (!mysqli_select_db($conn, $database)) {
    die('No se pudo seleccionar la base de datos: ' . mysqli_error($conn));
}

$sql = "CREATE TABLE IF NOT EXISTS usuario (
    id            INT(11)      NOT NULL AUTO_INCREMENT,
    primer_nombre VARCHAR(100) NOT NULL,
    email         VARCHAR(100) NOT NULL UNIQUE,
    contraseña    VARCHAR(255) NOT NULL,
    foto          VARCHAR(300) DEFAULT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (!mysqli_query($conn, $sql)) {
    die('No se pudo crear la tabla: ' . mysqli_error($conn));
}

mysqli_query($conn, "ALTER TABLE usuario ADD COLUMN IF NOT EXISTS foto VARCHAR(300) DEFAULT NULL");

?>
