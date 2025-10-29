<?php
session_start();
include('conexion.php');

// Verifica si el usuario está autenticado
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit();
}

// Obtiene los datos del usuario logueado
$id_usuario = $_SESSION['id_usuario'];
$query = $conex->prepare("SELECT nombre, correo, rol FROM usuarios WHERE id_usuario = ?");
$query->bind_param("i", $id_usuario);
$query->execute();
$result = $query->get_result();
$usuario = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Control - Papelería PCYU</title>
    <link rel="stylesheet" href="panel.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">📘 Papelería PCYU</div>
        <ul class="menu">
            <li><a href="#" class="active">🏠 Inicio</a></li>
            <li class="dropdown">
                <a href="#">📦 Productos ▾</a>
                <div class="dropdown-content">
                    <a href="mis_productos.php">Mis productos</a>
                    <a href="crear_producto.php">Añadir nuevo</a>
                </div>
            </li>
            <li><a href="pedidos.php">🧾 Pedidos</a></li>
            <li><a href="facturacion.php">💰 Facturación</a></li>
            <li><a href="inventario.php">📋 Inventario</a></li>
            <li><a href="notificaciones.php">🔔 Notificaciones</a></li>
        </ul>

        <div class="usuario">
            <span>👤 <?php echo htmlspecialchars($usuario['nombre']); ?></span>
            <div class="dropdown-user">
                <button class="user-btn">⚙️</button>
                <div class="dropdown-content-user">
                    <a href="editar_usuario.php?id=<?php echo $id_usuario; ?>">Modificar datos</a>
                    <a href="logout.php" class="cerrar">🚪 Cerrar sesión</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="contenido">
        <h1>Bienvenido, <?php echo htmlspecialchars($usuario['nombre']); ?> 👋</h1>
        <p>Selecciona una opción del menú para gestionar tu papelería.</p>
    </main>
</body>
</html>
