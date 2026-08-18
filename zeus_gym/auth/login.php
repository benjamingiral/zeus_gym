<!DOCTYPE html>
<html>
<head>
    <title>Login - Zeus Gym</title>
</head>
<body>

<h2>Iniciar Sesión</h2>

<form action="procesar_login.php" method="POST">

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Contraseña</label>
    <input type="password" name="password" required>

    <button type="submit">
        Ingresar
    </button>

</form>

</body>
</html>