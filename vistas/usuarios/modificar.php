<?php
include "../../modelos/usuarioModel.php";

if(!isset($_GET['cedula'])) die("Falta la cédula");

$cedula = $_GET['cedula'];
$usuario = buscar_usuario_cedula($cedula);

if(!$usuario) die("Usuario no encontrado");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Usuario</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<header>
    <h1>Modificar Usuario</h1>
    <a href="listar.php">Volver al dashboard</a>
</header>

<main>
<form action="../../controladores/usuarioController.php" method="post">

    <input type="hidden" name="id" value="<?= $usuario['id'] ?>">

    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?= $usuario['nombre'] ?>" required>

    <label>Fecha de nacimiento:</label>
    <input type="date" name="fecha" value="<?= $usuario['fecha_nacimiento'] ?>" required>

    <label>Sexo:</label>
    <select name="sexo" required>
        <option value="M" <?= $usuario['sexo']=='M'?'selected':'' ?>>Masculino</option>
        <option value="F" <?= $usuario['sexo']=='F'?'selected':'' ?>>Femenino</option>
    </select>

    <label>Tipo:</label>
    <select name="tipo" required>
        <option value="estudiante" <?= $usuario['tipo_usuario']=='estudiante'?'selected':'' ?>>Estudiante</option>
        <option value="docente" <?= $usuario['tipo_usuario']=='docente'?'selected':'' ?>>Docente</option>
    </select>

    <button type="submit" name="guardar_cambios">Guardar Cambios</button>

</form>
</main>

</body>
</html>
