<?php
$servidor = "localhost:3306";
$usuario = "root";
$password = "root";
$base_datos = "edwinlopez";
 
// Crear conexión
$conn = new mysqli($servidor, $usuario, $password, $base_datos);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

?>