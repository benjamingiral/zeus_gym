<?php

require_once '../config/conexion.php';

$id_producto = intval($_POST['id_producto']);
$cantidad = intval($_POST['cantidad']);

/* Buscar producto */

$sql = "SELECT * FROM productos WHERE id_producto = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_producto);
$stmt->execute();

$resultado = $stmt->get_result();
$producto = $resultado->fetch_assoc();

/* Verificar existencia */

if(!$producto){
    die("Producto no encontrado.");
}

/* Verificar stock */

if($cantidad > $producto['stock']){
    die("Stock insuficiente.");
}

/* Calcular total */

$precio_unitario = $producto['precio'];
$total = $precio_unitario * $cantidad;

/* Guardar venta */

$sqlVenta = "INSERT INTO ventas
(
    id_producto,
    cantidad,
    precio_unitario,
    total
)
VALUES
(
    ?,?,?,?
)";

$stmtVenta = $conn->prepare($sqlVenta);

$stmtVenta->bind_param(
    "iidd",
    $id_producto,
    $cantidad,
    $precio_unitario,
    $total
);

$stmtVenta->execute();

/* Descontar stock */

$nuevoStock = $producto['stock'] - $cantidad;

$sqlStock = "UPDATE productos
             SET stock = ?
             WHERE id_producto = ?";

$stmtStock = $conn->prepare($sqlStock);

$stmtStock->bind_param(
    "ii",
    $nuevoStock,
    $id_producto
);

$stmtStock->execute();

header("Location: ventas.php?mensaje=ok");
exit();