<?php
session_start();
include('conexion.php');
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'vendedor') {
    header("Location: productos.php");
    exit();
}

$id_producto = $_GET['id'];
$id_vendedor = $_SESSION['id_usuario'];

$stmt = $conex->prepare("DELETE FROM productos WHERE id_producto=? AND id_vendedor=?");
$stmt->bind_param("ii", $id_producto, $id_vendedor);
if ($stmt->execute()) {
    echo "<script>alert('Producto eliminado correctamente'); window.location='mis_productos.php';</script>";
} else {
    echo "<script>alert('Error al eliminar el producto');</script>";
}
?>
