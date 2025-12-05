<?php
include __DIR__ . '/../config/db.php';
global $conn;

function registrar_prestamo($usuario_id, $ejemplar_id){
    global $conn;

    // 1. verificar tipo
    $u = mysqli_fetch_assoc(mysqli_query($conn, 
        "SELECT tipo_usuario FROM usuarios WHERE id=$usuario_id"));

    $tipo = $u['tipo_usuario'];

    // 2. contar préstamos activos
    $count = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT COUNT(*) AS total FROM prestamos 
         WHERE usuario_id=$usuario_id AND fecha_devolucion IS NULL"))['total'];

    if ($tipo == 'estudiante' && $count >= 1)
        return "El estudiante ya tiene 1 libro prestado";

    if ($tipo == 'docente' && $count >= 4)
        return "El docente ya alcanzó los 4 préstamos";

    // 3. revisar ejemplares disponibles
    $isbn = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT isbn FROM libros WHERE id=$ejemplar_id"))['isbn'];

    $prestados = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT COUNT(*) AS total FROM prestamos p
         JOIN libros l ON p.ejemplar_id = l.id
         WHERE l.isbn='$isbn' AND p.fecha_devolucion IS NULL"))['total'];

    if ($prestados >= 2)
        return "No hay ejemplares disponibles (máx. 2 prestados simultáneamente)";

    // 4. registrar préstamo
    $fecha = date('Y-m-d');
    $sql = "INSERT INTO prestamos (usuario_id, ejemplar_id, fecha_prestamo)
            VALUES ($usuario_id, $ejemplar_id, '$fecha')";
    mysqli_query($conn, $sql);

    return true;
}


function devolver_libro($usuario_id, $ejemplar_id){
    global $conn;
    $usuario_id = intval($usuario_id);
    $ejemplar_id = intval($ejemplar_id);
    $fecha = date('Y-m-d');

    $sql = "UPDATE prestamos 
            SET fecha_devolucion='$fecha' 
            WHERE usuario_id=$usuario_id 
              AND ejemplar_id=$ejemplar_id 
              AND fecha_devolucion IS NULL";

    return mysqli_query($conn, $sql);
}


function listar_prestamos() {
    global $conn;
    $sql = "SELECT p.id, 
                   u.nombre AS usuario, 
                   l.nombre AS libro, 
                   l.codigo_ejemplar, 
                   p.fecha_prestamo, 
                   p.fecha_devolucion
            FROM prestamos p
            JOIN usuarios u ON p.usuario_id = u.id
            JOIN libros l ON p.ejemplar_id = l.id
            ORDER BY p.fecha_prestamo DESC";

    return mysqli_query($conn, $sql);
}


// Listar préstamos activos (sin fecha de devolución)
function listar_prestamos_activos() {
    global $conn;

    $sql = "SELECT p.id, 
                   u.nombre AS usuario, 
                   l.nombre AS libro, 
                   l.codigo_ejemplar, 
                   p.fecha_prestamo, 
                   p.fecha_devolucion,
                   u.id AS usuario_id,
                   l.id AS ejemplar_id
            FROM prestamos p
            JOIN usuarios u ON p.usuario_id = u.id
            JOIN libros l ON p.ejemplar_id = l.id
            WHERE p.fecha_devolucion IS NULL";

    return mysqli_query($conn, $sql);
}
?>
