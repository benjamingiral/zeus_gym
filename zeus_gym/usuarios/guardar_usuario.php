<?php

require_once '../config/conexion.php';

$id = $_POST['id_usuario'];
$nombre = trim($_POST['nombre']);
$email = trim($_POST['email']);
$telefono = trim($_POST['telefono']);
$rol = trim($_POST['rol']);

$sqlVerificar = "SELECT id_usuario
                 FROM usuarios
                 WHERE email = ?
                 AND id_usuario != ?";

$stmtVerificar = $conn->prepare($sqlVerificar);

$stmtVerificar->bind_param(
    "si",
    $email,
    $id
);

$stmtVerificar->execute();

$resultadoVerificar = $stmtVerificar->get_result();

if($resultadoVerificar->num_rows > 0){

    die("Ya existe un usuario con ese email.");

}

$sql = "UPDATE usuarios
        SET
        nombre=?,
        email=?,
        telefono=?,
        rol=?
        WHERE id_usuario=?";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ssssi",
    $nombre,
    $email,
    $telefono,
    $rol,
    $id
);

$stmt->execute();

header("Location: usuarios.php?mensaje=actualizado");
exit();