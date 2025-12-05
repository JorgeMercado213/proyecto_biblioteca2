<?php
session_start();
include "../config/db.php";
include "../modelos/prestamoModel.php";

if (!isset($_SESSION['admin'])) die("No estás logueado");

// Registrar nuevo préstamo
if (isset($_POST['nuevo_prestamo'])) {
    $usuario_id = $_POST['usuario_id'];
    $ejemplar_id = $_POST['ejemplar_id'];

    $res = registrar_prestamo($usuario_id, $ejemplar_id);

    if ($res === true) {
        header("Location: ../vistas/prestamos/listar.php");
        exit;
    } else {
        echo $res; // Mensaje de error (ej. límite de libros, ejemplar no disponible)
    }
}

// Registrar devolución
if (isset($_POST['devolver_libro'])) {
    $usuario_id = $_POST['usuario_id'];
    $ejemplar_id = $_POST['ejemplar_id'];

    devolver_libro($usuario_id, $ejemplar_id);
    header("Location: ../vistas/prestamos/listar.php");
    exit;
}
?>
