<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style/stylelogin.css">
</head>
<body>
    <!-- Flecha de regreso al inicio -->
    <a href="index.php" class="back-home">
        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="none" stroke="#1976d2" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <line x1="19" y1="12" x2="5" y2="12"/>
            <polyline points="12 19 5 12 12 5"/>
        </svg>
        Inicio
    </a>

    <div class="container">
        <div class="imagenlogin">
            <img src="https://previews.123rf.com/images/olegtoka/olegtoka1709/olegtoka170900015/85454831-illustration-of-set-stationery-for-studying-and-office.jpg" alt="imagen login">
        </div>
        
        <div class="form">
            <form action="login_init.php" method="POST">
                <h1>Iniciar Sesión</h1>
                <label>Email</label>
                <input type="email" name="email" placeholder="Ingrese su correo" required>

                <label>Contraseña</label>
                <input type="password" name="password" placeholder="Ingrese su contraseña" required>

                <button type="submit">Ingresar</button>
            </form>
        </div>
    </div>
</body>
</html>
