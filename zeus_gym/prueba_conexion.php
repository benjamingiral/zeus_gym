<?php

require_once 'config/conexion.php';

if ($conn) {
    echo "Conexion exitosa con la base de datos";
} else {
    echo "Error de conexion";
}

?>