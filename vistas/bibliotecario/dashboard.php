<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Bibliotecario</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Panel del Bibliotecario</h1>
        <a href="../../controladores/bibliotecarioController.php?logout=1">Cerrar sesión</a>
    </header>

    <main>

        <h2>Gestión de Usuarios</h2>
        <ul>
            <li><a href="../usuarios/activar_usuario.php">Activar Usuarios</a></li>
            <li><a href="../usuarios/listar.php">Listar Usuarios Activos</a></li>
        </ul>

        <h2>Gestión de Libros</h2>
        <ul>
            <li><a href="../libros/agregar.php">Agregar Libro</a></li>
            <li><a href="../libros/listar.php">Listar Libros</a></li>
            <li><a href="../prestamos/buscar_isbn.php">Buscar Libro por ISBN</a></li>
        </ul>

        <h2>Gestión de Categorías</h2>
        <ul>
            <li><a href="../categorias/agregar.php">Agregar Categoría</a></li>
            <li><a href="../categorias/listar.php">Listar Categorías</a></li>
        </ul>

        <h2>Préstamos</h2>
        <ul>
            <li><a href="../prestamos/nuevo.php">Registrar Préstamo</a></li>
            <li><a href="../prestamos/devolver.php">Registrar Devolución</a></li>
            <li><a href="../prestamos/listar.php">Listar Préstamos</a></li>
        </ul>

    </main>

</body>
</html>
