<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios Inactivos</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Usuarios Inactivos</h1>
        <a href="../../index.php">Volver al inicio</a>
    </header>

    <main>
        <table border="1">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Cédula</th>
                    <th>Tipo</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
            <?php
            include "../../modelos/usuarioModel.php";
            $usuarios = listar_usuarios_inactivos();
            while($u = mysqli_fetch_assoc($usuarios)):
            ?>
                <tr>
                    <td><?= htmlspecialchars($u['nombre']) ?></td>
                    <td><?= htmlspecialchars($u['cedula']) ?></td>
                    <td><?= htmlspecialchars($u['tipo_usuario']) ?></td>
                    <td>Inactivo</td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </main>

</body>
</html>
