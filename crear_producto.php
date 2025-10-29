<?php
session_start();
include('conexion.php');

// Verificar que sea vendedor
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'vendedor') {
    header("Location: productos.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST['nombre_producto']);
    $descripcion = trim($_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    $categoria = trim($_POST['categoria']);
    $id_vendedor = $_SESSION['id_usuario'];

    // Manejo de imagen
    $imagen_url = "";

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
        $nombreArchivo = $_FILES['imagen']['name'];
        $tipoArchivo = $_FILES['imagen']['type'];
        $tmpArchivo = $_FILES['imagen']['tmp_name'];

        // Validar extensión PNG
        $extension = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));
        if ($extension !== 'png') {
            echo "<script>alert('Solo se permiten imágenes en formato PNG'); window.history.back();</script>";
            exit();
        }

        // Crear carpeta "uploads" si no existe
        $carpetaDestino = "uploads/";
        if (!file_exists($carpetaDestino)) {
            mkdir($carpetaDestino, 0777, true);
        }

        // Nombre único
        $nombreUnico = uniqid('img_') . '.png';
        $rutaDestino = $carpetaDestino . $nombreUnico;

        // Mover imagen al servidor
        if (move_uploaded_file($tmpArchivo, $rutaDestino)) {
            $imagen_url = $rutaDestino;
        } else {
            echo "<script>alert('Error al subir la imagen'); window.history.back();</script>";
            exit();
        }
    } else {
        // Imagen por defecto
        $imagen_url = 'https://cdn-icons-png.flaticon.com/512/3081/3081559.png';
    }

    // Preparar e insertar producto
    $sql = "INSERT INTO productos (nombre_producto, descripcion, precio, categoria, id_vendedor, imagen_url)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conex->prepare($sql);

    if (!$stmt) {
        die("Error en la consulta: " . $conex->error);
    }

    $stmt->bind_param("ssdsss", $nombre, $descripcion, $precio, $categoria, $id_vendedor, $imagen_url);

    if ($stmt->execute()) {
        echo "<script>alert('Producto agregado correctamente'); window.location='mis_productos.php';</script>";
    } else {
        echo "<script>alert('Error al agregar el producto');</script>";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto - PCYU</title>
    <link rel="stylesheet" href="style/stylecrearproducto.css">
</head>
<body>
    <a href="pagin_vendedor.php" class="btn-volver">↩Volver</a>
    <div class="contenedor">
        <h2>Agregar nuevo producto</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="nombre_producto" placeholder="Nombre del producto" required>
            <textarea name="descripcion" placeholder="Descripción" required></textarea>
            <input type="number" name="precio" placeholder="Precio" step="0.01" required>
            <select name="categoria" required>
                <option value="">Seleccione categoría</option>
                <option>Cuadernos</option>
                <option>Útiles de escritura</option>
                <option>Arte</option>
                <option>Tecnología</option>
                <option>Oficina</option>
                <option>Escolar</option>
            </select>
            <label for="imagen">Imagen (.png)</label>
            <input type="file" name="imagen" accept=".png">
            <button type="submit">Guardar producto</button>
        </form>
    </div>
</body>
</html>
