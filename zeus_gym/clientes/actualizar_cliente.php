<?php

require_once '../config/conexion.php';

$id = $_POST['id_cliente'];

$nombre = trim($_POST['nombre']);
$apellido = trim($_POST['apellido']);
$telefono = trim($_POST['telefono']);
$email = trim($_POST['email']);

$sql = "UPDATE clientes
        SET
        nombre = ?,
        apellido = ?,
        telefono = ?,
        email = ?
        WHERE id_cliente = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ssssi",
    $nombre,
    $apellido,
    $telefono,
    $email,
    $id
);

$stmt->execute();

header("Location: clientes.php?mensaje=actualizado");
exit();