<?php

require_once 'config/conexion.php';

/* Eliminar */

if(isset($_GET['eliminar'])){

    $id = intval($_GET['eliminar']);

    $sql = "DELETE FROM productos WHERE id_producto=?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i",$id);

    $stmt->execute();

    header("Location: productos.php?mensaje=eliminado");
    
    exit();

}

/* Agregar o editar */

$id = $_POST['id_producto'];

$nombre = trim($_POST['nombre']);
$descripcion = trim($_POST['descripcion']);
$categoria = trim($_POST['categoria']);
$precio = $_POST['precio'];
$stock = $_POST['stock'];
/* Validaciones */

if(empty($nombre)){
    die("Error: El nombre del producto es obligatorio.");
}

if($precio <= 0){
    die("Error: El precio debe ser mayor que cero.");
}

if($stock < 0){
    die("Error: El stock no puede ser negativo.");
}

if(empty($id)){

    $sql = "INSERT INTO productos
    (
        nombre,
        descripcion,
        categoria,
        precio,
        stock
    )
    VALUES
    (
        ?,?,?,?,?
    )";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssdi",
        $nombre,
        $descripcion,
        $categoria,
        $precio,
        $stock
    );

}else{

    $sql = "UPDATE productos
            SET
            nombre=?,
            descripcion=?,
            categoria=?,
            precio=?,
            stock=?
            WHERE id_producto=?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssdii",
        $nombre,
        $descripcion,
        $categoria,
        $precio,
        $stock,
        $id
    );

}

$stmt->execute();

if(empty($id)){
    header("Location: productos.php?mensaje=agregado");
}else{
    header("Location: productos.php?mensaje=actualizado");
}

exit();
?>