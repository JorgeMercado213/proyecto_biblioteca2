<?php
session_start();
include "../config/db.php";
include "../modelos/libroModel.php";

if (!isset($_SESSION['admin'])) die("No estás logueado");

// Agregar libro
if (isset($_POST['agregar_libro'])) {
    $nombre   = $_POST['nombre'];
    $isbn     = $_POST['isbn'];
    $codigo   = $_POST['codigo'];
    $categoria= $_POST['categoria'];

    $res = agregar_libro($nombre, $isbn, $codigo, $categoria);

    if ($res) {
        header("Location: ../vistas/libros/listar.php");
        exit;
    } else {
        echo "Error: ya existe un libro con este ISBN y código de ejemplar";
    }
}
?>
