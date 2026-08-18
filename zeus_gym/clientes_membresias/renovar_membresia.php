<?php
require_once '../config/conexion.php';

if(!isset($_GET['id'])){
    header("Location: clientes_membresias.php");
    exit();
}

$id = intval($_GET['id']);

/* Obtener la membresía actual */

$sql = "SELECT cm.*, m.duracion
        FROM clientes_membresias cm
        INNER JOIN membresias m
            ON cm.id_membresia = m.id_membresia
        WHERE cm.id_cliente_membresia = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows == 0){
    die("Registro no encontrado.");
}

$fila = $resultado->fetch_assoc();

/* Calcular nueva fecha */

$fechaInicio = date("Y-m-d");

$fechaFin = date(
    "Y-m-d",
    strtotime($fechaInicio . " +" . $fila['duracion'] . " days")
);

/* Actualizar */

$sql = "UPDATE clientes_membresias
        SET
            fecha_inicio = ?,
            fecha_vencimiento = ?,
            estado = 'Activa'
        WHERE id_cliente_membresia = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ssi",
    $fechaInicio,
    $fechaFin,
    $id
);

$stmt->execute();

header("Location: clientes_membresias.php?mensaje=renovada");

exit();