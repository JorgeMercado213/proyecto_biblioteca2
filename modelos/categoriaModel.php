<?php
include __DIR__ . '/../config/db.php';
global $conn;

function agregar_categoria($nombre){
    global $conn;
    $nombre = mysqli_real_escape_string($conn, $nombre);

    $sql_check = "SELECT * FROM categorias WHERE nombre='$nombre'";
    $res = mysqli_query($conn, $sql_check);
    if(mysqli_num_rows($res) > 0) return false;

    $sql = "INSERT INTO categorias (nombre) VALUES ('$nombre')";
    return mysqli_query($conn, $sql);
}

function listar_categorias(){
    global $conn;
    $sql = "SELECT * FROM categorias";
    return mysqli_query($conn, $sql);
}
?>
