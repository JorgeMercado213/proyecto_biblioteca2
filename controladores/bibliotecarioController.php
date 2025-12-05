<?php
session_start();
include "../config/db.php";
include "../modelos/bibliotecarioModel.php";
include "../modelos/usuarioModel.php";

// Login bibliotecario
if (isset($_POST['admin_login'])) {
    $usuario  = $_POST['usuario'];
    $password = $_POST['password'];

    $r = admin_login($usuario, $password);
    if (mysqli_num_rows($r) > 0) {
        $_SESSION['admin'] = mysqli_fetch_assoc($r)['id'];
        header("Location: ../vistas/bibliotecario/dashboard.php");
        exit;
    } else {
        echo "Usuario o contraseña incorrecta";
    }
}

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: ../vistas/bibliotecario/login.php");
    exit;
}

// Activar usuario desde dashboard
if (isset($_GET['activar_id'])) {
    if (!isset($_SESSION['admin'])) die("No estás logueado");
    activar_usuario($_GET['activar_id']);
    header("Location: ../vistas/bibliotecario/dashboard.php");
    exit;
}
?>
