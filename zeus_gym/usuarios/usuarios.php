<?php

require_once '../config/conexion.php';

if(isset($_GET['eliminar'])){

    $id = intval($_GET['eliminar']);

    $sqlEliminar = "DELETE FROM usuarios WHERE id_usuario = ?";

    $stmt = $conn->prepare($sqlEliminar);

    $stmt->bind_param("i", $id);

    $stmt->execute();

    header("Location: usuarios.php?mensaje=eliminado");
    exit();
}

require_once '../includes/header.php';

if(isset($_GET['buscar']) && $_GET['buscar'] != ""){

    $buscar = $conn->real_escape_string($_GET['buscar']);

    $sql = "SELECT *
            FROM usuarios
            WHERE nombre LIKE '%$buscar%'
            OR email LIKE '%$buscar%'
            ORDER BY id_usuario DESC";

}else{

    $sql = "SELECT *
            FROM usuarios
            ORDER BY id_usuario DESC";

}

$resultado = $conn->query($sql);

?>

<h1>Administración de Usuarios</h1>
<?php

if(isset($_GET['mensaje'])){

    if($_GET['mensaje'] == 'eliminado'){
        echo "<p style='color:red;font-weight:bold;'>Usuario eliminado correctamente.</p>";
    }

    if($_GET['mensaje'] == 'actualizado'){
        echo "<p style='color:blue;font-weight:bold;'>Usuario actualizado correctamente.</p>";
    }

}

?>
<form method="GET" action="usuarios.php">

    <input
        type="text"
        name="buscar"
        placeholder="Buscar usuario..."
        value="<?php echo isset($_GET['buscar']) ? $_GET['buscar'] : ''; ?>">

    <button type="submit">Buscar</button>

</form>

<br>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Teléfono</th>
        <th>Rol</th>
        <th>Fecha Registro</th>
        <th>Acciones</th>
    </tr>

    <?php while($usuario = $resultado->fetch_assoc()): ?>

    <tr>

        <td><?php echo $usuario['id_usuario']; ?></td>

        <td><?php echo $usuario['nombre']; ?></td>

        <td><?php echo $usuario['email']; ?></td>

        <td><?php echo $usuario['telefono']; ?></td>

        <td><?php echo $usuario['rol']; ?></td>

        <td><?php echo $usuario['fecha_registro']; ?></td>

        <td>

          <a href="../usuarios/editar_usuario.php?id=<?php echo $usuario['id_usuario']; ?>">
        Editar
          </a>

            <a
               href="../usuarios/usuarios.php?eliminar=<?php echo $usuario['id_usuario']; ?>"
               onclick="return confirm('¿Seguro que desea eliminar este usuario?')">
               Eliminar
              </a>

        </td>

    </tr>

    <?php endwhile; ?>

</table>

<?php require_once '../includes/footer.php'; ?>