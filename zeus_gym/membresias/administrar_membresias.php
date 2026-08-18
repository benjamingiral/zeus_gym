<?php

require_once '../config/conexion.php';

if(!isset($_GET['id'])){
    header("Location: membresias.php");
    exit();
}

$id = intval($_GET['id']);

$sql = "SELECT *
        FROM membresias
        WHERE id_membresia = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows == 0){
    die("La membresía no existe.");
}

$membresia = $resultado->fetch_assoc();

require_once '../includes/header.php';

?>

<h1>Administrar Membresía</h1>

<form action="guardar_membresias.php" method="POST">

    <input
        type="hidden"
        name="id_membresia"
        value="<?php echo $membresia['id_membresia']; ?>">

    <label>Nombre</label>

    <input
        type="text"
        name="nombre"
        required
        value="<?php echo $membresia['nombre']; ?>">

    <label>Descripción</label>

    <textarea
        name="descripcion"
        required><?php echo $membresia['descripcion']; ?></textarea>

    <label>Duración (días)</label>

    <input
        type="number"
        name="duracion"
        required
        value="<?php echo $membresia['duracion']; ?>">

    <label>Precio</label>

    <input
        type="number"
        step="0.01"
        name="precio"
        required
        value="<?php echo $membresia['precio']; ?>">

    <br><br>

    <button type="submit">
        Guardar Cambios
    </button>

    <a
        href="guardar_membresias.php?eliminar=<?php echo $membresia['id_membresia']; ?>"
        class="btn-panel cerrar"
        onclick="return confirm('¿Desea eliminar esta membresía?')">
        Eliminar Membresía
    </a>

    <a
        href="membresias.php"
        class="btn-panel">
        Volver
    </a>

</form>

<?php require_once '../includes/footer.php'; ?>