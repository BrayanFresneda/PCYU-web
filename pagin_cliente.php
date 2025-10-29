<?php
session_start();
include('conexion.php');

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'cliente') {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Cliente</title>
    <link rel="stylesheet" href="style/stylecliente.css">
</head>
<body>
<header>
    <h1>Bienvenido Cliente, <?php echo htmlspecialchars($_SESSION['nombre']); ?> </h1>
    <nav>
        <a href="carrito.php">🛒 Carrito</a> |
        <a href="historial_pedidos.php">Historial</a> |
        <a href="logout.php">Cerrar sesión</a>
    </nav>
</header>

<main>
    <h2>Productos Disponibles</h2>

    <?php
    $sql = "SELECT id_producto, nombre_producto, descripcion, precio, imagen_url FROM productos";
    $resultado = mysqli_query($conex, $sql);

    if (!$resultado) {
        die("<p style='color:red;'>Error en la consulta: " . mysqli_error($conex) . "</p>");
    }

    if (mysqli_num_rows($resultado) > 0): ?>
        <div class="productos-grid">
            <?php while ($producto = mysqli_fetch_assoc($resultado)): ?>
                <div class="producto-card">
                    <img src="<?php echo htmlspecialchars($producto['imagen_url']); ?>" alt="Imagen del producto">
                    <h3><?php echo htmlspecialchars($producto['nombre_producto']); ?></h3>
                    <p><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                    <span class="precio">$<?php echo number_format($producto['precio'], 2); ?></span>
                    <form action="agregar_carrito.php" method="POST">
                        <input type="hidden" name="id_producto" value="<?php echo $producto['id_producto']; ?>">
                        <button type="submit">Agregar al carrito</button>
                    </form>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p>No hay productos disponibles en este momento.</p>
    <?php endif; ?>
</main>

</body>
</html>