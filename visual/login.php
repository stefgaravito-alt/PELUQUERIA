<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/formulario.css">
</head>

<body>
    <button class="back">
        <a class="a" href="index2.html">
            <img src="bostraap/icons/flecha_bla.svg" alt="flecha"></a>
    </button>
    <div class="caja1">
        <form method="POST" action="../controlador/login.php">
            <h2>Bienvenido</h2>
            <p>Inicia sesión para continuar</p>
            <input type="number" name="Documento" required placeholder="Numero de Documento">
            <input type="password" name="contraseña" required placeholder="Contraseña">
            <button class="boton1" type="submit">
                Iniciar Sesión
            </button>
        </form>
        <a href="registro.php">
            ¿No tienes una cuenta? Regístrate
        </a>
    </div>
</body>

</html>