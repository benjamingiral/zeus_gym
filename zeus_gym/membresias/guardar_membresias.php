<?php

require_once '../config/conexion.php';

/* ==========================
   ELIMINAR MEMBRESÍA
========================== */

if(isset($_GET['eliminar'])){

    $id = intval($_GET['eliminar']);

    $sql = "DELETE FROM membresias
            WHERE id_membresia = ?";

    $stmt = $conn->prepare($sql);

    if(!$stmt){
        die("Error SQL: " . $conn->error);
    }

    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: membresias.php?mensaje=eliminado");
    exit();
}

/* ==========================
   DATOS DEL FORMULARIO
========================== */

$id = isset($_POST['id_membresia']) ? intval($_POST['id_membresia']) : 0;

$nombre = trim($_POST['nombre']);
$descripcion = trim($_POST['descripcion']);
$duracion = intval($_POST['duracion']);
$precio = floatval($_POST['precio']);
$color = isset($_POST['color']) ? $_POST['color'] : '#d4af37';
$estado = isset($_POST['estado']) ? $_POST['estado'] : 'Activa';

/* ==========================
   VALIDACIONES
========================== */

if($nombre == ""){
    die("El nombre de la membresía es obligatorio.");
}

if($duracion <= 0){
    die("La duración debe ser mayor a cero.");
}

if($precio <= 0){
    die("El precio debe ser mayor a cero.");
}

/* ==========================
   VERIFICAR NOMBRE DUPLICADO
========================== */

if($id == 0){

    $sql = "SELECT id_membresia
            FROM membresias
            WHERE nombre = ?";

    $stmt = $conn->prepare($sql);

    if(!$stmt){
        die("Error SQL: " . $conn->error);
    }

    $stmt->bind_param("s", $nombre);

}else{

    $sql = "SELECT id_membresia
            FROM membresias
            WHERE nombre = ?
            AND id_membresia != ?";

    $stmt = $conn->prepare($sql);

    if(!$stmt){
        die("Error SQL: " . $conn->error);
    }

    $stmt->bind_param("si", $nombre, $id);
}

$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows > 0){
    die("Ya existe una membresía con ese nombre.");
}

/* ==========================
   INSERTAR O ACTUALIZAR
========================== */

if($id == 0){

    $sql = "INSERT INTO membresias
            (
                nombre,
                descripcion,
                duracion,
                precio,
                color,
                estado
            )
            VALUES
            (
                ?, ?, ?, ?, ?, ?
            )";

    $stmt = $conn->prepare($sql);

    if(!$stmt){
        die("Error SQL: " . $conn->error);
    }

    $stmt->bind_param(
        "ssidss",
        $nombre,
        $descripcion,
        $duracion,
        $precio,
        $color,
        $estado
    );

    $stmt->execute();

    header("Location: membresias.php?mensaje=agregado");

}else{

    $sql = "UPDATE membresias
            SET
                nombre = ?,
                descripcion = ?,
                duracion = ?,
                precio = ?,
                color = ?,
                estado = ?
            WHERE id_membresia = ?";

    $stmt = $conn->prepare($sql);

    if(!$stmt){
        die("Error SQL: " . $conn->error);
    }

    $stmt->bind_param(
        "ssidssi",
        $nombre,
        $descripcion,
        $duracion,
        $precio,
        $color,
        $estado,
        $id
    );

    $stmt->execute();

    header("Location: membresias.php?mensaje=actualizado");
}

exit();

?>