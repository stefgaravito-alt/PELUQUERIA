<?php
include("../controlador/conexion.php");
session_start();

// Nota: Eliminamos la consulta con WHERE porque para registrar un usuario nuevo 
// no necesitamos buscar a nadie en la base de datos de antemano.
?>

<!DOCTYPE html>
<html lang="es">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Crear Usuario - D'juan Carlos Peluqueria</title>
     <link rel="stylesheet" href="css/crearU.css">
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
                         <a href="usuario1.html" class="menu-link">
                              <i class='bx bx-home'></i>
                              <span>Perfil</span>
                         </a>
                    </li>
                    <li class="menu-item menu-item-dropdown active">
                         <a href="Administrador.php" class="menu-link">
                              <i class='bx bx-shopping-bag'></i>
                              <span>Usuarios</span>
                              <i class='bx bx-chevron-down'></i>
                         </a>
                         <ul class="sub-menu">
                              <li> <a class="sub-menu-link" href="ListadoU.php">Listado de usuarios</a></li>
                              <li> <a class="sub-menu-link active" href="crearU.php">Crear un usuario</a></li>
                         </ul>
                    </li>
                    <li class="menu-item menu-item-dropdown">
                         <a href="#" class="menu-link">
                              <i class='bx bx-shopping-bag'></i>
                              <span>Servicios</span>
                              <i class='bx bx-chevron-down'></i>
                         </a>
                         <ul class="sub-menu">
                              <li><a class="sub-menu-link" href="ListadoSer.php">Listado de servicios</a></li>
                              <li><a class="sub-menu-link" href="CrearSer.php">Crear servicios</a></li>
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
                              <li> <a class="sub-menu-link" href="#">Listado de insumos</a></li>
                              <li> <a class="sub-menu-link" href="#">Crear insumos</a></li>
                              <li> <a class="sub-menu-link" href="#">Actualizar insumos</a></li>
                              <li> <a class="sub-menu-link" href="#">Eliminacion de insumos</a></li>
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
                         <img src="bostraap/icons/Starter pfp.jpg" alt="user">
                    </div>
                    <div class="user-info">
                         <span class="nombre">Brayan</span>
                         <span class="email">brayan@example.com</span>
                    </div>
                    <div class="user-icon">
                         <a href="login.html">
                              <i class='bx bx-exit'></i></a>
                    </div>
               </div>
          </div>
     </div>

     <main>
          <div class="dashboard-grid">
               <div class="caja formulario-wrapper">
                    <div class="formulario-container">
                         <h2>Crear Usuario</h2>

                         <form class="form-servicio" method="POST" action="../controlador/usuario.php">

                              <div class="campo">
                                   <label for="tipoDocumento">Tipo de Documento</label>
                                   <select id="tipoDocumento" name="tipoDocumento" required>
                                        <option value="" disabled selected>Seleccione...</option>
                                        <option value="CC">CC</option>
                                        <option value="TI">TI</option>
                                        <option value="CE">CE</option>
                                   </select>
                              </div>

                              <div class="campo">
                                   <label for="numDocumento">Número de Documento</label>
                                   <input type="text" id="numDocumento" name="numDocumento" required placeholder="Ej: 1023456789">
                              </div>

                              <div class="campo">
                                   <label for="nombreCompleto">Nombre Completo</label>
                                   <input type="text" id="nombreCompleto" name="nombreCompleto" required placeholder="Ej: Carlos Mendoza">
                              </div>

                              <div class="campo">
                                   <label for="telefono">Teléfono</label>
                                   <input type="text" id="telefono" name="telefono" required placeholder="Ej: 3157654321">
                              </div>

                              <div class="campo">
                                   <label for="email">Correo Electrónico</label>
                                   <input type="email" id="email" name="email" required placeholder="Ej: carlos@mail.com">
                              </div>

                              <div class="campo">
                                   <label for="direccion">Dirección</label>
                                   <input type="text" id="direccion" name="direccion" required placeholder="Ej: Calle 100 #15-20">
                              </div>

                              <div class="campo">
                                   <label for="genero">Género</label>
                                   <select id="genero" name="genero" required>
                                        <option value="" disabled selected>Seleccione...</option>
                                        <option value="Masculino">Masculino</option>
                                        <option value="Femenino">Femenino</option>
                                        <option value="Otro">Otro</option>
                                   </select>
                              </div>

                              <div class="campo">
                                   <label for="contraseña">Contraseña</label>
                                   <input type="password" id="contraseña" name="contraseña" required placeholder="Asigne una contraseña segura">
                               </div>

                              <div class="campo">
                                   <label for="idRolFK">Rol de Usuario</label>
                                   <select id="idRolFK" name="idRolFK" required>
                                        <option value="" disabled selected>Seleccione un rol...</option>
                                        <option value="1">Administrador</option>
                                        <option value="2">Empleado</option>
                                        <option value="3">Cliente</option>
                                   </select>
                              </div>

                              <div class="botones">
                                   <button type="submit" name="registrar_usuario" class="btn-guardar">
                                        Crear Usuario
                                   </button>

                                   <a href="crearU.php" class="btn-limpiar">
                                        Limpiar
                                   </a>
                              </div>
                         </form>
                    </div>
               </div>

               <div class="instrucciones">
                    <h3>Modo De Uso</h3>
                    <ul>
                         <li>Seleccione el tipo de identificación legal.</li>
                         <li>Ingrese el número de documento sin puntos ni comas.</li>
                         <li>Escriba el nombre completo del usuario.</li>
                         <li>Registre un teléfono de contacto válido (10 dígitos).</li>
                         <li>Asigne un correo único para su inicio de sesión.</li>
                         <li>Ingrese la dirección de residencia actual.</li>
                         <li>Asigne una clave inicial y defina el rol del usuario en el sistema.</li>
                         <li>Haga clic en 'Crear Usuario' para guardar el registro.</li>
                    </ul>
               </div>
          </div>
     </main>
     <script src="javascript/usuario.js"></script>
</body>
</html>