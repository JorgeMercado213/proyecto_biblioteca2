<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Préstamos Activos</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Préstamos Activos</h1>
        <a href="../bibliotecario/dashboard.php">Volver al Dashboard</a>
    </header>

    <main>
        <table border="1">
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Libro</th>
                    <th>Código Ejemplar</th>
                    <th>Fecha Préstamo</th>
                    <th>Fecha Devolución</th>
                </tr>
            </thead>
            <tbody>
<?php
include "../../modelos/prestamoModel.php";
$prestamos = listar_prestamos(); // Devuelve solo préstamos activos
while($p = mysqli_fetch_assoc($prestamos)):
?>
<tr>
    <td><?= htmlspecialchars($p['usuario']) ?></td>
    <td><?= htmlspecialchars($p['libro']) ?></td>
    <td><?= htmlspecialchars($p['codigo_ejemplar']) ?></td>
    <td><?= $p['fecha_prestamo'] ?></td>
    <td>
        <?= isset($p['fecha_devolucion']) && $p['fecha_devolucion'] ? $p['fecha_devolucion'] : 'No devuelto' ?>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</main>

</body>
</html>
