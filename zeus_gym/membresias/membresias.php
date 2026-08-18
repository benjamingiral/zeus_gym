<?php

require_once '../config/conexion.php';

/* ===========================
   BUSCADOR
=========================== */

if(isset($_GET['buscar']) && $_GET['buscar'] != ""){

    $buscar = $conn->real_escape_string($_GET['buscar']);

    $sql = "SELECT *
            FROM membresias
            WHERE nombre LIKE '%$buscar%'
            ORDER BY id_membresia DESC";

}else{

    $sql = "SELECT *
            FROM membresias
            ORDER BY id_membresia DESC";
}

$resultado = $conn->query($sql);

require_once '../includes/header.php';

?>

<h1>Administración de Membresías</h1>

<?php

if(isset($_GET['mensaje'])){

    if($_GET['mensaje']=="agregado"){
        echo "<p style='color:green;font-weight:bold;'>
                Membresía agregada correctamente.
              </p>";
    }

    if($_GET['mensaje']=="actualizado"){
        echo "<p style='color:blue;font-weight:bold;'>
                Membresía actualizada correctamente.
              </p>";
    }

    if($_GET['mensaje']=="eliminado"){
        echo "<p style='color:red;font-weight:bold;'>
                Membresía eliminada correctamente.
              </p>";
    }

}

?>

<h2>Nueva Membresía</h2>

<form action="guardar_membresias.php" method="POST">

    <label>Nombre</label>

    <input
        type="text"
        name="nombre"
        required>

    <label>Descripción</label>

    <textarea
        name="descripcion"
        required></textarea>

    <label>Precio</label>

    <input
        type="number"
        step="0.01"
        name="precio"
        required>

    <label>Duración (días)</label>

    <input
        type="number"
        name="duracion"
        required>

    <button type="submit">
        Agregar Membresía
    </button>

</form>

<br>

<form method="GET">

    <input
        type="text"
        name="buscar"
        placeholder="Buscar membresía..."
        value="<?php echo isset($_GET['buscar']) ? $_GET['buscar'] : ''; ?>">

    <button type="submit">
        Buscar
    </button>

</form>

<br>

<table>

<tr>

    <th>ID</th>
    <th>Nombre</th>
    <th>Descripción</th>
    <th>Precio</th>
    <th>Duración</th>
    <th>Acciones</th>

</tr>

<?php while($fila = $resultado->fetch_assoc()){ ?>

<tr>

    <td><?php echo $fila['id_membresia']; ?></td>

    <td><?php echo $fila['nombre']; ?></td>

    <td><?php echo $fila['descripcion']; ?></td>

    <td>$<?php echo number_format($fila['precio'],2); ?></td>

    <td><?php echo $fila['duracion']; ?> días</td>

    <td>

        <a href="administrar_membresias.php?id=<?php echo $fila['id_membresia']; ?>">
            Administrar
        </a>

    </td>

</tr>

<?php } ?>

</table>

<?php require_once '../includes/footer.php'; ?>