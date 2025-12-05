<?php
session_start();
include "../config/db.php";
include "../modelos/usuarioModel.php";

// Registrar usuario (estudiante o docente)
if (isset($_POST['registrar_usuario'])) {
    $nombre = $_POST['nombre'];
    $cedula = $_POST['cedula'];
    $fecha = $_POST['fecha'];
    $sexo = $_POST['sexo'];
    $tipo = $_POST['tipo'];

    $res = crear_usuario($nombre, $cedula, $fecha, $sexo, $tipo);

    if ($res) {
        header("Location: ../vistas/usuarios/registrar.php?msg=Usuario registrado, espere activación");
        exit;
    } else {
        echo "Error: cédula ya existe o fallo en registro";
    }
}

// Activar usuario (solo bibliotecario logueado)
if (isset($_GET['activar_id'])) {
    if (!isset($_SESSION['admin'])) die("No estás logueado");
    $id = $_GET['activar_id'];
    activar_usuario($id);
    header("Location: ../vistas/bibliotecario/dashboard.php");
    exit;
}

// Modificar usuario
if (isset($_POST['guardar_cambios'])) {

    $id = intval($_POST['id']);
    $nombre = $_POST['nombre'];
    $fecha = $_POST['fecha'];
    $sexo = $_POST['sexo'];
    $tipo 
    
    = $_POST['tipo'];

    actualizar_usuario($id, $nombre, $fecha, $sexo, $tipo);

    header("Location: ../vistas/usuarios/listar.php");
    exit;
}

?>
