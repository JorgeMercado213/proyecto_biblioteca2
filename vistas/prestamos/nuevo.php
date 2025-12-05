<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Préstamo</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Registrar Préstamo</h1>
        <a href="../bibliotecario/dashboard.php">Volver al Dashboard</a>
    </header>

    <main>
        <form action="../../controladores/prestamoController.php" method="post">

            <label for="usuario_id">Seleccionar Usuario:</label>
            <select name="usuario_id" id="usuario_id" required>
                <option value="">Seleccione</option>
                <?php
                include "../../modelos/usuarioModel.php";
                $usuarios = listar_usuarios();
                while($u = mysqli_fetch_assoc($usuarios)):
                    if($u['activo']==1):
                ?>
                    <option value="<?= $u['id'] ?>">
                        <?= htmlspecialchars($u['nombre'])." (".$u['tipo_usuario'].")" ?>
                    </option>
                <?php endif; endwhile; ?>
            </select><br>

            <label for="ejemplar_id">Seleccionar Ejemplar:</label>
            <select name="ejemplar_id" id="ejemplar_id" required>
                <option value="">Seleccione</option>
                <?php
                include "../../modelos/libroModel.php";
                $libros = listar_libros();
                while($l = mysqli_fetch_assoc($libros)):
                ?>
                    <option value="<?= $l['id'] ?>">
                        <?= htmlspecialchars($l['nombre'])." - ".$l['codigo_ejemplar'] ?>
                    </option>
                <?php endwhile; ?>
            </select><br>

            <button type="submit" name="nuevo_prestamo">Registrar Préstamo</button>
        </form>
    </main>

</body>
</html>
