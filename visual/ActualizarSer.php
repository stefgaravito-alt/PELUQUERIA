<?php
include ("../controlador/conexion.php");
session_start();

$servicio = null;
$usuarios = [];

if (isset($_GET['id'])) {
    $idEditar = (int)$_GET['id'];
    
    // 1. CORREGIDO: Añadimos idUsuarioFK a la consulta SQL
    $sql = "SELECT idServicios, nombreServicio, descripcionServicio, categoria, precioBase, estado, idUsuarioFK
            FROM servicios
            WHERE idServicios = :id";

    $consulta = $conexion->prepare($sql);
    $consulta->execute([':id' => $idEditar]);
    $servicio = $consulta->fetch(PDO::FETCH_ASSOC);    
    
    // 2. NUEVO: Traemos la lista de usuarios activos para cargarlos en el select dinámico
    try {
        $sqlUsuarios = "SELECT idUsuario, nombreCompleto FROM usuario WHERE estadoUsu = 'Activo' ORDER BY nombreCompleto ASC";
        $consultaUsuarios = $conexion->query($sqlUsuarios);
        $usuarios = $consultaUsuarios->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Fallback en caso de que ocurra algún inconveniente consultando los usuarios
        $usuarios = [];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Actualizar Servicio - D'juan Carlos Peluqueria</title>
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
                    <li class="menu-item menu-item-dropdown active">
                         <a href="#" class="menu-link">
                              <i class='bx bx-shopping-bag'></i>
                              <span>Servicios</span>
                              <i class='bx bx-chevron-down'></i>
                         </a>
                         <ul class="sub-menu">
                              <li> <a class="sub-menu-link active" href="#">Listado de servicios</a></li>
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
                    <form method="POST" action="../controlador/servicio.php">
                        <h2>Editar Servicio</h2>
                        <p class="tip">Completa los datos del Servicio para Actualizarlo correctamente.</p>
                        
                        <input type="hidden" name="idServicios" value="<?= htmlspecialchars($servicio['idServicios'] ?? '') ?>">

                        <h3>Nombre Servicio</h3>
                        <input type="text" name="nombreServicio" required value="<?= htmlspecialchars($servicio['nombreServicio'] ?? '') ?>" placeholder="Nombre del servicio">
                        
                        <h3>Descripción</h3>
                        <textarea class="descripcion" name="descripcionServicio" required placeholder="Descripción del servicio" rows="3"><?= htmlspecialchars($servicio['descripcionServicio'] ?? '') ?></textarea>
                        
                        <h3>Categoría</h3>
                        <select name="categoria" required>
                            <option value="">Categoría</option>
                            <?php
                            $categorias = ["Tintes", "shampoo y tratamientos", "Pelo", "Pestañas", "Uñas"];
                            foreach($categorias as $cat) {
                                $selected = (isset($servicio['categoria']) && $servicio['categoria'] == $cat) ? 'selected' : '';
                                echo "<option value='$cat' $selected>$cat</option>";
                            }
                            ?>
                        </select>
                        
                        <h3>Estado</h3>
                        <select name="estado" required>
                            <option value="">Seleccione estado</option>
                            <option value="Disponible" <?= ($servicio['estado'] ?? '') === 'Disponible' ? 'selected' : '' ?>>Disponible</option>
                            <option value="Inactivo" <?= ($servicio['estado'] ?? '') === 'Inactivo' ? 'selected' : '' ?>>Inactivo</option>
                        </select>

                        <h3>Colaborador / Estilista Asignado</h3>
                        <select name="idUsuarioFK" required>
                            <option value="">Seleccione el colaborador encargado</option>
                            <?php foreach ($usuarios as $u): ?>
                                <option value="<?= $u['idUsuario'] ?>" <?= (isset($servicio['idUsuarioFK']) && $servicio['idUsuarioFK'] == $u['idUsuario']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($u['nombreCompleto']) ?> (ID: <?= $u['idUsuario'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        
                        <h3>Precio</h3>
                        <input type="number" name="precioBase" required min="1" max="7000000" value="<?= htmlspecialchars($servicio['precioBase'] ?? '') ?>" placeholder="Precio Base">
                    
                        <br><br>
                        <button type="submit" name="guardar_servicio">Actualizar datos del servicio</button>
                    </form>
               </div>
               <div class="instrucciones">
                    <h2>Instrucciones para Actualizar un servicio</h2>
                    <p class="tip">Usa estos datos como guía para que el registro sea claro y ordenado.</p>
                    <ul class="instruction-list">
                         <li>Escribe el nombre del servicio completo y sin abreviaturas.</li>
                         <li>En la descripción indica su uso, presentación o detalle importante.</li>
                         <li>Selecciona la categoría correcta para organizar mejor el catálogo.</li>
                         <li>Asegúrate de asignar un colaborador activo encargado del servicio.</li>
                         <li>El precio debe ser un valor numérico real ajustado a las tarifas vigentes.</li>
                    </ul>
                    <p class="tip">Consejo: Si el servicio dejará de ofrecerse temporalmente, cambia su estado a "Inactivo" en lugar de eliminarlo para preservar el historial de citas pasadas.</p>
               </div>
          </div>
     </main>
     <script src="javascript/usuario.js"></script>
</body>
</html>