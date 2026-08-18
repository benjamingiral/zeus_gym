<?php


require_once '../config/conexion.php';

$id = intval($_GET['id']);

$sql = "SELECT *
        FROM clientes
        WHERE id_cliente = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$resultado = $stmt->get_result();
$cliente = $resultado->fetch_assoc();

require_once '../includes/header.php';

?>

<h1>Editar Cliente</h1>

<form action="actualizar_cliente.php" method="POST">

    <input
        type="hidden"
        name="id_cliente"
        value="<?php echo $cliente['id_cliente']; ?>">

    <label>Nombre</label>

    <input
        type="text"
        name="nombre"
        value="<?php echo $cliente['nombre']; ?>"
        required>

    <label>Apellido</label>

    <input
        type="text"
        name="apellido"
        value="<?php echo $cliente['apellido']; ?>"
        required>

    <label>Teléfono</label>

    <input
        type="text"
        name="telefono"
        value="<?php echo $cliente['telefono']; ?>">

    <label>Email</label>

    <input
        type="email"
        name="email"
        value="<?php echo $cliente['email']; ?>">

    <button type="submit">
        Guardar Cambios
    </button>

</form>

<?php require_once '../includes/footer.php'; ?>