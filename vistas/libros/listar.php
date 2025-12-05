<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Libros</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Lista de Libros</h1>
        <a href="../bibliotecario/dashboard.php">Volver al Dashboard</a>
    </header>

    <main>
        <table border="1">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>ISBN</th>
                    <th>Código Ejemplar</th>
                    <th>Categoría</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include "../../modelos/libroModel.php";
                $libros = listar_libros();
                while($l = mysqli_fetch_assoc($libros)):
                ?>
                <tr>
                    <td><?= htmlspecialchars($l['nombre']) ?></td>
                    <td><?= htmlspecialchars($l['isbn']) ?></td>
                    <td><?= htmlspecialchars($l['codigo_ejemplar']) ?></td>
                    <td><?= htmlspecialchars($l['categoria']) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>

</body>
</html>
