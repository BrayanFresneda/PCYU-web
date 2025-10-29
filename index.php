<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Papelería PCYU</title>
    <link rel="stylesheet" href="style/styleindex.css">
</head>
<body>
<header class="header">
    <div class="container">
        <div class="logo">Papelería <span>PCYU</span></div>
        <nav class="navbar">
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="productos.php">Productos</a></li>
                <li><a href="carrito.php">🛒 Carrito</a></li>
                <?php if (isset($_SESSION['rol'])): ?>
                    <li><a href="logout.php">Cerrar sesión</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="registro.php">Registro</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>

<main class="container">
    <h1>Bienvenidos a PCYU</h1>
    <p>Encuentra todo para tus estudios y oficina al mejor precio.</p>
</main>
</body>
</html>
