<?php

require_once '../config/conexion.php';
require_once '../includes/header.php';

$sql = "
SELECT
    v.*,
    p.nombre AS producto
FROM ventas v
INNER JOIN productos p
ON v.id_producto = p.id_producto
ORDER BY v.id_venta DESC
";

$resultado = $conn->query($sql);

$sqlIngresos = "
SELECT SUM(total) AS ingresos
FROM ventas
";

$resultadoIngresos = $conn->query($sqlIngresos);

$datosIngresos = $resultadoIngresos->fetch_assoc();

$ingresosTotales = $datosIngresos['ingresos'] ?? 0;

?>

<h1>Historial de Ventas</h1>

<div style="
padding:15px;
background:#d4edda;
border:1px solid #c3e6cb;
margin-bottom:20px;
font-weight:bold;
font-size:18px;
">
Total de ingresos: $
<?php echo number_format($ingresosTotales, 2); ?>
</div>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Precio Unitario</th>
        <th>Total</th>
        <th>Fecha</th>
    </tr>

    <?php while($venta = $resultado->fetch_assoc()): ?>

    <tr>
        <td><?php echo $venta['id_venta']; ?></td>
        <td><?php echo $venta['producto']; ?></td>
        <td><?php echo $venta['cantidad']; ?></td>
        <td>$<?php echo $venta['precio_unitario']; ?></td>
        <td>$<?php echo $venta['total']; ?></td>
        <td><?php echo $venta['fecha_venta']; ?></td>
    </tr>

    <?php endwhile; ?>

</table>

<?php require_once '../includes/footer.php'; ?>