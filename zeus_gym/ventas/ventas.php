<?php

require_once '../config/conexion.php';
require_once '../includes/header.php';

$sqlProductos = "SELECT * FROM productos ORDER BY nombre ASC";
$resultadoProductos = $conn->query($sqlProductos);

?>

<h1>Registrar Venta</h1>

<form action="procesar_venta.php" method="POST">

    <label>Producto</label>
    <br>

    <select name="id_producto" required>

        <option value="">Seleccione un producto</option>

        <?php while($producto = $resultadoProductos->fetch_assoc()): ?>

            <option value="<?php echo $producto['id_producto']; ?>">
                <?php echo $producto['nombre']; ?>
                (Stock: <?php echo $producto['stock']; ?>)
            </option>

        <?php endwhile; ?>

    </select>

    <br><br>

    <label>Cantidad</label>
    <br>

    <input
        type="number"
        name="cantidad"
        min="1"
        required>

    <br><br>

    <button type="submit">
        Registrar Venta
    </button>

</form>

<?php require_once '../includes/footer.php'; ?>