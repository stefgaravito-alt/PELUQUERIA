<?php
include ("../controlador/conexion.php");
session_start();

  $sql = "SELECT idUsuario, tipoDocumento,numDocumento, nombreCompleto, telefono, email, direccion, genero, contraseña, estadoUsu FROM usuario WHERE numDocumento = ?";

  $consulta = $conexion->prepare($sql);
  $consulta->execute([$_SESSION['documento']]);

  $usuario_array = $consulta->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Usuario</title>
     <link rel="stylesheet" href="css/usuario.css">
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
               <img src="bostraap/icons/logo2.jpeg" alt="logo">
               <span>D'juan Carlos Peluqueria</span>
          </div>
          <div class="menu_c">
               <ul class="menu">
                    <li class="menu-item menu-item-static active">
                         <a href="#" class="menu-link">
                              <i class='bx bx-home'></i>
                              <span>Perfil</span>
                         </a>
                    </li>
                    <li class="menu-item menu-item-dropdown ">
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
                              <li> <a class="sub-menu-link" href="listadoSer.php">Listado de servicios</a></li>
                              <li> <a class="sub-menu-link" href="crearSer.php">Crear servicios</a></li>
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
                              <li> <a class="sub-menu-link" href="crearC">Crear citas</a></li>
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
                              <li> <a class="sub-menu-link" href="crearI.php">Crear insumos</a></li>
                         </ul>
                    </li>
                    <li class="menu-item menu-item-dropdown">
                         <a href="#" class="menu-link">
                              <i class='bx bx-file-blank'></i>
                              <span>Reportes</span>
                              <i class='bx bx-chevron-down'></i>
                         </a>
                         <ul class="sub-menu">
                              <li> <a class="sub-menu-link" onclick="window.location.href='../controlador/reporteUsuarios.php'">Reporte Usuarios PDF</a></li>
                              <li> <a class="sub-menu-link" onclick="window.location.href='../controlador/reporteServicios.php'">Reporte Servicios PDf</a></li>
                              <li> <a class="sub-menu-link" onclick="window.location.href='../controlador/reporteCitas.php'">Reporte Citas PDf</a></li>
                              <li> <a class="sub-menu-link" onclick="window.location.href='../controlador/reporteInsumos.php'">Reporte Insumos PDf</a></li>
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
                         <span class="name"><?php echo $usuario_array['nombreCompleto'] ?></span>
                         <span class="email"><?php echo $usuario_array ['email'] ?></span>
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
                    <div class="caja-perfil">
                         <div class="perfil-img">
                              <img src="bostraap/icons/Starter pfp.jpg" alt="Foto de perfil">
                         </div>
                         <div class="perfil-info">
                              <h2><?php echo $usuario_array['nombreCompleto'] ?></h2>
                              <p>Administrador de la peluquería</p>
                              <div class="datos">
                                   <span><strong>Nombre Completo:</strong><?php echo $usuario_array['nombreCompleto'] ?></span>
                                   <span><strong>Tipo Documento:</strong> <?php echo $usuario_array['tipoDocumento'] ?></span>
                                   <span><strong>Numero Documento:</strong> <?php echo $usuario_array['numDocumento'] ?></span>
                                   <span><strong>Teléfono:</strong> <?php echo $usuario_array['telefono'] ?></span>
                                   <span><strong>Gmail:</strong> <?php echo $usuario_array ['email'] ?></span>
                                   <span><strong>Direccion:</strong><?php echo $usuario_array['direccion'] ?></span>
                                   <span><strong>Genero:</strong><?php echo $usuario_array['genero'] ?></span>
                                    <span><strong>Estado:</strong><?php echo $usuario_array['estadoUsu'] ?></span>
                              </div>
                         </div>
                    </div>
               </div>
               <div class="caja actividad-semanal">
                    <h2>Actividad semanal</h2>
                    <div class="actividad-grid">
                         <div class="actividad-box"><span>Lunes</span><small>Revisar agenda</small></div>
                         <div class="actividad-box"><span>Martes</span><small>Citas abiertas</small></div>
                         <div class="actividad-box"><span>Miércoles</span><small>Revisión de stock</small></div>
                         <div class="actividad-box"><span>Jueves</span><small>Atención VIP</small></div>
                         <div class="actividad-box"><span>Viernes</span><small>Día de ofertas</small></div>
                         <div class="actividad-box"><span>Sábado</span><small>Alta demanda</small></div>
                         <div class="actividad-box"><span>Domingo</span><small>Descanso/plan</small></div>
                    </div>
               </div>
          </div>
     </main>
     <script src="javascript/usuario.js"></script>
</body>

</html>