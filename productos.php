<?php
include('conexion.php');
session_start();

// Verificar si se seleccionó una categoría
$categoriaSeleccionada = isset($_GET['categoria']) ? $_GET['categoria'] : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos - Papelería PCYU</title>
    <link rel="stylesheet" href="style/styleproductos.css">
</head>
<body>

<header class="header">
    <div class="container">
        <div class="logo">Papelería <span>PCYU</span></div>
        <nav class="navbar">
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="carrito.php">🛒 Carrito</a></li>
                <?php if (isset($_SESSION['rol'])): ?>
                    <li><a href="logout.php">Cerrar sesión</a></li>
                <?php else: ?>
                    <li><a href="login.php">Iniciar sesión</a></li>
                    <li><a href="registro.php">Registrarse</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>

<main class="container">
    <h1>Catálogo de productos</h1>

    <!-- Menú desplegable de categorías -->
    <form method="GET" action="productos.php" class="filtro-categorias">
        <label for="categoria">Filtrar por categoría:</label>
        <select name="categoria" id="categoria" onchange="this.form.submit()">
            <option value="">-- Todas las categorías --</option>
            <option value="Cuadernos" <?php if($categoriaSeleccionada=="Cuadernos") echo "selected"; ?>>Cuadernos</option>
            <option value="Útiles de escritura" <?php if($categoriaSeleccionada=="Útiles de escritura") echo "selected"; ?>>Útiles de escritura</option>
            <option value="Arte" <?php if($categoriaSeleccionada=="Arte") echo "selected"; ?>>Arte</option>
            <option value="Tecnología" <?php if($categoriaSeleccionada=="Tecnología") echo "selected"; ?>>Tecnología</option>
            <option value="Oficina" <?php if($categoriaSeleccionada=="Oficina") echo "selected"; ?>>Oficina</option>
            <option value="Escolar" <?php if($categoriaSeleccionada=="Escolar") echo "selected"; ?>>Escolar</option>
        </select>
    </form>

    <div class="productos-lista">
    <?php
    // Consulta SQL con filtro de categoría
    if ($categoriaSeleccionada != '') {
        $stmt = $conex->prepare("SELECT p.*, u.nombre AS vendedor FROM productos p 
                                LEFT JOIN usuarios u ON p.id_vendedor = u.id_usuario 
                                WHERE p.categoria = ? ORDER BY p.id_producto DESC");
        $stmt->bind_param("s", $categoriaSeleccionada);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $result = mysqli_query($conex, "SELECT p.*, u.nombre AS vendedor FROM productos p 
                                        LEFT JOIN usuarios u ON p.id_vendedor = u.id_usuario 
                                        ORDER BY p.id_producto DESC");
    }

    // Mostrar productos
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='producto'>";

        // Asegurar que solo se acepten PNG
        $imagen = htmlspecialchars($row['imagen_url'] ?? '');
        if (empty($imagen) || !str_ends_with(strtolower($imagen), '.png')) {
            $imagen = 'https://cdn-icons-png.flaticon.com/512/3081/3081559.png';
        }

        echo "<div class='producto-imagen'><img src='{$imagen}' alt='producto'></div>";
        echo "<div class='producto-info'>";
        echo "<h3>" . htmlspecialchars($row['nombre_producto']) . "</h3>";
        echo "<p class='descripcion'>" . htmlspecialchars($row['descripcion']) . "</p>";
        echo "<p><strong>Precio:</strong> $" . number_format($row['precio'], 2) . "</p>";
        echo "<p><strong>Categoría:</strong> " . htmlspecialchars($row['categoria']) . "</p>";
        echo "<p><strong>Vendedor:</strong> " . htmlspecialchars($row['vendedor']) . "</p>";

        // Botones según el rol
        if (!isset($_SESSION['id_usuario'])) {
            echo "<a href='login.php' class='btn-carrito'>🛒 Añadir al carrito</a>";
        } elseif ($_SESSION['rol'] === 'cliente') {
            echo "<form action='carrito.php' method='POST' class='form-carrito'>
                    <input type='hidden' name='id_producto' value='{$row['id_producto']}'>
                    <input type='number' name='cantidad' value='1' min='1' class='cantidad'>
                    <button type='submit' class='btn-carrito'> Añadir al carrito</button>
                </form>";
        } elseif ($_SESSION['rol'] === 'vendedor' && $_SESSION['id_usuario'] == $row['id_vendedor']) {
            echo "<div class='acciones-vendedor'>
                    <a href='editar_producto.php?id={$row['id_producto']}' class='btn-editar'> Editar</a>
                    <a href='eliminar_producto.php?id={$row['id_producto']}' class='btn-eliminar' onclick='return confirm(\"¿Eliminar este producto?\")'>Eliminar</a>
                </div>";
        }

        echo "</div></div>";
    }
    ?>
    </div>
</main>

</body>
</html>