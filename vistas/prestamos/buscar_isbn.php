<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Buscar Libro por ISBN</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<header>
    <h1>Buscar Libro</h1>
    <a href="../bibliotecario/dashboard.php">Volver al dashboard</a>
</header>

<main>
<form method="get">
    <label>ISBN:</label>
    <input type="text" name="isbn" required>
    <button type="submit">Buscar</button>
</form>

<?php
if(isset($_GET['isbn'])) {
    include "../../modelos/libroModel.php";
    $isbn = $_GET['isbn'];
    $res = buscar_libro_isbn($isbn);

    echo "<h2>Resultados</h2>";
    echo "<ul>";
    while($l = mysqli_fetch_assoc($res)){
        echo "<li>".$l['nombre']." - ".$l['codigo_ejemplar']."</li>";
    }
    echo "</ul>";
}
?>
</main>

</body>
</html>