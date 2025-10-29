<?php
session_start();
include('conexion.php');

// Verificar si hay sesión activa
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

// Si el formulario fue enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $correo = $_POST['email'];
    $contrasena = $_POST['contrasena'];

    // Si se cambia la contraseña, la actualizamos
    if (!empty($contrasena)) {
        $hash = password_hash($contrasena, PASSWORD_DEFAULT);
        $stmt = $conex->prepare("UPDATE usuarios SET nombre=?, email=?, contrasena=? WHERE id_usuario=?");
        $stmt->bind_param("sssi", $nombre, $correo, $hash, $id_usuario);
    } else {
        $stmt = $conex->prepare("UPDATE usuarios SET nombre=?, email=? WHERE id_usuario=?");
        $stmt->bind_param("ssi", $nombre, $correo, $id_usuario);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Datos actualizados correctamente'); window.location='pagin_vendedor.php';</script>";
    } else {
        echo "<script>alert('Error al actualizar los datos');</script>";
    }
}

// Consultar los datos actuales del usuario
$stmt = $conex->prepare("SELECT nombre, email FROM usuarios WHERE id_usuario = ?");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Datos - Papelería PCYU</title>
    <link rel="stylesheet" href="style/styleverdatos.css">
</head>
<body>

<header class="header">
    <div class="container-header">
        <h1>Modificar mis datos</h1>
    </div>
</header>

<main class="container">
    <form method="POST" class="formulario">
        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>

        <label>Correo electrónico:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>

        <label>Contraseña (dejar en blanco si no desea cambiarla):</label>
        <input type="password" name="contrasena" placeholder="Nueva contraseña">

        <div class="botones">
            <button type="submit" class="btn-guardar">Guardar cambios</button>
            <a href="pagin_vendedor.php" class="btn-volver">↩Volver</a>
        </div>
    </form>
</main>

</body>
</html>
