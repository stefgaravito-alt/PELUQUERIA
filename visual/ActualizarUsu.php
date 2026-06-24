<?php
include ("../controlador/conexion.php");
require_once("../modelo/usuario.php"); // 1. Requerimos tu clase modelo de usuario
session_start();

$usuario = null;

if (isset($_GET['id'])) {
    $idEditar = (int)$_GET['id'];
    
    // 2. Instanciamos el modelo y usamos la consulta limpia que ya construiste
    $usuarioModel = new UsuarioModel();
    $usuario = $usuarioModel->consultarUsuario($idEditar);
    
    if (!$usuario) {
        echo "<script>alert('El usuario no existe.'); window.location='ListadoU.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('No se especificó un ID válido.'); window.location='ListadoU.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Actualizar Usuario - D'juan Carlos Peluqueria</title>
     <link rel="stylesheet" href="css/crearI.css">
     <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>

<body>
     <div class="menu-btn sidebar-btn" id="sidebar-btn">
          <i class="bx bx-menu"></i>
          <i class="bx bx-x"></i>
     </div>
     <div class="sidebar" id="sidebar">
          <div class="header">
               <div class="menu-btn" id="menu-btn">
                    <i class='bx bx-chevron-left'></i>
               </div>
          </div>
          <div class="brand">
               <img src="bostraap/icons/logo.jpeg" alt="logo">
               <span>D'juan Carlos Peluqueria</span>
          </div>
          <div class="menu_c">
               <ul class="menu">
                    <li class="menu-item menu-item-static">
                         <a href="Administrador.php" class="menu-link">
                              <i class='bx bx-home'></i>
                              <span>Perfil</span>
                         </a>
                    </li>
                    <li class="menu-item menu-item-dropdown active">
                         <a href="#" class="menu-link">
                              <i class='bx bx-shopping-bag'></i>
                              <span>Usuarios</span>
                              <i class='bx bx-chevron-down'></i>
                         </a>
                         <ul class="sub-menu">
                              <li> <a class="sub-menu-link" href="ListadoU.php">Listado de usuarios</a></li>
                              <li> <a class="sub-menu-link" href="crearU.html">Crear un usuario</a></li>
                         </ul>
                    </li>
                    <li class="menu-item menu-item-dropdown">
                         <a href="#" class="menu-link">
                              <i class='bx bx-shopping-bag'></i>
                              <span>Servicios</span>
                              <i class='bx bx-chevron-down'></i>
                         </a>
                         <ul class="sub-menu">
                              <li> <a class="sub-menu-link" href="#">Listado de servicios</a></li>
                              <li> <a class="sub-menu-link" href="#">Crear servicios</a></li>
                         </ul>
                    </li>
                    <li class="menu-item menu-item-dropdown">
                         <a href="#" class="menu-link">
                              <i class='bx bx-file-blank'></i>
                              <span>Citas</span>
                              <i class='bx bx-chevron-down'></i>
                         </a>
                         <ul class="sub-menu">
                              <li> <a class="sub-menu-link" href="listadoC.php">Listado de citas</a></li>
                              <li> <a class="sub-menu-link" href="crearC.php">Crear citas</a></li>
                         </ul>
                    </li>
                    <li class="menu-item menu-item-dropdown">
                         <a href="#" class="menu-link">
                              <i class='bx bx-file-blank'></i>
                              <span>Insumos</span>
                              <i class='bx bx-chevron-down'></i>
                         </a>
                         <ul class="sub-menu">
                              <li> <a class="sub-menu-link" href="listadoI.php">Listado de insumos</a></li>
                              <li> <a class="sub-menu-link" href="#">Crear insumos</a></li>
                              <li> <a class="sub-menu-link" href="#">Actualizar insumos</a></li>
                         </ul>
                    </li>
               </ul>
          </div>
          <div class="footer">
               <ul class="menu">
                    <li class="menu-item menu-item-static">
                         <a href="#" class="menu-link">
                              <i class='bx bx-bell'></i>
                              <span>Notificaciones</span>
                         </a>
                    </li>
                    <li class="menu-item menu-item-static">
                         <a href="#" class="menu-link">
                              <i class='bx bx-cog'></i>
                              <span>settings</span>
                         </a>
                    </li>
               </ul>
               <div class="user">
                    <div class="user-img">
                         <img src="bostraap/icons/starter pfp.jpg" alt="user">
                    </div>
                    <div class="user-data">
                         <span class="name"><?php echo $_SESSION['usuario_consultado']['nombreCompleto'] ?? 'Admin'; ?></span>
                         <span class="email"><?php echo $_SESSION['usuario_consultado']['email'] ?? 'admin@mail.com'; ?></span>
                    </div>
                    <div class="user-icon">
                         <a href="../controlador/cerrar_sesion.php">
                         <i class='bx bx-exit'></i></a>
                    </div>
               </div>
          </div>
     </div>
     <main>
          <div class="dashboard-grid">
               <div class="caja">
                    <form method="POST" action="../controlador/usuario.php">

                    <h2>Actualizar Usuario</h2>

                    <input type="hidden"
                           name="idUsuario"
                           value="<?= htmlspecialchars($usuario['idUsuario'] ?? '') ?>">

                    <h3>Tipo de Documento</h3>
                    <select name="tipoDocumento" required>
                        <option value="CC" <?= ($usuario['tipoDocumento'] ?? '') == 'CC' ? 'selected' : '' ?>>CC</option>
                        <option value="TI" <?= ($usuario['tipoDocumento'] ?? '') == 'TI' ? 'selected' : '' ?>>TI</option>
                        <option value="CE" <?= ($usuario['tipoDocumento'] ?? '') == 'CE' ? 'selected' : '' ?>>CE</option>
                    </select>

                    <h3>Número de Documento</h3>
                    <input type="text"
                           name="numDocumento"
                           required
                           value="<?= htmlspecialchars($usuario['numDocumento'] ?? '') ?>">

                    <h3>Nombre Completo</h3>
                    <input type="text"
                           name="nombreCompleto"
                           required
                           value="<?= htmlspecialchars($usuario['nombreCompleto'] ?? '') ?>">

                    <h3>Teléfono</h3>
                    <input type="text"
                           name="telefono"
                           required
                           value="<?= htmlspecialchars($usuario['telefono'] ?? '') ?>">

                    <h3>Correo Electrónico</h3>
                    <input type="email"
                           name="email"
                           required
                           value="<?= htmlspecialchars($usuario['email'] ?? '') ?>">

                    <h3>Dirección</h3>
                    <input type="text"
                           name="direccion"
                           required
                           value="<?= htmlspecialchars($usuario['direccion'] ?? '') ?>">

                    <h3>Género</h3>
                    <select name="genero" required>
                        <option value="Masculino" <?= ($usuario['genero'] ?? '') == 'Masculino' ? 'selected' : '' ?>>Masculino</option>
                        <option value="Femenino" <?= ($usuario['genero'] ?? '') == 'Femenino' ? 'selected' : '' ?>>Femenino</option>
                        <option value="Otro" <?= ($usuario['genero'] ?? '') == 'Otro' ? 'selected' : '' ?>>Otro</option>
                    </select>

                    <h3>Contraseña</h3>
                    <input type="text"
                           name="contraseña"
                           value="<?= htmlspecialchars($usuario['contraseña'] ?? '') ?>">

                    <h3>Estado</h3>
                    <select name="estadoUsu" required>
                        <option value="Activo" <?= ($usuario['estadoUsu'] ?? '') == 'Activo' ? 'selected' : '' ?>>Activo</option>
                        <option value="Inactivo" <?= ($usuario['estadoUsu'] ?? '') == 'Inactivo' ? 'selected' : '' ?>>Inactivo</option>
                    </select>

                    <h3>Rol</h3>
                    <select name="idRolFK" required>
                        <option value="1" <?= ($usuario['idRolFK'] ?? '') == 1 ? 'selected' : '' ?>>Administrador</option>
                        <option value="2" <?= ($usuario['idRolFK'] ?? '') == 2 ? 'selected' : '' ?>>Empleado</option>
                        <option value="3" <?= ($usuario['idRolFK'] ?? '') == 3 ? 'selected' : '' ?>>Cliente</option>
                    </select>

                    <br><br>

                    <button type="submit" name="guardar_usuario">
                        Actualizar Usuario
                    </button>

               </form>
               </div>
               <div class="instrucciones">
                    <h2>Instrucciones para Actualizar un Usuario</h2>
                    <p class="tip">Usa estos datos como guía para mantener la base de datos limpia.</p>
                    <ul class="instruction-list">
                         <li>Verifica bien el número de documento antes de guardar cambios.</li>
                         <li>Asegúrate de que el formato del correo electrónico sea válido.</li>
                         <li>El número telefónico debe contener solo caracteres numéricos reales.</li>
                         <li>Define correctamente el Rol asignado para controlar los accesos al sistema.</li>
                    </ul>
                    <p class="tip">Consejo: Si el usuario ya no pertenece a la peluquería, marca su estado como "Inactivo" en vez de eliminar su cuenta por completo.</p>
               </div>
          </div>
     </main>
     <script src="javascript/usuario.js"></script>
</body>
</html>