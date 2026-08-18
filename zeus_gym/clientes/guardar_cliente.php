<?php


require_once '../config/conexion.php';

$nombre = trim($_POST['nombre']);
$apellido = trim($_POST['apellido']);
$telefono = trim($_POST['telefono']);
$email = trim($_POST['email']);

$sql = "INSERT INTO clientes
(
    nombre,
    apellido,
    telefono,
    email
)
VALUES
(
    ?, ?, ?, ?
)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ssss",
    $nombre,
    $apellido,
    $telefono,
    $email
);

$stmt->execute();

header("Location: clientes.php");
exit();