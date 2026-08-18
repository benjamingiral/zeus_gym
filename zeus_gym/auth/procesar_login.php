<?php

session_start();

require_once '../config/conexion.php';

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM usuarios WHERE email = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("s", $email);

$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows == 1){

    $usuario = $resultado->fetch_assoc();

    if(
        password_verify(
            $password,
            $usuario['password']
        )
    ){

        $_SESSION['id_usuario'] =
            $usuario['id_usuario'];

        $_SESSION['nombre'] =
            $usuario['nombre'];

        $_SESSION['rol'] =
            $usuario['rol'];

        header("Location: dashboard.php");

    }else{

        echo "Contraseña incorrecta";

    }

}else{

    echo "Usuario no encontrado";

}

?>