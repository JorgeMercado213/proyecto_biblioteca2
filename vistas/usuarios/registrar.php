<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuarios</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Registro de Estudiantes / Profesores</h1>
        <a href="../../index.php">Volver a inicio</a>
    </header>

    <main>
        <form action="../../controladores/usuarioController.php" method="post">
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" id="nombre" required><br>

            <label for="cedula">Cédula:</label>
            <input type="text" name="cedula" id="cedula" required><br>

            <label for="fecha">Fecha de nacimiento:</label>
            <input type="date" name="fecha" id="fecha" required><br>

            <label for="sexo">Sexo:</label>
            <select name="sexo" id="sexo" required>
                <option value="">Seleccione</option>
                <option value="M">Masculino</option>
                <option value="F">Femenino</option>
            </select><br>

            <label for="tipo">Tipo:</label>
            <select name="tipo" id="tipo" required>
                <option value="">Seleccione</option>
                <option value="estudiante">Estudiante</option>
                <option value="docente">Docente</option>
            </select><br>

            <button type="submit" name="registrar_usuario">Registrar</button>
        </form>

        <?php
        if(isset($_GET['msg'])) {
            echo "<p style='color:green'>{$_GET['msg']}</p>";
        }
        ?>
    </main>

</body>
</html>
