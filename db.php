<?php
$conexion = new mysqli("localhost", "root", "", "apafa");

if ($conexion->connect_error) {
    die("Error de conexión");
}
?>
