<?php

require_once '../config/conexion.php';

$id = intval($_GET['id']);

$sql = "SELECT * FROM usuarios WHERE id_usuario = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();

require_once '../includes/header.php';

?>

<h1>Editar Usuario</h1>

<form action="guardar_usuario.php" method="POST">

    <input
        type="hidden"
        name="id_usuario"
        value="<?php echo $usuario['id_usuario']; ?>">

    <label>Nombre</label>
    <br>

    <input
        type="text"
        name="nombre"
        value="<?php echo $usuario['nombre']; ?>"
        required>

    <br><br>

    <label>Email</label>
    <br>

    <input
        type="email"
        name="email"
        value="<?php echo $usuario['email']; ?>"
        required>

    <br><br>

    <label>Teléfono</label>
    <br>

    <input
        type="text"
        name="telefono"
        value="<?php echo $usuario['telefono']; ?>">

    <br><br>

    <label>Rol</label>
    <br>

    <select name="rol">

        <option value="user"
        <?php if($usuario['rol']=="user") echo "selected"; ?>>
        Usuario
        </option>

        <option value="admin"
        <?php if($usuario['rol']=="admin") echo "selected"; ?>>
        Administrador
        </option>

    </select>

    <br><br>

    <button type="submit">
        Guardar Cambios
    </button>

</form>

<?php require_once '../includes/footer.php'; ?>