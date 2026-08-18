<?php

require_once '../config/conexion.php';
require_once '../includes/header.php';

/* ==========================
   ELIMINAR CLIENTE
========================== */

if(isset($_GET['eliminar'])){

    $id = intval($_GET['eliminar']);

    $sqlEliminar = "DELETE FROM clientes
                    WHERE id_cliente = ?";

    $stmt = $conn->prepare($sqlEliminar);
    $stmt->bind_param("i",$id);
    $stmt->execute();

    header("Location: clientes.php?mensaje=eliminado");
    exit();

}

/* ==========================
   BUSCADOR
========================== */

if(isset($_GET['buscar']) && $_GET['buscar'] != ""){

    $buscar = $conn->real_escape_string($_GET['buscar']);

    $sql = "SELECT *
            FROM clientes
            WHERE nombre LIKE '%$buscar%'
            OR apellido LIKE '%$buscar%'
            OR email LIKE '%$buscar%'
            ORDER BY id_cliente DESC";

}else{

    $sql = "SELECT *
            FROM clientes
            ORDER BY id_cliente DESC";

}

$resultado = $conn->query($sql);

?>

<h1>Administración de Clientes</h1>

<?php

if(isset($_GET['mensaje'])){

    if($_GET['mensaje']=="eliminado"){
        echo "<p style='color:#ff6b6b;font-weight:bold;margin-bottom:20px;'>
                Cliente eliminado correctamente.
              </p>";
    }

    if($_GET['mensaje']=="actualizado"){
        echo "<p style='color:#4fc3f7;font-weight:bold;margin-bottom:20px;'>
                Cliente actualizado correctamente.
              </p>";
    }

    if($_GET['mensaje']=="agregado"){
        echo "<p style='color:#7CFC00;font-weight:bold;margin-bottom:20px;'>
                Cliente agregado correctamente.
              </p>";
    }

}

?>

<div class="card-form">

    <h2>Nuevo Cliente</h2>

    <form action="guardar_cliente.php" method="POST">

        <div class="form-grid">

            <div class="form-group">

                <label>Nombre</label>

                <input
                    type="text"
                    name="nombre"
                    required>

            </div>

            <div class="form-group">

                <label>Apellido</label>

                <input
                    type="text"
                    name="apellido"
                    required>

            </div>

            <div class="form-group">

                <label>Teléfono</label>

                <input
                    type="text"
                    name="telefono">

            </div>

            <div class="form-group">

                <label>Email</label>

                <input
                    type="email"
                    name="email">

            </div>

        </div>

        <button class="btn-principal" type="submit">
            Agregar Cliente
        </button>

    </form>

</div>

<div class="card-table">

    <form class="buscador" method="GET" action="clientes.php">

        <input
            type="text"
            name="buscar"
            placeholder="Buscar cliente..."
            value="<?php echo isset($_GET['buscar']) ? $_GET['buscar'] : ''; ?>">

        <button type="submit">
            Buscar
        </button>

    </form>

    <table>

        <tr>

            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th>Fecha Registro</th>
            <th>Acciones</th>

        </tr>

        <?php while($cliente = $resultado->fetch_assoc()): ?>

        <tr>

            <td><?php echo $cliente['id_cliente']; ?></td>
            <td><?php echo $cliente['nombre']; ?></td>
            <td><?php echo $cliente['apellido']; ?></td>
            <td><?php echo $cliente['telefono']; ?></td>
            <td><?php echo $cliente['email']; ?></td>
            <td><?php echo $cliente['fecha_registro']; ?></td>

            <td>

                <a href="editar_cliente.php?id=<?php echo $cliente['id_cliente']; ?>">
                    Editar
                </a>

                |

                <a
                    href="clientes.php?eliminar=<?php echo $cliente['id_cliente']; ?>"
                    onclick="return confirm('¿Desea eliminar este cliente?')">

                    Eliminar

                </a>

            </td>

        </tr>

        <?php endwhile; ?>

    </table>

</div>

<?php require_once '../includes/footer.php'; ?>