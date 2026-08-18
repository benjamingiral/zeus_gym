<?php
require_once '../config/conexion.php';
/*==================================
ELIMINAR
===================================*/
if(isset($_GET['eliminar'])){
    $id = intval($_GET['eliminar']);
    $sql = "DELETE FROM clientes_membresias
            WHERE id_cliente_membresia = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i",$id);
    $stmt->execute();
    header("Location: clientes_membresias.php?mensaje=eliminado");
    exit();
}
/*==================================
DATOS DEL FORMULARIO
===================================*/
$id = isset($_POST['id_cliente_membresia'])
        ? intval($_POST['id_cliente_membresia'])
        : 0;
$idCliente = intval($_POST['id_cliente']);
$idMembresia = intval($_POST['id_membresia']);
$fechaInicio = $_POST['fecha_inicio'];
/*==================================
VALIDAR CLIENTE
===================================*/
$sql = "SELECT id_cliente
        FROM clientes
        WHERE id_cliente=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i",$idCliente);
$stmt->execute();
if($stmt->get_result()->num_rows==0){
    die("Cliente inexistente.");
}
/*==================================
OBTENER MEMBRESÍA
===================================*/
$sql = "SELECT *
        FROM membresias
        WHERE id_membresia=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i",$idMembresia);
$stmt->execute();
$resultado = $stmt->get_result();
if($resultado->num_rows==0){
    die("La membresía no existe.");
}
$membresia = $resultado->fetch_assoc();
/*==================================
CALCULAR VENCIMIENTO
===================================*/
$duracion = intval($membresia['duracion']);
$fechaVencimiento = date(
    'Y-m-d',
    strtotime($fechaInicio . " +$duracion days")
);
/*==================================
VALIDAR MEMBRESÍA ACTIVA
===================================*/
if($id==0){
    $sql = "SELECT id_cliente_membresia
            FROM clientes_membresias
            WHERE id_cliente=?
            AND estado='Activa'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i",$idCliente);
}else{
    $sql = "SELECT id_cliente_membresia
            FROM clientes_membresias
            WHERE id_cliente=?
            AND estado='Activa'
            AND id_cliente_membresia<>?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii",$idCliente,$id);
}
$stmt->execute();
if($stmt->get_result()->num_rows>0){
    die("Este cliente ya posee una membresía activa.");
}
/*==================================
INSERTAR
===================================*/
if($id==0){
    $sql = "INSERT INTO clientes_membresias(
                id_cliente,
                id_membresia,
                fecha_inicio,
                fecha_vencimiento,
                estado
            )
            VALUES(
                ?,?,?,?,'Activa'
            )";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "iiss",
        $idCliente,
        $idMembresia,
        $fechaInicio,
        $fechaVencimiento
    );
    $stmt->execute();
    header("Location: clientes_membresias.php?mensaje=agregado");
}
/*==================================
ACTUALIZAR
===================================*/
else{
    $sql = "UPDATE clientes_membresias
            SET
            id_cliente=?,
            id_membresia=?,
            fecha_inicio=?,
            fecha_vencimiento=?
            WHERE id_cliente_membresia=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "iissi",
        $idCliente,
        $idMembresia,
        $fechaInicio,
        $fechaVencimiento,
        $id
    );
    $stmt->execute();
    header("Location: clientes_membresias.php?mensaje=actualizado");
}
exit();
?>