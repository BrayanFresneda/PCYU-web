<?php
session_start();
include('conexion.php');

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'vendedor') {
    header('Location: productos.php');
    exit;
}

$id_vendedor = intval($_SESSION['id_usuario']);

// Evitar inyección: usar consulta preparada
$stmt = $conex->prepare("SELECT id_producto, nombre_producto, descripcion, precio, categoria, imagen_url FROM productos WHERE id_vendedor = ?");
if (!$stmt) {
    die("Error en la consulta: " . $conex->error);
}
$stmt->bind_param("i", $id_vendedor);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Productos - PCYU</title>
    <link rel="stylesheet" href="style/stylemisproductos.css">
</head>
<body>
    <a href="pagin_vendedor.php" class="btn-volver">↩Volver</a> 
<header>
    <h1>Mis Productos</h1>
    <a href="crear_producto.php" class="btn-agregar">+ Agregar producto</a>
</header>

<main>
    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Imagen</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Categoría</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($p = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php
                            $img = $p['imagen_url'] ?? '';
                            // Si la ruta ya contiene uploads/ no lo dupliques
                            if ($img === '') {
                                $img_src = 'https://cdn-icons-png.flaticon.com/512/3081/3081559.png';
                            } elseif (strpos($img, 'uploads/') === 0 || strpos($img, 'http') === 0) {
                                $img_src = $img;
                            } else {
                                $img_src = 'uploads/' . $img;
                            }
                            ?>
                            <img src="<?php echo htmlspecialchars($img_src); ?>" alt="Producto" width="80">
                        </td>
                        <td><?php echo htmlspecialchars($p['nombre_producto']); ?></td>
                        <td>$<?php echo number_format($p['precio'], 2); ?></td>
                        <td><?php echo htmlspecialchars($p['categoria']); ?></td>
                        <td>
                            <a href="editar_producto.php?id=<?php echo $p['id_producto']; ?>" class="btn-editar">Editar</a>
                            <a href="eliminar_producto.php?id=<?php echo $p['id_producto']; ?>" class="btn-eliminar" onclick="return confirm('¿Eliminar producto?')"> Eliminar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="no-productos">No has agregado ningún producto aún.</p>
    <?php endif; ?>
</main>
</body>
</html>