<?php
$conexion = mysqli_connect("localhost", "root", "root", "colegio");

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>

