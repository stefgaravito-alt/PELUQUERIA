<?php
include("../controlador/conexion.php");
session_start();

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$porPagina = 6;

$totalSql = "SELECT COUNT(*) AS total FROM servicios";
$totalConsulta = $conexion->prepare($totalSql);
$totalConsulta->execute();
$totalServicios = (int) $totalConsulta->fetch(PDO::FETCH_ASSOC)['total'];

$totalPaginas = max(1, (int) ceil($totalServicios / $porPagina));
$page = min($page, $totalPaginas);

$paginasPorBloque = 6;
$bloqueActual = intdiv($page - 1, $paginasPorBloque);
$inicioBloque = $bloqueActual * $paginasPorBloque + 1;
$finBloque = min($totalPaginas, $inicioBloque + $paginasPorBloque - 1);

$offset = ($page - 1) * $porPagina;

$sql = "SELECT idServicios, nombreServicio, descripcionServicio, precioBase, categoria, estado
        FROM servicios
        ORDER BY idServicios
        LIMIT :limit OFFSET :offset";
     
$consulta = $conexion->prepare($sql);
$consulta->bindValue(':limit', $porPagina, PDO::PARAM_INT);
$consulta->bindValue(':offset', $offset, PDO::PARAM_INT);
$consulta->execute();
$servicios = $consulta->fetchAll(PDO::FETCH_ASSOC);

// Corregido el espacio en blanco extraño al inicio de estas líneas
$sql = "SELECT idServicios, nombreServicio, descripcionServicio, precioBase, categoria, estado
        FROM servicios WHERE idServicios = ?";

$consulta = $conexion->prepare($sql);
// Asegúrate de que $_SESSION['documento'] exista antes de ejecutar esto para evitar advertencias futuras
$consulta->execute([$_SESSION['documento'] ?? 0]);
$usuario_array = $consulta->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">

<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Usuario</title>
     <link rel="stylesheet" href="css/listadoI.css">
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
                         <a href="Administrador.php" class="menu-link">
                              <i class='bx bx-shopping-bag'></i>
                              <span>Usuarios</span>
                              <i class='bx bx-chevron-down'></i>
                         </a>
                         <ul class="sub-menu">
                              <li> <a class="sub-menu-link" href="ListadoU.php">Listado de usuarios</a></li>
                              <li> <a class="sub-menu-link" href="crearU.php">Crear un usuario</a></li>
                         </ul>
                    </li>
                    <li class="menu-item menu-item-dropdown active">
                        <a href="#" class="menu-link">
                            <i class='bx bx-shopping-bag'></i>
                            <span>Servicios</span>
                            <i class='bx bx-chevron-down'></i>
                        </a>
                        <ul class="sub-menu">
                            <li><a class="sub-menu-link active" href="ListadoSer.php">Listado de servicios</a></li>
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
                              <li> <a class="sub-menu-link" href="ListadoC.php">Listado de citas</a></li>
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
                              <li> <a class="sub-menu-link" href="ListadoI.php">Listado de insumos</a></li>
                              <li> <a class="sub-menu-link" href="CrearI.php">Crear insumos</a></li>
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
                         <a href="controlador/cerrarSesion.php">
                              <i class='bx bx-exit'></i></a>
                    </div>
               </div>
          </div>
     </div>
      <main>
          <div class="dashboard-grid">
               <div class="caja tabla-wrapper">
                    <div class="tabla-container">
                         <h2>Listado de Servicios</h2>
                         <div class="tabla-info">
                              <span>Mostrando <?= count($servicios) ?> de <?= $totalServicios ?> servicios</span>     
                              <span>Página <?= $page ?> de <?= $totalPaginas ?></span> 
                         </div>
                         <table class="tabla-usuarios">
                              <thead>
                                   <tr>
                                        <th>Nombre Servicio</th>
                                        <th>Descripcion</th>
                                        <th>Precio Base</th>
                                        <th>Categoría</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                   </tr>
                              </thead>
                              <tbody>
                                   <?php if (count($servicios) > 0): ?>
                                        <?php foreach ($servicios as $servicio): ?>
                                        <tr>
                                             <td><?= htmlspecialchars($servicio['nombreServicio'] ?? 'servicio') ?></td>
                                             <td><?= htmlspecialchars($servicio['descripcionServicio'] ?? '') ?></td>
                                             <td><?= htmlspecialchars($servicio['precioBase'] ?? '-') ?></td>
                                             <td><?= htmlspecialchars($servicio['categoria'] ?? '-') ?></td>
                                             <td><span class="estado <?= strtolower($servicio['estado']) === 'activo' ? 'activo' : 'inactivo' ?>"><?= htmlspecialchars($servicio['estado'] ?? '-') ?></span></td>
                                             <td>
                                                   <div class="acciones">
                                                      <a class="btn-accion editar" href="ActualizarSer.php?id=<?= $servicio['idServicios'] ?>" title="Actualizar"><i class='bx bx-edit'></i></a>
                                                      <form action="../controlador/servicio.php" method="POST" style="display:inline;">
                                                            <input type="hidden" name="idServicios" value="<?= $servicio['idServicios'] ?>">
                                                            <button type="submit" name="eliminar_servicio" class="btn-accion eliminar" title="Eliminar">
                                                            <i class='bx bx-trash'></i>
                                                            </button>
                                                       </form>
                                             </td>
                                        </tr>
                                        <?php endforeach; ?>
                                   <?php else: ?>
                                        <tr>
                                             <td colspan="6" class="sin-datos">No hay servicios registrados.</td>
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