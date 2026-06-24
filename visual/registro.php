<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario Registro</title>
    <link rel="stylesheet" href="css/formulario.css">
</head>

<body>
    <div class="caja2">
        <form method="POST" action="../controlador/Usuario.php">
            <h2>Crear Cuenta</h2>
            <p>Regístrate para continuar</p>
            <select name="tipoDocumento">
                <option value="#">Tipo de Documento</option>
                <option value="C.C">Cedula</option>
                <option value="C.E">Cedula Extranjeria</option>
            </select>
            <input type="text" name="numDocumento" required placeholder="Numero de Documento">
            <input type="text" name="nombreCompleto" required placeholder="Nombre Completo">
            <input type="number" name="telefono" required placeholder="Telefono">
            <input type="email" name="email" required placeholder="Email">
            <input type="text" name="direccion" required placeholder="Direccion">
            <input type="password" name="contraseña" required placeholder="Contraseña">
             <select name="genero">
                <option value="#">Genero</option>
                <option value="masculino">Masculino</option>
                <option value="femenino">Femenino</option>
                <option value="otro">Otro</option>
            </select>
             <select id="idRolFK" name="idRolFK" required>
                <option value="" disabled selected>Seleccione un rol...</option>
                <option value="1">Administrador</option>
                <option value="2">Empleado</option>
                <option value="3">Cliente</option>
            </select>
            <button type="submit" name="registrar_usuarioF" >Registrarse</button>
        </form>
        <a href="../visual/login.php">
            ¿Ya tienes cuenta? Inicia sesión
        </a>
    </div>
</body>