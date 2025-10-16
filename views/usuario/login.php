<!DOCTYPE html>
<html lang="en">
<head>
    
    <link rel="stylesheet" href="/hotel/public/css/login.css">
    <!-- <title>Document</title> -->
</head>
<body >
    <section class="login-container">
    <h2>Iniciar Sesión</h2>
    <form action="/hotel/usuario/login" method="post" class="login-form">
        <label for="usuario">Usuario:</label>
        <input type="text" id="usuario" name="usuario" required>

        <label for="contrasena">Contraseña:</label>
        <input type="password" id="contrasena" name="contrasena" required>

        <button type="submit" class="btn-login">Entrar</button>
        <a href="/hotel/usuario/registro" class="btn-create">Registrarse</a>
    </form>
</section>
</body>
</html>