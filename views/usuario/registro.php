<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario - Hotel Luna</title>
    <link rel="stylesheet" href="/hotel/public/css/login.css"> <!-- reutilizamos estilos -->
</head>
<body>
    <section class="login-container">
        <h2>Crear Cuenta</h2>
        <form action="/hotel/usuario/registro" method="post" class="login-form">
            <label for="usuario">Usuario:</label>
            <input type="text" id="usuario" name="usuario" required>

            <label for="email">Correo Electrónico:</label>
            <input type="email" id="email" name="email" required>

            <label for="contrasena">Contraseña:</label>
            <input type="password" id="contrasena" name="contrasena" required>

            <label for="confirmar_contrasena">Confirmar Contraseña:</label>
            <input type="password" id="confirmar_contrasena" name="confirmar_contrasena" required>

            <button type="submit" class="btn-login">Registrar</button>
        </form>
    </section>
</body>
</html>