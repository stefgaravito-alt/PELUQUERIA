<?php
include("../controlador/conexion.php");
session_start();

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$porPagina = 5;

$totalSql = "SELECT COUNT(*) AS total FROM cita";
$totalConsulta = $conexion->prepare($totalSql);
$totalConsulta->execute();
$totalCitas = (int) $totalConsulta->fetch(PDO::FETCH_ASSOC)['total'];

$totalPaginas = max(1, (int) ceil($totalCitas / $porPagina));
$page = min($page, $totalPaginas);

$paginasPorBloque = 6;
$bloqueActual = intdiv($page - 1, $paginasPorBloque);
$inicioBloque = $bloqueActual * $paginasPorBloque + 1;
$finBloque = min($totalPaginas, $inicioBloque + $paginasPorBloque - 1);

$offset = ($page - 1) * $porPagina;

$sql = "SELECT idCita, servicio, fecha, horaInicio, horaFinal, estado, observacion, totalServicio
        FROM cita
        ORDER BY idCita
        LIMIT :limit OFFSET :offset";

$consulta = $conexion->prepare($sql);
$consulta->bindValue(':limit', $porPagina, PDO::PARAM_INT);
$consulta->bindValue(':offset', $offset, PDO::PARAM_INT);
$consulta->execute();
$cita = $consulta->fetchAll(PDO::FETCH_ASSOC);

// Consulta corregida: Traemos solo los campos que sabemos con certeza que existen en tu tabla 'usuario'
$sql = "SELECT idUsuario, tipoDocumento, numDocumento, nombreCompleto, direccion, telefono, email, genero, contraseña, estadoUsu FROM usuario ORDER BY idUsuario";
$consulta = $conexion->prepare($sql);
$consulta->execute();
$usuarios = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">

<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Usuario</title>
     <link rel="stylesheet" href="css/listadoC.css">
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
                              <li> <a class="sub-menu-link" href="listadoU.php">Listado de usuarios</a></li>
                              <li> <a class="sub-menu-link" href="crearU.php">Crear un usuario</a></li>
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
                    <li class="menu-item menu-item-dropdown active">
                         <a href="#" class="menu-link">
                              <i class='bx bx-file-blank'></i>
                              <span>Citas</span>
                              <i class='bx bx-chevron-down'></i>
                         </a>
                         <ul class="sub-menu">
                              <li> <a class="sub-menu-link active" href="#">Listado de citas</a></li>
                              <li> <a class="sub-menu-link" href="CrearC.php">Crear citas</a></li>
                         </ul>
                    </li>
                    <li class="menu-item menu-item-dropdown">
                         <a href="#" class="menu-link">
                              <i class='bx bx-file-blank'></i>
                              <span>Insumos</span>
                              <i class='bx bx-chevron-down'></i>
                         </a>
                         <ul class="sub-menu">
                              <li> <a class="sub-menu-link " href="listadoI.php">Listado de insumos</a></li>
                              <li> <a class="sub-menu-link" href="CrearI.php">Crear insumos</a></li>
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
                         <span class="name"><?php echo $usuarios['nombreCompleto'] ?></span>
                         <span class="email"><?php echo $usuarios ['email'] ?></span>
                      </div>
                      <div class="user-icon">
                         <a href="../controlador/cerrarSesion.php">
                         <i class='bx bx-exit'></i></a>
                      </div>
               </div>
          </div>
     </div>
     <main>
          <div class="dashboard-grid">
               <div class="caja tabla-wrapper">
                    <div class="tabla-container">
                         <h2>Listado de Citas</h2>
                         <div class="tabla-info">
                              <span>Mostrando <?= count($cita) ?> de <?= $totalCitas ?> citas</span>
                              <span>Página <?= $page ?> de <?= $totalPaginas ?></span> 
                         </div>
                         <table class="tabla-usuarios">
                              <thead>
                                   <tr>
                                        <th>Servicio</th>
                                        <th>Fecha</th>
                                        <th>Hora inicio </th>
                                        <th>Hora fin </th>
                                        <th>Estado de la Cita</th>
                                        <th>Observaciones</th>
                                        <th>Total a pagar</th>
                                        <th>Acciones</th>
                                   </tr>
                              </thead>
                              <tbody>
                                   <?php if (count($cita) > 0): ?>
                                        <?php foreach ($cita as $cita): ?>
                                        <tr>
                                             <td><?= htmlspecialchars($cita['servicio'] ?? 'cita') ?></td>
                                             <td><?= htmlspecialchars($cita['fecha'] ?? '') ?></td>
                                             <td><?= htmlspecialchars($cita['horaInicio'] ?? '-') ?></td>
                                             <td><?= htmlspecialchars($cita['horaFinal'] ?? '-') ?></td>
                                             <td><span class="estado activo"><?= htmlspecialchars($cita['estado'] ?? '-') ?></span></td>
                                             <td><?= htmlspecialchars($cita['observacion'] ?? '-') ?></td>
                                             <td><?= htmlspecialchars($cita['totalServicio'] ?? '-') ?></td>
                                             <td>
                                                  <div class="acciones">
                                                      <a class="btn-accion editar" href="editarC.php?id=<?= $cita['idCita'] ?>" title="Actualizar"><i class='bx bx-edit'></i></a>
                                                      <form action="../controlador/citas.php" method="POST" style="display:inline;">
                                                            <input type="hidden" name="idCita" value="<?= $cita['idCita'] ?>">
                                                            <button type="submit" name="eliminar_cita" class="btn-accion eliminar" title="Eliminar">
                                                            <i class='bx bx-trash'></i>
                                                            </button>
                                                       </form>
                                                  </div>
                                             </td>
                                        </tr>
                                        <?php endforeach; ?>
                                   <?php else: ?>
                                        <tr>
                                             <td colspan="8" class="sin-datos">No hay usuarios registrados.</td>
                                        </tr>
                                   <?php endif; ?>
                              </tbody>
                         </table>
                         <div class="paginacion">
                              <a class="btn-pag" href="?page=<?= max(1, $inicioBloque - $paginasPorBloque) ?>" <?= $inicioBloque <= 1 ? 'aria-disabled="true" tabindex="-1"' : '' ?>>Anterior</a>

                              <?php for ($i = $inicioBloque; $i <= $finBloque; $i++): ?>
                                   <a class="btn-pag <?= $i === $page ? 'actual' : '' ?>" href="?page=<?= $i ?>"><?= $i ?></a>
                              <?php endfor; ?>

                              <a class="btn-pag" href="?page=<?= min($totalPaginas, $finBloque + 1) ?>" <?= $finBloque >= $totalPaginas ? 'aria-disabled="true" tabindex="-1"' : '' ?>>Siguiente</a>
                         </div>
                    </div>
               </div>
          </div>
     </main>
     <script src="javascript/usuario.js"></script>
</body>

</html>