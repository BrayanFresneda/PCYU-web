<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql = "SELECT id_usuario, nombre, password, rol FROM usuarios WHERE email = ?";
    $stmt = mysqli_prepare($conex, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        // Intentar verificar contraseña hasheada
        if (password_verify($password, $row['password'])) {
            $ok = true;
        } else {
            // En la DB de ejemplo los passwords pueden estar en texto plano (solo para demo)
            $ok = ($password === $row['password']);
        }

        if ($ok) {
            $_SESSION['id_usuario'] = $row['id_usuario'];
            $_SESSION['nombre'] = $row['nombre'];
            $_SESSION['rol'] = $row['rol'];

            if ($row['rol'] === 'cliente') {
                header("Location: pagin_cliente.php");
            } elseif ($row['rol'] === 'vendedor') {
                header("Location: pagin_vendedor.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            echo "<script>alert('Contraseña incorrecta'); window.location='login.php';</script>";
        }
    } else {
        echo "<script>alert('No existe una cuenta con ese correo'); window.location='login.php';</script>";
    }
    mysqli_stmt_close($stmt);
}
?>