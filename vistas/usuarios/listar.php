<?php
include "../../modelos/usuarioModel.php";

$cedula = $_GET['cedula'] ?? null;

$usuarios = listar_usuarios_con_prestamos($cedula);
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Usuarios</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<header>
    <h1>Usuarios Activos</h1>
    <a href="../bibliotecario/dashboard.php">Volver al dashboard</a>
</header>

<main>

<!-- 🔍 FORMULARIO DE FILTRO -->
<form method="GET">
    <input type="text" name="cedula" placeholder="Buscar por cédula"
           value="<?= htmlspecialchars($_GET['cedula'] ?? '') ?>">
    <button type="submit">Filtrar</button>
</form>

<br>

<table border="1">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Cédula</th>
            <th>Tipo</th>
            <th>Libros Prestados</th>
            <th>Modificar</th>
        </tr>
    </thead>
    <tbody>

    <?php while($u = mysqli_fetch_assoc($usuarios)): ?>
        <tr>
            <td><?= htmlspecialchars($u['nombre']) ?></td>
            <td><?= htmlspecialchars($u['cedula']) ?></td>
            <td><?= htmlspecialchars($u['tipo_usuario']) ?></td>
            <td><?= $u['prestamos'] ?></td>
            <td><a href="modificar.php?cedula=<?= $u['cedula'] ?>">Editar</a></td>
        </tr>
    <?php endwhile; ?>

    </tbody>
</table>
</main>

</body>
</html>
