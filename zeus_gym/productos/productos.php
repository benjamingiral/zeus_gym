<?php

require_once 'config/conexion.php';

if(isset($_GET['buscar']) && $_GET['buscar'] != ""){

    $buscar = $conn->real_escape_string($_GET['buscar']);

    $sql = "SELECT *
            FROM productos
            WHERE nombre LIKE '%$buscar%'
            ORDER BY nombre ASC";

}else{

    $sql = "SELECT *
            FROM productos
            ORDER BY nombre ASC";

}

$resultado = $conn->query($sql);

$idEditar = "";
$nombreEditar = "";
$descripcionEditar = "";
$categoriaEditar = "";
$precioEditar = "";
$stockEditar = "";
$modoEditar = false;

if(isset($_GET['editar'])){

    $modoEditar = true;

    $idEditar = $_GET['editar'];

    $consulta = $conn->query("SELECT * FROM productos WHERE id_producto=$idEditar");

    $datos = $consulta->fetch_assoc();

    $nombreEditar = $datos['nombre'];
    $descripcionEditar = $datos['descripcion'];
    $categoriaEditar = $datos['categoria'];
    $precioEditar = $datos['precio'];
    $stockEditar = $datos['stock'];

}

?>

<?php require_once 'includes/header.php'; ?>
<?php

if(isset($_GET['mensaje'])){

    if($_GET['mensaje'] == "agregado"){
        echo "<p style='color:green;font-weight:bold;'>Producto agregado correctamente.</p>";
    }

    if($_GET['mensaje'] == "actualizado"){
        echo "<p style='color:blue;font-weight:bold;'>Producto actualizado correctamente.</p>";
    }

    if($_GET['mensaje'] == "eliminado"){
        echo "<p style='color:red;font-weight:bold;'>Producto eliminado correctamente.</p>";
    }

}

?>

<form method="GET" action="productos.php">

    <input
        type="text"
        name="buscar"
        placeholder="Buscar producto..."
        value="<?php echo isset($_GET['buscar']) ? $_GET['buscar'] : ''; ?>">

    <button type="submit">Buscar</button>

</form>

<br>

<h1>Administración de Productos</h1>

<form action="procesar_producto.php" method="POST">

<input
type="hidden"
name="id_producto"
value="<?php echo $idEditar; ?>">

    <label>Nombre</label>

    <input
    type="text"
    name="nombre"
    required
    value="<?php echo $nombreEditar; ?>"
>

    <label>Descripción</label>

    <textarea
        name="descripcion"
        required
    ><?php echo $descripcionEditar; ?></textarea>

    <label>Categoría</label>

    <input
        type="text"
        name="categoria"
        required
        value="<?php echo $categoriaEditar; ?>"
    >

    <label>Precio</label>

    <input
        type="number"
        step="0.01"
        name="precio"
        required
        value="<?php echo $precioEditar; ?>"
    >

    <label>Stock</label>

    <input
        type="number"
        name="stock"
        required
        value="<?php echo $stockEditar; ?>"
    >

 <button type="submit">

    <?php

    if($modoEditar){

        echo "Actualizar Producto";

    }else{

        echo "Agregar Producto";

}

?>

</button>

</form>

<h2>Listado de Productos</h2>

<table>

<tr>

<th>ID</th>
<th>Nombre</th>
<th>Categoría</th>
<th>Precio</th>
<th>Stock</th>
<th>Estado</th>
<th>Acciones</th>

</tr>

<?php while($producto = $resultado->fetch_assoc()){ ?>

<tr>

<td><?php echo $producto['id_producto']; ?></td>

<td><?php echo $producto['nombre']; ?></td>

<td><?php echo $producto['categoria']; ?></td>

<td>$<?php echo $producto['precio']; ?></td>

<td><?php echo $producto['stock']; ?></td>

<td><?php echo $producto['estado']; ?></td>
<td>

<a href="productos.php?editar=<?php echo $producto['id_producto']; ?>">
Editar
</a>

|

<a
href="procesar_producto.php?eliminar=<?php echo $producto['id_producto']; ?>"
onclick="return confirm('¿Desea eliminar este producto?')"
>
Eliminar
</a>

</td>

</tr>

<?php } ?>

</table>

<?php require_once 'includes/footer.php'; ?>