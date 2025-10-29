<?php
session_start();
include('conexion.php');
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'cliente') {
    header('Location: login.php');
    exit;
}
if (empty($_SESSION['carrito'])) {
    echo "<script>alert('El carrito está vacío'); window.location='productos.php';</script>";
    exit;
}
$id_cliente = $_SESSION['id_usuario'];

mysqli_query($conex, "CREATE TABLE IF NOT EXISTS pedidos (
  id_pedido INT AUTO_INCREMENT PRIMARY KEY,
  id_cliente INT,
  id_producto INT,
  cantidad INT,
  total DECIMAL(10,2),
  fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_cliente) REFERENCES usuarios(id_usuario),
  FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

$total_pedido = 0;
foreach ($_SESSION['carrito'] as $item) {
    $id_producto = intval($item['id_producto']);
    $cantidad = intval($item['cantidad']);
    $q = mysqli_query($conex, "SELECT precio FROM productos WHERE id_producto=$id_producto");
    $r = mysqli_fetch_assoc($q);
    $subtotal = $r['precio'] * $cantidad;
    $total_pedido += $subtotal;

    $sql = "INSERT INTO pedidos (id_cliente, id_producto, cantidad, total) VALUES (?, ?, ?, ? )";
    $stmt = mysqli_prepare($conex, $sql);
    mysqli_stmt_bind_param($stmt, "iiid", $id_cliente, $id_producto, $cantidad, $subtotal);
    mysqli_stmt_execute($stmt);
}
unset($_SESSION['carrito']);
echo "<script>alert('Compra realizada. Total: $" . number_format($total_pedido,2) . "'); window.location='historial_pedidos.php';</script>";
?>