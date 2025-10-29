<?php
session_start();
include('conexion.php');
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'cliente') {
    header('Location: login.php');
    exit;
}
$id_cliente = $_SESSION['id_usuario'];
?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Historial</title></head><body>
<h1>Historial de pedidos</h1><a href="pagin_cliente.php">Volver</a>
<?php
$res = mysqli_query($conex, "SELECT p.id_pedido, pr.nombre_producto, p.cantidad, p.total, p.fecha FROM pedidos p JOIN productos pr ON p.id_producto=pr.id_producto WHERE p.id_cliente=$id_cliente ORDER BY p.fecha DESC");
if (mysqli_num_rows($res) > 0) {
    echo '<table border="1" cellpadding="6"><tr><th>ID</th><th>Producto</th><th>Cantidad</th><th>Total</th><th>Fecha</th></tr>';
    while ($row = mysqli_fetch_assoc($res)) {
        echo '<tr><td>' . $row['id_pedido'] . '</td><td>' . htmlspecialchars($row['nombre_producto']) . '</td><td>' . $row['cantidad'] . '</td><td>$' . number_format($row['total'],2) . '</td><td>' . $row['fecha'] . '</td></tr>';
    }
    echo '</table>';
} else {
    echo '<p>No tienes pedidos.</p>';
}
?>
</body></html>