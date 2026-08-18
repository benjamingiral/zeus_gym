<?php

require_once '../config/conexion.php';
require_once '../includes/header.php';

/* Total de usuarios */
$sqlUsuarios = "SELECT COUNT(*) AS total FROM usuarios";
$resultadoUsuarios = $conn->query($sqlUsuarios);
$totalUsuarios = $resultadoUsuarios->fetch_assoc()['total'];

/* Total de productos */
$sqlProductos = "SELECT COUNT(*) AS total FROM productos";
$resultadoProductos = $conn->query($sqlProductos);
$totalProductos = $resultadoProductos->fetch_assoc()['total'];

/* Total de ventas */
$sqlVentas = "SELECT COUNT(*) AS total FROM ventas";
$resultadoVentas = $conn->query($sqlVentas);
$totalVentas = $resultadoVentas->fetch_assoc()['total'];

/* Ingresos totales */
$sqlIngresos = "SELECT SUM(total) AS ingresos FROM ventas";
$resultadoIngresos = $conn->query($sqlIngresos);
$totalIngresos = $resultadoIngresos->fetch_assoc()['ingresos'] ?? 0;

/* Productos con poco stock */
$sqlStock = "
SELECT COUNT(*) AS total
FROM productos
WHERE stock <= 5
";
$sqlProductosBajoStock = "
SELECT nombre, stock
FROM productos
WHERE stock <= 5
ORDER BY stock ASC
";

$resultadoProductosBajoStock = $conn->query($sqlProductosBajoStock);

$resultadoStock = $conn->query($sqlStock);
$totalStock = $resultadoStock->fetch_assoc()['total'];

?>

<h1>Panel de Administración</h1>

<h2>Estadísticas Generales</h2>

<div class="cards">

    <div class="card">
        <h3>Usuarios</h3>
        <p><?php echo $totalUsuarios; ?></p>
    </div>

    <div class="card">
        <h3>Productos</h3>
        <p><?php echo $totalProductos; ?></p>
    </div>

    <div class="card">
        <h3>Ventas</h3>
        <p><?php echo $totalVentas; ?></p>
    </div>

    <div class="card">
        <h3>Stock Bajo</h3>
        <p><?php echo $totalStock; ?></p>
    </div>

    <div class="card">
        <h3>Ingresos</h3>
        <p>$<?php echo number_format($totalIngresos, 2); ?></p>
    </div>

</div>

<h2>Productos con Stock Bajo</h2>

<table>

    <tr>
        <th>Producto</th>
        <th>Stock Actual</th>
    </tr>

    <?php if($resultadoProductosBajoStock->num_rows > 0): ?>

    <?php while($producto = $resultadoProductosBajoStock->fetch_assoc()): ?>

    <tr>
        <td><?php echo $producto['nombre']; ?></td>
        <td><?php echo $producto['stock']; ?></td>
    </tr>

    <?php endwhile; ?>

    <?php else: ?>

    <tr>
        <td colspan="2">
            No hay productos con stock bajo.
        </td>
    </tr>

<?php endif; ?>

</table>

<h2>Accesos Rápidos</h2>

<div class="accesos">

    <a href="../productos/productos.php" class="btn-panel">
        📦 Administrar Productos
    </a>

    <a href="../usuarios/usuarios.php" class="btn-panel">
        👤 Administrar Usuarios
    </a>

    <a href="../ventas/ventas.php" class="btn-panel">
        💰 Registrar Venta
    </a>

    <a href="../ventas/historial_ventas.php" class="btn-panel">
        📊 Historial de Ventas
    </a>

    <a href="../membresias/membresias.php" class="btn-panel">
        🎫 Membresías
    </a>

    <a href="../clientes/clientes.php" class="btn-panel">
        🏋 Clientes
    </a>

    <a href="../logout.php" class="btn-panel cerrar">
        🚪 Cerrar Sesión
    </a>
   
    <a href="../clientes_membresias/clientes_membresias.php" class="btn-panel">
    Gestionar Membresías de Clientes
    </a>

</div>



<?php require_once '../includes/footer.php'; ?>