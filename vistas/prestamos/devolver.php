<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Devolución</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Registrar Devolución</h1>
        <a href="../bibliotecario/dashboard.php">Volver al Dashboard</a>
    </header>

    <main>
        <form action="../../controladores/prestamoController.php" method="post">


            <label for="usuario_id">Seleccionar Usuario:</label>
            <select name="usuario_id" id="usuario_id" required>
                <option value="">Seleccione</option>
                <?php
                include "../../modelos/prestamoModel.php";
                $prestamos_activos = listar_prestamos_activos();

                $usuariosYaAgregados = [];

                while($p = mysqli_fetch_assoc($prestamos_activos)):
                    if (!in_array($p['usuario_id'], $usuariosYaAgregados)):
                        $usuariosYaAgregados[] = $p['usuario_id'];
                ?>
                    <option value="<?= $p['usuario_id'] ?>">
                        <?= htmlspecialchars($p['usuario']) ?>
                    </option>
                <?php 
                    endif;
                endwhile; 
                ?>
            </select><br>

            <label for="ejemplar_id">Seleccionar Ejemplar:</label>
            <select name="ejemplar_id" id="ejemplar_id" required>
                <option value="">Seleccione</option>
                <?php
                mysqli_data_seek($prestamos_activos, 0); // reiniciar puntero

                while($p = mysqli_fetch_assoc($prestamos_activos)):
                ?>
                    <option value="<?= $p['ejemplar_id'] ?>">
                        <?= htmlspecialchars($p['libro'])." - ".$p['codigo_ejemplar'] ?>
                    </option>
                <?php endwhile; ?>
            </select><br>

            <button type="submit" name="devolver_libro">Registrar Devolución</button>
        </form>
    </main>
    
</body>
</html>