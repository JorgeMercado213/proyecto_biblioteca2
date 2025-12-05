<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Categoría</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Agregar Categoría</h1>
        <a href="../bibliotecario/dashboard.php">Volver al Dashboard</a>
    </header>

    <main>
        <form action="../../controladores/categoriaController.php" method="post">
            <label for="nombre">Nombre de la Categoría:</label>
            <input type="text" name="nombre" id="nombre" required><br>

            <button type="submit" name="agregar_categoria">Agregar Categoría</button>
        </form>
    </main>

</body>
</html>
