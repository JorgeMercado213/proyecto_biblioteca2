<?php
include __DIR__ . '/../config/db.php';
global $conn;

function admin_login($usuario, $password){
    global $conn;
    $usuario = mysqli_real_escape_string($conn, $usuario);
    $password = mysqli_real_escape_string($conn, $password);

    $sql = "SELECT * FROM bibliotecarios WHERE usuario='$usuario' AND password='$password'";
    return mysqli_query($conn, $sql);
}
?>
