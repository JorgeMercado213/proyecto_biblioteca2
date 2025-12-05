<?php
include __DIR__ . '/../config/db.php';
global $conn;

function agregar_libro($nombre, $isbn, $codigo, $categoria){
    global $conn;
    $nombre = mysqli_real_escape_string($conn, $nombre);
    $isbn   = mysqli_real_escape_string($conn, $isbn);
    $codigo = mysqli_real_escape_string($conn, $codigo);
    $categoria = mysqli_real_escape_string($conn, $categoria);

    $sql_check = "SELECT * FROM libros WHERE isbn='$isbn' AND codigo_ejemplar='$codigo'";
    $res = mysqli_query($conn, $sql_check);
    if(mysqli_num_rows($res) > 0) return false;

    $sql = "INSERT INTO libros (nombre, isbn, codigo_ejemplar, categoria) 
            VALUES ('$nombre','$isbn','$codigo','$categoria')";
    return mysqli_query($conn, $sql);
}

function listar_libros(){
    global $conn;
    $sql = "SELECT * FROM libros";
    return mysqli_query($conn, $sql);
}

function buscar_libro_isbn($isbn){
    global $conn;
    $isbn = mysqli_real_escape_string($conn, $isbn);
    $sql = "SELECT * FROM libros WHERE isbn='$isbn'";
    return mysqli_query($conn, $sql);
}
?>
