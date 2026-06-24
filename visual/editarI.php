<?php
include ("../controlador/conexion.php");
session_start();

if (isset($_GET['id'])) {
    $idEditar = $_GET['id'];
   $sql = "SELECT idInsumo, nombreInsumo, descripcionInsumo, categoriaInsumo, fechaVencimiento, stockActual, horaActualizacion
        FROM insumo
        WHERE idInsumo = :id";

    $consulta = $conexion->prepare($sql);
    $consulta->execute([':id' => $idEditar]);
    $insumo = $consulta->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Actualizar Insumo - D'juan Carlos Peluqueria</title>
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
                              <li> <a class="sub-menu-link" href="#">Crear insumos</a></li>
                              <li> <a class="sub-menu-link active" href="#">Actualizar insumos</a></li>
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
                    <form method="POST" action="../controlador/insumo.php">
                        <h2>Editar Insumo</h2>
                        <p class="tip">Completa los datos del insumo para Actualizarlo correctamente.</p>
                        
                        <input type="hidden" name="idInsumo" value="<?= htmlspecialchars($insumo['idInsumo'] ?? '') ?>">
                        
                        <input type="text" name="NombreI" required value="<?= htmlspecialchars($insumo['nombreInsumo'] ?? '') ?>" placeholder="Nombre del insumo">
                        
                        <textarea class="descripcion" name="Descripcion" required placeholder="Descripción del insumo" rows="3"><?= htmlspecialchars($insumo['descripcionInsumo'] ?? '') ?></textarea>
                        
                        <select name="categoria" required>
                            <option value="">Categoría</option>
                            <?php
                            // Array dinámico para marcar la opción que corresponda según la base de datos
                            $categorias = ["Tintes", "shampoo y tratamientos", "Pelo", "Herramienta", "Estetica", "Pestañas", "Uñas", "Cosmético", "Accesorio"];
                            foreach($categorias as $cat) {
                                $selected = (isset($insumo['categoriaInsumo']) && $insumo['categoriaInsumo'] == $cat) ? 'selected' : '';
                                echo "<option value='$cat' $selected>$cat</option>";
                            }
                            ?>
                        </select>

                        <input type="number" name="stock" required min="1" max="70" value="<?= htmlspecialchars($insumo['stockActual'] ?? '') ?>" placeholder="Cantidad">
                        
                        <div class="field-group">
                             <small class="field-hint">Fecha de Vencimiento</small>
                             <input type="date" name="Fecha" required min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($insumo['fechaVencimiento'] ?? '') ?>">
                        </div>
                        <div class="field-group">
                             <small class="field-hint">Hora de Actualización</small>
                             <input type="time" name="Hora" required value="<?= htmlspecialchars($insumo['horaActualizacion'] ?? '') ?>">
                        </div>
                        
                        <button type="submit" name="guardar_insumo">Actualizar datos del insumo</button>
                    </form>
               </div>
               <div class="instrucciones">
                    <h2>Instrucciones para Actualizar un insumo</h2>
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