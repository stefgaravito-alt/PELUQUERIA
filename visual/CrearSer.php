<?php
include("../controlador/conexion.php");
session_start();
// Si necesitas listar usuarios (estilistas) en el select de idUsuarioFK, podrías hacer la consulta aquí.
?>

<!DOCTYPE html>
<html lang="es">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Crear Servicio - D'juan Carlos Peluqueria</title>
     <link rel="stylesheet" href="css/crearS.css">
     <link rel="stylesheet" href="css/formularios.css">
     <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>

<body>
     <div class="menu-btn sidebar-btn" id="sidebar-btn"><i class="bx bx-menu"></i></div>
     <div class="sidebar" id="sidebar">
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
                         <a href="#" class="menu-link">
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
                         <h2>Crear Servicio</h2>

                         <form class="form-servicio" method="POST" action="../controlador/servicio.php">

                              <div class="campo">
                                   <label for="nombreServicio">Nombre del Servicio</label>
                                   <input type="text" id="nombreServicio" name="nombreServicio" required placeholder="Ej: Corte de Cabello Caballero">
                              </div>

                              <div class="campo">
                                   <label for="descripcionServicio">Descripción</label>
                                   <input type="text" id="descripcionServicio" name="descripcionServicio" required placeholder="Ej: Incluye lavado y peinado con cera">
                              </div>

                              <div class="campo">
                                   <label for="precioBase">Precio Base ($)</label>
                                   <input type="number" step="0.01" id="precioBase" name="precioBase" required placeholder="Ej: 25000">
                              </div>

                              <div class="campo">
                                   <label for="categoria">Categoría</label>
                                   <select id="categoria" name="categoria" required>
                                        <option value="" disabled selected>Seleccione...</option>
                                        <option value="Cabello">Cabello</option>
                                        <option value="Barba">Barba</option>
                                        <option value="Uñas">Uñas</option>
                                        <option value="Combo">Combos Especiales</option>
                                   </select>
                              </div>

                              <div class="campo">
                                   <label for="estado">Estado</label>
                                   <select id="estado" name="estado" required>
                                        <option value="Activo" selected>Activo</option>
                                        <option value="Inactivo">Inactivo</option>
                                   </select>
                              </div>

                              <div class="campo">
                                   <label for="idUsuarioFK">ID Estilista / Registrador</label>
                                   <input type="number" id="idUsuarioFK" name="idUsuarioFK" required placeholder="ID del usuario asignado">
                              </div>

                              <div class="botones">
                                   <button type="submit" name="registrar_servicio" class="btn-guardar">
                                        Crear Servicio
                                   </button>
                                   <a href="CrearSer.php" class="btn-limpiar">Limpiar</a>
                              </div>
                         </form>
                    </div>
               </div>

               <div class="caja info-proteccion">
                    <h3>Modo De Uso</h3>
                    <ul>
                         <li>Ingrese un nombre descriptivo para el servicio de estética o barbería.</li>
                         <li>Detalle los beneficios o componentes del servicio en la descripción.</li>
                         <li>Establezca el costo base en pesos colombianos sin puntos ni comas.</li>
                         <li>Clasifique el servicio dentro de las categorías disponibles.</li>
                         <li>Asigne el ID del colaborador o administrador que responde por el servicio.</li>
                         <li>Haga clic en 'Crear Servicio' para guardar los cambios en el catálogo.</li>
                    </ul>
               </div>
          </div>
     </main>
     <script src="javascript/usuario.js"></script>
</body>
</html>