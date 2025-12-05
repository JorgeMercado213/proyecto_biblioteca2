<?php
session_start();
include "../config/db.php";
include "../modelos/categoriaModel.php";

if (!isset($_SESSION['admin'])) die("No estás logueado");

// Agregar categoría
if (isset($_POST['agregar_categoria'])) {
    $nombre = $_POST['nombre'];
    $res = agregar_categoria($nombre);

    if ($res) {
        header("Location: ../vistas/categorias/listar.php");
        exit;
    } else {
        echo "Error al crear categoría (posible duplicado)";
    }
}
?>
