<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$sql = "SELECT nombre AS nombre, email AS correo, rol FROM usuarios WHERE id_usuario = ?";
$stmt = $conex->prepare($sql);
if (!$stmt) {
    die("Error al preparar la consulta: " . $conexion->error);
}
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel del Vendedor - PCYU</title>
    <link rel="stylesheet" href="style/panel.css">
</head>
<body>

    <!-- ======== NAVBAR ======== -->
    <nav class="navbar">
        <div class="navbar-logo"> Papelería PCYU</div>

        <!-- Botón hamburguesa -->
        <div class="menu-toggle" id="menu-toggle">☰</div>

        <!-- Menú principal -->
        <ul class="navbar-links" id="navbar-links">
            <li><a href="#">Inicio</a></li>

            <li class="dropdown">
                <a href="#"> Productos ▾</a>
                <div class="dropdown-content">
                    <a href="mis_productos.php">Mis productos</a>
                    <a href="crear_producto.php">Añadir nuevo</a>
                </div>
            </li>

            <li><a href="pedidos.php"> Pedidos</a></li>
            <li><a href="facturacion.php"> Facturación</a></li>
            <li><a href="inventario.php">Inventario</a></li>
            <li><a href="notificaciones.php">Notificaciones</a></li>
        </ul>

        <!-- Usuario -->
        <div class="navbar-user">
            <span>👤 <?php echo htmlspecialchars($usuario['nombre']); ?></span>
            <div class="dropdown-user">
                <button class="user-btn">⚙️</button>
                <div class="dropdown-content-user">
                    <a href="editar_usuario.php?id=<?php echo $id_usuario; ?>">Modificar datos</a>
                    <a href="logout.php" class="cerrar">Cerrar sesión</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- ======== CONTENIDO PRINCIPAL ======== -->
    <main class="contenido">
        <h1>Bienvenido, <?php echo htmlspecialchars($usuario['nombre']); ?> 👋</h1>
        <p>Desde este panel puedes gestionar tus productos, pedidos y facturación.</p>
    </main>

    <script>
        // Mostrar u ocultar menú principal
        document.getElementById('menu-toggle').addEventListener('click', function() {
            document.getElementById('navbar-links').classList.toggle('active');
        });
    </script>

</body>
</html>
