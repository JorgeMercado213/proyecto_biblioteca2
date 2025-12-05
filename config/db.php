<?php
// Datos de conexión
$host = "localhost";
$user = "root";       
$pass = "";           
$dbname = "biblioteca_universidad"; 

// Crear conexión
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Revisar conexión
if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Opcional: establecer codificación
mysqli_set_charset($conn, "utf8");
?>