<?php
include ("../controlador/conexion.php");
session_start();

  $sql = "SELECT idUsuario, tipoDocumento, numDocumento, nombreCompleto, telefono, email,
        direccion, genero, perfil FROM usuario WHERE numDocumento = ?";

  $consulta = $conexion->prepare($sql);
  $consulta->execute([$_SESSION['documento']]);
  $usuario_array = $consulta->fetch(PDO::FETCH_ASSOC);

  $sqlServicios = "SELECT idServicios, nombreServicio, precioBase FROM servicios";
  $consultaServicios = $conexion->prepare($sqlServicios);
  $consultaServicios->execute();
  $servicios = $consultaServicios->fetchAll(PDO::FETCH_ASSOC);

  $sqlClientes = "SELECT idUsuario, nombreCompleto, numDocumento FROM usuario";
  $consultaClientes = $conexion->prepare($sqlClientes);
  $consultaClientes->execute();
  $clientes = $consultaClientes->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Crear Cita - Administrador</title>
     <link rel="stylesheet" href="css/CrearC.css">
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
                    <li class="menu-item menu-item-dropdown">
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
                    <li class="menu-item menu-item-dropdown active">
                         <a href="#" class="menu-link">
                              <i class='bx bx-file-blank'></i>
                              <span>Citas</span>
                              <i class='bx bx-chevron-down'></i>
                         </a>
                         <ul class="sub-menu">
                              <li> <a class="sub-menu-link" href="listadoC.php">Listado de citas</a></li>
                              <li> <a class="sub-menu-link active" href="crearC.php">Crear citas</a></li>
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
                         <span class="name"><?php echo $usuario_array['perfil'] ?></span>
                         <span class="email"><?php echo $usuario_array['email'] ?></span>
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
    <form method="POST" action="../controlador/citas.php">
    <h2>Crear Cita</h2>
    <p class="tip">Completa los datos de la cita para registrarla correctamente.</p>
    <input type="hidden" name="ID" value="">
    <div class="form-row">
        <div class="field-group">
             <small class="field-hint">Seleccione el Cliente</small>
             <select id="idCliente" name="idCliente" required>
                 <option value="">Seleccione cliente</option>
                 <?php foreach ($clientes as $cliente): ?>
                     <option value="<?= (int)$cliente['idUsuario'] ?>">
                         <?= htmlspecialchars($cliente['nombreCompleto']) ?> (CC: <?= htmlspecialchars($cliente['numDocumento']) ?>)
                     </option>
                 <?php endforeach; ?>
             </select>
        </div>
        <div class="field-group">
             <small class="field-hint">Seleccione la categoria</small>
               <select name="nombreServicio">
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
        </div>
        
        <div class="field-group">
             <small class="field-hint">Seleccione el Servicio</small>
             <select id="idServicio" name="idServicio" name="nombreServicio" required onchange="actualizarPrecio()">
                 <option value="">Seleccione servicio</option>
                 <?php foreach ($servicios as $servicio): ?>
                     <option value="<?= (int)$servicio['idServicios'] ?>" data-precio="<?= $servicio['precioBase'] ?>">
                          <?= htmlspecialchars($servicio['nombreServicio']) ?> - $<?= number_format((float)$servicio['precioBase'], 0, ',', '.') ?>
                     </option>
                 <?php endforeach; ?>
             </select>
        </div>
    </div>

    <div class="form-row">
        <div class="field-group">
             <small class="field-hint">Fecha de la cita (Ejemplo: 31/12/2026)</small>
             <input type="date" name="FechaV" required min="<?= date('Y-m-d') ?>">
        </div>

        <div class="field-group">
             <small class="field-hint">Hora de inicio (Ejemplo: 14:30)</small>
             <input type="time" name="HoraA" required>
        </div>
    </div>

    <div class="form-row">
        <div class="field-group">
             <small class="field-hint">Hora de finalización (Ejemplo: 15:30)</small>
             <input type="time" name="HoraF" required>
        </div>

        <div class="field-group">
             <small class="field-hint">Estado de la Cita</small>
             <select name="estado" required>
                 <option value="Asignada">Asignada</option>
                 <option value="En Espera">En Espera</option>
                 <option value="Completada">Completada</option>
                 <option value="Cancelada">Cancelada</option>
             </select>
        </div>
    </div>

    <div class="form-row">
        <div class="field-group">
             <small class="field-hint">Observaciones</small>
             <input type="text" name="Observacion" placeholder="Ej. El cliente solicita lavado especial">
        </div>

        <div class="field-group">
             <small class="field-hint">Total del servicio ($)</small>
             <input type="number" id="Total" name="Total" required placeholder="Total del servicio">
        </div>
    </div>

    <button type="submit" name="nueva_cita">Registrar Cita</button>
</form>
               </div>
               <div class="instrucciones">
                    <h2>Guía de Gestión de Citas</h2>
                    <p class="tip">Sigue estas pautas para mantener la agenda de la peluquería organizada.</p>
                    <ul class="instruction-list">
                         <li>Selecciona primero al cliente. Si no existe, debes registrarlo previamente en el módulo de usuarios.</li>
                         <li>Elige el servicio solicitado; el precio base se cargará automáticamente en el total.</li>
                         <li>Verifica la disponibilidad de la agenda antes de asignar las horas de inicio y fin.</li>
                         <li>La hora de finalización debe ser posterior a la hora de inicio obligatoriamente.</li>
                         <li>Agrega detalles clave en las observaciones (ej. estilista de preferencia o requerimientos del cabello).</li>
                    </ul>
                    <p class="tip">Consejo: Revisa la lista de citas activas para evitar que se crucen los horarios de los estilistas disponibles.</p>
               </div>
          </div>
     </main>

     <script src="javascript/usuario.js"></script>
     
     <script>
     function actualizarPrecio() {
         var select = document.getElementById("idServicio");
         var precio = select.options[select.selectedIndex].getAttribute("data-precio");
         var inputTotal = document.getElementById("Total");
         
         if (precio) {
             inputTotal.value = Math.round(precio);
         } else {
             inputTotal.value = "";
         }
     }
     </script>
</body>
</html>