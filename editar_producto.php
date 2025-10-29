<?php
session_start();
include('conexion.php');
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'vendedor') {
    header("Location: productos.php");
    exit();
}

$id_producto = $_GET['id'];
$id_vendedor = $_SESSION['id_usuario'];

$stmt = $conex->prepare("SELECT * FROM productos WHERE id_producto=? AND id_vendedor=?");
$stmt->bind_param("ii", $id_producto, $id_vendedor);
$stmt->execute();
$result = $stmt->get_result();
$producto = $result->fetch_assoc();

if (!$producto) {
    die("Producto no encontrado.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = $_POST['nombre_producto'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $categoria = $_POST['categoria'];
    $imagen_url = trim($_POST['imagen_url']);

    if ($imagen_url !== "" && !preg_match("/\.png$/i", $imagen_url)) {
        echo "<script>alert('Solo se permiten imágenes en formato PNG'); window.history.back();</script>";
        exit();
    }

    $stmt = $conex->prepare("UPDATE productos SET nombre_producto=?, descripcion=?, precio=?, categoria=?, imagen_url=? WHERE id_producto=? AND id_vendedor=?");
    $stmt->bind_param("ssdssii", $nombre, $descripcion, $precio, $categoria, $imagen_url, $id_producto, $id_vendedor);

    if ($stmt->execute()) {
        echo "<script>alert('Producto actualizado correctamente'); window.location='mis_productos.php';</script>";
    } else {
        echo "<script>alert('Error al actualizar el producto');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
</head>
<body>
<h2>Editar Producto</h2>
<form method="POST">
    <input type="text" name="nombre_producto" value="<?php echo htmlspecialchars($producto['nombre_producto']); ?>" required><br>
    <textarea name="descripcion" required><?php echo htmlspecialchars($producto['descripcion']); ?></textarea><br>
    <input type="number" step="0.01" name="precio" value="<?php echo htmlspecialchars($producto['precio']); ?>" required><br>
    <input type="text" name="categoria" value="<?php echo htmlspecialchars($producto['categoria']); ?>" required><br>
    <input type="text" name="imagen_url" value="<?php echo htmlspecialchars($producto['imagen_url']); ?>" placeholder="URL de imagen .png"><br>
    <button type="submit">Guardar cambios</button>
</form>
</body>
</html>
