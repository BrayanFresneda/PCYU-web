<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_vendedor = $_SESSION['id_usuario'];
    $nombre = trim($_POST['nombre_producto']);
    $descripcion = trim($_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    $stock = intval($_POST['stock']);

    // Manejo de la imagen
    $imagen = null;
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $directorio = "uploads/";
        if (!file_exists($directorio)) {
            mkdir($directorio, 0777, true);
        }

        $nombreArchivo = time() . "_" . basename($_FILES['imagen']['name']);
        $rutaArchivo = $directorio . $nombreArchivo;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaArchivo)) {
            $imagen = $rutaArchivo;
        }
    }

    // Insertar en la base de datos
    $sql = "INSERT INTO productos (id_vendedor, nombre_producto, descripcion, precio, stock, imagen)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conex, $sql);
    mysqli_stmt_bind_param($stmt, "issdis", $id_vendedor, $nombre, $descripcion, $precio, $stock, $imagen);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Producto agregado correctamente'); window.location='pagin_vendedor.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conex);
    }

    mysqli_stmt_close($stmt);
}
?>


<!DOCTYPE html><html lang="es">
    <head>
    <meta charset="utf-8">
    <title>Agregar Producto</title>
    <link rel="stylesheet" href="styleproductos.css">
</head>
<body>
<h1>Agregar Producto</h1>
<form action="agregar_producto.php" method="POST" enctype="multipart/form-data">
    <label>Nombre del producto:</label>
    <input type="text" name="nombre_producto" required>

    <label>Descripción:</label>
    <textarea name="descripcion" rows="4" required></textarea>

    <label>Precio:</label>
    <input type="number" step="0.01" name="precio" required>

    <label>Stock:</label>
    <input type="number" name="stock" required>

    <label>Imagen del producto:</label>
    <input type="file" name="imagen" accept="image/*">

    <button type="submit" name="agregar">Agregar producto</button>
</form>

</body></html>