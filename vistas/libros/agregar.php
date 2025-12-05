<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Libro</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Agregar Libro</h1>
        <a href="../bibliotecario/dashboard.php">Volver al Dashboard</a>
    </header>

    <main>
        <form action="../../controladores/libroController.php" method="post">
            <label for="nombre">Nombre del Libro:</label>
            <input type="text" name="nombre" id="nombre" required><br>

            <label for="isbn">ISBN:</label>
            <input type="text" name="isbn" id="isbn" required><br>

            <label for="codigo">Código de Ejemplar:</label>
            <input type="text" name="codigo" id="codigo" required><br>

            <label for="categoria">Categoría:</label>
            <input type="text" name="categoria" id="categoria" required><br>

            <button type="submit" name="agregar_libro">Agregar Libro</button>
        </form>
    </main>

</body>
</html>
