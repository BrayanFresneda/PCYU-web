<?php
include('conexion.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"/>
    <title>Registrarse</title>
    <link rel="stylesheet" href="styleregistro.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<a href="index.php">🡐 Volver al inicio</a>
<div class="title"><h1>REGISTRARSE</h1></div>
<form id="registroForm" action="send.php" method="POST">
    <label for="nombre">Nombre completo:</label>
    <input type="text" id="nombre" name="nombre" required />

    <label for="email">Correo:</label>
    <input type="email" id="email" name="email" required />

    <label for="password">Contraseña:</label>
    <input type="password" id="password" name="password" required />

    <label for="confirmPassword">Confirmar contraseña:</label>
    <input type="password" id="confirmPassword" name="confirmPassword" required />

    <label for="tipoUsuario">Tipo de usuario:</label>
    <select name="tipo" id="tipoUsuario" required>
        <option value="">Selecciona tipo de usuario</option>
        <option value="cliente">Cliente</option>
        <option value="vendedor">Vendedor</option>
    </select>

    <div id="datosVendedor" style="display:none;">
        <label for="empresa">Nombre de la empresa:</label>
        <input type="text" name="empresa" id="empresa" />

        <label for="nit">NIT:</label>
        <input type="text" name="nit" id="nit" />

        <label for="telefono">Teléfono:</label>
        <input type="tel" name="telefono" id="telefono" />
    </div>

    <div class="terminos-container">
        <input type="checkbox" id="terminosycondiciones" required />
        <label for="terminosycondiciones">Acepto los Términos y Condiciones</label>
    </div>

    <button type="submit" name="send">Registrar</button>
</form>

<script>
document.getElementById('tipoUsuario').addEventListener('change', function(){
    document.getElementById('datosVendedor').style.display = this.value === 'vendedor' ? 'block' : 'none';
});
document.getElementById('registroForm').addEventListener('submit', function(e){
    var pass = document.getElementById('password').value;
    var confirm = document.getElementById('confirmPassword').value;
    if (pass !== confirm) {
        e.preventDefault();
        Swal.fire({icon:'error', title:'Error', text:'Las contraseñas no coinciden'});
    }
});
</script>
</body>
</html>
