<?php
include __DIR__ . '/../config/db.php'; // ruta correcta

function crear_usuario($nombre, $cedula, $fecha, $sexo, $tipo){
    global $conn;
    $cedula = mysqli_real_escape_string($conn, $cedula);

    $res = mysqli_query($conn, "SELECT * FROM usuarios WHERE cedula='$cedula'");
    if(mysqli_num_rows($res) > 0) return false;

    $nombre = mysqli_real_escape_string($conn, $nombre);
    $fecha  = mysqli_real_escape_string($conn, $fecha);
    $sexo   = mysqli_real_escape_string($conn, $sexo);
    $tipo   = mysqli_real_escape_string($conn, $tipo);

    $sql = "INSERT INTO usuarios (nombre, cedula, fecha_nacimiento, sexo, tipo_usuario, activo)
            VALUES ('$nombre','$cedula','$fecha','$sexo','$tipo',0)";
    return mysqli_query($conn, $sql);
}

function listar_usuarios_inactivos(){
    global $conn;
    $sql = "SELECT * FROM usuarios WHERE activo=0";
    return mysqli_query($conn, $sql);
}

function activar_usuario($id){
    global $conn;
    $id = intval($id);
    $sql = "UPDATE usuarios SET activo=1 WHERE id=$id";
    return mysqli_query($conn, $sql);
}

function listar_usuarios(){
    global $conn;
    $sql = "SELECT * FROM usuarios";
    return mysqli_query($conn, $sql);
}

function buscar_usuario_cedula($cedula){
    global $conn;
    $cedula = mysqli_real_escape_string($conn, $cedula);
    $res = mysqli_query($conn, "SELECT * FROM usuarios WHERE cedula='$cedula'");
    return mysqli_fetch_assoc($res);
}


function listar_usuarios_con_prestamos($cedula = null){
    global $conn;

    $sql = "SELECT u.id, u.nombre, u.cedula, u.tipo_usuario, 
                   COUNT(p.id) AS prestamos
            FROM usuarios u
            LEFT JOIN prestamos p 
              ON u.id = p.usuario_id 
             AND p.fecha_devolucion IS NULL
            WHERE 1";

    if ($cedula) {
        $cedula = mysqli_real_escape_string($conn, $cedula);
        $sql .= " AND u.cedula LIKE '%$cedula%'";
    }

    $sql .= " GROUP BY u.id";

    return mysqli_query($conn, $sql);
}


function actualizar_usuario($id, $nombre, $fecha, $sexo, $tipo){
    global $conn;

    $nombre = mysqli_real_escape_string($conn, $nombre);
    $fecha  = mysqli_real_escape_string($conn, $fecha);
    $sexo   = mysqli_real_escape_string($conn, $sexo);
    $tipo   = mysqli_real_escape_string($conn, $tipo);

    $sql = "UPDATE usuarios SET 
                nombre='$nombre',
                fecha_nacimiento='$fecha',
                sexo='$sexo',
                tipo_usuario='$tipo'
            WHERE id=$id";

    return mysqli_query($conn, $sql);
}


?>