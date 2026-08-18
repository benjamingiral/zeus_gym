<?php
require_once '../config/conexion.php';

/* ===========================
   CARGAR CLIENTES
=========================== */

$sqlClientes = "SELECT
                    id_cliente,
                    nombre,
                    apellido
                FROM clientes
                ORDER BY apellido, nombre";

$clientes = $conn->query($sqlClientes);

if(!$clientes){
    die("Error al cargar clientes: " . $conn->error);
}

/* ===========================
   CARGAR MEMBRESÍAS
=========================== */

$sqlMembresias = "SELECT
                    id_membresia,
                    nombre,
                    duracion
                  FROM membresias
                  WHERE estado='Activa'
                  ORDER BY nombre";

$membresias = $conn->query($sqlMembresias);

if(!$membresias){
    die("Error al cargar membresías: " . $conn->error);
}

/* ===========================
   BUSCADOR
=========================== */

if(isset($_GET['buscar']) && $_GET['buscar'] != ""){

    $buscar = $conn->real_escape_string($_GET['buscar']);

    $sql = "SELECT
                cm.id_cliente_membresia,
                c.nombre,
                c.apellido,
                m.nombre AS membresia,
                cm.fecha_inicio,
                cm.fecha_vencimiento,
                cm.estado
            FROM clientes_membresias cm
            INNER JOIN clientes c
                ON cm.id_cliente = c.id_cliente
            INNER JOIN membresias m
                ON cm.id_membresia = m.id_membresia
            WHERE
                c.nombre LIKE '%$buscar%'
                OR c.apellido LIKE '%$buscar%'
            ORDER BY cm.fecha_vencimiento ASC";

}else{

    $sql = "SELECT
                cm.id_cliente_membresia,
                c.nombre,
                c.apellido,
                m.nombre AS membresia,
                cm.fecha_inicio,
                cm.fecha_vencimiento,
                cm.estado
            FROM clientes_membresias cm
            INNER JOIN clientes c
                ON cm.id_cliente = c.id_cliente
            INNER JOIN membresias m
                ON cm.id_membresia = m.id_membresia
            ORDER BY cm.fecha_vencimiento ASC";
}

$resultado = $conn->query($sql);

if(!$resultado){
    die("Error SQL: " . $conn->error);
}

require_once '../includes/header.php';
?>

<h1>Administración de Membresías de Clientes</h1>

<?php

if(isset($_GET['mensaje'])){

    if($_GET['mensaje']=="agregado"){
        echo "<p style='color:green;font-weight:bold;'>
                Membresía asignada correctamente.
              </p>";
    }

    if($_GET['mensaje']=="actualizado"){
        echo "<p style='color:blue;font-weight:bold;'>
                Asignación actualizada correctamente.
              </p>";
    }

    if($_GET['mensaje']=="eliminado"){
        echo "<p style='color:red;font-weight:bold;'>
                Asignación eliminada correctamente.
              </p>";
    }

    if($_GET['mensaje']=="renovada"){
        echo "<p style='color:green;font-weight:bold;'>
                Membresía renovada correctamente.
              </p>";
    }

}

?>

<h2>Asignar Membresía</h2>

<form action="guardar_cliente_membresia.php" method="POST">

    <label>Cliente</label>

    <select name="id_cliente" required>

        <option value="">Seleccione un cliente</option>

        <?php while($cliente = $clientes->fetch_assoc()){ ?>

            <option value="<?php echo $cliente['id_cliente']; ?>">

                <?php
                echo $cliente['apellido'] . ", " . $cliente['nombre'];
                ?>

            </option>

        <?php } ?>

    </select>

    <label>Membresía</label>

    <select name="id_membresia" required>

        <option value="">Seleccione una membresía</option>

        <?php while($membresia = $membresias->fetch_assoc()){ ?>

            <option value="<?php echo $membresia['id_membresia']; ?>">

                <?php echo $membresia['nombre']; ?>

            </option>

        <?php } ?>

    </select>

    <label>Fecha de Inicio</label>

    <input
        type="date"
        name="fecha_inicio"
        value="<?php echo date('Y-m-d'); ?>"
        required>

    <button type="submit">
        Asignar Membresía
    </button>

</form>

<br>

<h2>Buscar</h2>

<form method="GET">

    <input
        type="text"
        name="buscar"
        placeholder="Buscar cliente..."
        value="<?php echo isset($_GET['buscar']) ? $_GET['buscar'] : ''; ?>">

    <button type="submit">
        Buscar
    </button>

</form>

<br>

<h2>Membresías Asignadas</h2>

<table>

<tr>

    <th>Cliente</th>
    <th>Membresía</th>
    <th>Inicio</th>
    <th>Vencimiento</th>
    <th>Estado</th>
    <th>Acciones</th>

</tr>

<?php while($fila = $resultado->fetch_assoc()){ ?>

<tr>

<td>

<?php echo $fila['apellido']." ".$fila['nombre']; ?>

</td>

<td>

<?php echo $fila['membresia']; ?>

</td>

<td>

<?php echo $fila['fecha_inicio']; ?>

</td>

<td>

<?php echo $fila['fecha_vencimiento']; ?>

</td>

<td>

<?php

$color = "#28a745";

if($fila['estado']=="Suspendida"){
    $color="#ffc107";
}

if($fila['estado']=="Vencida"){
    $color="#dc3545";
}

if($fila['estado']=="Cancelada"){
    $color="#6c757d";
}

?>

<span style="font-weight:bold;color:<?php echo $color; ?>">

    <?php echo $fila['estado']; ?>

</span>

</td>

<td>

<a href="administrar_cliente_membresia.php?id=<?php echo $fila['id_cliente_membresia']; ?>">
    Administrar
</a>

|

<a
href="renovar_membresia.php?id=<?php echo $fila['id_cliente_membresia']; ?>"
onclick="return confirm('¿Renovar esta membresía?');">
    Renovar
</a>

</td>

</tr>

<?php } ?>

</table>

<?php require_once '../includes/footer.php'; ?>