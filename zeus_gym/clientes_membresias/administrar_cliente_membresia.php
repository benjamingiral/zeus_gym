<?php

require_once '../config/conexion.php';

/* ==========================
   ELIMINAR
========================== */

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

/* ==========================
   OBTENER REGISTRO
========================== */

if(!isset($_GET['id'])){
    die("Registro no encontrado.");
}

$id = intval($_GET['id']);

$sql = "SELECT *
        FROM clientes_membresias
        WHERE id_cliente_membresia=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i",$id);
$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows==0){
    die("Registro inexistente.");
}

$registro = $resultado->fetch_assoc();

/* ==========================
   CLIENTES
========================== */

$clientes = $conn->query("
SELECT id_cliente,nombre,apellido
FROM clientes
ORDER BY apellido,nombre
");

/* ==========================
   MEMBRESÍAS
========================== */

$membresias = $conn->query("
SELECT id_membresia,nombre
FROM membresias
WHERE estado='Activa'
ORDER BY nombre
");

/* ==========================
   ACTUALIZAR
========================== */

if($_SERVER['REQUEST_METHOD']=="POST"){

    $id_cliente = intval($_POST['id_cliente']);
    $id_membresia = intval($_POST['id_membresia']);
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];
    $estado = $_POST['estado'];

    $sql = "UPDATE clientes_membresias
            SET
                id_cliente=?,
                id_membresia=?,
                fecha_inicio=?,
                fecha_vencimiento=?,
                estado=?
            WHERE id_cliente_membresia=?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "iisssi",
        $id_cliente,
        $id_membresia,
        $fecha_inicio,
        $fecha_fin,
        $estado,
        $id
    );

    $stmt->execute();

    header("Location: clientes_membresias.php?mensaje=actualizado");
    exit();
}

require_once '../includes/header.php';
?>

<h1>Administrar Membresía del Cliente</h1>

<form method="POST">

<label>Cliente</label>

<select name="id_cliente" required>

<?php while($c = $clientes->fetch_assoc()){ ?>

<option
value="<?php echo $c['id_cliente']; ?>"
<?php if($registro['id_cliente']==$c['id_cliente']) echo "selected"; ?>>

<?php echo $c['apellido']." ".$c['nombre']; ?>

</option>

<?php } ?>

</select>

<label>Membresía</label>

<select name="id_membresia" required>

<?php while($m = $membresias->fetch_assoc()){ ?>

<option
value="<?php echo $m['id_membresia']; ?>"
<?php if($registro['id_membresia']==$m['id_membresia']) echo "selected"; ?>>

<?php echo $m['nombre']; ?>

</option>

<?php } ?>

</select>

<label>Fecha Inicio</label>

<input
type="date"
name="fecha_inicio"
value="<?php echo $registro['fecha_inicio']; ?>"
required>

<label>Fecha Fin</label>

<input
type="date"
name="fecha_fin"
value="<?php echo $registro['fecha_vencimiento']; ?>"
required>

<label>Estado</label>

<select name="estado">

<option value="Activa"
<?php if($registro['estado']=="Activa") echo "selected"; ?>>
Activa
</option>

<option value="Suspendida"
<?php if($registro['estado']=="Suspendida") echo "selected"; ?>>
Suspendida
</option>

<option value="Vencida"
<?php if($registro['estado']=="Vencida") echo "selected"; ?>>
Vencida
</option>

<option value="Cancelada"
<?php if($registro['estado']=="Cancelada") echo "selected"; ?>>
Cancelada
</option>

</select>

<button type="submit">
Guardar Cambios
</button>

<a
href="administrar_cliente_membresia.php?eliminar=<?php echo $id; ?>"
class="btn-panel cerrar"
onclick="return confirm('¿Eliminar esta asignación?');">
Eliminar Asignación
</a>

</form>

<?php require_once '../includes/footer.php'; ?>