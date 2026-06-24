<?php
include ("../controlador/conexion.php");
session_start();

if (isset($_GET['id'])) {
    $idEditar = $_GET['id'];
   $sql = "SELECT idCita, idUsuarioFK, idServicioFK, servicio, fecha, horaInicio, horaFinal, estado, observacion, totalServicio
        FROM cita
        WHERE idCita = :id";

    $consulta = $conexion->prepare($sql);
    $consulta->execute([':id' => $idEditar]);
    $cita = $consulta->fetch(PDO::FETCH_ASSOC);

    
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
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Actualizar Cita - D'juan Carlos Peluqueria</title>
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
               <img src="bostraap/icons/logo2.jpeg" alt="logo">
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
                              <li> <a class="sub-menu-link" href="crearC.php">Crear citas</a></li>
                              <li> <a class="sub-menu-link active" href="#">Actualizar citas</a></li>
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
                         <span class="name"><?php echo $usuario_array['perfil'] ?? 'Admin'; ?></span>
                         <span class="email"><?php echo $usuario_array['email'] ?? 'admin@mail.com'; ?></span>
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
                    <form action="../controlador/citas.php" method="POST" class="formulario">
                    <h2>Actualizar Cita</h2>
    <p class="tip">Completa los datos de la cita para registrarla correctamente.</p>
    <input type="hidden" name="idCita" value="<?= $idEditar ?>">
    <div class="form-row">
        <div class="field-group">
             <small class="field-hint">Seleccione el Cliente</small>
             <select id="idUsuarioFK" name="idUsuarioFK" required>
                 <option value="">Seleccione un cliente</option>
                 <?php foreach ($clientes as $cliente): ?>
                     <option value="<?= (int)$cliente['idUsuario'] ?>" <?= (int)$cliente['idUsuario'] === (int)($cita['idUsuarioFK'] ?? 0) ? 'selected' : '' ?>>
                         <?= htmlspecialchars($cliente['nombreCompleto']) ?> (CC: <?= htmlspecialchars($cliente['numDocumento']) ?>)
                     </option>
                 <?php endforeach; ?>
             </select>
        </div>
        <div class="field-group">
             <small class="field-hint">Seleccione el Servicio</small>
             <select id="idServicioFK" name="idServicioFK" required onchange="actualizarPrecio()">
                 <option value="">Seleccione servicio</option>
                 <?php foreach ($servicios as $servicio): ?>
                     <option value="<?= (int)$servicio['idServicios'] ?>" data-precio="<?= $servicio['precioBase'] ?>" <?= htmlspecialchars($servicio['nombreServicio']) === ($cita['servicio'] ?? '') ? 'selected' : '' ?>>
                          <?= htmlspecialchars($servicio['nombreServicio']) ?> - $<?= number_format((float)$servicio['precioBase'], 0, ',', '.') ?>
                     </option>
                 <?php endforeach; ?>
             </select>
        </div>
    </div>

    <div class="form-row">
        <div class="field-group">
             <small class="field-hint">Fecha de la cita (Ejemplo: 31/12/2026)</small>
             <input type="date" name="FechaV" required value="<?= isset($cita['fecha']) ? date('Y-m-d', strtotime($cita['fecha'])) : '' ?>">
        </div>

        <div class="field-group">
             <small class="field-hint">Hora de inicio (Ejemplo: 14:30)</small>
             <input type="time" name="HoraA" required value="<?= isset($cita['horaInicio']) ? substr($cita['horaInicio'], 0, 5) : '' ?>">
        </div>
    </div>

    <div class="form-row">
        <div class="field-group">
             <small class="field-hint">Hora de finalización (Ejemplo: 15:30)</small>
             <input type="time" name="HoraF" required value="<?= isset($cita['horaFinal']) ? substr($cita['horaFinal'], 0, 5) : '' ?>">
        </div>

        <div class="field-group">
             <small class="field-hint">Estado de la Cita</small>
             <select name="estado" required>
                 <option value="Asignada" <?= ($cita['estado'] ?? '') === 'Asignada' ? 'selected' : '' ?>>Asignada</option>
                 <option value="En Espera" <?= ($cita['estado'] ?? '') === 'En Espera' ? 'selected' : '' ?>>En Espera</option>
                 <option value="Completada" <?= ($cita['estado'] ?? '') === 'Completada' ? 'selected' : '' ?>>Completada</option>
                 <option value="Cancelada" <?= ($cita['estado'] ?? '') === 'Cancelada' ? 'selected' : '' ?>>Cancelada</option>
             </select>
        </div>
    </div>

    <div class="form-row">
        <div class="field-group">
             <small class="field-hint">Observaciones</small>
             <input type="text" name="Observacion" placeholder="Ej. El cliente solicita lavado especial" value="<?= htmlspecialchars($cita['observacion'] ?? '') ?>">
        </div>

         <div class="field-group">
             <small class="field-hint">Total del servicio ($)</small>
             <input type="number" id="Total" name="Total" required placeholder="Total del servicio" value="<?= htmlspecialchars($cita['totalServicio'] ?? '') ?>">
         </div>
      </div>

      <button type="submit" name="guardar_cita">Actualizar Cita</button>
     </form>
               </div>
               <div class="instrucciones">
                    <h2>Instrucciones para Actualizar una Cita</h2>
                    <p class="tip">Usa estos datos como guía para actualizar la cita correctamente.</p>
                    <ul class="instruction-list">
                         <li>Selecciona el cliente correcto de la lista.</li>
                         <li>Elige el servicio que desea prestar.</li>
                         <li>Establece la fecha y hora de la cita.</li>
                         <li>Actualiza el estado de la cita según corresponda.</li>
                         <li>Agrega observaciones si es necesario y revisa el total del servicio.</li>
                    </ul>
                    <p class="tip">Consejo: verifica que todos los datos sean correctos antes de guardar los cambios.</p>
               </div>
          </div>
     </main>
     <script src="javascript/usuario.js"></script>
</body>
</html>