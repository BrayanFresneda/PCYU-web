<?php
session_start();
include('conexion.php');
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'cliente') {
    header('Location: login.php');
    exit;
}

if (!isset($_SESSION['carrito'])) $_SESSION['carrito'] = [];

// Añadir al carrito vía POST
if ($_SERVER['REQUEST_METHOD'] == 'POST' and isset($_POST['id_producto'])) {
    $id_producto = intval($_POST['id_producto']);
    $cantidad = max(1, intval($_POST['cantidad']));

    $encontrado = false;
    foreach ($_SESSION['carrito'] as &$item) {
        if ($item['id_producto'] === $id_producto) {
            $item['cantidad'] += $cantidad;
            $encontrado = true;
            break;
        }
    }
    if (!$encontrado) {
        $_SESSION['carrito'][] = ['id_producto' => $id_producto, 'cantidad' => $cantidad];
    }
    header('Location: carrito.php');
    exit;
}

// Mostrar carrito
?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Carrito</title></head><body>
<h1>Carrito</h1><a href="productos.php">Seguir comprando</a> | <a href="finalizar_pedido.php">Finalizar compra</a>
<?php
if (empty($_SESSION['carrito'])) {
    echo '<p>Tu carrito está vacío.</p>';
} else {
    $total = 0;
    echo '<ul>';
    foreach ($_SESSION['carrito'] as $item) {
        $id = intval($item['id_producto']);
        $cant = intval($item['cantidad']);
        $q = mysqli_query($conex, "SELECT nombre_producto, precio FROM productos WHERE id_producto=$id");
        $r = mysqli_fetch_assoc($q);
        $subtotal = $r['precio'] * $cant;
        $total += $subtotal;
        echo '<li>' . htmlspecialchars($r['nombre_producto']) . ' x ' . $cant . ' - $' . number_format($subtotal,2) . '</li>';
    }
    echo '</ul>';
    echo '<h3>Total: $' . number_format($total,2) . '</h3>';
}
?>
</body></html>