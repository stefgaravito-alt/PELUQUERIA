<?php
include ("../controlador/conexion.php");
session_start();
   
  $sql = "SELECT idUsuario, tipoDocumento, numDocumento, nombreCompleto, telefono, email,
        direccion, genero, perfil FROM usuario WHERE numDocumento = ?";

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
     <link rel="stylesheet" href="css/CrearI.css">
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
                    <li class="menu-item menu-item-dropdown active">
                         <a href="#" class="menu-link">
                              <i class='bx bx-file-blank'></i>
                              <span>Insumos</span>
                              <i class='bx bx-chevron-down'></i>
                         </a>
                         <ul class="sub-menu">
                              <li> <a class="sub-menu-link" href="listadoI.php">Listado de insumos</a></li>
                              <li> <a class="sub-menu-link active" href="#">Crear insumos</a></li>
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
                         <span class="name"><?php echo $usuario_array['perfil'] ?></span>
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
                   <form method="POST" action="../controlador/insumo.php">
            <h2>Crear Insumo</h2>
            <p class="tip">Completa los datos del insumo para registrarlo correctamente.</p>
            <input type="hidden" name="ID" value="">
            <input type="text" name="NombreI" required placeholder="Nombre de insumo">
            <textarea class="descripcion" name="Descripcion" required placeholder="Descripción del insumo" rows="3"></textarea>
              <select name="categoria">
                <option value="">Categoria</option>
                <option value="Tintes">Tintes</option>
                <option value="shampoo y tratamientos">shampoo y tratamientos </option>
                <option value="Pelo">Pelo</option>
                <option value="Herramienta">Herramienta</option>
                <option value="Estetica">Estetica</option>
                <option value="Pestañas">Pestañas</option>
                <option value="Uñas">Uñas</option>
                <option value="Estetica">Estetica</option>
                <option value="Cosmético">Cosmético</option>
                <option value="Accesorio">Accesorio</option>
            </select>

             <input type="number" name="stock" required min="1" max="70" placeholder="Cantidad a ingresar">
            <div class="field-group">
                 <small class="field-hint">Fecha de Ejemplo: 31/12/2026</small>
                 <input type="date" name="Fecha" required min="<?= date('Y-m-d') ?>">
            </div>
            <div class="field-group">
                 <small class="field-hint">Hora de Ejemplo: 14:30</small>
                 <input type="time" name="HoraA" required>
            </div>
            <button type="submit" name="nuevo_insumo">Registrar insumo</button>
            </form>
               </div>
               <div class="instrucciones">
                    <h2>Instrucciones para registrar un insumo</h2>
                    <p class="tip">Usa estos datos como guía para que el registro sea claro y ordenado.</p>
                    <ul class="instruction-list">
                         <li>Escribe el nombre del insumo completo y sin abreviaturas.</li>
                         <li>En la descripción indica su uso, presentación o detalle importante.</li>
                         <li>Selecciona la categoría correcta para organizar mejor el inventario.</li>
                         <li>La fecha de vencimiento debe ser la real del producto.</li>
                         <li>La cantidad debe ser un número entero que no sobrepase la cantidad de 70 por ingreso y la hora de ingreso puede usarse en formato 24 horas.</li>
                    </ul>
                    <p class="tip">Consejo: revisa que los datos coincidan con el producto físico antes de guardar si desea editarlo dirijase al apartado de lista de usuarios para actulizarlo o eliminarlo.</p>
               </div>
          </div>
     </main>
     <script src="javascript/usuario.js"></script>
</body>

</html>