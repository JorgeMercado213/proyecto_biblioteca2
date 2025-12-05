<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Bibliotecario</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Login Bibliotecario</h1>
        <a href="../../index.php">Volver al inicio</a>
    </header>

    <main>
        <form action="../../controladores/bibliotecarioController.php" method="post">
            <label for="usuario">Usuario:</label>
            <input type="text" name="usuario" id="usuario" required><br>

            <label for="password">Contraseña:</label>
            <input type="password" name="password" id="password" required><br>

            <button type="submit" name="admin_login">Ingresar</button>
        </form>
    </main>
    
</body>
</html>
