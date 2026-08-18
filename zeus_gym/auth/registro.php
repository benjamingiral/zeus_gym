<!DOCTYPE html>
<html>
<head>
    <title>Registro - Zeus Gym</title>
</head>
<body>

<h2>Crear Cuenta</h2>

<form action="procesar_registro.php" method="POST">

    <label>Nombre</label>
    <input type="text" name="nombre" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Teléfono</label>
    <input type="text" name="telefono">

    <label>Contraseña</label>
    <input type="password" name="password" required>

    <button type="submit">
        Registrarse
    </button>

</form>

</body>
</html>