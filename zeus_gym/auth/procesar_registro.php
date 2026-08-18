<?php

require_once '../config/conexion.php';

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$telefono = $_POST['telefono'];

$password = password_hash(
    $_POST['password'],
    PASSWORD_DEFAULT
);

$sql = "INSERT INTO usuarios
(nombre,email,telefono,password)
VALUES
(?,?,?,?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ssss",
    $nombre,
    $email,
    $telefono,
    $password
);

if($stmt->execute()){
    header("Location: login.php");
}else{
    echo "Error al registrar";
}

?>